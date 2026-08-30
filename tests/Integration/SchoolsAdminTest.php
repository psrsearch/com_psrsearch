<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Schools;

/**
 * Integration tests for the schools admin model (models/Schools.php): the list
 * with counts + filter, CRUD (with the delete guard), and school membership
 * (members via members.school_id, teams via teams.school_id).
 */
class SchoolsAdminTest extends DatabaseTestCase
{
	private function school(string $name, string $addr = ''): int
	{
		return $this->insertRow('schools', ['schoolname' => $name, 'address' => $addr]);
	}

	private function member(int $id, string $first, string $last, int $type = 3, $school = null): void
	{
		$this->insertRow('members', [
			'member_id' => $id, 'user_name' => "u$id", 'email' => "$id@x.org",
			'member_type' => $type, 'firstname' => $first, 'lastname' => $last,
			'school_id' => $school, 'activated' => 1,
		]);
	}

	private function team(int $id, int $school, string $name): void
	{
		$this->insertRow('teams', [
			'team_id' => $id, 'school_id' => $school, 'team_name' => $name,
			'join_policy' => 0, 'discoverability' => 0,
		]);
	}

	// ---- list + counts + filter -----------------------------------------

	public function testListWithMemberAndTeamCounts(): void
	{
		$a = $this->school('Alpha High');
		$b = $this->school('Beta High');
		$this->member(1, 'Ann', 'Lee', 3, $a);
		$this->member(2, 'Bo', 'Ng', 3, $a);
		$this->team(10, $a, 'Alpha Team');

		$rows = Schools::all();
		$this->assertSame(2, Schools::count_all());
		$byId = [];
		foreach ($rows as $r) { $byId[(int) $r['school_id']] = $r; }
		$this->assertSame(2, (int) $byId[$a]['member_count']);
		$this->assertSame(1, (int) $byId[$a]['team_count']);
		$this->assertSame(0, (int) $byId[$b]['member_count']);
	}

	public function testListSorting(): void
	{
		$a = $this->school('Alpha');   // 1 member, 0 teams
		$b = $this->school('Bravo');   // 3 members, 2 teams
		$c = $this->school('Charlie'); // 0 members, 1 team
		$this->member(1, 'A', 'A', 3, $a);
		$this->member(2, 'B', 'B', 3, $b); $this->member(3, 'C', 'C', 3, $b); $this->member(4, 'D', 'D', 3, $b);
		$this->team(10, $b, 'T1'); $this->team(11, $b, 'T2'); $this->team(12, $c, 'T3');

		$names = fn($sort, $dir) => array_map(fn($r) => $r['schoolname'], Schools::all(null, 0, '', $sort, $dir));

		$this->assertSame(['Alpha', 'Bravo', 'Charlie'], $names('name', 'asc'));
		$this->assertSame(['Charlie', 'Bravo', 'Alpha'], $names('name', 'desc'));
		$this->assertSame(['Bravo', 'Alpha', 'Charlie'], $names('members', 'desc'));
		$this->assertSame(['Bravo', 'Charlie', 'Alpha'], $names('teams', 'desc'));
		// id asc == creation order
		$this->assertSame(['Alpha', 'Bravo', 'Charlie'], $names('id', 'asc'));
	}

	public function testListNameFilter(): void
	{
		$this->school('Riverside High');
		$this->school('Mountain View');
		$this->assertSame(1, Schools::count_all('river'));
		$rows = Schools::all(null, 0, 'river');
		$this->assertCount(1, $rows);
		$this->assertSame('Riverside High', $rows[0]['schoolname']);
	}

	// ---- CRUD + delete guard --------------------------------------------

	public function testCreateRequiresNameAddressOptional(): void
	{
		$this->assertFalse(Schools::create(''));
		$id = Schools::create('Solo School');
		$this->assertGreaterThan(0, $id);
		$this->assertSame('Solo School', Schools::school($id)['schoolname']);
		$this->assertSame('', (string) Schools::school($id)['address']);
	}

