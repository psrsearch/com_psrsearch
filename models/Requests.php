<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Requests
{
	static function cancel_request_id($request_id, $actor_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_requests set modified=NOW(),modified_by=0, state=0, action='cancelled', modified_by=? WHERE id=?";

		$db->prepare($sql)->bind( array($actor_id, $request_id) );

		$db->execute();

		return true;
	}

	static function reject_request_id($request_id, $actor_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_requests set modified=NOW(), state=0, action='rejected', modified_by=? WHERE id=?";

		$db->prepare($sql)->bind( array($actor_id, $request_id) );

		$db->execute();

		return true;
	}

	static function accept_request_id($request_id, $actor_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_requests set modified=NOW(),modified_by=0, state=0, action='accepted', modified_by=? WHERE id=?";

		$db->prepare($sql)->bind( array($actor_id, $request_id) );

		$db->execute();

		return true;
	}

	static function cancel_request($category, $type, $target_id, $member_id, $actor_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_requests set modified=NOW(),modified_by=?, state=0, action='cancelled' WHERE state=1 AND category=? AND type=? AND target_id<=>? AND member_id=?";

		$db->prepare($sql)->bind( array($actor_id,$category,$type,$target_id,$member_id) );

		$db->execute();

		return $db->affectedRows();
	}

	static function accept_request($category, $type, $target_id, $member_id, $actor_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_requests set modified=NOW(),modified_by=?, state=0, action='accepted' WHERE state=1 AND category=? AND type=? AND target_id<=>? AND member_id=?";
		$db->prepare($sql)->bind( array($actor_id, $category,$type,$target_id,$member_id) );

		$db->execute();
	}
	
	static function make_request($category, $type, $target_id, $member_id, $comment, $actor_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		self::cancel_request($category,$type,$target_id,$member_id, $actor_id);

		$comment = trim($comment);

		$sql = "INSERT INTO psrsearch_requests (id, category, type, target_id, member_id, comment, created, created_by, modified, modified_by, state, action) VALUES (NULL, ?, ?, ?, ?, ?, NOW(), ?, NOW(), ?, 1, NULL)";

		$db->prepare($sql)->bind( array($category, $type, $target_id, $member_id, $comment, $actor_id, $actor_id) );

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function pending_requests($category = null, $type = null, $target_id = null, $member_id = null)
	{
		return self::requests($category, $type, $target_id, $member_id, 1);
	}

	static function requests($category = null, $type = null, $target_id = null, $member_id = null, $state = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = "SELECT r.*, m.firstname AS firstname, m.lastname AS lastname, " . 
				" m.email AS email, TRIM(CONCAT(m.firstname, ' ', m.lastname)) AS name, " . 
				" mb.email AS mb_email, TRIM(CONCAT(mb.firstname, ' ', mb.lastname)) AS mb_name, " . 
				" cb.email AS cb_email, TRIM(CONCAT(cb.firstname, ' ', cb.lastname)) AS cb_name " . 
				" FROM psrsearch_requests AS r LEFT JOIN psrsearch_members AS m ON r.member_id=m.member_id " . 
				" LEFT JOIN psrsearch_members AS mb ON r.modified_by=mb.member_id " . 
				" LEFT JOIN psrsearch_members AS cb ON r.created_by=cb.member_id  " . 
				" WHERE 1 ";
		
		if ($category !== null)
		{
			$sql .= "AND category=? ";
			$binds[] = $category;
		}
		
		if ($type !== null)
		{
			$sql .= "AND type=? ";
			$binds[] = $type;
		}

		if ($target_id !== null)
		{
			$sql .= "AND COALESCE(target_id,0)=? ";
			$binds[] = $target_id;
		}

		if ($member_id !== null)
		{
			$sql .= "AND r.member_id=? ";
			$binds[] = $member_id;
		}

		if ($state !== null)
		{
			$sql .= "AND state=? ";
			$binds[] = $state;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadAssocList();

		return $result;
	}

	static function team_requests($request_id = null, $type = null, $target_id = null, $member_id = null, $state = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = "SELECT r.*, t.*, " . 
				" m.email AS email, TRIM(CONCAT(m.firstname, ' ', m.lastname)) AS name, " . 
				" mb.email AS mb_email, TRIM(CONCAT(mb.firstname, ' ', mb.lastname)) AS mb_name, " . 
				" cb.email AS cb_email, TRIM(CONCAT(cb.firstname, ' ', cb.lastname)) AS cb_name " . 
				" FROM psrsearch_requests AS r LEFT JOIN psrsearch_members AS m ON r.member_id=m.member_id " . 
				" LEFT JOIN psrsearch_members AS mb ON r.modified_by=mb.member_id " . 
				" LEFT JOIN psrsearch_members AS cb ON r.created_by=cb.member_id  " . 
				" LEFT JOIN psrsearch_teams AS t ON COALESCE(r.target_id,0)=t.team_id " .
				" WHERE category='team'";
		
		if ($request_id != null)
		{
			$sql .= "AND r.id=? ";
			$binds[] = $request_id;
		}
		
		if ($type !== null)
		{
			$sql .= "AND r.type=? ";
			$binds[] = $type;
		}

		if ($target_id !== null)
		{
			$sql .= "AND COALESCE(r.target_id,0)=? ";
			$binds[] = $target_id;
		}

		if ($member_id !== null)
		{
			$sql .= "AND r.member_id=? ";
			$binds[] = $member_id;
		}

		if ($state !== null)
		{
			$sql .= "AND r.state=? ";
			$binds[] = $state;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadAssocList();

		return $result;
	}

	static function survey_requests($request_id = null, $type = null, $target_id = null, $member_id = null, $state = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		$binds = array();

		if ($type != 'team_member')
		{
			$sql = "SELECT r.*, s.*, " . 
				" m.email AS email, TRIM(CONCAT(m.firstname, ' ', m.lastname)) AS name, " . 
				" mb.email AS mb_email, TRIM(CONCAT(mb.firstname, ' ', mb.lastname)) AS mb_name, " . 
				" cb.email AS cb_email, TRIM(CONCAT(cb.firstname, ' ', cb.lastname)) AS cb_name " . 
				" FROM psrsearch_requests AS r LEFT JOIN psrsearch_members AS m ON r.member_id=m.member_id " . 
				" LEFT JOIN psrsearch_members AS mb ON r.modified_by=mb.member_id " . 
				" LEFT JOIN psrsearch_members AS cb ON r.created_by=cb.member_id  " . 
				" LEFT JOIN psrsearch_surveys AS s ON COALESCE(r.target_id,0)=s.survey_id " .
				" WHERE category='survey' AND type<>'team_member' ";
		}
		else 
		{
			$sql = "SELECT r.*, s.*, " . 
				" '' AS email, t.team_name  AS name, " . 
				" mb.email AS mb_email, TRIM(CONCAT(mb.firstname, ' ', mb.lastname)) AS mb_name, " . 
				" cb.email AS cb_email, TRIM(CONCAT(cb.firstname, ' ', cb.lastname)) AS cb_name " . 
				" FROM psrsearch_requests AS r LEFT JOIN psrsearch_teams AS t ON r.member_id=t.team_id " . 
				" LEFT JOIN psrsearch_members AS mb ON r.modified_by=mb.member_id " . 
				" LEFT JOIN psrsearch_members AS cb ON r.created_by=cb.member_id  " . 
				" LEFT JOIN psrsearch_surveys AS s ON COALESCE(r.target_id,0)=s.survey_id " .
				" WHERE category='survey' ";
		}

		if ($request_id != null)
		{
			$sql .= "AND id=? ";
			$binds[] = $request_id;
		}

		if ($type !== null)
		{
			$sql .= "AND type=? ";
			$binds[] = $type;
		}

		if ($target_id !== null)
		{
			$sql .= "AND COALESCE(target_id,0)=? ";
			$binds[] = $target_id;
		}

		if ($member_id !== null)
		{
			$sql .= "AND r.member_id=? ";
			$binds[] = $member_id;
		}

		if ($state !== null)
		{
			$sql .= "AND state=? ";
			$binds[] = $state;
		}

		$db->prepare($sql)->bind( $binds );
		$result = $db->loadAssocList();

		if (is_array($result))
			return $result;

		return array();
	}

	static function role_requests($request_id = null, $type = null, $target_id = null, $member_id = null, $state = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = "SELECT r.*, " . 
				" m.email AS email, TRIM(CONCAT(m.firstname, ' ', m.lastname)) AS name, " . 
				" mb.email AS mb_email, TRIM(CONCAT(mb.firstname, ' ', mb.lastname)) AS mb_name, " . 
				" cb.email AS cb_email, TRIM(CONCAT(cb.firstname, ' ', cb.lastname)) AS cb_name " . 
				" FROM psrsearch_requests AS r LEFT JOIN psrsearch_members AS m ON r.member_id=m.member_id " . 
				" LEFT JOIN psrsearch_members AS mb ON r.modified_by=mb.member_id " . 
				" LEFT JOIN psrsearch_members AS cb ON r.created_by=cb.member_id  " . 
				" WHERE category='role'";

		if ($request_id != null)
		{
			$sql .= "AND id=? ";
			$binds[] = $request_id;
		}
		
		if ($type !== null)
		{
			$sql .= "AND type=? ";
			$binds[] = $type;
		}

		if ($target_id !== null)
		{
			$sql .= "AND COALESCE(target_id,0)=? ";
			$binds[] = $target_id;
		}

		if ($member_id !== null)
		{
			$sql .= "AND r.member_id=? ";
			$binds[] = $member_id;
		}

		if ($state !== null)
		{
			$sql .= "AND state=? ";
			$binds[] = $state;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadAssocList();

		return $result;
	}

	/** How many requests were created since a datetime — dashboard trend. */
	static function created_since($since)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_requests WHERE created >= ?")->bind(array((string) $since));
		return (int) $db->loadResult();
	}

	static function pending_requests_count()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT category, COUNT(*) AS cnt FROM psrsearch_requests WHERE state=1 GROUP BY category;";

		$db->setQuery($sql);

		$result = $db->loadAssocList();

		$counts = array('role' =>0, 'survey' => 0, 'team' => 0);

		// $result is a list of rows: [['category'=>'team','cnt'=>3], ...].
		// Key by the row's category (guarding against any unexpected value so
		// the returned shape stays role/survey/team).
		foreach($result as $row)
		{
			if (isset($counts[$row['category']]))
			{
				$counts[$row['category']] = (int) $row['cnt'];
			}
		}

		return $counts;
	}

	static function request($request_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_requests WHERE id=?;";

		$db->prepare($sql)->bind( array( $request_id ) );

		$result = $db->loadAssocList();

		if ($result[0]['category'] == 'role')
		{
			$result = self::role_requests($request_id);
		}
		else if ($result[0]['category'] == 'team')
		{
			$result = self::team_requests($request_id);
		}
		else if ($result[0]['category'] == 'survey' && $result[0]['type'] != 'team_member')
		{
			$result = self::survey_requests($request_id);
		}
		else if ($result[0]['category'] == 'survey' && $result[0]['type'] == 'team_member')
		{
			$result = self::survey_requests($request_id, 'team_member');
		}

		return $result[0];
	}

}
