<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Members
{
	static function member($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT firstname, lastname, user_name, member_type FROM psrsearch_members WHERE member_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadAssoc();
	}

	static function member_id($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_students AS s WHERE m.member_id = s.member_id AND s.student_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($student_id));

                return $db->loadResult();
	}

	static function member_type($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT member_type FROM psrsearch_members WHERE member_id =? LIMIT 1";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

	static function login($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "UPDATE members SET login=1 WHERE member_id = ?;";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

	static function logout($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "UPDATE members SET login=0 WHERE member_id = ?;";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

}
