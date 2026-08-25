<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\ViewedPlots;

/**
 * Characterization tests for ViewedPlots::rollupSurveyTotals().
 *
 * This is the CRON-driven, authoritative recompute of the
 * psrsearch_surveys_total_rollup table (runs every 5 minutes in production).
 * Its correctness matters: any other writer to that table (in-request
 * incrementals in ViewedPlots and Plots) must have IDENTICAL semantics — the
 * ones we assert here.
 *
 * These tests use small hand-authored fixtures. They document:
 *   - which `plots.data_type` values participate in the counters (1, 3, 10)
 *   - which columns come from psrsearch_finished_plots (the consensus counts)
 *   - the ONE bug in the recompute today: `view_count` is not included in the
 *     REPLACE INTO column list, so it is always reset to its schema default 0
 *     regardless of the actual viewed_plots row count.
 *
 * When we (a) fix that view_count omission and/or (b) add an in-request
 * incremental for the consensus counts, the corresponding tests below become
 * the spec they must match.
 */
class RollupSurveyTotalsTest extends DatabaseTestCase
{
	/**
	 * Insert a minimal plot row. Only the columns rollupSurveyTotals() reads
	 * are set explicitly; everything else falls to the schema default.
	 */
	private function makePlot(int $surveyId, int $dataType): int
	{
		return $this->insertRow('plots', [
			'survey_id' => $surveyId,
			'filename'  => 'p' . uniqid() . '.ps',
			'directory' => '/dev/null',
			'plot_type' => 1,
			'data_type' => $dataType,
		]);
	}

	private function makeFinished(int $plotId, int $surveyId, array $verdict): void
	{
		$this->insertRow('finished_plots', array_merge([
			'plot_id'    => $plotId,
			'survey_id'  => $surveyId,
			'noise'      => 0,
			'rfi'        => 0,
			'maybe'      => 0,
			'known'      => 0,
			'new_pulsar' => 0,
			'count'      => 1,
			'wcount'     => 1,
		], $verdict));
	}

	public function testRollupIsEmptyWhenThereAreNoPlots(): void
	{
		ViewedPlots::rollupSurveyTotals();
		$this->assertSame(0, $this->countRows('surveys_total_rollup'),
			'rollupSurveyTotals must not create rows for surveys that have no plots');
	}

	public function testPlotCountReflectsOnlyDataType_1_3_10(): void
	{
		$this->makePlot(1, 0);   // ignored: unprocessed
		$this->makePlot(1, 1);   // counted: ungraded
		$this->makePlot(1, 3);   // counted: finished
		$this->makePlot(1, 10);  // counted: (whatever data_type=10 means)
		$this->makePlot(1, 99);  // ignored

		ViewedPlots::rollupSurveyTotals();

		$row = $this->row('SELECT plot_count, finished_count FROM psrsearch_surveys_total_rollup WHERE survey_id = 1');
		$this->assertNotNull($row);
		$this->assertSame(3, (int) $row['plot_count'],
			'plot_count must sum data_type IN (1,3,10) only');
		$this->assertSame(1, (int) $row['finished_count'],
			'finished_count must sum data_type = 3 only');
	}

	public function testConsensusCountsComeFromFinishedPlots(): void
	{
		// Survey 1: three finished plots — one known, one rfi, one noise.
		// Plus one "ungraded" plot with no finished row — must not skew counts.
		$p1 = $this->makePlot(1, 3);   $this->makeFinished($p1, 1, ['known' => 1]);
		$p2 = $this->makePlot(1, 3);   $this->makeFinished($p2, 1, ['rfi'   => 1]);
		$p3 = $this->makePlot(1, 3);   $this->makeFinished($p3, 1, ['noise' => 1]);
		$this->makePlot(1, 1);  // no finished_plots row

		ViewedPlots::rollupSurveyTotals();

		$row = $this->row('SELECT * FROM psrsearch_surveys_total_rollup WHERE survey_id = 1');
		$this->assertSame(4, (int) $row['plot_count']);
		$this->assertSame(3, (int) $row['finished_count']);
		$this->assertSame(1, (int) $row['known_count']);
		$this->assertSame(1, (int) $row['rfi_count']);
		$this->assertSame(1, (int) $row['noise_count']);
		$this->assertSame(0, (int) $row['maybe_count']);
		$this->assertSame(0, (int) $row['new_count']);
	}

	public function testMultipleSurveysGetSeparateRows(): void
	{
		$p1 = $this->makePlot(1, 3);   $this->makeFinished($p1, 1, ['known' => 1]);
		$p2 = $this->makePlot(2, 3);   $this->makeFinished($p2, 2, ['noise' => 1]);

		ViewedPlots::rollupSurveyTotals();

		$this->assertSame(2, $this->countRows('surveys_total_rollup'));
		$r1 = $this->row('SELECT known_count, noise_count FROM psrsearch_surveys_total_rollup WHERE survey_id = 1');
		$r2 = $this->row('SELECT known_count, noise_count FROM psrsearch_surveys_total_rollup WHERE survey_id = 2');
		$this->assertSame([1, 0], [(int) $r1['known_count'], (int) $r1['noise_count']]);
		$this->assertSame([0, 1], [(int) $r2['known_count'], (int) $r2['noise_count']]);
	}

