<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Requests;

/**
 * F30: team_requests() had "AND COLESCE(r.target_id,0)=?" (typo for COALESCE)
 * in the target_id branch — an unknown SQL function, so supplying a target_id
 * raised a database error. This pins that a target_id filter builds valid SQL.
 */
class RequestsTeamRequestsTest extends DatabaseTestCase
{
	public function testTargetIdFilterBuildsValidSql(): void
	{
		// target_id=5 exercises the (previously COLESCE) branch. No seeding is
		// needed — an empty result is fine; the point is that the SQL is valid.
		$rows = Requests::team_requests(null, null, 5);
		$this->assertIsArray($rows);
	}
}
