<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Teams;
use Components\Psrsearch\Models\Surveys;

/**
 * Pins the authorization primitives that the F12 fix relies on to gate the
 * client-supplied filters on the DataTable plots API
 * (api/controllers/datatablev1_0.php::plotsTask):
 *
 *   - Teams::canViewMember($viewer, $target)   — viewer is a mentor/leader of
 *     a team the target belongs to.
 *   - Surveys::canViewMember($viewer, $target) — viewer is an owner/manager of
 *     a survey the target belongs to.
 *   - Surveys::isAllowed($member, $survey, 'read') — member may read a survey.
 *
 * If any of these silently returned the wrong thing, the API gate would either
 * leak another member's plots or block legitimate lead/manager views.
 */
class DatatablePlotsAuthTest extends DatabaseTestCase
{
	private const TEAM_ID     = 500;
	private const LEADER_ID   = 10;
	private const MEMBER_ID   = 11;
	private const OUTSIDER_ID = 12;

	private const SURVEY_ID   = 1;
	private const MANAGER_ID  = 20;
	private const SMEMBER_ID  = 21;

	private function seedTeam(): void
	{
		$this->insertRow('teams_members', ['team_id'=>self::TEAM_ID, 'member_id'=>self::LEADER_ID, 'leader'=>1, 'member'=>0, 'mentor'=>0]);
		$this->insertRow('teams_members', ['team_id'=>self::TEAM_ID, 'member_id'=>self::MEMBER_ID, 'leader'=>0, 'member'=>1, 'mentor'=>0]);
	}

	private function seedSurvey(): void
	{
		$this->insertRow('surveys', ['survey_id'=>self::SURVEY_ID, 'alias'=>'s1', 'title'=>'S1', 'grade_nmembers'=>5, 'grade_nteams'=>5]);
		$this->insertRow('surveys_members', ['survey_id'=>self::SURVEY_ID, 'member_id'=>self::MANAGER_ID, 'manager'=>1, 'member'=>0, 'owner'=>0, 'team_member'=>0]);
		$this->insertRow('surveys_members', ['survey_id'=>self::SURVEY_ID, 'member_id'=>self::SMEMBER_ID, 'manager'=>0, 'member'=>1, 'owner'=>0, 'team_member'=>0]);
		// isAllowed()->acl() joins psrsearch_members, so the members must exist.
		$this->insertRow('members', ['member_id'=>self::MANAGER_ID, 'firstname'=>'Mg', 'lastname'=>'Manager', 'email'=>'mg@example.org']);
		$this->insertRow('members', ['member_id'=>self::SMEMBER_ID, 'firstname'=>'Sm', 'lastname'=>'Member', 'email'=>'sm@example.org']);
	}

	public function testTeamLeaderCanViewTeamMember(): void
	{
		$this->seedTeam();
		$this->assertTrue(Teams::canViewMember(self::LEADER_ID, self::MEMBER_ID));
	}

	public function testTeamMemberCannotViewViaLeaderRelationship(): void
	{
		$this->seedTeam();
		$this->assertFalse(Teams::canViewMember(self::MEMBER_ID, self::LEADER_ID));
	}

	public function testOutsiderCannotViewTeamMember(): void
	{
		$this->seedTeam();
		$this->assertFalse(Teams::canViewMember(self::OUTSIDER_ID, self::MEMBER_ID));
	}

	public function testSurveyManagerCanViewSurveyMember(): void
	{
		$this->seedSurvey();
		$this->assertTrue(Surveys::canViewMember(self::MANAGER_ID, self::SMEMBER_ID));
	}

	public function testSurveyMemberCannotViewManager(): void
	{
		$this->seedSurvey();
		$this->assertFalse(Surveys::canViewMember(self::SMEMBER_ID, self::MANAGER_ID));
	}

	public function testSurveyMemberMayReadTheirSurvey(): void
	{
		$this->seedSurvey();
		$this->assertTrue(Surveys::isAllowed(self::SMEMBER_ID, self::SURVEY_ID, 'read'));
	}

	public function testNonMemberMayNotReadSurvey(): void
	{
		$this->seedSurvey();
		$this->assertFalse(Surveys::isAllowed(self::OUTSIDER_ID, self::SURVEY_ID, 'read'));
	}
}
