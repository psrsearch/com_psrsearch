<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Database;
use Components\Psrsearch\Models\DataTable;
use Components\Psrsearch\Models\Members;
use Components\Psrsearch\Models\Surveys;

/**
 * Tests for the DataTable-style ORDER BY builders:
 *
 *   DataTable::order()
 *   Members::order()
 *   Surveys::order()
 *
 * The DataTables client sends the column name via $columns[i][data] and the
 * direction via $order[i][dir], both attacker-controlled. Historically both
 * flowed straight into an ORDER BY clause; the direction in particular was a
 * plain string concatenation, so
 *
 *     order[0][dir] = "ASC, (SELECT SLEEP(5))"
 *
 * yielded time-based blind SQLi. The fix is:
 *
 *   1. Direction: strict whitelist to ASC/DESC (case-insensitive).
 *      Anything else defaults to ASC.
 *   2. Column: must match a safe identifier pattern (letters, digits, _,
 *      optional dotted table qualifier). Anything else is silently dropped
 *      from the ordering.
 */
class DataTableOrderTest extends DatabaseTestCase
{
	private function dbo()
	{
		return Database::getPsrsearchDBO();
	}

	private function assertSqlIs(string $expected, string $actual): void
	{
		// Normalise whitespace so backtick-vs-quote and spacing don't matter.
		$normalise = fn(string $s) => trim(preg_replace('/\s+/', ' ', $s));
		$this->assertSame($normalise($expected), $normalise($actual));
	}

	// --- direction normalisation -------------------------------------------

	public function testDirectionAscendingIsAcceptedInAllCasings(): void
	{
		foreach (['asc', 'ASC', 'Asc', ' asc '] as $dir) {
			$this->assertSame('ASC', DataTable::normalize_dir($dir), var_export($dir, true));
		}
	}

	public function testDirectionDescendingIsAcceptedInAllCasings(): void
	{
		foreach (['desc', 'DESC', 'Desc', ' desc '] as $dir) {
			$this->assertSame('DESC', DataTable::normalize_dir($dir), var_export($dir, true));
		}
	}

	public function testDirectionInjectionPayloadFallsBackToAsc(): void
	{
		// The critical case. If not whitelisted, this returns
		// "ASC, (SELECT SLEEP(5))" which is a time-based blind SQLi.
		$this->assertSame('ASC', DataTable::normalize_dir('ASC, (SELECT SLEEP(5))'));
		$this->assertSame('ASC', DataTable::normalize_dir('; DROP TABLE psrsearch_plots; --'));
		$this->assertSame('ASC', DataTable::normalize_dir(''));
		$this->assertSame('ASC', DataTable::normalize_dir(null));
		$this->assertSame('ASC', DataTable::normalize_dir(42));
		$this->assertSame('ASC', DataTable::normalize_dir(['nested' => 'bad']));
	}

	// --- safe-identifier check ---------------------------------------------

	public function testSafeIdentifiersAccepted(): void
	{
		foreach (['col', 'my_col', 'col1', 'a.b', 't.col_1', '_x'] as $name) {
			$this->assertTrue(DataTable::is_safe_identifier($name), $name);
		}
	}

	public function testUnsafeIdentifiersRejected(): void
	{
		foreach (['', ' col', 'col ', '1col', 'col;', 'col)--', 'col`bad',
		          'col name', '(SELECT 1)', null, 42, ['x']] as $name)
		{
			$this->assertFalse(DataTable::is_safe_identifier($name), var_export($name, true));
		}
	}

	// --- DataTable::order() (the shared helper) ----------------------------

	public function testDataTableOrder_HappyPath(): void
	{
		$order   = [['column' => 0, 'dir' => 'asc']];
		$columns = [['data' => 'lastname']];
		$this->assertSqlIs('`lastname` ASC', DataTable::order($this->dbo(), $order, $columns));
	}

	public function testDataTableOrder_MultipleColumns(): void
	{
		$order   = [
			['column' => 0, 'dir' => 'ASC'],
			['column' => 1, 'dir' => 'desc'],
		];
		$columns = [['data' => 'lastname'], ['data' => 'firstname']];
		$this->assertSqlIs('`lastname` ASC,`firstname` DESC',
			DataTable::order($this->dbo(), $order, $columns));
	}

	public function testDataTableOrder_DirectionInjectionDefeated(): void
	{
		$order   = [['column' => 0, 'dir' => 'ASC, (SELECT SLEEP(5))']];
		$columns = [['data' => 'lastname']];
		$sql = DataTable::order($this->dbo(), $order, $columns);
		$this->assertStringNotContainsString('SLEEP', $sql, 'must not carry through SLEEP');
		$this->assertStringNotContainsString('SELECT', $sql, 'must not carry through SELECT');
		$this->assertSqlIs('`lastname` ASC', $sql);
	}

	public function testDataTableOrder_UnsafeColumnNameDropped(): void
	{
		$order   = [['column' => 0, 'dir' => 'ASC']];
		$columns = [['data' => '1); DROP TABLE psrsearch_plots; --']];
		$this->assertSqlIs('', DataTable::order($this->dbo(), $order, $columns));
	}

	public function testDataTableOrder_EmptyColumnDataDropped(): void
	{
		$order   = [['column' => 0, 'dir' => 'ASC']];
		$columns = [['data' => '']];
		$this->assertSqlIs('', DataTable::order($this->dbo(), $order, $columns));
	}

	public function testDataTableOrder_MixOfSafeAndUnsafeKeepsSafeOnes(): void
	{
		$order = [
			['column' => 0, 'dir' => 'ASC'],
			['column' => 1, 'dir' => 'DESC, (SELECT SLEEP(5))'],
			['column' => 2, 'dir' => 'DESC'],
		];
		$columns = [
			['data' => 'lastname'],
			['data' => 'firstname'],                    // safe, but bad dir → normalised
			['data' => '(SELECT password FROM users)'], // unsafe column → dropped
		];
		$this->assertSqlIs('`lastname` ASC,`firstname` ASC',
			DataTable::order($this->dbo(), $order, $columns));
	}

	// --- Members::order and Surveys::order behave identically --------------

	public function testMembersOrderMirrorsDataTableOrder(): void
	{
		$order   = [['column' => 0, 'dir' => 'DESC']];
		$columns = [['data' => 'lastname']];
		$this->assertSqlIs('`lastname` DESC', Members::order($this->dbo(), $order, $columns));
	}

	public function testSurveysOrderMirrorsDataTableOrder(): void
	{
		$order   = [['column' => 0, 'dir' => 'DESC']];
		$columns = [['data' => 'lastname']];
		$this->assertSqlIs('`lastname` DESC', Surveys::order($this->dbo(), $order, $columns));
	}

	public function testMembersOrder_DirectionInjectionDefeated(): void
	{
		$order   = [['column' => 0, 'dir' => 'ASC, (SELECT SLEEP(5))']];
		$columns = [['data' => 'lastname']];
		$sql = Members::order($this->dbo(), $order, $columns);
		$this->assertStringNotContainsString('SLEEP', $sql);
		$this->assertSqlIs('`lastname` ASC', $sql);
	}

	public function testSurveysOrder_DirectionInjectionDefeated(): void
	{
		$order   = [['column' => 0, 'dir' => 'ASC, (SELECT SLEEP(5))']];
		$columns = [['data' => 'lastname']];
		$sql = Surveys::order($this->dbo(), $order, $columns);
		$this->assertStringNotContainsString('SLEEP', $sql);
		$this->assertSqlIs('`lastname` ASC', $sql);
	}
}
