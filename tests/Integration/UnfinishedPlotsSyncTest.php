<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\UnfinishedPlots;

/**
 * Tests for UnfinishedPlots::unfinished_plots_viewed_plots_sync().
 *
 * The function keeps the work-queue table (psrsearch_unfinished_plots) in
 * step with actual grades (psrsearch_viewed_plots). Its first job is a
 * shortcut: if a plot has already collected enough weighted votes to be
 * "finished", drop it from the work queue entirely.
 *
 * Contract:
 *  - "enough votes" means SUM(viewed_plots.weight) >= the survey's
 *    grade_nmembers threshold.
 *  - Below the threshold, the plot's work-queue rows MUST be preserved so
 *    remaining members can still be asked to grade it.
 *  - At/above the threshold, the plot's work-queue rows are removed.
 *
 * Two bugs this pins (F8):
 *  1. SUM(weight) was read with loadColumn(0), which returns an ARRAY. In
 *     PHP an array is always "greater than" an int, so `$wcount >= $nmembers`
 *     was ALWAYS true and the queue was wiped on every single grade.
 *  2. The threshold was read from $survey['nmembers'] — a column that does
 *     not exist (the schema column is grade_nmembers) — so it silently
 *     defaulted to 5 regardless of the survey's real setting.
 */
class UnfinishedPlotsSyncTest extends DatabaseTestCase
{
	private const SURVEY_ID = 1;
	private const PLOT_ID   = 100;

	protected function setUp(): void
	{
		parent::setUp();
	}

	/**
	 * Seed one survey + one plot in it, with the given grade_nmembers.
	 */
	private function seedSurveyAndPlot(int $gradeNmembers): void
	{
		$this->insertRow('surveys', [
			'survey_id'      => self::SURVEY_ID,
			'alias'          => 'test-survey',
			'title'          => 'Test Survey',
			'grade_nmembers' => $gradeNmembers,
			'grade_nteams'   => 5,
		]);

		$this->insertRow('plots', [
			'plot_id'   => self::PLOT_ID,
			'survey_id' => self::SURVEY_ID,
			'filename'  => 'plot.png',
		]);
	}

	/**
	 * Add a viewed_plots (grade) row carrying a given weight.
	 */
	private function addGrade(int $memberId, float $weight): void
	{
		$this->insertRow('viewed_plots', [
			'plot_id'   => self::PLOT_ID,
			'survey_id' => self::SURVEY_ID,
			'member_id' => $memberId,
			'team_id'   => 0,
			'weight'    => $weight,
		]);
	}

	/**
	 * Add an outstanding work-queue row (state=3, "to be graded").
	 */
	private function addWorkQueueEntry(int $memberId): void
	{
		$this->insertRow('unfinished_plots', [
			'plot_id'   => self::PLOT_ID,
			'survey_id' => self::SURVEY_ID,
			'member_id' => $memberId,
			'team_id'   => 0,
			'state'     => 3,
			'weight'    => 0,
		]);
	}

	private function workQueueCount(): int
	{
		return $this->countRows('unfinished_plots', 'plot_id=?', [self::PLOT_ID]);
	}

	/**
	 * Below threshold: 2 votes' worth of weight against a 5-vote survey. The
	 * work queue must be preserved. Against the buggy loadColumn(0) code the
	 * array comparison is always true, so the queue is wiped and this fails.
	 */
	public function testBelowThresholdPreservesWorkQueue(): void
	{
		$this->seedSurveyAndPlot(5);
		$this->addGrade(10, 1.0);
		$this->addGrade(11, 1.0);         // total weight = 2, below 5
		$this->addWorkQueueEntry(12);
		$this->addWorkQueueEntry(13);

		UnfinishedPlots::unfinished_plots_viewed_plots_sync(self::PLOT_ID);

		$this->assertGreaterThan(
			0,
			$this->workQueueCount(),
			'Work-queue rows must survive when the weighted vote total is below grade_nmembers'
		);
	}

	/**
	 * At threshold: exactly 5 votes' worth of weight against a 5-vote survey.
	 * The shortcut should fire and clear the work queue. (Correctness guard —
	 * passes under both old and fixed code.)
	 */
	public function testAtThresholdClearsWorkQueue(): void
	{
		$this->seedSurveyAndPlot(5);
		for ($m = 10; $m < 15; $m++) {          // 5 * 1.0 = 5.0, meets 5
			$this->addGrade($m, 1.0);
		}
		$this->addWorkQueueEntry(20);
		$this->addWorkQueueEntry(21);

		UnfinishedPlots::unfinished_plots_viewed_plots_sync(self::PLOT_ID);

		$this->assertSame(
			0,
			$this->workQueueCount(),
			'Work-queue rows should be cleared once the weighted vote total reaches grade_nmembers'
		);
	}

	/**
	 * Threshold must come from grade_nmembers, not a hardcoded 5. A survey
	 * needing 10 votes with only 7 weight collected is still below threshold,
	 * so the queue must be preserved. Requires BOTH the loadResult fix and the
	 * grade_nmembers (not 'nmembers') fix.
	 */
	public function testHonorsGradeNmembersThreshold(): void
	{
		$this->seedSurveyAndPlot(10);
		for ($m = 10; $m < 17; $m++) {          // 7 * 1.0 = 7.0, below 10
			$this->addGrade($m, 1.0);
		}
		$this->addWorkQueueEntry(30);

		UnfinishedPlots::unfinished_plots_viewed_plots_sync(self::PLOT_ID);

		$this->assertGreaterThan(
			0,
			$this->workQueueCount(),
			'A 10-vote survey with only 7 weight collected must keep its work queue'
		);
	}

	/**
	 * F22: unfinished_plots_finish() marks a member's work-queue row finished
	 * (state=3) and returns the affected-row count. A typo made it return an
	 * undefined variable (null) instead of $affectedRows.
	 */
	public function testFinishMarksRowAndReturnsAffectedCount(): void
	{
		$this->seedSurveyAndPlot(5);
		$this->insertRow('unfinished_plots', [
			'plot_id'   => self::PLOT_ID,
			'survey_id' => self::SURVEY_ID,
			'member_id' => 40,
			'team_id'   => 0,
			'state'     => 1,          // not yet finished
			'weight'    => 0,
		]);

		$affected = UnfinishedPlots::unfinished_plots_finish(self::PLOT_ID, 40);

		$this->assertSame(1, (int) $affected, 'should report one row updated');
		$this->assertSame(
			3,
			(int) $this->scalar(
				'SELECT state FROM psrsearch_unfinished_plots WHERE plot_id=? AND member_id=?',
				[self::PLOT_ID, 40]
			),
			'the member\'s work-queue row should be marked finished (state=3)'
		);
	}
}
