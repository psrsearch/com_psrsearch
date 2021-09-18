<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Students
{
	static function student($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT firstname, lastname FROM psrsearch_members AS m, psrsearch_students AS s WHERE m.member_id = s.member_id AND s.student_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($student_id));

                return $db->loadAssoc();
	}

	static function member_id($student_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_students AS s WHERE m.member_id = s.member_id AND s.student_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($student_id));

                return $db->loadResult();
	}

	static function student_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT student_id FROM psrsearch_students WHERE member_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}
}
