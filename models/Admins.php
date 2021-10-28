<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Admins
{
	static function member_id($admin_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_admins AS a WHERE m.member_id = a.member_id AND a.admin_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($astro_id));

                return $db->loadResult();
	}

	static function admin_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT admin_id FROM psrsearch_admins WHERE member_id = ?";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

        static function add_member($member_id)
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql = "INSERT INTO psrsearch_admins (admin_id, member_id)  VALUE (NULL, ?)";

                $db->prepare($sql)->bind( array($member_id) );

                $db->execute();

                $id = $db->insertid();

                if ($id < 1)
                {
                        return false;
                }

                return $id;
        }

        static function remove_member($member_id)
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql = "DELETE FROM psrsearch_admins WHERE member_id = ?";

                $db->prepare($sql)->bind( array($member_id) );

                $db->execute();
        }
}
