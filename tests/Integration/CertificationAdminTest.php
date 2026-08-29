<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Certifications;

/**
 * Tests for the certification-content admin CRUD in models/Certifications.php:
 * editing the certification levels, the question/answer plots
 * (certification_plot), and their assignment to levels (certification_sets).
 */
class CertificationAdminTest extends DatabaseTestCase
{
	private function seedCert(int $id, int $type, string $name, string $title = 'T', string $desc = 'D'): void
	{
		$this->insertRow('certifications', [
			'id' => $id, 'cert_type' => $type, 'cert_name' => $name,
			'cert_title' => $title, 'cert_description' => $desc,
		]);
	}

	private function seedPlot(array $over = []): int
	{
		return $this->insertRow('certification_plot', array_merge([
			'pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'jname' => 'J1',
			'hint_text' => 'HINT', 'plot_type' => 'prepfold',
			'plot_path' => 'certifications/plots', 'plot_filename' => 'x.png',
		], $over));
	}

	// ---- listing / read --------------------------------------------------

	public function testCertificationsWithCountsReportsPlotCounts(): void
	{
		$this->seedCert(1, 1, 'pulsar');
		$this->seedCert(2, 2, 'knownpulsar');
		$p1 = $this->seedPlot(); $p2 = $this->seedPlot();
		$this->insertRow('certification_sets', ['cert_id' => 1, 'cert_plot_id' => $p1]);
		$this->insertRow('certification_sets', ['cert_id' => 1, 'cert_plot_id' => $p2]);

		$rows = Certifications::certifications_with_counts();

		$this->assertCount(2, $rows);
		$byId = array_column($rows, null, 'id');
		$this->assertSame(2, (int) $byId[1]['plot_count']);
		$this->assertSame(0, (int) $byId[2]['plot_count'], 'a level with no plots reports 0 (LEFT JOIN)');
	}

	public function testCertificationReadsOne(): void
	{
		$this->seedCert(3, 3, 'rfi', 'RFI or Noise?', 'Tell them apart.');
		$c = Certifications::certification(3);
		$this->assertSame('rfi', $c['cert_name']);
		$this->assertSame('RFI or Noise?', $c['cert_title']);
		$this->assertNull(Certifications::certification(999));
	}

	public function testPlotsForCertification(): void
	{
		$this->seedCert(1, 1, 'pulsar');
		$p1 = $this->seedPlot(['jname' => 'JA']);
		$p2 = $this->seedPlot(['jname' => 'JB']);
		$orphan = $this->seedPlot(['jname' => 'JC']); // not in the set
		$this->insertRow('certification_sets', ['cert_id' => 1, 'cert_plot_id' => $p1]);
		$this->insertRow('certification_sets', ['cert_id' => 1, 'cert_plot_id' => $p2]);

		$plots = Certifications::plots_for_certification(1);

		$this->assertCount(2, $plots);
		$names = array_column($plots, 'jname');
		$this->assertContains('JA', $names);
		$this->assertContains('JB', $names);
		$this->assertNotContains('JC', $names);
	}

	public function testPlotsForCertificationPaginatesAndCounts(): void
	{
		$this->seedCert(1, 1, 'pulsar');
		$ids = [];
		for ($i = 0; $i < 5; $i++) {
			$pid = $this->seedPlot(['jname' => "J$i"]);
			$this->insertRow('certification_sets', ['cert_id' => 1, 'cert_plot_id' => $pid]);
			$ids[] = $pid;
		}

		$this->assertSame(5, Certifications::count_plots_for_certification(1));

		$page1 = Certifications::plots_for_certification(1, 2, 0);
		$page2 = Certifications::plots_for_certification(1, 2, 2);
		$page3 = Certifications::plots_for_certification(1, 2, 4);

		$this->assertCount(2, $page1);
		$this->assertCount(2, $page2);
		$this->assertCount(1, $page3, 'last page has the remainder');
		// ordered by id, non-overlapping
		$this->assertSame([$ids[0], $ids[1]], array_map(fn($p) => (int) $p['id'], $page1));
		$this->assertSame([$ids[2], $ids[3]], array_map(fn($p) => (int) $p['id'], $page2));
		$this->assertSame([$ids[4]], array_map(fn($p) => (int) $p['id'], $page3));
	}

	// ---- create / update -------------------------------------------------

	public function testSavePlotInserts(): void
	{
		$id = Certifications::save_plot([
			'pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'jname' => 'J0006+18',
			'hint_text' => 'A real pulsar.', 'plot_type' => 'prepfold',
			'plot_path' => 'certifications/plots', 'plot_filename' => 'new.png',
		]);

		$this->assertGreaterThan(0, $id);
		$row = Certifications::plot($id);
		$this->assertSame('J0006+18', $row['jname']);
		$this->assertSame(1, (int) $row['pulsar']);
		$this->assertSame('new.png', $row['plot_filename']);
	}

