<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Certifications;

/**
 * Integration tests for the decoupled certification ladder
 * (models/Certifications.php: member_rung, next_certification,
 * is_fully_certified, create/save/reorder_certifications).
 *
 * The ladder sequence is driven by `sort_order` (falling back to cert_type
 * then id), while the granted level (`cert_type`) and the `required` flag are
 * independent editable fields. Two properties matter:
 *
 *   1. Equivalence — with today's data (sort_order == cert_type == id,
 *      contiguous 1..N, all required), progression is byte-for-byte identical
 *      to the legacy "max passed cert_id / level+1 / level>=N" logic.
 *   2. Decoupling — reordering (sort_order) or flagging levels optional
 *      (required=0) changes the sequence/ceiling without touching ids.
 */
class CertificationLadderTest extends DatabaseTestCase
{
	private const MEMBER = 7;

	/** Insert a certification row; sort_order/required optional. */
	private function cert(int $id, int $type, ?int $sort = null, int $required = 1, string $name = null): void
	{
		$this->insertRow('certifications', [
			'id' => $id,
			'cert_type' => $type,
			'sort_order' => $sort,
			'required' => $required,
			'cert_name' => $name ?? "cert{$id}",
			'cert_title' => "Level {$type}",
			'cert_description' => 'desc',
		]);
	}

	/** Record that a member passed (or failed) a certification. */
	private function completed(int $certId, int $score, int $member = self::MEMBER): void
	{
		$this->insertRow('completed_certifications', [
			'cert_id' => $certId, 'member_id' => $member, 'score' => $score,
			'date' => '2026-01-01 00:00:00',
		]);
	}

	/** The canonical 5-level, contiguous, all-required ladder (today's prod shape). */
	private function seedLegacyLadder(): void
	{
		for ($i = 1; $i <= 5; $i++) {
			$this->cert($i, $i, $i, 1);
		}
	}

	// ---- member_rung -----------------------------------------------------

	public function testRungZeroWithNoPasses(): void
	{
		$this->seedLegacyLadder();
		$this->assertSame(0, Certifications::member_rung(self::MEMBER));
	}

	public function testRungIsHighestPassingLevel(): void
	{
		$this->seedLegacyLadder();
		$this->completed(1, 100);
		$this->completed(2, 90);
		$this->completed(3, 50); // failed — must not count
		$this->assertSame(2, Certifications::member_rung(self::MEMBER));
	}

	public function testFailingScoresDoNotCount(): void
	{
		$this->seedLegacyLadder();
		$this->completed(1, 79); // just under the 80 pass mark
		$this->assertSame(0, Certifications::member_rung(self::MEMBER));
	}

	// ---- next_certification (equivalence with legacy level+1) ------------

	public function testNextIsFirstLevelWhenNothingPassed(): void
	{
		$this->seedLegacyLadder();
		$next = Certifications::next_certification(self::MEMBER);
		$this->assertSame(1, (int) $next['id']);
	}

	public function testNextFollowsHighestPass(): void
	{
		$this->seedLegacyLadder();
		$this->completed(1, 100);
		$this->completed(2, 100);
		$this->completed(3, 100);
		$next = Certifications::next_certification(self::MEMBER);
		$this->assertSame(4, (int) $next['id'], 'next rung after passing 1-3 is level 4');
	}

	public function testNextIsNullWhenLadderCleared(): void
	{
		$this->seedLegacyLadder();
		for ($i = 1; $i <= 5; $i++) {
			$this->completed($i, 100);
		}
		$this->assertNull(Certifications::next_certification(self::MEMBER));
	}

	// ---- is_fully_certified (equivalence with legacy level>=5) -----------

	public function testNotCertifiedPartway(): void
	{
		$this->seedLegacyLadder();
		$this->completed(1, 100);
		$this->completed(2, 100);
		$this->assertFalse(Certifications::is_fully_certified(self::MEMBER));
	}

	public function testCertifiedWhenAllRequiredPassed(): void
	{
		$this->seedLegacyLadder();
		for ($i = 1; $i <= 5; $i++) {
			$this->completed($i, 100);
		}
		$this->assertTrue(Certifications::is_fully_certified(self::MEMBER));
	}

