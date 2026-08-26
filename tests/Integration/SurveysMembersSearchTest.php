<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Surveys;

/**
 * SQL-injection & LIKE-safety tests for Surveys::members().
 *
 * The DataTables client sends $search['value'] straight from the browser.
 * Historically this was interpolated raw into a LIKE '%...%' clause, letting
 * any authenticated user break out of the string literal and execute
 * attacker-supplied SQL against the psrsearch database.
 *
 * The invariants this suite pins:
 *   - Normal searches return matching rows.
 *   - Single quote (') and other SQL metacharacters in the search value do
 *     NOT cause a syntax error or leak extra rows (i.e. the value is bound,
 *     not interpolated).
 *   - LIKE wildcards ('%' and '_') supplied by the user are treated as
 *     literal characters, not as SQL wildcards.
 *
 * The same fix pattern applies to Members::membersList, which JOINs
 * Hubzero's jos_users core table and is harder to fixture at this test tier;
 * a code-level cross-check keeps the two in sync.
 */
class SurveysMembersSearchTest extends DatabaseTestCase
{
	private const SURVEY_ID = 42;

	protected function setUp(): void
	{
		parent::setUp();

		$this->insertRow('surveys', [
			'survey_id'             => self::SURVEY_ID,
			'alias'                 => 'search-test',
			'title'                 => 'Search Injection Test',
			'cert_required'         => 0,
			'exp_default'           => 0,
			'exp_numplots'          => 0,
			'exp_numplots_grants'   => 0,
			'exp_cert_grants'       => 0,
			'exp_teamleader_grants' => 0,
			'exp_periodicity'       => 0,
			'exp_singlepulse'       => 0,
		]);

		// Six members with distinct lastnames chosen to exercise wildcard
		// and metacharacter edge cases.
		$this->makeMember(1, 'Alice',    'Anderson');
		$this->makeMember(2, 'Bob',      'Baker');
		$this->makeMember(3, 'Carol',    "O'Brien");        // apostrophe
		$this->makeMember(4, 'Dave',     'Percent%Sign');    // literal %
		$this->makeMember(5, 'Eve',      'Under_Score');     // literal _
		$this->makeMember(6, 'Frank',    'Backslash\\Guy');  // literal \
	}

	private function makeMember(int $id, string $first, string $last): void
	{
		$this->insertRow('members', [
			'member_id' => $id,
			'user_name' => 'user' . $id,
			'firstname' => $first,
			'lastname'  => $last,
			'email'     => strtolower($first) . '@example.invalid',
		]);
		$this->insertRow('surveys_members', [
			'survey_id' => self::SURVEY_ID,
			'member_id' => $id,
			'member'    => 1,
		]);
	}

	private function search(?string $value): array
	{
		$params = [
			'start'   => 0,
			'length'  => 100,
			'columns' => [],
			'order'   => [],
			'search'  => ($value === null) ? null : ['value' => $value, 'regex' => 'false'],
		];
		$filters = ['survey_id' => self::SURVEY_ID];
		$result = Surveys::members($params, $filters);
		return $result['data'] ?? [];
	}

	/**
	 * The Surveys::members SELECT doesn't emit a bare 'lastname' column —
	 * it emits `name` = TRIM(CONCAT(firstname,' ',lastname)). We assert on
	 * that instead. `sort()` makes assertions order-independent.
	 */
	private function names(array $rows): array
	{
		$out = array_column($rows, 'name');
		sort($out);
		return $out;
	}

	public function testEmptySearchReturnsEveryone(): void
	{
		$rows = $this->search(null);
		$this->assertCount(6, $rows);
	}

	public function testPlainSearchMatchesSubstring(): void
	{
		$rows = $this->search('Baker');
		$this->assertSame(['Bob Baker'], $this->names($rows));
	}

	public function testSingleQuoteIsSafeAndMatchesLiteral(): void
	{
		// Carol's lastname is "O'Brien". Searching for the apostrophe must
		// (a) not error out and (b) return only her row. Under the old
		// interpolated code, the ' would break out of the string literal.
		$rows = $this->search("O'Brien");
		$this->assertSame(["Carol O'Brien"], $this->names($rows));
	}

	public function testClassicUnionInjectionReturnsNothing(): void
	{
		// A textbook UNION SELECT injection. Bound-parameter code treats
		// this as a literal search string that matches no lastname; a
		// vulnerable code path would either error or return injected rows.
		$rows = $this->search("' UNION SELECT survey_id,alias,title,description,public,hidden,archived,grade_nmembers,grade_nteams FROM psrsearch_surveys -- ");
		$this->assertSame([], $rows,
			'literal injection payload must not match any row');
	}

	public function testPercentIsNotAWildcard(): void
	{
		// Only Dave's lastname literally contains a %. If % were treated as
		// a SQL wildcard, this search would match every row.
		$rows = $this->search('%');
		$this->assertSame(['Dave Percent%Sign'], $this->names($rows),
			'user-supplied % must be treated as a literal, not a wildcard');
	}

	public function testUnderscoreIsNotAWildcard(): void
	{
		// Only Eve's lastname literally contains a _. If _ were a wildcard
		// it would match every single-character position, i.e. every row.
		$rows = $this->search('_');
		$this->assertSame(['Eve Under_Score'], $this->names($rows));
	}

	public function testBackslashIsMatchedLiterally(): void
	{
		// LIKE's default escape character is '\', so if we escape user
		// input properly a backslash in the input should match a literal
		// backslash in the stored value.
		$rows = $this->search('Backslash\\');
		$this->assertSame(['Frank Backslash\\Guy'], $this->names($rows));
	}

	public function testCountAgreesWithRows(): void
	{
		$params = [
			'start' => 0, 'length' => 100, 'columns' => [], 'order' => [],
			'search' => ['value' => 'Percent', 'regex' => 'false'],
		];
		$filters = ['survey_id' => self::SURVEY_ID];
		$result = Surveys::members($params, $filters);
		$this->assertCount(1, $result['data']);
		$this->assertSame(1, (int) $result['recordsTotal'],
			'the total-count query must use the same safe LIKE clause');
	}
}
