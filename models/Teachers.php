<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Teachers
{
	static function member_id($teacher_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_teachers AS t WHERE m.member_id = t.member_id AND t.teacher_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($teacher_id));

                return $db->loadResult();
	}
}
