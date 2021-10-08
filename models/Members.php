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
	static function to_member_type_id($member_type)
	{
		if ($type == "admin")
		{
			$result = 1;
		}
		else if ($type == "astronomer")
		{
			$result = 2;
		}
		else if ($type == "student")
		{
			$result = 3;
		}
		else if ($type == "teacher")
		{
			$result = 4;
		}
		else if ($type == "mentor")
		{
			$result = 5;
		}
		else
		{
			$result = 0;
		}
	}

	static function to_member_type($member_type_id)
	{
		if ($member_type_id == 1)
		{
			$result = 'admin';
		}
		else if ($member_type_id == 2)
		{
			$result = 'astronomer';
		}
		else if ($member_type_id == 3)
		{
			$result = 'student';
		}
		else if ($member_type_id == 4)
		{
			$result = 'teacher';
		}
		else if ($member_type_id == 5)
		{
			$result = 'mentor';
		}
		else
		{
			$result = 'none';
		}

		return $result;
	}

	static function member($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT member_id, user_name, password, email, member_type, lastname, firstname, activated, login, logout FROM psrsearch_members WHERE member_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($member_id));

                $result = $db->loadAssoc();

		$result['member_type_id'] = $result['member_type'];
 		$result['member_type'] = self::to_member_type( $result['member_type_id'] );

 		return $result;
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

                $type = $db->loadResult();

		$result = self::to_member_type($type);

		return $result;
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

	static function create($user_name, $email, $lastname, $firstname, $member_type)
	{
		if ($user_name == "")
		{
			return false;
		}

		if ($email == "")
		{
			return false;
		}

		if ($lastname == "")
		{
			return false;
		}

		if ($firstname == "")
		{
			return false;
		}

		if ($member_type == 'student')
		{
			$member_type = 3;
		}
		else if ($member_type == 'teacher')
		{
			$member_type = 4;
		}
		else if ($member_type == 'mentor')
		{
			$member_type = 5;
		}
		else if ($member_type == 'astronomer')
		{
			$member_type = 2;
		}
		else if ($member_type == 'admin')
		{
			$member_type = 1;
		}

		if (($member_type < 1) || ($member_type > 5))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		/* @TODO: There should be a unique constraint on user_name, but there are 9 legacy
		   usernames that have duplicates that need to be resolved first
		*/

		$sql = "SELECT member_id FROM psrsearch_members WHERE user_name = ?";

                $db->prepare($sql)->bind( array($user_name) );

		$member_id = $db->loadResult();

		if ($member_id)
		{
			return false;
		}

                $sql = "INSERT INTO psrsearch_members (member_id, user_name, password, email, member_type, lastname, firstname, activated, login, logout) VALUES (NULL, ?, '*', ?, ?, ?, ?, 0, 0, 0)";

                $db->prepare($sql)->bind( array($user_name, $email, $member_type, $lastname, $firstname));

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return($id);
	}




}
