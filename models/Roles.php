<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Roles
{
    static function roles($member_id)
    {
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT role FROM psrsearch_members_roles WHERE member_id=?";

        $db->prepare($sql)->bind( array($member_id));

        $result = $db->loadColumn();

        if (!$result)
        {
            $result = array();
        }

        return $result;
    }

	static function in_role($member_id, $role)
    {
        if (!$role)
        {
            return array();
        }

        if (!is_array($role))
        {
            $role = array($role);
        }

        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_members_roles WHERE member_id=? AND ";

        foreach($role AS &$r)
        {
            $r= $db->Quote($r);
        }
        
        $sql .= "role IN (" . implode(',', $role) . ")";

        $db->prepare($sql)->bind( array($member_id));

        $result = $db->loadResult();

        return $result;
	}

    static function add_to_role($member_id, $role)
    {
        $db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT IGNORE INTO psrsearch_members_roles (member_id,`role`) VALUE (?,?)";

        $db->prepare($sql)->bind( array($member_id, $role));

        $result = $db->loadResult();

        return true;
    }
      
    static function remove_from_role($member_id, $role)
    {
        $db = Models\Database::getPsrsearchDBO();

		$sql = "DELETE FROM psrsearch_members_roles WHERE member_id=? AND role=?";

        $db->prepare($sql)->bind( array($member_id, $role));

        $result = $db->loadResult();

        return true;
    }

    static function admins()
	{
		$db = Models\Database::getPsrsearchDBO();

       	$sql = "SELECT m.* FROM psrsearch_members_roles AS mr, psrsearch_members AS m where mr.member_id=m.member_id AND mr.role='admin'";

	    $db->prepare($sql);
		$result = $db->loadAssocList();

        return $result;
	}

}