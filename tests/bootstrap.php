<?php
/**
 * PHPUnit bootstrap for com_psrsearch tests.
 *
 * - Loads Composer's autoloader (from core/vendor).
 * - Reads the test-only DB credentials from app/config/psrsearch_test.php.
 * - Injects them into Components\Psrsearch\Models\Database as an override, so
 *   production code that calls Models\Database::getPsrsearchDBO() gets the test
 *   DB without needing HubZero's App container bootstrapped.
 */

// Composer autoload
require_once __DIR__ . '/../../../../core/vendor/autoload.php';

// The psrsearch component and its test base class aren't Composer-autoloadable
// (no PSR-4 map for the app tree), so include directly. Additional models get
// required by the tests that need them (or here, if broadly used).
// Tiny autoloader for Components\Psrsearch\Models\<X> — maps to models/<X>.php.
// The psrsearch component isn't PSR-4 registered so class_exists() lookups
// during test runs would fail otherwise. Doesn't touch production autoload.
spl_autoload_register(function ($class) {
	$prefix = 'Components\\Psrsearch\\Models\\';
	if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
		return;
	}
	$leaf = substr($class, strlen($prefix));
	$leaf = str_replace('\\', '/', $leaf);
	$file = __DIR__ . '/../models/' . $leaf . '.php';
	if (is_readable($file)) {
		require_once $file;
	}
});

require_once __DIR__ . '/DatabaseTestCase.php';

// DS is used by several psrsearch models — HubZero defines it globally; safe fallback here.
if (!defined('DS')) {
	define('DS', DIRECTORY_SEPARATOR);
}

// Test DB credentials live next to this bootstrap (gitignored). They MUST NOT
// live in app/config/ — that directory is auto-loaded and merged into the live
// application config, so a psrsearch_test.php there would override the
// production psrsearch DB for every real request.
$configPath = __DIR__ . '/psrsearch_test.php';
if (!is_readable($configPath)) {
	fwrite(STDERR, "[bootstrap] Missing test DB config at {$configPath}\n");
	exit(1);
}
$testConfig = require $configPath;

// Belt-and-suspenders: never let a test run against a DB whose name doesn't
// look like a test DB. This is our last defence against pointing tests at prod.
if (stripos($testConfig['psrsearch_db'], 'test') === false) {
	fwrite(STDERR, "[bootstrap] Refusing to run: psrsearch_db='{$testConfig['psrsearch_db']}' — DB name must contain 'test'\n");
	exit(1);
}

\Components\Psrsearch\Models\Database::setTestOverride(array(
	'driver'   => $testConfig['psrsearch_dbtype'],
	'host'     => $testConfig['psrsearch_dbhost'],
	'user'     => $testConfig['psrsearch_dbuser'],
	'password' => $testConfig['psrsearch_dbpassword'],
	'database' => $testConfig['psrsearch_db'],
	'prefix'   => $testConfig['psrsearch_dbprefix'],
));

// Expose the raw creds to the base test case for its own PDO handle (used for
// fixture INSERTs and assertion SELECTs that don't need to exercise the
// production driver stack).
$GLOBALS['PSRSEARCH_TEST_CONFIG'] = $testConfig;
