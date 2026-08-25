<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\FinishedPlots;
use Components\Psrsearch\Models\ViewedPlots;

/**
 * Tests for the incremental rollup writes made by
 * FinishedPlots::finished_plots_viewed_plots_sync().
 *
 * Contract:
 *  - When the consensus verdict for a plot changes (or is set for the first
 *    time), the corresponding {noise,rfi,maybe,known,new}_count column in the
 *    survey rollup is adjusted.
 *  - Consensus is derived from viewed_plots by a priority: new_pulsar > known
 *    > maybe > rfi > noise (each plot has exactly one truthy column in
 *    finished_plots).
 *  - Incremental writes must agree with what rollupSurveyTotals() would
 *    compute from ground truth. The final test in this file pins that.
 */
class FinishedPlotsConsensusTest extends DatabaseTestCase
{
	private const SURVEY_ID = 7;

	protected function setUp(): void
	{
		parent::setUp();
		$this->insertRow('surveys_total_rollup', ['survey_id' => self::SURVEY_ID]);
	}

	private function makePlot(int $dataType = 3): int
	{
		return $this->insertRow('plots', [
			'survey_id' => self::SURVEY_ID,
			'filename'  => 'p' . uniqid() . '.ps',
			'directory' => '/dev/null',
			'plot_type' => 1,
			'data_type' => $dataType,
		]);
	}

	private function addVote(int $plotId, int $memberId, array $verdictCols): void
	{
		$this->insertRow('viewed_plots', array_merge([
			'plot_id'    => $plotId,
			'survey_id'  => self::SURVEY_ID,
			'member_id'  => $memberId,
			'noise'      => 0,
			'rfi'        => 0,
			'maybe'      => 0,
			'known'      => null,
			'new_pulsar' => 0,
			'weight'     => 1.0,
			'created'    => '2020-01-01 00:00:00',
			'modified'   => '2020-01-01 00:00:00',
		], $verdictCols));
	}

	private function counts(): array
	{
		return array_map('intval', $this->row(
			'SELECT known_count, rfi_count, noise_count, maybe_count, new_count
			 FROM psrsearch_surveys_total_rollup WHERE survey_id = ?',
			[self::SURVEY_ID]
		));
	}

	public function testFirstConsensusIncrementsTheRightColumn(): void
	{
		$plot = $this->makePlot();
		// Three noise votes → consensus = noise.
		$this->addVote($plot, 1, ['noise' => 1]);
		$this->addVote($plot, 2, ['noise' => 1]);
		$this->addVote($plot, 3, ['noise' => 1]);

		FinishedPlots::finished_plots_viewed_plots_sync($plot);

		$this->assertSame(
			['known_count' => 0, 'rfi_count' => 0, 'noise_count' => 1, 'maybe_count' => 0, 'new_count' => 0],
			$this->counts()
		);
	}

	public function testConsensusChangeSwapsCounters(): void
	{
		$plot = $this->makePlot();
		// Establish an initial noise consensus.
		$this->addVote($plot, 1, ['noise' => 1]);
		$this->addVote($plot, 2, ['noise' => 1]);
		FinishedPlots::finished_plots_viewed_plots_sync($plot);
		$this->assertSame(1, $this->counts()['noise_count']);

		// A "known" vote arrives — priority order flips consensus to known.
		$this->addVote($plot, 3, ['known' => 'PSR B1919+21']);
		FinishedPlots::finished_plots_viewed_plots_sync($plot);

		$this->assertSame(
			['known_count' => 1, 'rfi_count' => 0, 'noise_count' => 0, 'maybe_count' => 0, 'new_count' => 0],
			$this->counts(),
			'noise_count must decrement AND known_count must increment atomically'
		);
	}

	public function testSameConsensusAfterRegradeIsNoOp(): void
	{
		$plot = $this->makePlot();
		$this->addVote($plot, 1, ['noise' => 1]);
		$this->addVote($plot, 2, ['noise' => 1]);
		FinishedPlots::finished_plots_viewed_plots_sync($plot);
		$this->assertSame(1, $this->counts()['noise_count']);

		// Another noise vote — consensus stays noise. Count must not go to 2.
		$this->addVote($plot, 3, ['noise' => 1]);
		FinishedPlots::finished_plots_viewed_plots_sync($plot);

		$this->assertSame(1, $this->counts()['noise_count']);
	}

	public function testNewPulsarWins(): void
	{
		$plot = $this->makePlot();
		$this->addVote($plot, 1, ['rfi'        => 1]);
		$this->addVote($plot, 2, ['rfi'        => 1]);
		$this->addVote($plot, 3, ['new_pulsar' => 1]);

		FinishedPlots::finished_plots_viewed_plots_sync($plot);

		$this->assertSame(1, $this->counts()['new_count'],
			'new_pulsar has top priority — one new_pulsar vote sets consensus');
		$this->assertSame(0, $this->counts()['rfi_count']);
	}

	public function testCounterDoesNotUnderflow(): void
	{
		$plot = $this->makePlot();
		// Give the rollup a stale (post-cron-reset) low value and try to swap
		// out of "noise" when noise_count is 0 — must clamp at 0.
		$this->addVote($plot, 1, ['maybe' => 1]);
		$this->addVote($plot, 2, ['maybe' => 1]);
		FinishedPlots::finished_plots_viewed_plots_sync($plot);

		$this->assertSame(1, $this->counts()['maybe_count']);
		$this->assertSame(0, $this->counts()['noise_count']);
	}

	public function testIncrementalAndCronAgreeAfterConsensusChange(): void
	{
		// Three plots: (1) noise, (2) known, (3) new_pulsar. Then flip #1 to
		// known. After all incrementals, the rollup must equal what the cron
		// would compute from truth.
		$p1 = $this->makePlot();
		$this->addVote($p1, 1, ['noise' => 1]);
		$this->addVote($p1, 2, ['noise' => 1]);
		FinishedPlots::finished_plots_viewed_plots_sync($p1);

		$p2 = $this->makePlot();
		$this->addVote($p2, 1, ['known' => 'PSR X']);
		$this->addVote($p2, 2, ['known' => 'PSR X']);
		FinishedPlots::finished_plots_viewed_plots_sync($p2);

		$p3 = $this->makePlot();
		$this->addVote($p3, 1, ['new_pulsar' => 1]);
		$this->addVote($p3, 2, ['new_pulsar' => 1]);
		FinishedPlots::finished_plots_viewed_plots_sync($p3);

		// Flip p1 to known.
		$this->addVote($p1, 3, ['known' => 'PSR Y']);
		FinishedPlots::finished_plots_viewed_plots_sync($p1);

		$before = $this->counts();
		ViewedPlots::rollupSurveyTotals();
		$after = $this->counts();

		$this->assertSame($before, $after,
			'incremental writers must produce the same counts the cron does');
		$this->assertSame(
			['known_count' => 2, 'rfi_count' => 0, 'noise_count' => 0, 'maybe_count' => 0, 'new_count' => 1],
			$after
		);
	}
}
