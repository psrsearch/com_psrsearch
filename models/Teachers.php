<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Teachers
{
	static function activate($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql="UPDATE psrsearch_members, psrsearch_teachers SET psrsearch_members.activated=1 WHERE psrsearch_members.member_id=psrsearch_teachers.member_id AND psrsearch_teachers.teacher_id=?";

		$db->prepare($sql)->bind( array($teacher_id));

		$db->execute();

		return;
	}

	static function inactivate($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql="UPDATE psrsearch_members, psrsearch_teachers SET psrsearch_members.activated=0 WHERE psrsearch_members.member_id=psrsearch_teachers.member_id AND psrsearch_teachers.teacher_id=?";

		$db->prepare($sql)->bind( array($teacher_id));

		$db->execute();

		return;
	}

	static function inactivated()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql="SELECT psrsearch_teachers.teacher_id, psrsearch_members.firstname, psrsearch_members.lastname, psrsearch_members.email, psrsearch_schools.schoolname FROM psrsearch_teachers, psrsearch_members,psrsearch_schools WHERE psrsearch_teachers.school_id=psrsearch_schools.school_id AND psrsearch_members.member_id=psrsearch_teachers.member_id AND psrsearch_members.activated=0 ORDER BY psrsearch_members.lastname";

		$db->setQuery($sql);

		return $db->loadAssocList();
	}

	static function activated()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql="SELECT psrsearch_teachers.teacher_id, psrsearch_members.firstname, psrsearch_members.lastname, psrsearch_members.email, psrsearch_schools.schoolname FROM psrsearch_teachers, psrsearch_members, psrsearch_schools WHERE psrsearch_teachers.school_id=psrsearch_schools.school_id AND psrsearch_members.member_id=psrsearch_teachers.member_id AND psrsearch_members.activated=1 ORDER BY psrsearch_members.lastname";

		$db->setQuery($sql);

		return $db->loadAssocList();
	}

	static function member_id($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_teachers AS t WHERE m.member_id = t.member_id AND t.teacher_id=? LIMIT 1";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}

	static function teacher_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT teacher_id FROM psrsearch_teachers WHERE member_id = ?";

		$db->prepare($sql)->bind( array($member_id));

		return $db->loadResult();
	}

	static function teacher($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT teacher_id, school_id, psrsearch_teachers.member_id, teacher_status, sub_test1, sub_test2, email FROM psrsearch_teachers, psrsearch_members WHERE psrsearch_teachers.member_id = psrsearch_members.member_id AND teacher_id = ?";

		$db->prepare($sql)->bind( array($teacher_id) );

		return $db->loadAssoc();
	}

	static function create($member_id, $school_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_teachers (teacher_id, school_id, member_id, teacher_status, sub_test1, sub_test2)  VALUE (NULL, ?, ?, 0, 0, 0)";

		$db->prepare($sql)->bind( array($school_id, $member_id) );

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function teams($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT team_id, team_name FROM psrsearch_teams WHERE teacher_id = ? ORDER BY team_id";
	
        $db->prepare($sql)->bind( array($teacher_id));

        $result = $db->loadAssocList();
	
		return $result;
	}

}
