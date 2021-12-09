<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Usermap
{
	static function member_id($user_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT member_id FROM psrsearch_usermap WHERE user_id=? LIMIT 1";

        $db->prepare($sql)->bind( array($user_id));

        return $db->loadResult();
	}

	static function create($member_id, $user_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "INSERT INTO psrsearch_usermap (user_id, member_id) VALUE (?, ?)";

        $db->prepare($sql)->bind( array($user_id, $member_id));

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function autolink_student($user_id, $team_id)
	{
		return false;

		$user = User::getInstance($user_id);
	}

	static function autolink_teacher($user_id, $school_id)
	{
		return false;

		$user = User::getInstance($user_id);

	}

}
