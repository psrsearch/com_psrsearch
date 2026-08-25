<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Roles;

/**
 * Tests for Roles::in_role($member_id, $role).
 *
 * This is the underlying auth predicate for the "does this user hold role X?"
 * checks in the requests controller. F6 (Requests::displayTask POST branch
 * approving role requests) depends on the ['admin'] check returning truthy
 * for admins and falsy for everyone else — including team-creators and
 * survey-creators, which the buggy POST branch previously treated as
 * approvers.
 */
class RolesInRoleTest extends DatabaseTestCase
{
	private const ADMIN        = 1;
	private const TEAM_CREATOR = 2;
	private const SURV_CREATOR = 3;
	private const NOBODY       = 4;

	protected function setUp(): void
	{
		parent::setUp();
		$this->insertRow('members_roles', ['member_id' => self::ADMIN,        'role' => 'admin']);
		$this->insertRow('members_roles', ['member_id' => self::TEAM_CREATOR, 'role' => 'team-creator']);
		$this->insertRow('members_roles', ['member_id' => self::SURV_CREATOR, 'role' => 'survey-creator']);
	}

	public function testEmptyRoleReturnsEmpty(): void
	{
		$this->assertSame([], Roles::in_role(self::ADMIN, []));
		$this->assertSame([], Roles::in_role(self::ADMIN, null));
	}

	public function testAdminMatchesAdmin(): void
	{
		$this->assertTrue((bool) Roles::in_role(self::ADMIN, ['admin']));
	}

	public function testTeamCreatorDoesNotMatchAdmin(): void
	{
		$this->assertFalse(
			(bool) Roles::in_role(self::TEAM_CREATOR, ['admin']),
			'team-creator must NOT satisfy an admin check (F6 invariant)'
		);
	}

	public function testSurveyCreatorDoesNotMatchAdmin(): void
	{
		$this->assertFalse(
			(bool) Roles::in_role(self::SURV_CREATOR, ['admin']),
			'survey-creator must NOT satisfy an admin check (F6 invariant)'
		);
	}

	public function testNobodyMatchesNothing(): void
	{
		$this->assertFalse((bool) Roles::in_role(self::NOBODY, ['admin']));
		$this->assertFalse((bool) Roles::in_role(self::NOBODY, ['team-creator']));
	}

	public function testTeamCreatorMatchesItsOwnRole(): void
	{
		$this->assertTrue((bool) Roles::in_role(self::TEAM_CREATOR, ['team-creator']));
	}

	public function testRoleListIsOr(): void
	{
		$this->assertTrue(
			(bool) Roles::in_role(self::TEAM_CREATOR, ['admin', 'team-creator']),
			"role list is OR-composed: matching either name is enough"
		);
		$this->assertTrue(
			(bool) Roles::in_role(self::ADMIN, ['admin', 'team-creator']),
			"admin also matches ['admin','team-creator']"
		);
	}
}
