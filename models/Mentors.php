<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Mentors
{
	static function member_id($mentor_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_mentors AS m WHERE m.member_id = m.member_id AND a.mentor_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($mentor_id));

                return $db->loadResult();
	}

	static function mentor_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT mentor_id FROM psrsearch_mentors WHERE member_id = ?";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

        static function create($member_id)
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql = "INSERT INTO psrsearch_mentors (mentor_id, member_id)  VALUE (NULL, ?)";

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
