<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Training;

/**
 * Integration tests for the admin editing methods of the training engine:
 * item CRUD (with the legacy plot field mapping <-> JSON answer_key), level
 * membership, and level create/edit/reorder.
 */
class TrainingAdminTest extends DatabaseTestCase
{
	private function training(string $name = 'certification'): int
	{
		return $this->insertRow('training', [
			'name' => $name, 'title' => 'T', 'sort_order' => 1,
			'set_size' => 10, 'pass_threshold' => 80, 'active' => 1,
		]);
	}

	private function level(int $tid, int $level): int
	{
		return $this->insertRow('training_level', [
			'training_id' => $tid, 'level' => $level, 'sort_order' => $level,
			'required' => 1, 'name' => "l$level", 'title' => "L$level", 'handler' => 'pulsar',
		]);
	}

	// ---- item CRUD -------------------------------------------------------

	public function testSaveItemInsertsWithJsonAnswerKeyThenPresentsLegacyShape(): void
	{
		$id = Training::save_item([
			'plot_type' => 'prepfold', 'plot_path' => 'p', 'plot_filename' => 'a.png',
			'jname' => 'J1', 'hint_text' => 'H', 'pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'new' => 1,
		]);
		$this->assertGreaterThan(0, $id);

		// stored as JSON
		$raw = $this->scalar('SELECT answer_key FROM psrsearch_training_item WHERE id = ?', [$id]);
		$this->assertSame(['pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'new' => 1], json_decode($raw, true));

		// read back in legacy plot shape
		$item = Training::item($id);
		$this->assertSame('a.png', $item['plot_filename']);
		$this->assertSame('prepfold', $item['plot_type']);
		$this->assertSame('J1', $item['jname']);
		$this->assertSame(1, (int) $item['pulsar']);
		$this->assertSame(1, (int) $item['new']);
	}

	public function testSaveItemUpdatesInPlace(): void
	{
		$id = Training::save_item(['plot_filename' => 'a.png', 'noise' => 1]);
		Training::save_item(['id' => $id, 'plot_filename' => 'b.png', 'pulsar' => 1]);
		$this->assertSame(1, $this->countRows('training_item'));
		$item = Training::item($id);
		$this->assertSame('b.png', $item['plot_filename']);
		$this->assertSame(1, (int) $item['pulsar']);
		$this->assertSame(0, (int) $item['noise'], 'unset flags fall back to 0');
	}

	public function testDeleteItemRemovesMembershipToo(): void
	{
		$tid = $this->training(); $lid = $this->level($tid, 1);
		$id = Training::save_item(['plot_filename' => 'a.png']);
		Training::assign_item($lid, $id);
		$this->assertSame(1, $this->countRows('training_level_item'));

		Training::delete_item($id);
		$this->assertSame(0, $this->countRows('training_item'));
		$this->assertSame(0, $this->countRows('training_level_item'));
	}

	// ---- membership ------------------------------------------------------

	public function testAssignIsIdempotentAndUnassignRemoves(): void
	{
		$tid = $this->training(); $lid = $this->level($tid, 1);
		$id = Training::save_item(['plot_filename' => 'a.png']);

		Training::assign_item($lid, $id);
		Training::assign_item($lid, $id); // idempotent
		$this->assertSame(1, $this->countRows('training_level_item'));
		$this->assertSame([$lid], array_map('intval', Training::item_levels($id)));

		Training::unassign_item($lid, $id);
		$this->assertSame(0, $this->countRows('training_level_item'));
	}

	public function testItemsForLevelCountAndPaging(): void
	{
		$tid = $this->training(); $lid = $this->level($tid, 1);
		for ($i = 0; $i < 5; $i++) { Training::assign_item($lid, Training::save_item(['plot_filename' => "$i.png"])); }

		$this->assertSame(5, Training::count_items_for_level($lid));
		$this->assertCount(2, Training::items_for_level($lid, 2, 0));
	}

	// ---- level create / edit / reorder ----------------------------------

	public function testCreateLevelAppendsAboveMaxWithinTraining(): void
	{
		$tid = $this->training();
		$this->level($tid, 1); $this->level($tid, 2);
		$id = Training::create_level($tid, ['name' => 'x', 'title' => 'X']);
		$row = Training::level($id);
		$this->assertSame(3, (int) $row['level']);
		$this->assertSame(3, (int) $row['sort_order']);
		$this->assertSame('x', $row['handler'], 'handler defaults to the name');
	}

	public function testSaveLevelEditsNumberRequiredAndTitle(): void
	{
		$tid = $this->training(); $lid = $this->level($tid, 1);
		Training::save_level($lid, ['level' => 9, 'required' => 0, 'title' => 'Renamed']);
		$row = Training::level($lid);
		$this->assertSame(9, (int) $row['level']);
		$this->assertSame(0, (int) $row['required']);
		$this->assertSame('Renamed', $row['title']);
	}

	public function testSaveTrainingUpdatesDetailsAndAudit(): void
	{
		$tid = $this->training('certification');
		Training::save_training($tid, [
			'title' => 'New Title', 'description' => 'd', 'credential_role' => 'psc-x',
			'set_size' => 7, 'pass_threshold' => 70, 'active' => 0,
		], 42);

		$row = Training::training_by_id($tid);
		$this->assertSame('New Title', $row['title']);
		$this->assertSame('psc-x', $row['credential_role']);
		$this->assertSame(7, (int) $row['set_size']);
		$this->assertSame(70, (int) $row['pass_threshold']);
		$this->assertSame(0, (int) $row['active']);
		$this->assertNotEmpty($row['modified']);
		$this->assertSame(42, (int) $row['modified_by']);
		// blank credential clears to NULL
		Training::save_training($tid, ['credential_role' => ''], 42);
		$this->assertNull(Training::training_by_id($tid)['credential_role']);
	}

	public function testReorderLevelsRewritesSortOrder(): void
	{
		$tid = $this->training();
		$a = $this->level($tid, 1); $b = $this->level($tid, 2); $c = $this->level($tid, 3);
		Training::reorder_levels([$c, $a, $b]);
		$this->assertSame(1, (int) Training::level($c)['sort_order']);
		$this->assertSame(2, (int) Training::level($a)['sort_order']);
		$this->assertSame(3, (int) Training::level($b)['sort_order']);
	}
}
