<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Members;

/**
 * Tests for Members::all()'s optional name search (F29).
 *
 * The search branch appended "WHERE CONCAT_WS(...) LIKE '%...%'" AFTER the
 * base query's "GROUP BY mr.member_id" (with no leading space), producing
 * "...GROUP BY mr.member_idWHERE ..." — a SQL syntax error. It also used
 * $db->escape(), which leaves % and _ as live LIKE wildcards. The fix folds
 * the search into the base WHERE as a bound, wildcard-escaped LIKE.
 */
class MembersAllSearchTest extends DatabaseTestCase
{
	protected function setUp(): void
	{
		parent::setUp();
		$this->seedMember(100, 'Alice', 'Anderson');
		$this->seedMember(101, 'Bob', 'Baker');
	}

	private function seedMember(int $id, string $first, string $last): void
	{
		$this->insertRow('members', [
			'member_id'   => $id,
			'user_name'   => 'u' . $id,
			'member_type' => 3,
			'firstname'   => $first,
			'lastname'    => $last,
			'activated'   => 1,
			'email'       => strtolower($first) . '@example.org',
		]);
		$this->insertRow('members_roles', ['member_id' => $id, 'role' => 'student']);
		$this->insertRow('usermap', ['user_id' => 1000 + $id, 'member_id' => $id]);
	}

	private function lastnames(array $rows): array
	{
		return array_map(fn($r) => $r['lastname'], $rows);
	}

	public function testNoSearchReturnsAll(): void
	{
		$rows = Members::all([]);
		$this->assertCount(2, $rows);
	}

	public function testSearchFiltersByName(): void
	{
		$rows = Members::all(['search' => 'Anderson']);
		$this->assertSame(['Anderson'], $this->lastnames($rows));
	}

	public function testSearchMatchesAcrossFirstAndLast(): void
	{
		$rows = Members::all(['search' => 'Bob Baker']);
		$this->assertSame(['Baker'], $this->lastnames($rows));
	}

	public function testWildcardCharIsTreatedLiterally(): void
	{
		// '%' must match a literal percent sign, not "everything".
		$rows = Members::all(['search' => '%']);
		$this->assertCount(0, $rows);
	}
}
