<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Teams
{
	static function create($team_name, $teacher_id)
	{
		$team_name = trim($team_name);

		if ($team_name == '' || $teacher_id == '')
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_teams (team_name, teacher_id) VALUE (?,?)";
        
		$db->prepare($sql)->bind( array($team_name, $teacher_id) );

		$db->execute();

		$id = $db->insertid();

		return $id;
	}

	static function all()
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT * FROM psrsearch_teams;";

        $db->setQuery($sql);

        return $db->loadAssocList();
	}

	static function student_team_id($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT team_id FROM psrsearch_studentteams WHERE student_id=?";

                $db->prepare($sql)->bind( array($student_id));

                return $db->loadResult();
        }

	static function student_team($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();
	
		$sql = "SELECT t.team_id, t.team_name FROM psrsearch_studentteams AS st, psrsearch_teams AS t WHERE t.team_id=st.team_id AND student_id=?";

		$db->prepare($sql)->bind( array($student_id));
	
		return $db->loadAssocList();
	}

	static function team_name($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT team_name FROM psrsearch_teams WHERE team_id=?;";

        $db->prepare($sql)->bind( array($team_id));

        return $db->loadResult();
	}

	static function members($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT s.student_id, rank, m.member_id, user_name, email, lastname, firstname, sub_test1, sub_test2, stu_status, m.activated FROM psrsearch_studentteams AS st, psrsearch_students AS s, psrsearch_members AS m WHERE m.member_id = s.member_id AND st.student_id = s.student_id AND st.team_id=?";

                $db->prepare($sql)->bind( array($team_id));

                return $db->loadAssocList();
	}

	static function teams_teacher_of($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT team_id, team_name FROM psrsearch_teams WHERE teacher_id = ? ORDER BY team_id";
	
                $db->prepare($sql)->bind( array($teacher_id));

                $result = $db->loadAssocList();

		return $result;

	}

	static function teacher_default_team($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT team_id, team_name FROM psrsearch_teams WHERE teacher_id = ? ORDER BY team_id LIMIT 1";
	
                $db->prepare($sql)->bind( array($teacher_id));

                $result = $db->loadAssocList();

		if ($result == array())
		{
			return false;
		}

		return $result[0];
	}

	static function teacher_id($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT teacher_id FROM psrsearch_teams WHERE team_id = ?";

                $db->prepare($sql)->bind( array($team_id) );

                $result = $db->loadResult();

		return $result;
	}

	static function inactivated_member_count($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

   		$sql = "SELECT COUNT(*) FROM psrsearch_studentteams AS st, psrsearch_students AS s, psrsearch_members AS m WHERE st.student_id=s.student_id AND s.member_id=m.member_id AND st.team_id = ? AND m.activated = 0";

        	$db->prepare($sql)->bind( array($team_id) );
        	$result = $db->loadResult();

		return $result;
	}

	static function activated_member_count($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

   		$sql = "SELECT COUNT(*) FROM psrsearch_studentteams AS st, psrsearch_students AS s, psrsearch_members AS m WHERE st.student_id=s.student_id AND s.member_id=m.member_id AND st.team_id = ? AND m.activated = 1";

        	$db->prepare($sql)->bind( array($team_id) );
        	$result = $db->loadResult();

		return $result;
	}

	static function school_teams($school_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT team_id, team_name FROM psrsearch_teams, psrsearch_schools, psrsearch_teachers WHERE psrsearch_schools.school_id=psrsearch_teachers.school_id AND psrsearch_schools.school_id = ? AND psrsearch_teachers.teacher_id=psrsearch_teams.teacher_id";

                $db->prepare($sql)->bind( array($school_id));

                $result = $db->loadAssocList();

		return $result;
	}

	static function add_student($team_id, $student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_studentteams (studentteam_id, student_id, team_id, leader) VALUES (NULL, ?, ?, 0)";

        $db->prepare($sql)->bind( array($student_id, $team_id));

		$db->execute();

		$id = $db->insertid();

		return $id;
	}

	static function remove_student($team_id, $student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "DELETE FROM psrsearch_studentteams WHERE team_id=? AND student_id=?";

                $db->prepare($sql)->bind( array($team_id, $student_id));

		$db->execute();

	}
}
