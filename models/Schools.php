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

        $sql = "SELECT * FROM psrsearch_schools ORDER BY schoolname;";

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

		$sql = 	"SELECT s.* FROM psrsearch_schools AS s WHERE s.school_id=?;";

		$db->prepare($sql)->bind( array($school_id) );

		$result = $db->loadAssoc();

		return $result;
	}
}
