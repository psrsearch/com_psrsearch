<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Teams;

/**
 * Integration tests for the teams admin model methods (models/Teams.php admin_*
 * + create/update audit): the list with counts/school/owner + filter + sort,
 * per-team detail, membership (via psrsearch_teams_members), and the audit
 * fields recorded on create/update.
 */
class TeamsAdminTest extends DatabaseTestCase
{
	private function school(int $id, string $name): void
	{
		$this->insertRow('schools', ['school_id' => $id, 'schoolname' => $name]);
	}

	private function member(int $id, string $first, string $last, int $type = 3): void
	{
		$this->insertRow('members', ['member_id' => $id, 'user_name' => "u$id", 'email' => "$id@x.org", 'member_type' => $type, 'firstname' => $first, 'lastname' => $last]);
	}

	private function team(int $id, int $school, int $owner, string $name, string $alias): void
	{
		$this->insertRow('teams', [
			'team_id' => $id, 'school_id' => $school, 'owner' => $owner,
			'alias' => $alias, 'team_name' => $name, 'description' => '',
			'join_policy' => 0, 'discoverability' => 0,
		]);
	}

	private function join(int $team, int $member, int $leader = 0): void
	{
		$this->insertRow('teams_members', ['team_id' => $team, 'member_id' => $member, 'member' => 1, 'leader' => $leader, 'mentor' => 0]);
	}

	// ---- list ------------------------------------------------------------

	public function testAdminListCountsSchoolAndOwner(): void
	{
		$this->school(1, 'Alpha High');
		$this->member(9, 'Owner', 'One', 4);
		$this->member(10, 'A', 'B'); $this->member(11, 'C', 'D');
		$this->team(100, 1, 9, 'Team A', 'team-a');
		$this->join(100, 10); $this->join(100, 11);

		$this->assertSame(1, Teams::admin_count());
		$rows = Teams::admin_list();
		$this->assertSame(2, (int) $rows[0]['member_count']);
		$this->assertSame('Alpha High', $rows[0]['school_name']);
		$this->assertSame('Owner One', $rows[0]['owner_name']);
	}

	public function testAdminListFilterAndSort(): void
	{
		$this->school(1, 'S');
		$this->team(1, 1, 0, 'Bravo', 'bravo');
		$this->team(2, 1, 0, 'Alpha', 'alpha-x');
		$this->join(1, 5); // Bravo has 1 member; insert a member row first
		$this->member(5, 'M', 'N');

		$this->assertSame(1, Teams::admin_count('bravo')); // matches alias/name
		$names = fn($s, $d) => array_map(fn($r) => $r['team_name'], Teams::admin_list(null, 0, '', $s, $d));
		$this->assertSame(['Alpha', 'Bravo'], $names('name', 'asc'));
		$this->assertSame(['Bravo', 'Alpha'], $names('members', 'desc')); // Bravo(1) > Alpha(0)
	}

	// ---- detail + membership --------------------------------------------

	public function testAdminMembersPagingFilterAddRemove(): void
	{
		$this->school(1, 'S');
		$this->team(1, 1, 0, 'T', 't');
		$this->member(10, 'Aaron', 'Smith'); $this->member(11, 'Bella', 'Jones'); $this->member(12, 'Cara', 'Adams');
		$this->join(1, 10); $this->join(1, 11);

		$this->assertSame(2, Teams::admin_count_members(1));
		$this->assertCount(1, Teams::admin_members(1, 1, 0));       // paging
		$this->assertSame(1, Teams::admin_count_members(1, 'smith'));

		// add member 12, then remove it
		Teams::admin_add_member(1, 12);
		$this->assertSame(3, Teams::admin_count_members(1));
		Teams::admin_add_member(1, 12); // idempotent
		$this->assertSame(3, Teams::admin_count_members(1));
		Teams::admin_remove_member(1, 12);
		$this->assertSame(2, Teams::admin_count_members(1));
	}

	public function testSearchMembersExcludesExisting(): void
	{
		$this->school(1, 'S');
		$this->team(1, 1, 0, 'T', 't');
		$this->member(10, 'Zoe', 'Ray'); $this->member(11, 'Zed', 'Ray');
		$this->join(1, 10);

		$ids = array_map(fn($r) => (int) $r['member_id'], Teams::admin_search_members_to_add(1, 'ray'));
		$this->assertContains(11, $ids);
		$this->assertNotContains(10, $ids);
	}

	// ---- audit -----------------------------------------------------------

	public function testCreateAndUpdateRecordAudit(): void
	{
		$this->school(1, 'S');
		$this->member(9, 'Ada', 'Min', 4);

		$id = Teams::create(['team_name' => 'New', 'alias' => 'new-team', 'school_id' => 1, 'owner' => 9]);
		$this->assertGreaterThan(0, $id);
		$row = Teams::admin_team($id);
		$this->assertNotEmpty($row['created']);
		$this->assertSame(9, (int) $row['created_by']);      // created_by = owner
		$this->assertSame('Ada Min', $row['owner_name']);

		Teams::update(['team_id' => $id, 'team_name' => 'Renamed', 'alias' => 'new-team', 'description' => 'd', 'school_id' => 1, 'owner' => 9, 'join_policy' => 0, 'discoverability' => 0], 42);
		$row = Teams::admin_team($id);
		$this->assertSame('Renamed', $row['team_name']);
		$this->assertNotEmpty($row['modified']);
		$this->assertSame(42, (int) $row['modified_by']);
	}
}
