<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Requests
{
	static function cancel_request($category, $type, $target_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_requests set modified=NOW(),modified_by=0, state=0, action='cancelled' WHERE state=1 AND category=? AND type=? AND target_id<=>? AND member_id=?";

		$db->prepare($sql)->bind( array($category,$type,$target_id,$member_id) );

		$db->execute();

		return $db->affectedRows();
	}

	static function accept_request($category, $type, $target_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_requests set modified=NOW(),modified_by=0, state=0, action='accepted' WHERE state=1 AND category=? AND type=? AND target_id<=>? AND member_id=?";
		$db->prepare($sql)->bind( array($category,$type,$target_id,$member_id) );

		$db->execute();
	}
	
	static function make_request($category, $type, $target_id, $member_id, $comment)
	{
		$db = Models\Database::getPsrsearchDBO();

		self::cancel_request($category,$type,$target_id,$member_id);

		$comment = trim($comment);

		$sql = "INSERT INTO psrsearch_requests (id, category, type, target_id, member_id, comment, created, created_by, modified, modified_by, state, action) VALUES (NULL, ?, ?, ?, ?, ?, NOW(), ?, NOW(), ?, 1, NULL)";

		$db->prepare($sql)->bind( array($category, $type, $target_id, $member_id, $comment, $member_id, $member_id) );

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function pending_requests($category = null, $type = null, $target_id = null, $member_id = null)
	{
		return self::requests($category, $type, $target_id, $member_id, 1);
	}

	static function requests($category = null, $type = null, $target_id = null, $member_id = null, $state = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = "SELECT * FROM psrsearch_requests WHERE 1 ";
		
		if ($category !== null)
		{
			$sql .= "AND category=? ";
			$binds[] = $category;
		}
		
		if ($type !== null)
		{
			$sql .= "AND type=? ";
			$binds[] = $type;
		}

		if ($target_id !== null)
		{
			$sql .= "AND target_id=? ";
			$binds[] = $target_id;
		}

		if ($member_id !== null)
		{
			$sql .= "AND member_id=? ";
			$binds[] = $member_id;
		}

		if ($state !== null)
		{
			$sql .= "AND state=? ";
			$binds[] = $state;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadAssocList();

		return $result;
	}
}
