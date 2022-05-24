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
	static function in_role($member_id, $role)
    {
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_members_roles WHERE member_id=? AND role=?";

        $db->prepare($sql)->bind( array($member_id, $role));

        $result = $db->loadResult();

        return $result;
	}
      
}