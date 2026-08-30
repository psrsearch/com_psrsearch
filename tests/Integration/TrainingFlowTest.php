<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Training;

/**
 * Integration tests for the generic training engine (models/Training.php):
 * the registry, the per-training ladder (member_rung / next_level /
 * is_complete), the attempt flow (start_attempt / current_item / progress /
 * grade / finish / reset), page content, and the completion credential.
 *
 * Certification is training #1; these tests exercise the generalized engine on
 * its own fixtures, including that a second training is fully independent.
 */
class TrainingFlowTest extends DatabaseTestCase
{
	private const MEMBER = 55;

	/** Create a training; returns its id. */
	private function training(string $name, array $over = []): int
	{
		return $this->insertRow('training', array_merge([
			'name' => $name, 'title' => ucfirst($name),
			'sort_order' => 1, 'credential_role' => null,
			'set_size' => 10, 'pass_threshold' => 80, 'active' => 1,
		], $over));
	}

	/** Create a level in a training; returns its id. */
	private function level(int $trainingId, int $level, string $handler = 'pulsar', array $over = []): int
	{
		return $this->insertRow('training_level', array_merge([
			'training_id' => $trainingId, 'level' => $level, 'sort_order' => $level,
			'required' => 1, 'name' => $handler, 'title' => "Level $level",
			'description' => 'd', 'handler' => $handler,
		], $over));
	}

