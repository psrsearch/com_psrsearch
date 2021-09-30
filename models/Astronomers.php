<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Astronomers
{
	static function member_id($astronomer_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_astronomers AS a WHERE m.member_id = a.member_id AND a.astronomer_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($astronomer_id));

                return $db->loadResult();
	}

	static function astronomer_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT astronomer_id FROM psrsearch_astronomers WHERE member_id = ?";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

        static function create($member_id)
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql = "INSERT INTO psrsearch_astronomers (astro_id, member_id)  VALUE (NULL, ?)";

                $db->prepare($sql)->bind( array($member_id) );

                $db->execute();

                $id = $db->insertid();

                if ($id < 1)
                {
                        return false;
                }

                return $id;
        }
}
