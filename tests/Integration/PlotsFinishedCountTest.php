<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Plots;
use Components\Psrsearch\Models\ViewedPlots;

/**
 * Tests for the incremental rollup writes made by
 * Plots::plots_viewed_plots_sync().
 *
 * Contract:
 *  - When a plot's data_type transitions 1 → 3 (weight threshold reached),
 *    increment finished_count in the survey rollup.
 *  - When a plot's data_type transitions 3 → 1 (weight fell below threshold),
 *    decrement finished_count.
 *  - No change if data_type stays the same.
 *  - Result agrees with what rollupSurveyTotals() computes from ground truth.
 *
 * The reference threshold used here is $survey['nmembers'] which today isn't a
 * schema column — the code silently defaults to 5. Tests use a survey with
 * grade_nmembers=5 to mirror that default; adjusting the code to read the
 * actual grade_nmembers column is a separate cleanup.
 */
class PlotsFinishedCountTest extends DatabaseTestCase
{
	private const SURVEY_ID = 3;

	protected function setUp(): void
	{
		parent::setUp();
		$this->insertRow('surveys', [
			'survey_id'             => self::SURVEY_ID,
			'alias'                 => 'plots-fin-test',
			'title'                 => 'Plots Finished-Count Test',
			'grade_nmembers'        => 5,
			'grade_nteams'          => 5,
			'grade_expweight'       => 1,
			'cert_required'         => 0,
			'exp_default'           => 0,
			'exp_numplots'          => 0,
			'exp_numplots_grants'   => 0,
			'exp_cert_grants'       => 0,
			'exp_teamleader_grants' => 0,
			'exp_periodicity'       => 0,
			'exp_singlepulse'       => 0,
			'exp_expertview'        => 999,
		]);
		$this->insertRow('surveys_total_rollup', ['survey_id' => self::SURVEY_ID]);
	}

	private function makePlot(int $dataType = 1): int
	{
		return $this->insertRow('plots', [
			'survey_id' => self::SURVEY_ID,
			'filename'  => 'p' . uniqid() . '.ps',
			'directory' => '/dev/null',
			'plot_type' => 1,
			'data_type' => $dataType,
		]);
	}

	private function addVote(int $plotId, int $memberId, float $weight = 1.0): void
	{
		$this->insertRow('viewed_plots', [
			'plot_id'   => $plotId,
			'survey_id' => self::SURVEY_ID,
			'member_id' => $memberId,
			'noise'     => 1,
			'weight'    => $weight,
			'created'   => '2020-01-01 00:00:00',
			'modified'  => '2020-01-01 00:00:00',
		]);
	}

	private function finishedCount(): int
	{
		return (int) $this->scalar(
			'SELECT finished_count FROM psrsearch_surveys_total_rollup WHERE survey_id = ?',
			[self::SURVEY_ID]
		);
	}

	private function dataType(int $plotId): int
	{
		return (int) $this->scalar('SELECT data_type FROM psrsearch_plots WHERE plot_id = ?', [$plotId]);
	}

	public function testReachingThresholdTransitionsAndIncrementsFinishedCount(): void
	{
		$plot = $this->makePlot(1);   // start ungraded
		for ($m = 1; $m <= 5; $m++) {
			$this->addVote($plot, $m);
		}
		$this->assertSame(0, $this->finishedCount());

		Plots::plots_viewed_plots_sync($plot);

		$this->assertSame(3, $this->dataType($plot), 'plot must transition 1 → 3');
		$this->assertSame(1, $this->finishedCount());
	}

	public function testBelowThresholdDoesNotTransition(): void
	{
		$plot = $this->makePlot(1);
		$this->addVote($plot, 1);
		$this->addVote($plot, 2);

		Plots::plots_viewed_plots_sync($plot);

		$this->assertSame(1, $this->dataType($plot));
		$this->assertSame(0, $this->finishedCount());
	}

	public function testRepeatSyncAtSameStateIsNoOp(): void
	{
		$plot = $this->makePlot(1);
		for ($m = 1; $m <= 5; $m++) $this->addVote($plot, $m);

		Plots::plots_viewed_plots_sync($plot);
		$this->assertSame(1, $this->finishedCount());

		// Same weight, same threshold — no transition; finished_count stable.
		Plots::plots_viewed_plots_sync($plot);
		$this->assertSame(1, $this->finishedCount(),
			'a resync with no state change must NOT re-increment the counter');
	}

	public function testFinishedCountDoesNotUnderflow(): void
	{
		$plot = $this->makePlot(3);   // already finished per plots.data_type
		// Rollup starts at 0 (setUp)  even though a plot is finished — this
		// simulates a fresh rollup row.
		$this->assertSame(0, $this->finishedCount());

		// No votes → wcount = 0 < 5 → data_type flips 3 → 1 → decrement fires.
		Plots::plots_viewed_plots_sync($plot);

		$this->assertSame(1, $this->dataType($plot));
		$this->assertSame(0, $this->finishedCount(),
			'a decrement against a 0 counter must clamp at 0, not go negative');
	}

	public function testIncrementalAndCronAgreeAfterTransition(): void
	{
		// Three plots: two reach threshold, one doesn't.
		$p1 = $this->makePlot(1);   for ($m = 1; $m <= 5; $m++) $this->addVote($p1, $m);
		$p2 = $this->makePlot(1);   for ($m = 1; $m <= 5; $m++) $this->addVote($p2, $m + 10);
		$p3 = $this->makePlot(1);   $this->addVote($p3, 100);

		Plots::plots_viewed_plots_sync($p1);
		Plots::plots_viewed_plots_sync($p2);
		Plots::plots_viewed_plots_sync($p3);

		$before = $this->finishedCount();
		$this->assertSame(2, $before);

		ViewedPlots::rollupSurveyTotals();

		$this->assertSame($before, $this->finishedCount(),
			'incremental and cron finished_count must agree');
	}
}
