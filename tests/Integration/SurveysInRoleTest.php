<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Surveys;

/**
 * Tests for Surveys::in_role($survey_id, $member_id, $role).
 *
 * Contract:
 *   - Returns a truthy value (the survey_id) when the member has any of the
 *     requested roles on the survey.
 *   - Returns empty (falsy) when the member has none of them.
 *   - Guards: empty $role → array(); empty $survey_id → array().
 *   - Role list is composed with OR: passing ['owner','manager'] must match a
 *     row that is owner OR manager (not both).
 *   - Role 'member' matches when either the `member` or `team_member` column
 *     of psrsearch_surveys_members is 1 (schema-level OR).
 *
 * This function is the delegated-admin auth gate on the survey-request
 * approval paths in requests.php (both the GET and POST branches). Callers
 * currently rely on it always returning empty because of two long-standing
 * bugs; once both are fixed, survey owners/managers can approve their own
 * survey's membership requests (previously admin-only).
 */
class SurveysInRoleTest extends DatabaseTestCase
{
	private const SURVEY_ID  = 4;
	private const OWNER_ID   = 100;
	private const MANAGER_ID = 200;
	private const MEMBER_ID  = 300;
	private const TEAM_MEMBER_ID = 400;
	private const NONMEMBER_ID   = 999;

	protected function setUp(): void
	{
		parent::setUp();
		$this->insertRow('surveys', [
			'survey_id'             => self::SURVEY_ID,
			'alias'                 => 'inrole-test',
			'title'                 => 'in_role Test Survey',
			'cert_required'         => 0,
			'exp_default'           => 0,
			'exp_numplots'          => 0,
			'exp_numplots_grants'   => 0,
			'exp_cert_grants'       => 0,
			'exp_teamleader_grants' => 0,
			'exp_periodicity'       => 0,
			'exp_singlepulse'       => 0,
		]);
		// One row per relationship — mirrors production layout where the flag
		// columns on psrsearch_surveys_members carry the role assignment.
		$this->insertRow('surveys_members', [
			'survey_id' => self::SURVEY_ID,
			'member_id' => self::OWNER_ID,
			'owner'     => 1,
		]);
		$this->insertRow('surveys_members', [
			'survey_id' => self::SURVEY_ID,
			'member_id' => self::MANAGER_ID,
			'manager'   => 1,
		]);
		$this->insertRow('surveys_members', [
			'survey_id' => self::SURVEY_ID,
			'member_id' => self::MEMBER_ID,
			'member'    => 1,
		]);
		$this->insertRow('surveys_members', [
			'survey_id'   => self::SURVEY_ID,
			'member_id'   => self::TEAM_MEMBER_ID,
			'team_member' => 1,
		]);
	}

	public function testEmptyRoleReturnsEmpty(): void
	{
		$this->assertSame([], Surveys::in_role(self::SURVEY_ID, self::OWNER_ID, []));
		$this->assertSame([], Surveys::in_role(self::SURVEY_ID, self::OWNER_ID, null));
	}

	public function testEmptySurveyIdReturnsEmpty(): void
	{
		$this->assertSame([], Surveys::in_role(0, self::OWNER_ID, ['owner']));
		$this->assertSame([], Surveys::in_role(null, self::OWNER_ID, ['owner']));
	}

	public function testOwnerRoleMatchesOwner(): void
	{
		$this->assertTruthy(Surveys::in_role(self::SURVEY_ID, self::OWNER_ID, ['owner']));
	}

	public function testOwnerRoleDoesNotMatchManager(): void
	{
		$this->assertFalsy(Surveys::in_role(self::SURVEY_ID, self::MANAGER_ID, ['owner']));
	}

	public function testManagerRoleMatchesManager(): void
	{
		$this->assertTruthy(Surveys::in_role(self::SURVEY_ID, self::MANAGER_ID, ['manager']));
	}

	public function testManagerRoleDoesNotMatchOwner(): void
	{
		$this->assertFalsy(Surveys::in_role(self::SURVEY_ID, self::OWNER_ID, ['manager']));
	}

	public function testRoleListIsComposedWithOr_OwnerMatchesOwnerOrManager(): void
	{
		$this->assertTruthy(
			Surveys::in_role(self::SURVEY_ID, self::OWNER_ID, ['owner', 'manager']),
			"['owner','manager'] must match an owner (OR semantic)"
		);
	}

	public function testRoleListIsComposedWithOr_ManagerMatchesOwnerOrManager(): void
	{
		$this->assertTruthy(
			Surveys::in_role(self::SURVEY_ID, self::MANAGER_ID, ['owner', 'manager']),
			"['owner','manager'] must match a manager (OR semantic)"
		);
	}

	public function testRoleListIsComposedWithOr_RegularMemberDoesNotMatchOwnerOrManager(): void
	{
		$this->assertFalsy(
			Surveys::in_role(self::SURVEY_ID, self::MEMBER_ID, ['owner', 'manager']),
			"a plain member must not match ['owner','manager']"
		);
	}

	public function testMemberRoleMatchesDirectMember(): void
	{
		$this->assertTruthy(Surveys::in_role(self::SURVEY_ID, self::MEMBER_ID, ['member']));
	}

	public function testMemberRoleMatchesTeamMember(): void
	{
		$this->assertTruthy(
			Surveys::in_role(self::SURVEY_ID, self::TEAM_MEMBER_ID, ['member']),
			"the 'member' check matches direct membership OR team-based membership"
		);
	}

	public function testNonMemberOfSurveyMatchesNothing(): void
	{
		$this->assertFalsy(Surveys::in_role(self::SURVEY_ID, self::NONMEMBER_ID, ['owner']));
		$this->assertFalsy(Surveys::in_role(self::SURVEY_ID, self::NONMEMBER_ID, ['manager']));
		$this->assertFalsy(Surveys::in_role(self::SURVEY_ID, self::NONMEMBER_ID, ['member']));
		$this->assertFalsy(Surveys::in_role(self::SURVEY_ID, self::NONMEMBER_ID, ['owner','manager','member']));
	}

	public function testWrongSurveyIdDoesNotLeak(): void
	{
		// Owner of survey 4, queried on survey 999 — no match.
		$this->assertFalsy(Surveys::in_role(999, self::OWNER_ID, ['owner']));
	}

	// --- helpers ----------------------------------------------------------

	private function assertTruthy($v, string $msg = ''): void
	{
		$this->assertTrue((bool) $v, $msg ?: 'expected truthy, got: ' . var_export($v, true));
	}

	private function assertFalsy($v, string $msg = ''): void
	{
		$this->assertFalse((bool) $v, $msg ?: 'expected falsy, got: ' . var_export($v, true));
	}
}
