<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\ViewedPlots;

/**
 * Tests for the per-team "this year / month / week" viewed-plot counters (F23).
 *
 * Each accepts an optional $member_id to narrow the count to one member.
 * The bugs:
 *   - this_year / this_month built a $binds array but called bind(array($team_id)),
 *     so a member_id filter added a placeholder with no matching bind (fatal)
 *     — and this_month's fragment ran 'team_id=?AND member_id=?' (no space).
 *   - this_week's signature omitted $member_id entirely, so its member branch
 *     referenced an undefined variable and never fired (always team-wide).
 */
class TeamViewedPlotsThisPeriodTest extends DatabaseTestCase
{
	private const TEAM  = 500;
	private const M1    = 10;
	private const M2    = 11;

	protected function setUp(): void
	{
		parent::setUp();
		$now = date('Y-m-d H:i:s');
		// M1: 3 views this period; M2: 2 views — all in the current week/month/year
		$n = 0;
		foreach ([self::M1, self::M1, self::M1, self::M2, self::M2] as $m) {
			$this->insertRow('viewed_plots', [
				'plot_id'   => ++$n,
				'survey_id' => 1,
				'member_id' => $m,
				'team_id'   => self::TEAM,
				'created'   => $now,
			]);
		}
	}

	public function testThisYear(): void
	{
		$this->assertSame(5, (int) ViewedPlots::team_viewed_plots_this_year(self::TEAM));
		$this->assertSame(3, (int) ViewedPlots::team_viewed_plots_this_year(self::TEAM, self::M1));
		$this->assertSame(2, (int) ViewedPlots::team_viewed_plots_this_year(self::TEAM, self::M2));
	}

	public function testThisMonth(): void
	{
		$this->assertSame(5, (int) ViewedPlots::team_viewed_plots_this_month(self::TEAM));
		$this->assertSame(3, (int) ViewedPlots::team_viewed_plots_this_month(self::TEAM, self::M1));
		$this->assertSame(2, (int) ViewedPlots::team_viewed_plots_this_month(self::TEAM, self::M2));
	}

	public function testThisWeek(): void
	{
		$this->assertSame(5, (int) ViewedPlots::team_viewed_plots_this_week(self::TEAM));
		$this->assertSame(3, (int) ViewedPlots::team_viewed_plots_this_week(self::TEAM, self::M1));
		$this->assertSame(2, (int) ViewedPlots::team_viewed_plots_this_week(self::TEAM, self::M2));
	}
}