	public function testFreshMemberIsNotCertified(): void
	{
		$this->seedLegacyLadder();
		$this->assertFalse(Certifications::is_fully_certified(self::MEMBER));
	}

	// ---- decoupling: sort_order drives sequence, not id ------------------

	public function testReorderChangesTheSequence(): void
	{
		// Ids 1..3, but sort_order reversed: the ladder is 3, 2, 1.
		$this->cert(1, 1, 3, 1);
		$this->cert(2, 2, 2, 1);
		$this->cert(3, 3, 1, 1);

		// Nothing passed → next is the lowest sort_order, i.e. id 3.
		$next = Certifications::next_certification(self::MEMBER);
		$this->assertSame(3, (int) $next['id'], 'lowest sort_order comes first regardless of id');

		// Pass that one (id 3, rung 1) → next is sort_order 2, i.e. id 2.
		$this->completed(3, 100);
		$next = Certifications::next_certification(self::MEMBER);
		$this->assertSame(2, (int) $next['id']);
	}

	// ---- required grandfather rule ---------------------------------------

	public function testOptionalLevelAboveTopDoesNotBlockCertification(): void
	{
		$this->seedLegacyLadder();
		// Append an OPTIONAL level 6 above the current max.
		$this->cert(6, 6, 6, /* required */ 0);

		for ($i = 1; $i <= 5; $i++) {
			$this->completed($i, 100);
		}
		// Passed all required (1..5); the optional 6 must not un-certify them.
		$this->assertTrue(Certifications::is_fully_certified(self::MEMBER));
		// ...but it is still offered as the next thing to attempt.
		$next = Certifications::next_certification(self::MEMBER);
		$this->assertSame(6, (int) $next['id']);
	}

	public function testRequiredLevelAboveTopReopensCertification(): void
	{
		$this->seedLegacyLadder();
		// Append a REQUIRED level 6 above the current max ("make everyone do it").
		$this->cert(6, 6, 6, /* required */ 1);

		for ($i = 1; $i <= 5; $i++) {
			$this->completed($i, 100);
		}
		$this->assertFalse(Certifications::is_fully_certified(self::MEMBER), 'a new required top level re-opens certification');
		$next = Certifications::next_certification(self::MEMBER);
		$this->assertSame(6, (int) $next['id']);
	}

	// ---- admin CRUD: create / save / reorder -----------------------------

	public function testCreateAppendsAboveTheCurrentMax(): void
	{
		$this->seedLegacyLadder();
		$id = Certifications::create_certification(['cert_name' => 'newbie', 'cert_title' => 'New Level']);

		$row = Certifications::certification($id);
		$this->assertSame(6, (int) $row['cert_type'], 'granted level defaults to max+1');
		$this->assertSame(6, (int) $row['sort_order'], 'sort_order defaults to max+1');
		$this->assertSame(1, (int) $row['required'], 'new levels default to required');
	}

	public function testSaveCertificationEditsGrantedLevelAndRequired(): void
	{
		$this->cert(1, 1, 1, 1);
		Certifications::save_certification(1, ['cert_type' => 9, 'required' => 0, 'cert_title' => 'Renamed']);

		$row = Certifications::certification(1);
		$this->assertSame(9, (int) $row['cert_type']);
		$this->assertSame(0, (int) $row['required']);
		$this->assertSame('Renamed', $row['cert_title']);
	}

	public function testReorderRewritesSortOrderByPosition(): void
	{
		$this->cert(1, 1, 1, 1);
		$this->cert(2, 2, 2, 1);
		$this->cert(3, 3, 3, 1);

		// New order: 3, 1, 2.
		Certifications::reorder_certifications([3, 1, 2]);

		$this->assertSame(1, (int) Certifications::certification(3)['sort_order']);
		$this->assertSame(2, (int) Certifications::certification(1)['sort_order']);
		$this->assertSame(3, (int) Certifications::certification(2)['sort_order']);
	}

	public function testWithCountsOrdersByLadderNotId(): void
	{
		$this->cert(1, 1, 3, 1);
		$this->cert(2, 2, 1, 1);
		$this->cert(3, 3, 2, 1);

		$rows = Certifications::certifications_with_counts();
		$ids  = array_map(fn($r) => (int) $r['id'], $rows);
		$this->assertSame([2, 3, 1], $ids, 'ordered by sort_order (2,3,1), not id');
	}
}
