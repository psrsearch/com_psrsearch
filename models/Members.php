<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Admins.php';
include_once __DIR__ . DS . 'Database.php';

class Members
{
	static function certification_status($member_id)
	{
		$member = self::member($member_id);

		if ($member['member_type'] == 'admin') // admin
		{
			$table = 'psrsearch_admins';
			return 2;
		}
		else if ($member['member_type'] == 'astronomer') // astronomer
		{
			$prefix = 'astro';
			$table = 'psrsearch_astronomers';
			return 2;
		}
		else if ($member['member_type'] == 'student') // students
		{
			$table = 'psrsearch_students';
			$prefix = 'stu';
		}
		else if ($member['member_type'] == 'teacher') // teacher
		{
			$table = 'psrsearch_teachers';
			$prefix = 'teacher';
		}
		else if ($member['member_type'] == 'mentor') // mentors
		{
			$table = 'psrsearch_mentors';
			$prefix = 'mentor';
		}
		else
		{
			var_dump($member);die();
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT ${prefix}_status FROM " . $table . ' WHERE member_id=?';

        $db->prepare($sql)->bind( array($member_id));

        $result = $db->loadResult();
//var_dump($sql);var_dump($result);var_dump($member_id);die();
		return $result;
	}

	static function to_member_type_id($member_type)
	{
		if ($member_type == "admin")
		{
			$result = 1;
		}
		else if ($member_type == "astronomer")
		{
			$result = 2;
		}
		else if ($member_type == "student")
		{
			$result = 3;
		}
		else if ($member_type == "teacher")
		{
			$result = 4;
		}
		else if ($member_type == "mentor")
		{
			$result = 5;
		}
		else
		{
			$result = 0;
		}

		return $result;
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
			$result = 'guest';
		}

		return $result;
	}

        static function _optionInt($options, $key)
	{
		if (isset($options[$key]))
		{
			$value = intval( $options[$key] );

			if ($value == $options[$key])
			{
				return $value;
			}
		}
		
		return null;
	}

	static function set_activated($member_id, $activated)
	{
		if (!is_numeric($member_id) || $member_id  < 0)
		{
			return false;
		}

		if (!is_numeric($activated))
		{
			$activated = $activated ? '1' : '0';
		}

		$db = Models\Database::getPsrsearchDBO();

                $sql = "UPDATE psrsearch_members SET activated = ? WHERE member_id = ?";

                $db->prepare($sql)->bind( array($activated, $member_id));

		$db->execute();

		return;
	}

	static function set_membertype($member_id, $member_type)
	{
		if (!is_numeric($member_id) || $member_id  < 0)
		{
			return false;
		}

		if (!is_numeric($member_type))
		{
			$member_type = self::to_member_type_id($member_type);
		}

		if (! in_array($member_type, array(0,1,2,3,4,5)))
		{
			return false;
		}


		$member = Models\Members::member($member_id);
		$old_member_type = $member['member_type'];
        $new_member_type = self::to_member_type($member_type);
		$db = Models\Database::getPsrsearchDBO();

        $sql = "UPDATE psrsearch_members SET member_type = ? WHERE member_id = ?";

        $db->prepare($sql)->bind( array($member_type, $member_id));

		$db->execute();

		if ($new_member_type == 'admin')
		{
			Models\Admins::add_member($member_id);
		}
		else if ($new_member_type == 'student')
		{
			Models\Students::add_member($member_id);
		}
		else if ($new_member_type == 'mentor')
		{
			Models\Mentors::add_member($member_id);
		}
		else if ($new_member_type == 'astronomer')
		{
			Models\Astronomers::add_member($member_id);
		}
		else if ($new_member_type == 'teacher')
		{
			Models\Teachers::add_member($member_id);
		}

		if ($old_member_type == 'admin')
		{
			Models\Admins::remove_member($member_id);
		}
		else if ($old_member_type == 'student')
		{
			Models\Students::remove_member($member_id);
		}
		else if ($old_member_type == 'mentor')
		{
			Models\Mentors::remove_member($member_id);
		}
		else if ($old_member_type == 'astronomer')
		{
			Models\Astronomers::remove_member($member_id);
		}
		else if ($new_member_type == 'teacher')
		{
			Models\Teachers::remove_member($member_id);
		}


	}

	static function count()
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT COUNT(*) FROM psrsearch_members";

                $db->prepare($sql)->bind( array());

                $result = $db->loadResult();

 		return $result;
	}

	static function all($options)
	{
		$db = Models\Database::getPsrsearchDBO();

		$limit = self::_optionInt($options, 'limit');
		$offset = self::_optionInt($options, 'offset');
		$search = $options['search'];

		if ($limit < 0)
		{
			$limit = 0;
		}
		if ($limit === null)
		{
			$limit = 18446744073709551615;
		}
		if ($offset < 0)
		{
			$offset = 0;
		}
		if ($offset === null)
		{
			$offset = 0;
		}

                $sql = "SELECT m.member_id, user_name, password, email, member_type, lastname, firstname, activated, login, logout, u.user_id FROM psrsearch_members AS m LEFT JOIN  psrsearch_usermap AS u ON u.member_id = m.member_id ";

		if ($search)
		{
			$search = $db->escape($search);

			$sql .= "WHERE CONCAT_WS(' ', firstname, lastname) LIKE '%" . $search . "%' ";
		}

		$sql .= " LIMIT ?,?";

                $db->prepare($sql)->bind( array($offset,$limit));

                $result = $db->loadAssocList();

 		return $result;
	}


	static function member($member_id)
	{
		if (!$member_id)
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT member_id, user_name, password, email, member_type, lastname, firstname, activated, login, logout FROM psrsearch_members WHERE member_id=? LIMIT 1";

        $db->prepare($sql)->bind( array($member_id));

        $result = $db->loadAssoc();

		$result['member_type_id'] = $result['member_type'];
 		$result['member_type'] = self::to_member_type( $result['member_type_id'] );

 		return $result;
	}

	static function unlinked_members($email)
	{
		if (!$email)
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT m.* FROM psrsearch_members AS m LEFT JOIN psrsearch_usermap AS um ON m.member_id=um.member_id WHERE email=? AND user_id IS NULL AND member_type IN (2,3,4,5)";

        $db->prepare($sql)->bind( array($email));

        $result = $db->loadAssocList();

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

		if ($lastname == "" && $firstname == "")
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


	function team($member_id)
	{
		$teacher_id = Models\Teachers::teacher_id($member_id);

		if ($teacher_id)
		{

		}
		$student_id = Models\Students::student_id($member_id);


	}

}