	public function testSavePlotUpdatesInPlace(): void
	{
		$id = $this->seedPlot(['jname' => 'OLD', 'pulsar' => 1, 'noise' => 0]);

		$returned = Certifications::save_plot([
			'id' => $id, 'jname' => 'NEW', 'pulsar' => 0, 'noise' => 1,
			'hint_text' => 'Now noise.', 'plot_type' => 'prepfold',
			'plot_path' => 'certifications/plots', 'plot_filename' => 'x.png',
		]);

		$this->assertSame($id, $returned, 'update returns the same id');
		$this->assertSame(1, $this->countRows('certification_plot', '1=1'), 'no new row was inserted');
		$row = Certifications::plot($id);
		$this->assertSame('NEW', $row['jname']);
		$this->assertSame(0, (int) $row['pulsar']);
		$this->assertSame(1, (int) $row['noise']);
	}

	public function testSavePlotCoercesFlagsToBoolean(): void
	{
		// truthy strings from a form become 1; absent flags become 0.
		$id = Certifications::save_plot(['rfi' => 'on', 'jname' => 'J', 'plot_filename' => 'a.png']);
		$row = Certifications::plot($id);
		$this->assertSame(1, (int) $row['rfi']);
		$this->assertSame(0, (int) $row['pulsar']);
		$this->assertSame(0, (int) $row['noise']);
	}

	public function testUpdateCertificationEditsTitleAndDescription(): void
	{
		$this->seedCert(4, 4, 'full', 'Old title', 'Old desc');

		Certifications::update_certification(4, 'Full plot analysis', 'Grade the four sub-plots.');

		$c = Certifications::certification(4);
		$this->assertSame('Full plot analysis', $c['cert_title']);
		$this->assertSame('Grade the four sub-plots.', $c['cert_description']);
	}

	// ---- delete ----------------------------------------------------------

	public function testDeletePlotRemovesPlotAndSetMemberships(): void
	{
		$this->seedCert(1, 1, 'pulsar');
		$this->seedCert(2, 2, 'knownpulsar');
		$id = $this->seedPlot();
		$this->insertRow('certification_sets', ['cert_id' => 1, 'cert_plot_id' => $id]);
		$this->insertRow('certification_sets', ['cert_id' => 2, 'cert_plot_id' => $id]);

		Certifications::delete_plot($id);

		$this->assertNull(Certifications::plot($id));
		$this->assertSame(0, $this->countRows('certification_sets', 'cert_plot_id = ?', [$id]),
			'membership rows are cleaned up too');
	}

	// ---- assignment to levels -------------------------------------------

	// ---- editable pages --------------------------------------------------

	public function testSavePageContentInsertsAndReads(): void
	{
		$this->assertSame('', Certifications::page_content('overview'), 'missing page reads as empty string');

		Certifications::save_page_content('overview', '<p>Welcome to certification.</p>', 7);

		$this->assertSame('<p>Welcome to certification.</p>', Certifications::page_content('overview'));
		$this->assertSame(1, $this->countRows('certification_pages', "slug = 'overview'"));
	}

	public function testSavePageContentUpdatesInPlace(): void
	{
		Certifications::save_page_content('level-1', '<p>First.</p>', 7);
		Certifications::save_page_content('level-1', '<p>Second.</p>', 8);

		$this->assertSame('<p>Second.</p>', Certifications::page_content('level-1'));
		$this->assertSame(1, $this->countRows('certification_pages', "slug = 'level-1'"),
			'a second save updates rather than inserts');
		$this->assertSame('8', (string) $this->scalar(
			"SELECT modified_by FROM psrsearch_certification_pages WHERE slug = 'level-1'"));
	}

	public function testAssignAndUnassignPlot(): void
	{
		$this->seedCert(1, 1, 'pulsar');
		$this->seedCert(2, 2, 'knownpulsar');
		$id = $this->seedPlot();

		Certifications::assign_plot(1, $id);
		Certifications::assign_plot(2, $id);
		Certifications::assign_plot(1, $id); // idempotent

		$this->assertSame([1, 2], array_map('intval', Certifications::plot_certifications($id)));
		$this->assertSame(2, $this->countRows('certification_sets', 'cert_plot_id = ?', [$id]));

		Certifications::unassign_plot(1, $id);

		$this->assertSame([2], array_map('intval', Certifications::plot_certifications($id)));
	}
}
