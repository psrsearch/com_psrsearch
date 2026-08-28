<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Surveys;

/**
 * Pins Surveys::owner(), the primitive the F25 owner-protection guard relies
 * on: manageTask blocks a manager from demoting/removing the survey owner by
 * comparing the target against Surveys::owner($survey_id). If owner() returned
 * the wrong member (or a manager), the guard would protect the wrong person.
 */
class SurveysOwnerTest extends DatabaseTestCase
{
	private const SURVEY_ID  = 1;
	private const OWNER_ID   = 100;
	private const MANAGER_ID = 101;

	private function seed(): void
	{
		$this->insertRow('surveys', ['survey_id'=>self::SURVEY_ID, 'alias'=>'s1', 'title'=>'S1', 'grade_nmembers'=>5, 'grade_nteams'=>5]);
		$this->insertRow('surveys_members', ['survey_id'=>self::SURVEY_ID, 'member_id'=>self::OWNER_ID,   'owner'=>1, 'manager'=>1, 'member'=>1, 'team_member'=>0]);
		$this->insertRow('surveys_members', ['survey_id'=>self::SURVEY_ID, 'member_id'=>self::MANAGER_ID, 'owner'=>0, 'manager'=>1, 'member'=>1, 'team_member'=>0]);
	}

	public function testOwnerReturnsTheOwnerMember(): void
	{
		$this->seed();
		$this->assertSame(self::OWNER_ID, (int) Surveys::owner(self::SURVEY_ID));
	}

	public function testOwnerDoesNotReturnAManager(): void
	{
		$this->seed();
		$this->assertNotSame(self::MANAGER_ID, (int) Surveys::owner(self::SURVEY_ID));
	}

	public function testOwnerIsEmptyWhenNoOwnerRow(): void
	{
		// survey with only a manager, no owner
		$this->insertRow('surveys', ['survey_id'=>2, 'alias'=>'s2', 'title'=>'S2', 'grade_nmembers'=>5, 'grade_nteams'=>5]);
		$this->insertRow('surveys_members', ['survey_id'=>2, 'member_id'=>self::MANAGER_ID, 'owner'=>0, 'manager'=>1, 'member'=>1, 'team_member'=>0]);
		$this->assertEmpty(Surveys::owner(2));
	}
}
