<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\ViewedPlots;

/**
 * Tests for the incremental rollup writes made by
 * ViewedPlots::viewed_plots_record_grade().
 *
 * Contract:
 *  - A new grade increments psrsearch_surveys_total_rollup.view_count by 1.
 *  - A regrade (same member, same plot) does NOT change view_count.
 *  - An ungrade (grade === null) decrements view_count by 1, but never below 0.
 *  - Consensus verdict counters (known/rfi/…) are NOT touched here — those
 *    follow FinishedPlots::finished_plots_viewed_plots_sync, tested elsewhere.
 *
 * These invariants must line up with what rollupSurveyTotals() derives from
 * ground truth; the RollupSurveyTotalsTest suite pins that.
 */
class ViewedPlotsGradeIncrementalTest extends DatabaseTestCase
{
	private const SURVEY_ID = 1;
	private const MEMBER_ID = 10;
	private const TEAM_ID   = 20;

	protected function setUp(): void
	{
		parent::setUp();
		$this->seedMinimalWorld();
	}

	/**
	 * Insert the smallest set of rows that lets viewed_plots_record_grade run:
	 * one survey, one member, one team, member-in-team, survey-member, and one
	 * (empty) rollup row so the incremental UPDATEs can find a target.
	 */
	private function seedMinimalWorld(): void
	{
		$this->insertRow('surveys', [
			'survey_id'             => self::SURVEY_ID,
			'alias'                 => 'test-survey',
			'title'                 => 'Test Survey',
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
			'exp_expertview'        => 999,   // guarantees weight = 1.0
		]);
		$this->insertRow('members', [
			'member_id' => self::MEMBER_ID,
			'user_name' => 'grader',
			'firstname' => 'Test',
			'lastname'  => 'Grader',
			'email'     => 'grader@example.invalid',
		]);
		$this->insertRow('teams', [
			'team_id'   => self::TEAM_ID,
			'alias'     => 'team-x',
			'team_name' => 'Team X',
		]);
		$this->insertRow('teams_members', [
			'member_id' => self::MEMBER_ID,
			'team_id'   => self::TEAM_ID,
			'member'    => 1,
		]);
		$this->insertRow('surveys_members', [
			'survey_id'  => self::SURVEY_ID,
			'member_id'  => self::MEMBER_ID,
			'member'     => 1,
			'experience' => 0,
		]);
		// Give the rollup a row so the incremental UPDATE has a target.
		// (In production, cron creates this row on its first tick after the
		//  survey has plots.)
		$this->insertRow('surveys_total_rollup', [
			'survey_id' => self::SURVEY_ID,
		]);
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

	private function noiseGrade(): object
	{
		return (object) ['plotType' => 1, 'plot1' => 1, 'plot2' => 1, 'plot3' => 1, 'plot4' => 1];
	}

	private function rfiGrade(): object
	{
		return (object) ['plotType' => 2, 'plot1' => 1, 'plot2' => 1, 'plot3' => 1, 'plot4' => 1];
	}

	private function viewCount(): int
	{
		return (int) $this->scalar(
			'SELECT view_count FROM psrsearch_surveys_total_rollup WHERE survey_id = ?',
			[self::SURVEY_ID]
		);
	}

	private function verdictCounts(): array
	{
		return array_map('intval', $this->row(
			'SELECT known_count, rfi_count, noise_count, maybe_count, new_count
			 FROM psrsearch_surveys_total_rollup WHERE survey_id = ?',
			[self::SURVEY_ID]
		));
	}

	public function testNewGradeIncrementsViewCountByOne(): void
	{
		$plot = $this->makePlot();
		$this->assertSame(0, $this->viewCount(), 'starts at 0');

		ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, $this->noiseGrade());

		$this->assertSame(1, $this->viewCount());
		$this->assertSame(1, $this->countRows('viewed_plots'));
	}

	public function testRegradeDoesNotChangeViewCount(): void
	{
		$plot = $this->makePlot();

		ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, $this->noiseGrade());
		$this->assertSame(1, $this->viewCount());

		// Same grader, same plot, different verdict.
		ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, $this->rfiGrade());

		$this->assertSame(1, $this->viewCount(),
			'a regrade must not double-count the viewer');
		$this->assertSame(1, $this->countRows('viewed_plots'),
			'unique (plot_id, member_id) key still enforces one row');
	}

	public function testUngradeDecrementsViewCount(): void
	{
		$plot = $this->makePlot();

		ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, $this->noiseGrade());
		$this->assertSame(1, $this->viewCount());

		ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, null);

		$this->assertSame(0, $this->viewCount());
		$this->assertSame(0, $this->countRows('viewed_plots'));
	}

	public function testUngradeOfNonexistentDoesNotUnderflow(): void
	{
		$plot = $this->makePlot();

		// No prior grade exists — the "ungrade" is effectively a no-op.
		ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, null);

		$this->assertSame(0, $this->viewCount(),
			'view_count must not go negative when there was nothing to remove');
	}

	public function testGradePathDoesNotTouchConsensusCounters(): void
	{
		$plot = $this->makePlot();

		ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, $this->noiseGrade());

		$this->assertSame(
			['known_count' => 0, 'rfi_count' => 0, 'noise_count' => 0, 'maybe_count' => 0, 'new_count' => 0],
			$this->verdictCounts(),
			'consensus counters follow finished_plots, not individual grades — grade path must not touch them'
		);
	}

	public function testIncrementalAndCronAgreeAfterGrade(): void
	{
		// Grade three plots, then run the cron. The counters must not change
		// (incremental writers already produced the correct value).
		for ($i = 0; $i < 3; $i++) {
			$plot = $this->makePlot();
			ViewedPlots::viewed_plots_record_grade($plot, self::MEMBER_ID, $this->noiseGrade());
		}
		$before = $this->viewCount();
		$this->assertSame(3, $before);

		ViewedPlots::rollupSurveyTotals();

		$this->assertSame($before, $this->viewCount(),
			'rollupSurveyTotals must arrive at the same view_count the incremental produced');
	}
}