	/** Create an item with a pulsar/rfi/noise answer key; returns its id. */
	private function item(array $key = ['pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'new' => 0], array $over = []): int
	{
		return $this->insertRow('training_item', array_merge([
			'media_type' => 'prepfold', 'media_path' => 'certifications/plots',
			'media_filename' => 'x.png', 'label' => '', 'hint_text' => 'HINT',
			'answer_key' => json_encode($key),
		], $over));
	}

	/** Attach an item to a level. */
	private function attach(int $levelId, int $itemId): void
	{
		$this->insertRow('training_level_item', ['level_id' => $levelId, 'item_id' => $itemId]);
	}

	/**
	 * Record a completion. Grades live in the shared legacy
	 * completed_certifications ledger (cert_id = the level id); $trainingId is
	 * accepted for readability but not stored there (it is derived via the
	 * level join).
	 */
	private function completed(int $trainingId, int $levelId, int $score, int $member = self::MEMBER): void
	{
		$this->insertRow('completed_certifications', [
			'cert_id' => $levelId, 'member_id' => $member,
			'score' => $score, 'date' => '2026-01-01 00:00:00',
		]);
	}

	/** A ready-made single-level pulsar training with $n items; returns [tid, lid, itemIds]. */
	private function seedTraining(int $n): array
	{
		$t = $this->training('certification', ['name' => 'certification']);
		$l = $this->level($t, 1, 'pulsar');
		$ids = [];
		for ($i = 0; $i < $n; $i++) {
			$id = $this->item();
			$this->attach($l, $id);
			$ids[] = $id;
		}
		return [$t, $l, $ids];
	}

	// ---- registry --------------------------------------------------------

	public function testTrainingLookupBySlug(): void
	{
		$t = $this->training('neutronstars', ['title' => 'Neutron Stars']);
		$row = Training::training('neutronstars');
		$this->assertSame($t, (int) $row['id']);
		$this->assertSame('Neutron Stars', $row['title']);
		$this->assertNull(Training::training('nope'));
	}

	public function testOnlyActiveTrainingsListed(): void
	{
		$this->training('a', ['sort_order' => 1]);
		$this->training('b', ['sort_order' => 2, 'active' => 0]);
		$names = array_map(fn($r) => $r['name'], Training::trainings());
		$this->assertSame(['a'], $names);
	}

	// ---- ladder ----------------------------------------------------------

	public function testLevelsOrderedByRankWithCounts(): void
	{
		$t = $this->training('t');
		$l1 = $this->level($t, 1, 'pulsar', ['sort_order' => 3]);
		$l2 = $this->level($t, 2, 'rfi', ['sort_order' => 1]);
		$i = $this->item(); $this->attach($l2, $i);
		$rows = Training::levels_with_counts($t);
		$this->assertSame([$l2, $l1], array_map(fn($r) => (int) $r['id'], $rows));
		$this->assertSame(1, (int) $rows[0]['item_count']);
		$this->assertSame(0, (int) $rows[1]['item_count']);
	}

	public function testMemberRungAndNextLevel(): void
	{
		$t = $this->training('t');
		$l1 = $this->level($t, 1); $l2 = $this->level($t, 2); $l3 = $this->level($t, 3);
		$this->completed($t, $l1, 100);
		$this->completed($t, $l2, 90);
		$this->completed($t, $l3, 50); // failed
		$this->assertSame(2, Training::member_rung(self::MEMBER, $t));
		$this->assertSame($l3, (int) Training::next_level(self::MEMBER, $t)['id']);
	}

	public function testIsCompleteHonoursRequiredAndThreshold(): void
	{
		$t = $this->training('t', ['pass_threshold' => 80]);
		$l1 = $this->level($t, 1); $l2 = $this->level($t, 2);
		$this->completed($t, $l1, 100);
		$this->assertFalse(Training::is_complete(self::MEMBER, $t));
		$this->completed($t, $l2, 100);
		$this->assertTrue(Training::is_complete(self::MEMBER, $t));
	}

	public function testOptionalTopLevelDoesNotBlockCompletion(): void
	{
		$t = $this->training('t');
		$l1 = $this->level($t, 1);
		$l2 = $this->level($t, 2, 'pulsar', ['required' => 0]); // optional
		$this->completed($t, $l1, 100);
		$this->assertTrue(Training::is_complete(self::MEMBER, $t), 'optional top level must not block');
		$this->assertSame($l2, (int) Training::next_level(self::MEMBER, $t)['id'], 'but is still offered');
	}

	// ---- attempt flow ----------------------------------------------------

	public function testStartAttemptSeedsSetSizeAndIsIdempotent(): void
	{
		$t = $this->training('certification', ['name' => 'certification', 'set_size' => 10]);
		$l = $this->level($t, 1);
		for ($i = 0; $i < 15; $i++) { $this->attach($l, $this->item()); }

		$this->assertSame(10, Training::start_attempt(self::MEMBER, $t, $l));
		$this->assertSame(0, Training::start_attempt(self::MEMBER, $t, $l), 'a reload must not reseed');
		$this->assertSame(10, $this->countRows('training_attempt', 'member_id = ?', [self::MEMBER]));
	}

	public function testAttemptsAreScopedPerTraining(): void
	{
		$t1 = $this->training('a', ['sort_order' => 1, 'set_size' => 3]);
		$t2 = $this->training('b', ['sort_order' => 2, 'set_size' => 3]);
		$l1 = $this->level($t1, 1); $l2 = $this->level($t2, 1);
		for ($i = 0; $i < 5; $i++) { $this->attach($l1, $this->item()); $this->attach($l2, $this->item()); }

		Training::start_attempt(self::MEMBER, $t1, $l1);
		// A second training's attempt is independent, not blocked by the first.
		$this->assertSame(3, Training::start_attempt(self::MEMBER, $t2, $l2));
		$this->assertSame(3, $this->countRows('training_attempt', 'training_id = ?', [$t1]));
		$this->assertSame(3, $this->countRows('training_attempt', 'training_id = ?', [$t2]));
	}

	public function testCurrentItemPresentsLegacyShapeWithDecodedKey(): void
	{
		$t = $this->training('t', ['set_size' => 1]);
		$l = $this->level($t, 1, 'pulsar');
		$this->attach($l, $this->item(['pulsar' => 0, 'rfi' => 0, 'noise' => 1, 'new' => 0], ['media_filename' => 'n.png', 'label' => 'J1']));
		Training::start_attempt(self::MEMBER, $t, $l);

		$cur = Training::current_item(self::MEMBER, $t);
		$this->assertSame('n.png', $cur['plot_filename']);
		$this->assertSame('prepfold', $cur['plot_type']);
		$this->assertSame('J1', $cur['jname']);
		$this->assertSame(0, (int) $cur['pulsar']);
		$this->assertSame(1, (int) $cur['noise']);
		$this->assertArrayHasKey('set_id', $cur);
	}

	public function testGradeMarksCorrectAndProgressTracks(): void
	{
		$t = $this->training('t', ['set_size' => 2]);
		$level = $this->level($t, 1, 'pulsar');
		$this->attach($level, $this->item(['pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'new' => 0]));
		$this->attach($level, $this->item(['pulsar' => 0, 'rfi' => 0, 'noise' => 1, 'new' => 0]));
		Training::start_attempt(self::MEMBER, $t, $level);
		$lvl = Training::level($level);

		// The set is seeded in random order, so answering both with 'pulsar'
		// must score exactly one correct (the pulsar item) and one wrong (noise).
		$correct = [
			Training::grade(self::MEMBER, $lvl, ['type' => 'pulsar'])['correct'],
			Training::grade(self::MEMBER, $lvl, ['type' => 'pulsar'])['correct'],
		];
		$this->assertEqualsCanonicalizing([true, false], $correct);

		$this->assertSame([1, 2], Training::progress(self::MEMBER, $t));
		$this->assertNull(Training::current_item(self::MEMBER, $t), 'set exhausted');
	}

	public function testFinishRecordsScoreAndClearsAttempt(): void
	{
		$t = $this->training('t', ['set_size' => 2, 'pass_threshold' => 80]);
		$level = $this->level($t, 1, 'pulsar');
		$this->attach($level, $this->item(['pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'new' => 0]));
		$this->attach($level, $this->item(['pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'new' => 0]));
		Training::start_attempt(self::MEMBER, $t, $level);
		$lvl = Training::level($level);
		Training::grade(self::MEMBER, $lvl, ['type' => 'pulsar']);
		Training::grade(self::MEMBER, $lvl, ['type' => 'pulsar']);

		$fin = Training::finish(self::MEMBER, $t, $level);
		$this->assertSame(100, $fin['score']);
		$this->assertTrue($fin['passed']);
		$this->assertSame(1, $this->countRows('completed_certifications', 'member_id = ?', [self::MEMBER]));
		$this->assertSame(0, $this->countRows('training_attempt', 'member_id = ?', [self::MEMBER]));
	}

	public function testFailingScoreDoesNotPass(): void
	{
		$t = $this->training('t', ['set_size' => 2, 'pass_threshold' => 80]);
		$level = $this->level($t, 1, 'pulsar');
		$this->attach($level, $this->item(['pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'new' => 0]));
		$this->attach($level, $this->item(['pulsar' => 0, 'rfi' => 0, 'noise' => 1, 'new' => 0]));
		Training::start_attempt(self::MEMBER, $t, $level);
		$lvl = Training::level($level);
		Training::grade(self::MEMBER, $lvl, ['type' => 'pulsar']); // correct
		Training::grade(self::MEMBER, $lvl, ['type' => 'pulsar']); // wrong -> 50%

		$fin = Training::finish(self::MEMBER, $t, $level);
		$this->assertSame(50, $fin['score']);
		$this->assertFalse($fin['passed']);
	}

	public function testResetClearsAttemptAndCompletions(): void
	{
		[$t, $l, ] = $this->seedTraining(3);
		Training::start_attempt(self::MEMBER, $t, $l);
		$this->completed($t, $l, 100);
		Training::reset(self::MEMBER, $t);
		$this->assertSame(0, $this->countRows('training_attempt', 'member_id = ?', [self::MEMBER]));
		$this->assertSame(0, $this->countRows('completed_certifications', 'member_id = ?', [self::MEMBER]));
	}

	// ---- pages + credential ---------------------------------------------

	public function testPageContentRoundTrip(): void
	{
		$t = $this->training('t');
		$this->assertSame('', Training::page_content($t, 'overview'));
		Training::save_page_content($t, 'overview', '<h1>Hi</h1>', 9);
		$this->assertSame('<h1>Hi</h1>', Training::page_content($t, 'overview'));
		Training::save_page_content($t, 'overview', '<h1>Bye</h1>', 9);
		$this->assertSame('<h1>Bye</h1>', Training::page_content($t, 'overview'), 'upsert overwrites');
	}

	public function testGrantCredentialSetsLegacyStatusForCertification(): void
	{
		$this->insertRow('members', ['member_id' => self::MEMBER, 'user_name' => 'u', 'member_type' => 1, 'lastname' => 'L', 'status' => 0]);
		$t = $this->training('certification', ['name' => 'certification', 'credential_role' => null]);
		Training::grant_credential(self::MEMBER, ['name' => 'certification', 'credential_role' => null]);
		$this->assertSame(2, (int) $this->scalar('SELECT status FROM psrsearch_members WHERE member_id = ?', [self::MEMBER]));
	}

	// ---- member score report: paging + name filter ----------------------

	public function testMemberSummariesPagingAndNameFilter(): void
	{
		$t  = $this->training('t');
		$l1 = $this->level($t, 1);

		// three members with a completion each
		$people = [[201, 'Ann', 'Smith'], [202, 'Bob', 'Jones'], [203, 'Cy', 'Smithson']];
		foreach ($people as [$mid, $first, $last]) {
			$this->insertRow('members', ['member_id' => $mid, 'user_name' => "u$mid", 'member_type' => 1, 'firstname' => $first, 'lastname' => $last, 'status' => 0]);
			$this->completed($t, $l1, 100, $mid);
		}

		// unfiltered count = 3; paging returns 2 then 1
		$this->assertSame(3, Training::count_member_summaries($t));
		$this->assertCount(2, Training::member_summaries($t, 2, 0));
		$this->assertCount(1, Training::member_summaries($t, 2, 2));

		// name filter matches first, last and "first last" (Smith + Smithson)
		$this->assertSame(2, Training::count_member_summaries($t, 'smith'));
		$this->assertSame(1, Training::count_member_summaries($t, 'jones'));
		$this->assertSame(1, Training::count_member_summaries($t, 'ann smith'));
		$this->assertSame(0, Training::count_member_summaries($t, 'nobody'));

		$names = array_map(fn($r) => $r['lastname'], Training::member_summaries($t, null, 0, 'smith'));
		$this->assertEqualsCanonicalizing(['Smith', 'Smithson'], $names);
	}
}
