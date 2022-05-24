<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Acls
{
	static function can($member_id, $scope, $id, $action)
    {
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_members_acls WHERE member_id=? AND scope=? AND id=? AND action=?";

        $db->prepare($sql)->bind( array($member_id, $scope, $id, $action));

        $result = $db->loadResult();

        return $result;
	}
      
}