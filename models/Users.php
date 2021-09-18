<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Users
{
	static function member_id($user_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT member_id FROM psrsearch_users WHERE user_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($user_id));

                return $db->loadResult();
	}
}
