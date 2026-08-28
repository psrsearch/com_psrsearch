<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Certifications;

/**
 * Integration tests for the certification module's data + flow logic, ported
 * from the Flask app (views.py) into models/Certifications.php.
 *
 * Flow (per CERT_MIGRATION_PLAN.md §5):
 *   start_set()   seeds up to 10 plots from the cert's certification_sets into
 *                 current_certification_set for a member (idempotent).
 *   current_plot()returns the first uncompleted plot (with its answer key).
 *   grade_plot()  scores the current plot, marks it completed + correct/not.
 *   progress()    returns [correct, completed] over the member's current set.
 *   finish()      writes a completed_certifications row (score = correct/completed*100),
 *                 clears the current set, and reports pass (>=80) / fail.
 *   reset()       clears a member's current set and completion history.
 */
class CertificationFlowTest extends DatabaseTestCase
{
	private const MEMBER = 42;
	private const CERT_ID = 1;

	/** Seed one certification (pulsar) with $n answer-key plots linked via certification_sets. */
	private function seedCert(int $n, array $plotOver = []): array
	{
		$this->insertRow('certifications', [
			'id' => self::CERT_ID, 'cert_type' => 1,
			'cert_name' => 'pulsar', 'cert_title' => 'Is it a pulsar?',
			'cert_description' => 'desc',
		]);

		$plotIds = [];
		for ($i = 0; $i < $n; $i++) {
			$pid = $this->insertRow('certification_plot', array_merge([
				'pulsar' => 1, 'rfi' => 0, 'noise' => 0, 'jname' => '',
				'hint_text' => 'HINT', 'plot_type' => 'prepfold',
				'plot_path' => 'certifications/plots', 'plot_filename' => "p{$i}.png",
			], $plotOver));
			$this->insertRow('certification_sets', ['cert_id' => self::CERT_ID, 'cert_plot_id' => $pid]);
			$plotIds[] = $pid;
		}
		return $plotIds;
	}

	/** Put a specific plot into a member's current set (completed NULL = outstanding). */
	private function queuePlot(int $memberId, int $certPlotId, $completed = null, $isCorrect = null): int
	{
		return $this->insertRow('current_certification_set', [
			'member_id' => $memberId, 'cert_plot_id' => $certPlotId,
			'completed' => $completed, 'is_correct' => $isCorrect,
		]);
	}

	// ---- start_set -------------------------------------------------------

	public function testStartSetSeedsTenFromALargerPool(): void
	{
		$this->seedCert(12);

		Certifications::start_set(self::MEMBER, self::CERT_ID);

		$this->assertSame(10, $this->countRows('current_certification_set',
			'member_id = ?', [self::MEMBER]), 'should seed exactly 10 plots');
		$this->assertSame(10, $this->countRows('current_certification_set',
			'member_id = ? AND completed IS NULL', [self::MEMBER]),
			'freshly seeded plots are all outstanding');
	}

	public function testStartSetIsIdempotent(): void
	{
		$this->seedCert(12);

		Certifications::start_set(self::MEMBER, self::CERT_ID);
		Certifications::start_set(self::MEMBER, self::CERT_ID); // must not re-seed

		$this->assertSame(10, $this->countRows('current_certification_set',
			'member_id = ?', [self::MEMBER]), 'a second start must not add more plots');
	}

	public function testStartSetSeedsAllWhenPoolSmallerThanTen(): void
	{
		$this->seedCert(6);

		Certifications::start_set(self::MEMBER, self::CERT_ID);

		$this->assertSame(6, $this->countRows('current_certification_set',
			'member_id = ?', [self::MEMBER]));
	}

	// ---- current_plot ----------------------------------------------------

	public function testCurrentPlotReturnsOutstandingPlotWithAnswerKey(): void
	{
		$ids = $this->seedCert(1, ['pulsar' => 1, 'jname' => 'J0006+18']);
		$this->queuePlot(self::MEMBER, $ids[0]);

		$cur = Certifications::current_plot(self::MEMBER);

		$this->assertNotNull($cur);
		$this->assertSame($ids[0], (int) $cur['cert_plot_id']);
		$this->assertSame(1, (int) $cur['pulsar']);
		$this->assertSame('J0006+18', $cur['jname']);
		$this->assertArrayHasKey('set_id', $cur, 'must expose the current_certification_set row id');
	}

	public function testCurrentPlotIsNullWhenAllCompleted(): void
	{
		$ids = $this->seedCert(1);
		$this->queuePlot(self::MEMBER, $ids[0], 1, 1); // already completed

		$this->assertNull(Certifications::current_plot(self::MEMBER));
	}

	// ---- grade_plot + progress ------------------------------------------

