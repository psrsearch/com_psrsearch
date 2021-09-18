<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class EventLog
{
	static function student_events($student_id)
        {
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT DATE_FORMAT(login, '%M %d, %Y') as date, DATE_FORMAT(login, '%H:%i:%s') as time, TIMEDIFF(logout, login) as duration FROM psrsearch_event_log AS el, psrsearch_students AS s WHERE el.member_id = s.member_id AND s.student_id=? AND login IS NOT NULL";

                $db->prepare($sql)->bind( array($student_id));

                return $db->loadRowList();
        }

	static function member_events($member_id)
        {
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT DATE_FORMAT(login, '%M %d, %Y') as date, DATE_FORMAT(login, '%H:%i:%s') as time, TIMEDIFF(logout, login) as duration FROM psrsearch_event_log WHERE member_id=? AND login IS NOT NULL ORDER BY login DESC";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadRowList();
        }
}
