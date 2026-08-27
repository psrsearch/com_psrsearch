<?php
namespace Components\Psrsearch\Tests;

use PHPUnit\Framework\TestCase;
use Components\Psrsearch\Models\Database;

/**
 * Base class for tests that need the psrsearch_test database.
 *
 * Provides:
 *  - $this->pdo         : a raw PDO handle for fixture INSERTs and assertion SELECTs
 *  - production code that calls Models\Database::getPsrsearchDBO() gets a Hubzero
 *    driver connected to the same test DB (see bootstrap.php)
 *
 * Isolation strategy:
 *  Production code (via Hubzero\Database\Driver) opens a SEPARATE MySQL connection
 *  from our PDO. Because MySQL's default REPEATABLE READ hides uncommitted rows
 *  across connections, we cannot use transactional rollback — fixtures would be
 *  invisible to the code we're testing. Instead, setUp() DELETEs every row from
 *  every psrsearch_* table so each test starts from an empty schema. Tests then
 *  INSERT tiny fixtures via $this->pdo (auto-committed, visible to production
 *  code) and prod code writes persist until the next test's setUp() wipes them.
 *
 *  This is slower than transactional rollback but is the only correct pattern
 *  when two connections are in play.
 *
 * Safety guards:
 *  - bootstrap.php refuses to load if psrsearch_db doesn't contain "test"
 *  - setUp() re-asserts the same before any DB write
 *  - the test MariaDB user has NO grants on the production psrsearch DB
 */
abstract class DatabaseTestCase extends TestCase
{
	protected \PDO $pdo;

	protected function setUp(): void
	{
		parent::setUp();

		$c = $GLOBALS['PSRSEARCH_TEST_CONFIG']
			?? throw new \RuntimeException('bootstrap did not populate PSRSEARCH_TEST_CONFIG');

		// Belt and suspenders: never allow a test to run against a DB whose
		// name doesn't look like a test DB.
		if (stripos($c['psrsearch_db'], 'test') === false) {
			throw new \RuntimeException(
				"Refusing to run: psrsearch_db='{$c['psrsearch_db']}' — DB name must contain 'test'"
			);
		}

		$this->pdo = new \PDO(
			"mysql:host={$c['psrsearch_dbhost']};dbname={$c['psrsearch_db']};charset=utf8mb4",
			$c['psrsearch_dbuser'],
			$c['psrsearch_dbpassword'],
			[
				\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
				\PDO::ATTR_EMULATE_PREPARES => false,
			]
		);

		// Reset the cached production DBO so its next getPsrsearchDBO() call
		// picks up our override in a clean state — no leftover handle from
		// the previous test.
		Database::reset();
		Database::setTestOverride([
			'driver'   => $c['psrsearch_dbtype'],
			'host'     => $c['psrsearch_dbhost'],
			'user'     => $c['psrsearch_dbuser'],
			'password' => $c['psrsearch_dbpassword'],
			'database' => $c['psrsearch_db'],
			'prefix'   => $c['psrsearch_dbprefix'],
		]);

		$this->truncateAll();
	}

	protected function tearDown(): void
	{
		// Drop the cached connection, but re-assert the bootstrap's test
		// override afterward. A bare reset() clears the override too, which
		// would let a later plain-TestCase test fall through to the
		// production App::get() config path (fatal in the CLI test context).
		Database::reset();

		if (isset($GLOBALS['PSRSEARCH_TEST_CONFIG'])) {
			$c = $GLOBALS['PSRSEARCH_TEST_CONFIG'];
			Database::setTestOverride([
				'driver'   => $c['psrsearch_dbtype'],
				'host'     => $c['psrsearch_dbhost'],
				'user'     => $c['psrsearch_dbuser'],
				'password' => $c['psrsearch_dbpassword'],
				'database' => $c['psrsearch_db'],
				'prefix'   => $c['psrsearch_dbprefix'],
			]);
		}

		parent::tearDown();
	}

	/**
	 * DELETE every row from every psrsearch_* table. Called from setUp().
	 *
	 * We use DELETE (not TRUNCATE) so that auto-increment counters continue to
	 * grow across tests — surfacing any bug that assumes a specific id — and
	 * so the operation can participate in a transaction if we ever want it to.
	 * FK checks are disabled for the loop only.
	 */
	protected function truncateAll(): void
	{
		$this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
		try {
			$rows = $this->pdo->query(
				"SELECT table_name FROM information_schema.tables
				 WHERE table_schema = DATABASE() AND table_name LIKE 'psrsearch\\_%'"
			)->fetchAll(\PDO::FETCH_COLUMN);
			foreach ($rows as $tbl) {
				$this->pdo->exec("DELETE FROM `{$tbl}`");
			}
		} finally {
			$this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
		}
	}

	/**
	 * INSERT helper. $shortName is the table name minus the psrsearch_ prefix.
	 *
	 * @return  int  lastInsertId (0 for tables without AUTO_INCREMENT)
	 */
	protected function insertRow(string $shortName, array $columns): int
	{
		$cols = array_keys($columns);
		$phs  = array_map(fn($c) => ":$c", $cols);
		$sql  = "INSERT INTO psrsearch_{$shortName} (`" . implode('`,`', $cols) . "`) "
		     . "VALUES (" . implode(',', $phs) . ")";
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute($columns);
		return (int) $this->pdo->lastInsertId();
	}

	protected function row(string $sql, array $params = []): ?array
	{
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute($params);
		$row = $stmt->fetch(\PDO::FETCH_ASSOC);
		return $row === false ? null : $row;
	}

	protected function scalar(string $sql, array $params = [])
	{
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute($params);
		return $stmt->fetchColumn();
	}

	/**
	 * Handy for tests: how many rows are in a psrsearch_* table right now?
	 *
	 * Named countRows() rather than count() because TestCase::count() is final
	 * (it counts tests in an implicit suite).
	 */
	protected function countRows(string $shortName, string $where = '1=1', array $params = []): int
	{
		return (int) $this->scalar("SELECT COUNT(*) FROM psrsearch_{$shortName} WHERE {$where}", $params);
	}
}
