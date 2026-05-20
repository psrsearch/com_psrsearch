<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';



  

class Schools
{
	static function all()
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT s.*, COUNT(team_id) AS team_count, GROUP_CONCAT(team_id) AS team_ids FROM psrsearch_schools AS s LEFT JOIN psrsearch_teams AS t ON s.school_id=t.school_id GROUP BY s.school_id ORDER BY schoolname;";

		$sql = "SELECT s.*,team_count,team_ids,member_count FROM psrsearch_schools AS s LEFT JOIN
		(SELECT s.school_id,count(team_id) AS team_count, GROUP_CONCAT(Team_id) AS team_ids FROM psrsearch_schools AS s LEFT JOIN psrsearch_teams AS t ON s.school_id=t.school_id GROUP BY s.school_id HAVING COUNT(team_id)) AS st ON s.school_id=st.school_id LEFT JOIN  
		(SELECT s.school_id,count(member_id) AS member_count FROM psrsearch_schools AS s LEFT JOIN psrsearch_members AS m ON s.school_id=m.school_id GROUP BY s.school_id HAVING COUNT(member_id)) AS sm
		ON sm.school_id=s.school_id;";

		$db->setQuery($sql);

        return $db->loadAssocList();
	}

	static function all_with_teams()
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT s.* FROM psrsearch_schools AS s, psrsearch_teams AS t WHERE t.school_id=s.school_id GROUP BY s.school_id ORDER BY schoolname;";

        $db->setQuery($sql);

        $result = $db->loadAssocList();

		return $result;
	}

	static function create($schoolname, $address)
	{
		if (($schoolname == '') || ($address == ''))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_schools (school_id, schoolname, address) VALUE (NULL, ?, ?)";

        $db->prepare($sql)->bind( array($schoolname, $address) );

        $db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function school_from_team($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = 	"SELECT s.school_id,s.schoolname,s.address " .
					"FROM psrsearch_schools AS s, psrsearch_teams AS t " .
					"WHERE s.school_id=t.school_id AND m.team_id=? LIMIT 1";

		$db->prepare($sql)->bind( array($team_id) );

		$result = $db->loadAssoc();

		return $result;
	}

	static function school($school_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT s.*, COUNT(team_id) AS team_count, GROUP_CONCAT(team_id) AS team_ids FROM psrsearch_schools AS s LEFT JOIN psrsearch_teams AS t ON s.school_id=t.school_id WHERE s.school_id=? GROUP BY s.school_id";

		$db->prepare($sql)->bind( array($school_id) );

		$result = $db->loadAssoc();

		return $result;
	}

	static function delete($school_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$school = self::school($school_id);

		if ($school['team_count'] <= 0)
		{
			$sql = 	"DELETE FROM psrsearch_schools WHERE school_id=?";

			$db->prepare($sql)->bind( array($school_id) );
		
			$result = $db->execute();

			if ($result)
			{
				return $school;
			}

			return false;
		}

		return false;
	}
}
