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

	static function log($event_id, $member_id, $event, $loggedtime, $login, $logout)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_event_log (event_id, member_id, event, loggedtime, login, logout) VALUES (?, ?, ?, ?, ?, ?);";

                $db->prepare($sql)->bind( array($event_id, $member_id, $event, $loggedtime, $login, $logout) );

                $db->execute();

                $id = $db->insertid();

                return $id;
	}

	static function last_event($member_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT event_id FROM psrsearch_event_log WHERE member_id=? ORDER BY event_id DESC LIMIT 1";

                $db->prepare($sql)->bind( array($member_id) );

                return $db->loadResult();
	}

	static function logout($event_id, $mysqldate)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_event_log SET logout=? WHERE event_id = ?";

                $db->prepare($sql)->bind( array($mysqldata, $event_id) );

                return $db->loadResult();
	}

        static function last_seen($event_id, $phpdate, $mysqldate)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_event_log SET event=?, logout=? WHERE event_id = ?";

                $db->prepare($sql)->bind( array($phpdate, $mysqldate, $event_id) );

                return $db->loadResult();
	}
}
