<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\EventLog;

/**
 * Tests for EventLog session-end writes (F20).
 *
 *  - logout($event_id, $mysqldate) set logout=? but bound $mysqldata (a typo,
 *    undefined -> NULL), so it wrote logout=NULL, and it called loadResult()
 *    on an UPDATE. Fixed to bind $mysqldate and execute().
 *  - last_seen($event_id, $phpdate, $mysqldate) already binds correctly (it is
 *    what actually maintains the logout/last-seen column on every page load);
 *    this pins its behaviour while its loadResult() is switched to execute().
 */
class EventLogLogoutTest extends DatabaseTestCase
{
	private function seedEvent(): int
	{
		return $this->insertRow('event_log', [
			'member_id' => 1,
			'event'     => 0,
			'loggedtime'=> 0,
			'login'     => '2026-01-01 12:00:00',
			// logout omitted -> NULL
		]);
	}

	private function logoutOf(int $eventId): ?string
	{
		return $this->scalar('SELECT logout FROM psrsearch_event_log WHERE event_id=?', [$eventId]);
	}

	public function testLogoutStampsTheLogoutColumn(): void
	{
		$id = $this->seedEvent();
		$this->assertNull($this->logoutOf($id), 'precondition: logout starts NULL');

		EventLog::logout($id, '2026-01-01 12:34:56');

		$this->assertSame('2026-01-01 12:34:56', $this->logoutOf($id),
			'logout() must stamp the passed date, not NULL');
	}

	public function testLastSeenUpdatesEventAndLogout(): void
	{
		$id = $this->seedEvent();

		EventLog::last_seen($id, 42, '2026-01-01 13:00:00');

		$row = $this->row('SELECT event, logout FROM psrsearch_event_log WHERE event_id=?', [$id]);
		$this->assertSame(42, (int) $row['event']);
		$this->assertSame('2026-01-01 13:00:00', $row['logout']);
	}
}
