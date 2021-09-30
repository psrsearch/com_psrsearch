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

                $sql = "SELECT * FROM psrsearch_schools;";

                $db->setQuery($sql);

                return $db->loadAssocList();
	}

	static function create($schoolname, $address)
	{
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
}