	public function testReplacesExistingRowWithCurrentTruth(): void
	{
		// Pre-populate the rollup with wrong values (as if a broken incremental
		// wrote them, or an old cron result went stale).
		$this->insertRow('surveys_total_rollup', [
			'survey_id'      => 1,
			'plot_count'     => 999,
			'finished_count' => 999,
			'view_count'     => 999,
			'known_count'    => 999,
			'noise_count'    => 999,
			'rfi_count'      => 999,
			'maybe_count'    => 999,
			'new_count'      => 999,
		]);

		// Actual truth: one graded, known plot.
		$p = $this->makePlot(1, 3);
		$this->makeFinished($p, 1, ['known' => 1]);

		ViewedPlots::rollupSurveyTotals();

		$row = $this->row('SELECT * FROM psrsearch_surveys_total_rollup WHERE survey_id = 1');
		$this->assertSame(1, (int) $row['plot_count'],
			'REPLACE INTO must overwrite the stale plot_count');
		$this->assertSame(1, (int) $row['known_count']);
		$this->assertSame(0, (int) $row['noise_count']);
	}

	/**
	 * view_count must equal COUNT of viewed_plots rows for eligible plots in
	 * the survey. The cron REPLACE INTO must include the column.
	 */
	public function testViewCountEqualsCountOfViewedPlots(): void
	{
		// Two eligible plots (data_type IN (1,3,10)).
		$p1 = $this->makePlot(1, 3);
		$p2 = $this->makePlot(1, 1);

		// Three viewed_plots rows: two for p1 (two graders), one for p2.
		$this->insertRow('viewed_plots', [
			'plot_id' => $p1, 'survey_id' => 1, 'member_id' => 1, 'noise' => 1,
			'created' => '2020-01-01 00:00:00', 'modified' => '2020-01-01 00:00:00',
		]);
		$this->insertRow('viewed_plots', [
			'plot_id' => $p1, 'survey_id' => 1, 'member_id' => 2, 'noise' => 1,
			'created' => '2020-01-01 00:00:00', 'modified' => '2020-01-01 00:00:00',
		]);
		$this->insertRow('viewed_plots', [
			'plot_id' => $p2, 'survey_id' => 1, 'member_id' => 1, 'rfi' => 1,
			'created' => '2020-01-01 00:00:00', 'modified' => '2020-01-01 00:00:00',
		]);

		ViewedPlots::rollupSurveyTotals();

		$this->assertSame(3, (int) $this->scalar(
			'SELECT view_count FROM psrsearch_surveys_total_rollup WHERE survey_id = 1'
		), 'view_count must equal the number of viewed_plots rows for the survey');
	}

	public function testViewCountIsZeroWhenNoOneHasGraded(): void
	{
		$this->makePlot(1, 3);
		ViewedPlots::rollupSurveyTotals();
		$this->assertSame(0, (int) $this->scalar(
			'SELECT view_count FROM psrsearch_surveys_total_rollup WHERE survey_id = 1'
		));
	}

	/**
	 * When a plot has both a finished_plots row AND multiple viewed_plots
	 * rows, the query must not multiply the consensus SUMs by the number of
	 * viewed_plots rows (a classic naive-join bug).
	 */
	public function testConsensusCountsAreNotDuplicatedByViewedPlotsJoin(): void
	{
		$p = $this->makePlot(1, 3);
		$this->makeFinished($p, 1, ['known' => 1]);

		// Three viewed_plots rows for this single plot.
		for ($m = 1; $m <= 3; $m++) {
			$this->insertRow('viewed_plots', [
				'plot_id' => $p, 'survey_id' => 1, 'member_id' => $m,
				'known'   => 'somepsr',
				'created' => '2020-01-01 00:00:00',
				'modified' => '2020-01-01 00:00:00',
			]);
		}

		ViewedPlots::rollupSurveyTotals();

		$row = $this->row('SELECT plot_count, known_count, view_count FROM psrsearch_surveys_total_rollup WHERE survey_id = 1');
		$this->assertSame(1, (int) $row['plot_count'],   'plot_count must still be 1 (one eligible plot)');
		$this->assertSame(1, (int) $row['known_count'],  'known_count must still be 1 (one plot has known consensus)');
		$this->assertSame(3, (int) $row['view_count'],   'view_count must be 3 (three grade rows)');
	}

	public function testCreatedAndModifiedAreSet(): void
	{
		$this->makePlot(1, 3);
		ViewedPlots::rollupSurveyTotals();

		$row = $this->row('SELECT created, modified FROM psrsearch_surveys_total_rollup WHERE survey_id = 1');
		$this->assertNotEmpty($row['created']);
		$this->assertNotEmpty($row['modified']);
		$this->assertSame($row['created'], $row['modified'],
			'A fresh recompute sets created = modified');
	}
}
