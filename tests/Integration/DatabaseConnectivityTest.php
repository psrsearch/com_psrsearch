<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Database;

/**
 * Smoke tests for the DatabaseTestCase base + DB access.
 */
class DatabaseConnectivityTest extends DatabaseTestCase
{
	public function testPdoIsConnectedToTestDb(): void
	{
		$db = $this->scalar('SELECT DATABASE()');
		$this->assertSame('psrsearch_test', $db);
	}

	public function testTestUserCannotReachProductionSchema(): void
	{
		$this->expectException(\PDOException::class);
		// If this succeeds we have a grant leak and must fix immediately.
		$this->pdo->exec('SELECT 1 FROM psrsearch.psrsearch_plots LIMIT 1');
	}

	public function testProductionDBOReachesTheSameTestDb(): void
	{
		// Exercise the production code path: Models\Database::getPsrsearchDBO()
		// must return a driver connected to psrsearch_test, thanks to the
		// bootstrap override.
		$dbo = Database::getPsrsearchDBO();
		$dbo->setQuery('SELECT DATABASE()');
		$this->assertSame('psrsearch_test', $dbo->loadResult());
	}

	public function testFixtureInsertIsVisibleAndTruncatedNextTest(): void
	{
		// Insert a fake row — auto-committed (no wrapping transaction). The
		// next test's setUp() will DELETE it via truncateAll().
		$id = $this->insertRow('members', [
			'user_name' => 'phpunit_test',
			'firstname' => 'Test',
			'lastname'  => 'User',
			'email'     => 'phpunit@example.invalid',
		]);
		$this->assertGreaterThan(0, $id);
		$row = $this->row('SELECT user_name FROM psrsearch_members WHERE member_id = ?', [$id]);
		$this->assertSame('phpunit_test', $row['user_name']);
	}

	public function testTablesAreEmptyAtStartOfEachTest(): void
	{
		// After truncateAll() in setUp, every psrsearch_ table should be empty
		// even if the previous test wrote to it.
		$this->assertSame(0, $this->countRows('members'));
		$this->assertSame(0, $this->countRows('surveys'));
		$this->assertSame(0, $this->countRows('viewed_plots'));
		$this->assertSame(0, $this->countRows('surveys_total_rollup'));
	}
}
