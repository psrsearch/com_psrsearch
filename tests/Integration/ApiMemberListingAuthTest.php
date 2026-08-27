<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Roles;
use Components\Psrsearch\Models\Surveys;

/**
 * Pins the authorization primitives the F13 fix relies on:
 *
 *   - Roles::in_role($member_id, 'admin') — the psrsearch admin role, which
 *     the API base now honors so that admins who are not hub super-users
 *     (most of them) still reach the admin-only members list.
 *   - Surveys::isAllowed($member, $survey, 'manage') — owner/manager gate for
 *     the per-survey member listing.
 *
 * These back the endpoint gates in api/controllers/membersv1_0.php::listTask
 * (admin only) and surveysv1_0.php::membersTask (survey manager/owner only).
 */
class ApiMemberListingAuthTest extends DatabaseTestCase
{
	private const ADMIN_ID   = 30;
	private const PLAIN_ID   = 31;
	private const SURVEY_ID  = 1;
	private const MANAGER_ID = 40;
	private const MEMBER_ID  = 41;

	public function testAdminRoleIsRecognised(): void
	{
		$this->insertRow('members_roles', ['member_id'=>self::ADMIN_ID, 'role'=>'admin']);
		$this->assertNotEmpty(Roles::in_role(self::ADMIN_ID, 'admin'));
	}

	public function testNonAdminIsNotInAdminRole(): void
	{
		$this->insertRow('members_roles', ['member_id'=>self::PLAIN_ID, 'role'=>'student']);
		$this->assertEmpty(Roles::in_role(self::PLAIN_ID, 'admin'));
	}

	public function testSurveyManagerMayManage(): void
	{
		$this->seedSurvey();
		$this->assertTrue(Surveys::isAllowed(self::MANAGER_ID, self::SURVEY_ID, 'manage'));
	}

	public function testPlainSurveyMemberMayNotManage(): void
	{
		$this->seedSurvey();
		// A plain member can read but must NOT manage (so can't pull the roster).
		$this->assertTrue(Surveys::isAllowed(self::MEMBER_ID, self::SURVEY_ID, 'read'));
		$this->assertFalse(Surveys::isAllowed(self::MEMBER_ID, self::SURVEY_ID, 'manage'));
	}

	private function seedSurvey(): void
	{
		$this->insertRow('surveys', ['survey_id'=>self::SURVEY_ID, 'alias'=>'s1', 'title'=>'S1', 'grade_nmembers'=>5, 'grade_nteams'=>5]);
		$this->insertRow('surveys_members', ['survey_id'=>self::SURVEY_ID, 'member_id'=>self::MANAGER_ID, 'manager'=>1, 'member'=>0, 'owner'=>0, 'team_member'=>0]);
		$this->insertRow('surveys_members', ['survey_id'=>self::SURVEY_ID, 'member_id'=>self::MEMBER_ID, 'manager'=>0, 'member'=>1, 'owner'=>0, 'team_member'=>0]);
		$this->insertRow('members', ['member_id'=>self::MANAGER_ID, 'firstname'=>'Mg', 'lastname'=>'Manager', 'email'=>'mg@example.org']);
		$this->insertRow('members', ['member_id'=>self::MEMBER_ID, 'firstname'=>'Sm', 'lastname'=>'Member', 'email'=>'sm@example.org']);
	}
}
