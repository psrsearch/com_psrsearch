<?php

/*
 * Search::search() calls the \Log and \User facades around the point where it
 * builds and runs its query. Those facades don't exist in the CLI test
 * context, so provide inert global stubs that let the method reach and execute
 * its SQL. They're guarded by class_exists and the real facades never load in
 * tests, so nothing is shadowed.
 */
namespace {
	if (!class_exists('Log'))  { class Log  { public static function __callStatic($n, $a) {} } }
	if (!class_exists('User')) { class User { public static function __callStatic($n, $a) { return 0; } } }
}

namespace Components\Psrsearch\Tests\Integration {

	use Components\Psrsearch\Tests\DatabaseTestCase;
	use Components\Psrsearch\Models\Search;

	/**
	 * Characterizes F19: two WHERE-fragment bugs in Search that produced
	 * invalid SQL (HTTP 500 on the search endpoint) for certain filters.
	 *
	 *   - low_dm0_chisqr_comparison appended 'AND p.dm0...' with no leading
	 *     space; the builder strips 5 chars (' AND ') off the front, so this
	 *     fragment corrupted the SQL (syntax error).
	 *   - the finished+unfinished (not ungraded) view branch referenced a
	 *     misspelled column 'data_typer' (unknown column).
	 *
	 * The contract asserted here is narrow: the SQL these filters build must be
	 * valid — search() must not raise a database error (SQLSTATE). search()
	 * can't run to completion under the test harness (it depends on more
	 * facades/state), so we only require that it gets past the query without a
	 * DB error; any later non-DB failure is acceptable.
	 */
	class SearchWhereClauseTest extends DatabaseTestCase
	{
		private function assertBuildsValidSql(Search $s): void
		{
			try
			{
				$s->search();
			}
			catch (\Throwable $e)
			{
				$this->assertStringNotContainsString(
					'SQLSTATE',
					$e->getMessage(),
					'search() produced a database error: ' . $e->getMessage()
				);
				return;
			}

			$this->assertTrue(true); // completed with no error at all
		}

		public function testLowDm0ChisqrComparisonFilterBuildsValidSql(): void
		{
			$s = new Search();
			$s->low_dm0_chisqr_comparison = 5;
			$this->assertBuildsValidSql($s);
		}

		public function testFinishedPlusUnfinishedViewBuildsValidSql(): void
		{
			$s = new Search();
			$s->include_finished   = true;
			$s->include_unfinished = true;
			$s->include_ungraded   = false;
			$this->assertBuildsValidSql($s);
		}
	}
}
