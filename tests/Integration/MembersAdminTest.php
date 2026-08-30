<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Members;

/**
 * Integration tests for the admin members list model methods (admin_list,
 * admin_count, admin_member): role-less members must appear (LEFT JOIN, unlike
 * all()), the school name and roles resolve, and filter/sort work.
 */
class MembersAdminTest extends DatabaseTestCase
{
	private function member(int $id, string $first, string $last, int $type = 3, $school = null): void
	{
		$this->insertRow('members', ['member_id' => $id, 'user_name' => "u$id", 'email' => "$id@x.org", 'member_type' => $type, 'firstname' => $first, 'lastname' => $last, 'school_id' => $school]);
	}
	private function role(int $id, string $role): void
	{
		$this->insertRow('members_roles', ['member_id' => $id, 'role' => $role]);
	}

	public function testAdminListIncludesRolelessMembersWithSchoolAndRoles(): void
	{
		$this->insertRow('schools', ['school_id' => 1, 'schoolname' => 'Alpha High']);
		$this->member(10, 'Ann', 'Bee', 3, 1);
		$this->member(11, 'Bob', 'Cee', 4);          // no roles, no school
		$this->role(10, 'admin');
		$this->role(10, 'psc-certified');

		$this->assertSame(2, Members::admin_count(), 'role-less members must be counted');
		$rows = [];
		foreach (Members::admin_list() as $r) { $rows[(int) $r['member_id']] = $r; }
		$this->assertArrayHasKey(11, $rows, 'role-less member must appear');
		$this->assertSame('Alpha High', $rows[10]['school_name']);
		$this->assertStringContainsString('admin', (string) $rows[10]['roles']);
		$this->assertStringContainsString('psc-certified', (string) $rows[10]['roles']);
		$this->assertNull($rows[11]['roles']);
	}

	public function testFilterAndSort(): void
	{
		$this->member(1, 'Zoe', 'Adams');
		$this->member(2, 'Amy', 'Zephyr');
		$this->assertSame(1, Members::admin_count('zephyr'));       // last name
		$this->assertSame(1, Members::admin_count('u1'));            // username
		$names = fn($d) => array_map(fn($r) => $r['firstname'], Members::admin_list(null, 0, '', 'name', $d));
		$this->assertSame(['Amy', 'Zoe'], $names('asc'));
		$this->assertSame(['Zoe', 'Amy'], $names('desc'));
	}

	public function testAdminMemberHasSchoolAndTypeLabel(): void
	{
		$this->insertRow('schools', ['school_id' => 2, 'schoolname' => 'Beta']);
		$this->member(7, 'Cy', 'Dee', 4, 2);
		$m = Members::admin_member(7);
		$this->assertSame('Beta', $m['school_name']);
		$this->assertSame('teacher', $m['member_type']);   // label
		$this->assertSame(4, (int) $m['member_type_id']);  // raw id preserved
		$this->assertFalse(Members::admin_member(0));
	}
}