	public function testGradePlotMarksCorrectAndAdvances(): void
	{
		$ids = $this->seedCert(1, ['pulsar' => 1]);
		$setId = $this->queuePlot(self::MEMBER, $ids[0]);

		$res = Certifications::grade_plot(self::MEMBER, 'pulsar', ['type' => 'pulsar']);

		$this->assertTrue($res['correct']);
		$row = $this->row('SELECT completed, is_correct FROM psrsearch_current_certification_set WHERE id = ?', [$setId]);
		$this->assertSame(1, (int) $row['completed']);
		$this->assertSame(1, (int) $row['is_correct']);

		[$correct, $completed] = Certifications::progress(self::MEMBER);
		$this->assertSame(1, $correct);
		$this->assertSame(1, $completed);
	}

	public function testGradePlotMarksIncorrect(): void
	{
		$ids = $this->seedCert(1, ['pulsar' => 1]);
		$setId = $this->queuePlot(self::MEMBER, $ids[0]);

		$res = Certifications::grade_plot(self::MEMBER, 'pulsar', ['type' => 'noise']);

		$this->assertFalse($res['correct']);
		$row = $this->row('SELECT completed, is_correct FROM psrsearch_current_certification_set WHERE id = ?', [$setId]);
		$this->assertSame(1, (int) $row['completed']);
		$this->assertSame(0, (int) $row['is_correct']);
	}

	public function testGradePlotReturnsNullWhenNothingOutstanding(): void
	{
		$this->seedCert(1);
		// no queued plot for this member
		$this->assertNull(Certifications::grade_plot(self::MEMBER, 'pulsar', ['type' => 'pulsar']));
	}

	// ---- finish ----------------------------------------------------------

	public function testFinishPassRecordsScoreAndClearsSet(): void
	{
		$ids = $this->seedCert(10);
		// 8 correct out of 10 completed -> 80% -> pass
		foreach ($ids as $i => $pid) {
			$this->queuePlot(self::MEMBER, $pid, 1, $i < 8 ? 1 : 0);
		}

		$res = Certifications::finish(self::MEMBER, self::CERT_ID);

		$this->assertSame(80, $res['score']);
		$this->assertTrue($res['passed']);
		$this->assertSame(1, $this->countRows('completed_certifications',
			'member_id = ? AND cert_id = ? AND score = 80', [self::MEMBER, self::CERT_ID]),
			'a completion row is recorded with the score');
		$this->assertSame(0, $this->countRows('current_certification_set',
			'member_id = ?', [self::MEMBER]), 'the current set is cleared after finishing');
	}

	public function testFinishFailStillRecordsCompletion(): void
	{
		$ids = $this->seedCert(10);
		foreach ($ids as $i => $pid) {
			$this->queuePlot(self::MEMBER, $pid, 1, $i < 7 ? 1 : 0); // 7/10 = 70%
		}

		$res = Certifications::finish(self::MEMBER, self::CERT_ID);

		$this->assertSame(70, $res['score']);
		$this->assertFalse($res['passed']);
		$this->assertSame(1, $this->countRows('completed_certifications',
			'member_id = ? AND score = 70', [self::MEMBER]),
			'a failed attempt is still recorded (matches the Flask app)');
	}

	// ---- reset -----------------------------------------------------------

	public function testResetClearsSetAndHistory(): void
	{
		$ids = $this->seedCert(3);
		foreach ($ids as $pid) {
			$this->queuePlot(self::MEMBER, $pid, 1, 1);
		}
		$this->insertRow('completed_certifications', [
			'cert_id' => self::CERT_ID, 'member_id' => self::MEMBER, 'score' => 90,
		]);

		Certifications::reset(self::MEMBER);

		$this->assertSame(0, $this->countRows('current_certification_set', 'member_id = ?', [self::MEMBER]));
		$this->assertSame(0, $this->countRows('completed_certifications', 'member_id = ?', [self::MEMBER]));
	}

	// ---- certification_by_type ------------------------------------------

	public function testCertificationByTypeResolvesTheLadder(): void
	{
		$this->seedCert(1);
		$cert = Certifications::certification_by_type(1);
		$this->assertSame('pulsar', $cert['cert_name']);
		$this->assertSame(self::CERT_ID, (int) $cert['id']);
	}

	// ---- mark_certified --------------------------------------------------

	public function testMarkCertifiedSetsStatusAndGrantsRole(): void
	{
		$this->insertRow('members', [
			'member_id' => self::MEMBER, 'user_name' => 'u42', 'member_type' => 3,
			'lastname' => 'Tester', 'firstname' => 'Cert', 'activated' => 1, 'status' => 0,
		]);

		Certifications::mark_certified(self::MEMBER);

		$this->assertSame(2, (int) $this->scalar(
			'SELECT status FROM psrsearch_members WHERE member_id = ?', [self::MEMBER]));
		$this->assertSame(1, $this->countRows('members_roles',
			"member_id = ? AND role = 'psc-certified'", [self::MEMBER]));
	}
}
