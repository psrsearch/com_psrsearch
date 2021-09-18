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

                $sql = "SELECT s.student_id, rank, m.member_id, user_name, email, lastname, firstname, sub_test1, sub_test2, stu_status FROM psrsearch_studentteams AS st, psrsearch_students AS s, psrsearch_members AS m WHERE m.member_id = s.member_id AND st.student_id = s.student_id AND st.team_id=?";

                $db->prepare($sql)->bind( array($team_id));

                return $db->loadAssocList();
	}
}
