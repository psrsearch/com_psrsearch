<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Students
{
	static function student($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT firstname, lastname FROM psrsearch_members AS m, psrsearch_students AS s WHERE m.member_id = s.member_id AND s.student_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($student_id));

                return $db->loadAssoc();
	}

	static function member_id($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_students AS s WHERE m.member_id = s.member_id AND s.student_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($student_id));

                return $db->loadResult();
	}

	static function student_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT student_id FROM psrsearch_students WHERE member_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

	static function create($member_id, $school_id, $rank)
	{
		$db = Models\Database::getPsrsearchDBO();

		if ($rank == "middleschool" || $rank == "middle school")
		{
			$rank = 5;
		}
		else if ($rank == "freshman")
		{
			$rank = 1;
		}
		else if ($rank == "sophomore")
		{
			$rank = 2;
		}
		else if ($rank == "junior")
		{
			$rank = 3;
		}
		else if ($rank == "senior")
		{
			$rank = 4;
		}

		if (!in_array($rank, array(1,2,3,4,5)))
		{
			return false;
		}

		if ($member_id < 1)
		{
			return false;
		}

		if ($school_id < 1)
		{
			return false;
		}

                $sql = "INSERT INTO psrsearch_students (student_id, rank, school_id, member_id, stu_status, sub_test1, sub_test2) VALUE (NULL, ?, ?, ?, 0, 0, 0)";

                $db->prepare($sql)->bind( array($rank, $school_id, $member_id) );

		$db->execute();

 		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}
		
                return $id;
	}

	static function teams($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT t.team_id, t.team_name FROM psrsearch_teams AS t, psrsearch_studentteams AS st WHERE st.student_id=? AND t.team_id=st.team_id ORDER BY team_id";
	
        $db->prepare($sql)->bind( array($student_id));

        $result = $db->loadAssocList();
	
		return $result;
	}


}