	public function testUpdate(): void
	{
		$id = $this->school('Old Name', 'Old Addr');
		Schools::update($id, 'New Name', 'New Addr');
		$row = Schools::school($id);
		$this->assertSame('New Name', $row['schoolname']);
		$this->assertSame('New Addr', $row['address']);
	}

	public function testAuditFieldsRecordedAndResolved(): void
	{
		$this->insertRow('members', ['member_id' => 77, 'user_name' => 'admin77', 'member_type' => 5, 'firstname' => 'Ada', 'lastname' => 'Min']);

		$id = Schools::create('Audited', '', 77);
		$row = Schools::school($id);
		$this->assertNotEmpty($row['created']);
		$this->assertSame(77, (int) $row['created_by']);
		$this->assertSame('Ada Min', $row['created_by_name']);
		$this->assertNull($row['modified']); // not modified yet

		Schools::update($id, 'Audited', 'addr', 77);
		$row = Schools::school($id);
		$this->assertNotEmpty($row['modified']);
		$this->assertSame(77, (int) $row['modified_by']);
		$this->assertSame('Ada Min', $row['modified_by_name']);
	}

	public function testDeleteRefusesWhenNonEmptyAllowsWhenEmpty(): void
	{
		$s = $this->school('Doomed');
		$this->member(1, 'A', 'B', 3, $s);
		$this->assertFalse(Schools::delete($s), 'must refuse while it has a member');

		Schools::remove_member($s, 1);
		$this->team(10, $s, 'T');
		$this->assertFalse(Schools::delete($s), 'must refuse while it has a team');

		// move the team away, then it can be deleted
		$other = $this->school('Other');
		Schools::move_team(10, $other);
		$row = Schools::delete($s);
		$this->assertIsArray($row);
		$this->assertNull(Schools::school($s));
	}

	// ---- membership ------------------------------------------------------

	public function testMembersPagingFilterAndAddRemove(): void
	{
		$s = $this->school('Enrol High');
		$this->member(1, 'Aaron', 'Smith', 3, $s);
		$this->member(2, 'Bella', 'Jones', 4, $s);
		$this->member(3, 'Cara', 'Smithers', 3, null); // not in school yet

		$this->assertSame(2, Schools::count_members($s));
		$this->assertCount(1, Schools::members($s, 1, 0));           // paging
		$this->assertSame(1, Schools::count_members($s, 'smith'));   // Aaron Smith (Smithers isn't in this school)
		$this->assertSame(1, Schools::count_members($s, 'jones'));

		// add member 3, then it appears; remove it, then it's gone
		Schools::add_member($s, 3);
		$this->assertSame(3, Schools::count_members($s));
		Schools::remove_member($s, 3);
		$this->assertSame(2, Schools::count_members($s));
		$this->assertNull($this->scalar('SELECT school_id FROM psrsearch_members WHERE member_id=3'));
	}

	public function testSearchMembersToAddExcludesCurrentSchool(): void
	{
		$s = $this->school('Search High');
		$this->member(1, 'Zoe', 'Adams', 3, $s);     // already in school
		$this->member(2, 'Zed', 'Adams', 3, null);   // addable
		$hits = Schools::search_members_to_add($s, 'adams');
		$ids = array_map(fn($r) => (int) $r['member_id'], $hits);
		$this->assertContains(2, $ids);
		$this->assertNotContains(1, $ids);
	}

	// ---- teams -----------------------------------------------------------

	public function testTeamsWithMemberCountsAndAddMove(): void
	{
		$s = $this->school('Team High');
		$this->team(10, $s, 'T1');
		// two members belong to team 10 (via psrsearch_teams_members)
		$this->insertRow('teams_members', ['member_id' => 5, 'team_id' => 10]);
		$this->insertRow('teams_members', ['member_id' => 6, 'team_id' => 10]);

		$teams = Schools::teams($s);
		$this->assertCount(1, $teams);
		$this->assertSame(2, (int) $teams[0]['member_count']);

		// move a team in from elsewhere
		$other = $this->school('Elsewhere');
		$this->team(20, $other, 'T2');
		Schools::add_team($s, 20);
		$this->assertCount(2, Schools::teams($s));
	}
}
