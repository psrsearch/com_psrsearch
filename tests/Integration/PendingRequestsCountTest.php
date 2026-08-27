<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Requests;

/**
 * Tests for Requests::pending_requests_count() (F18).
 *
 * Contract: return the number of OPEN (state=1) requests per category as
 *   ['role' => N, 'survey' => N, 'team' => N]
 * counting only pending requests and ignoring resolved (state=0) ones.
 *
 * The original implementation never called setQuery() (so loadAssocList()
 * returned the driver's previous result) and then iterated the row list by
 * numeric index, so it always returned all-zeros regardless of the data.
 */
class PendingRequestsCountTest extends DatabaseTestCase
{
	private function addRequest(string $category, int $state): void
	{
		$this->insertRow('requests', [
			'category'  => $category,
			'type'      => 'member',
			'target_id' => 1,
			'member_id' => 1,
			'state'     => $state,
		]);
	}

	public function testCountsOnlyPendingPerCategory(): void
	{
		// pending (state=1)
		$this->addRequest('role', 1);
		$this->addRequest('survey', 1);
		$this->addRequest('survey', 1);
		$this->addRequest('team', 1);
		$this->addRequest('team', 1);
		$this->addRequest('team', 1);
		// resolved (state=0) — must NOT be counted
		$this->addRequest('role', 0);
		$this->addRequest('survey', 0);

		$counts = Requests::pending_requests_count();

		$this->assertSame(1, (int) $counts['role']);
		$this->assertSame(2, (int) $counts['survey']);
		$this->assertSame(3, (int) $counts['team']);
	}

	public function testAllZeroWhenNoPending(): void
	{
		$this->addRequest('role', 0);
		$this->addRequest('team', 0);

		$counts = Requests::pending_requests_count();

		$this->assertSame(['role'=>0, 'survey'=>0, 'team'=>0],
			array_map('intval', $counts));
	}

	public function testKeysAlwaysPresent(): void
	{
		$counts = Requests::pending_requests_count();
		$this->assertArrayHasKey('role', $counts);
		$this->assertArrayHasKey('survey', $counts);
		$this->assertArrayHasKey('team', $counts);
	}
}
