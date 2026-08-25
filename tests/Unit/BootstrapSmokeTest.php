<?php
namespace Components\Psrsearch\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Components\Psrsearch\Models\Database;

/**
 * Smoke tests that verify the test framework itself is wired up correctly.
 * Do NOT delete these — they catch bootstrap regressions.
 */
class BootstrapSmokeTest extends TestCase
{
	public function testGlobalTestConfigWasPopulatedByBootstrap(): void
	{
		$this->assertArrayHasKey('PSRSEARCH_TEST_CONFIG', $GLOBALS);
		$c = $GLOBALS['PSRSEARCH_TEST_CONFIG'];
		$this->assertSame('psrsearch_test', $c['psrsearch_db']);
		$this->assertStringContainsString('test', $c['psrsearch_dbuser']);
	}

	public function testDatabaseOverrideIsInEffect(): void
	{
		// Bootstrap set an override; Models\Database should NOT try to call
		// App::get(...) if the override is in effect. We call it and expect
		// a working driver (or a plausible object) without a FATAL from a
		// missing App class.
		$dbo = Database::getPsrsearchDBO();
		$this->assertNotNull($dbo, 'Database::getPsrsearchDBO() returned null; override may not be in effect');
	}
}
