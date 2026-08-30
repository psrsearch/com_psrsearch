<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Members
{
	static function certification_status($member_id)
	{
		$member = self::member($member_id);

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT status FROM psrsearch_members WHERE member_id=?";

        $db->prepare($sql)->bind( array($member_id));

        $result = $db->loadResult();
		
		return $result;
	}

	static function to_member_type_id($member_type)
	{
		if ($member_type == "admin")
		{
			$result = 1;
		}
		else if ($member_type == "astronomer")
		{
			$result = 2;
		}
		else if ($member_type == "student")
		{
			$result = 3;
		}
		else if ($member_type == "teacher")
		{
			$result = 4;
		}
		else if ($member_type == "mentor")
		{
			$result = 5;
		}
		else
		{
			$result = 0;
		}

		return $result;
	}

	static function to_member_type($member_type_id)
	{
		if ($member_type_id == 1)
		{
			$result = 'admin';
		}
		else if ($member_type_id == 2)
		{
			$result = 'astronomer';
		}
		else if ($member_type_id == 3)
		{
			$result = 'student';
		}
		else if ($member_type_id == 4)
		{
			$result = 'teacher';
		}
		else if ($member_type_id == 5)
		{
			$result = 'mentor';
		}
		else
		{
			$result = 'guest';
		}

		return $result;
	}

        static function _optionInt($options, $key)
	{
		if (isset($options[$key]))
		{
			$value = intval( $options[$key] );

			if ($value == $options[$key])
			{
				return $value;
			}
		}
		
		return null;
	}

	static function set_activated($member_id, $activated)
	{
		if (!is_numeric($member_id) || $member_id  < 0)
		{
			return false;
		}

		if (!is_numeric($activated))
		{
			$activated = $activated ? '1' : '0';
		}

		$db = Models\Database::getPsrsearchDBO();

        $sql = "UPDATE psrsearch_members SET activated = ? WHERE member_id = ?";

        $db->prepare($sql)->bind( array($activated, $member_id));

		$db->execute();

		return;
	}

	static function set_membertype($member_id, $member_type)
	{
		if (!is_numeric($member_id) || $member_id  < 0)
		{
			return false;
		}

		if (!is_numeric($member_type))
		{
			$member_type = self::to_member_type_id($member_type);
		}

		if (! in_array($member_type, array(0,1,2,3,4,5)))
		{
			return false;
		}


		$member = Models\Members::member($member_id);
		$old_member_type = $member['member_type'];
        $new_member_type = self::to_member_type($member_type);
		$db = Models\Database::getPsrsearchDBO();

        $sql = "UPDATE psrsearch_members SET member_type = ? WHERE member_id = ?";

        $db->prepare($sql)->bind( array($member_type, $member_id));

		$db->execute();

		if ($new_member_type == 'admin')
		{
		}
		else if ($new_member_type == 'student')
		{
		}
		else if ($new_member_type == 'mentor')
		{
		}
		else if ($new_member_type == 'astronomer')
		{
		}
		else if ($new_member_type == 'teacher')
		{
		}

		if ($old_member_type == 'admin')
		{
		}
		else if ($old_member_type == 'student')
		{
		}
		else if ($old_member_type == 'mentor')
		{
		}
		else if ($old_member_type == 'astronomer')
		{
		}
		else if ($new_member_type == 'teacher')
		{
		}


	}

	static function count()
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT COUNT(*) FROM psrsearch_members";

        $db->prepare($sql)->bind( array());

        $result = $db->loadResult();

 		return $result;
	}

	static function all($options)
	{
		$db = Models\Database::getPsrsearchDBO();

		$limit = self::_optionInt($options, 'limit');
		$offset = self::_optionInt($options, 'offset');
		$search =(isset($options['search'])) ? $options['search'] : null;

		if ($limit < 0)
		{
			$limit = 0;
		}
		if ($offset < 0)
		{
			$offset = 0;
		}
		if ($offset === null)
		{
			$offset = 0;
		}

        //$sql = "SELECT m.*, u.user_id, GROUP_CONCAT(mr.role) AS roles FROM psrsearch_members AS m LEFT JOIN  psrsearch_usermap AS u ON u.member_id = m.member_id JOIN psrsearch_members_roles AS mr GROUP BY mr.member_id";

		$sql = "SELECT m.*, u.user_id, GROUP_CONCAT(mr.role) AS roles FROM psrsearch_members AS m, psrsearch_members_roles AS mr LEFT JOIN  psrsearch_usermap AS u ON u.member_id = mr.member_id WHERE  m.member_id=mr.member_id";

		$binds = array();

		// Fold the name search into the base WHERE (before GROUP BY), bound and
		// with LIKE wildcards escaped so a '%' or '_' in the term is literal.
		if ($search)
		{
			$sql .= " AND CONCAT_WS(' ', firstname, lastname) LIKE ?";
			$binds[] = '%' . addcslashes($search, '\\%_') . '%';
		}

		$sql .= " GROUP BY mr.member_id";

		if ($limit)
		{
			$sql .= " LIMIT ?,?";
			$binds[] = $offset;
			$binds[] = $limit;
		}

		$db->prepare($sql)->bind($binds);

        $result = $db->loadAssocList();

 		return $result;
	}


	static function roles($member_id)
	{
		if (!$member_id)
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT role FROM psrsearch_members_roles WHERE member_id=?";

        $db->prepare($sql)->bind( array($member_id));

        $result = $db->loadColumn();

		return $result;
	}

	static function in_role($member_id, $role)
	{
		$roles = self::roles($member_id);
		
		if (!$roles)
		{
			return false;
		}

		if (!isset($roles[$role]))
		{
			return false;
		}

		return $roles[$role] == 1;
	}

	/** Sortable columns for the admin members list. */
	private static $adminSortColumns = array(
		'name'     => 'm.firstname',
		'id'       => 'm.member_id',
		'type'     => 'm.member_type',
		'email'    => 'm.email',
		'username' => 'm.user_name',
	);

	/** A WHERE (+binds) for the admin members list: optional name/username/email filter. */
	private static function adminWhere($filter)
	{
		$filter = trim((string) $filter);
		if ($filter === '')
		{
			return array('1=1', array());
		}
		$like = '%' . $filter . '%';
		$where = "(m.firstname LIKE ? OR m.lastname LIKE ? OR CONCAT(m.firstname,' ',m.lastname) LIKE ? OR m.user_name LIKE ? OR m.email LIKE ?)";
		return array($where, array($like, $like, $like, $like, $like));
	}

	/**
	 * Members for the admin list, with school name and their roles — paged,
	 * filterable and sortable. Uses a LEFT JOIN so members with no roles still
	 * appear (unlike all(), which inner-joins the roles table).
	 */
	static function admin_list($limit = null, $offset = 0, $filter = '', $sort = 'name', $dir = 'asc')
	{
		list($where, $binds) = self::adminWhere($filter);
		$order = self::$adminSortColumns[$sort] ?? 'm.firstname';
		$dir   = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT m.member_id, m.firstname, m.lastname, m.user_name, m.email, m.member_type, m.activated, m.school_id, " .
			"s.schoolname AS school_name, " .
			"(SELECT GROUP_CONCAT(mr.role) FROM psrsearch_members_roles mr WHERE mr.member_id = m.member_id) AS roles " .
			"FROM psrsearch_members m " .
			"LEFT JOIN psrsearch_schools s ON s.school_id = m.school_id " .
			"WHERE " . $where . " " .
			"ORDER BY " . $order . " " . $dir . ", m.firstname ASC, m.member_id ASC";
		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}
		$db->prepare($sql)->bind($binds);
		return $db->loadAssocList();
	}

	/**
	 * The most recent members (by member_id, which is the signup order — the
	 * members table has no created timestamp). For the dashboard activity feed.
	 */
	static function recent($limit = 6)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery(
			"SELECT member_id, firstname, lastname, user_name, member_type " .
			"FROM psrsearch_members ORDER BY member_id DESC LIMIT " . (int) $limit
		);
		return $db->loadAssocList();
	}

	/** How many members are fully certified (members.status = 2). */
	static function certified_count()
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery("SELECT COUNT(*) FROM psrsearch_members WHERE status = 2");
		return (int) $db->loadResult();
	}

	/** How many members match the (optional) filter. */
	static function admin_count($filter = '')
	{
		list($where, $binds) = self::adminWhere($filter);
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_members m WHERE " . $where)->bind($binds);
		return (int) $db->loadResult();
	}

	/** Full member row + school name (unlike member(), which omits school_id), or false. */
	static function admin_member($member_id)
	{
		if (!$member_id)
		{
			return false;
		}
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT m.*, s.schoolname AS school_name FROM psrsearch_members m LEFT JOIN psrsearch_schools s ON s.school_id = m.school_id WHERE m.member_id = ? LIMIT 1")
			->bind(array((int) $member_id));
		$row = $db->loadAssoc();
		if (!$row)
		{
			return false;
		}
		$row['member_type_id'] = (int) $row['member_type'];
		$row['member_type']    = self::to_member_type($row['member_type_id']);
		return $row;
	}

	static function member($member_id)
	{
		if (!$member_id)
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT member_id, user_name, email, member_type, lastname, firstname, activated, login, logout, status FROM psrsearch_members WHERE member_id=? LIMIT 1";

        $db->prepare($sql)->bind( array($member_id));

        $result = $db->loadAssoc();

		if (!$result)
		{
			return false;
		}

		$result['member_type_id'] = $result['member_type'];
 		$result['member_type'] = self::to_member_type( $result['member_type_id'] );

 		return $result;
	}

	static function unlinked_members($email)
	{
		if (!$email)
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT m.* FROM psrsearch_members AS m LEFT JOIN psrsearch_usermap AS um ON m.member_id=um.member_id WHERE email=? AND user_id IS NULL AND member_type IN (2,3,4,5)";

        $db->prepare($sql)->bind( array($email));

        $result = $db->loadAssocList();

 		return $result;
	}

	static function member_type($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT member_type FROM psrsearch_members WHERE member_id =? LIMIT 1";

        $db->prepare($sql)->bind( array($member_id));

        $type = $db->loadResult();

		$result = self::to_member_type($type);

		return $result;
	}

	static function login($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "UPDATE psrsearch_members SET login=1 WHERE member_id = ?;";

        $db->prepare($sql)->bind( array($member_id));

        return $db->loadResult();
	}

	static function logout($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "UPDATE psrsearch_members SET login=0 WHERE member_id = ?;";

        $db->prepare($sql)->bind( array($member_id));

        return $db->loadResult();
	}

	static function create($user_name, $email, $lastname, $firstname, $member_type)
	{
		if ($user_name == "")
		{
			return false;
		}

		if ($email == "")
		{
			return false;
		}

		if ($lastname == "" && $firstname == "")
		{
			return false;
		}

		if ($member_type == 'student')
		{
			$member_type = 3;
		}
		else if ($member_type == 'teacher')
		{
			$member_type = 4;
		}
		else if ($member_type == 'mentor')
		{
			$member_type = 5;
		}
		else if ($member_type == 'astronomer')
		{
			$member_type = 2;
		}
		else if ($member_type == 'admin')
		{
			$member_type = 1;
		}

		if (($member_type < 1) || ($member_type > 5))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		/* @TODO: There should be a unique constraint on user_name, but there are 9 legacy
		   usernames that have duplicates that need to be resolved first
		*/

		$sql = "SELECT member_id FROM psrsearch_members WHERE user_name = ?";

        $db->prepare($sql)->bind( array($user_name) );

		$member_id = $db->loadResult();

		if ($member_id)
		{
			return false;
		}

        $sql = "INSERT INTO psrsearch_members (member_id, user_name, email, member_type, lastname, firstname, activated, login, logout) VALUES (NULL, ?, ?, ?, ?, ?, 0, 0, 0)";

        $db->prepare($sql)->bind( array($user_name, $email, $member_type, $lastname, $firstname));

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return($id);
	}

	static function update($user_name, $email, $lastname, $firstname, $member_type)
	{
		if ($user_name == "")
		{
			return false;
		}

		if ($email == "")
		{
			return false;
		}

		if ($lastname == "" && $firstname == "")
		{
			return false;
		}

		if ($member_type == 'student')
		{
			$member_type = 3;
		}
		else if ($member_type == 'teacher')
		{
			$member_type = 4;
		}
		else if ($member_type == 'mentor')
		{
			$member_type = 5;
		}
		else if ($member_type == 'astronomer')
		{
			$member_type = 2;
		}
		else if ($member_type == 'admin')
		{
			$member_type = 1;
		}

		if (($member_type < 1) || ($member_type > 5))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		/* @TODO: There should be a unique constraint on user_name, but there are 9 legacy
		   usernames that have duplicates that need to be resolved first
		*/

		$sql = "SELECT member_id FROM psrsearch_members WHERE user_name = ?";

        $db->prepare($sql)->bind( array($user_name) );

		$member_id = $db->loadResult();

		if (!$member_id)
		{
			return false;
		}

        $sql = "UPDATE psrsearch_members SET email=?, member_type=?, lastname=?, firstname=? WHERE member_id=?";

        $db->prepare($sql)->bind( array($email, $member_type, $lastname, $firstname, $member_id ));

		$db->execute();

		return($member_id);
	}

	static function cancel_request($role, $member_id)
	{
		if (!in_array($role, array('participant','team_leader', 'survey_manager', 'admin', 'astronomer', 'mentor')))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_members_roles_requests set modified=NOW(),modified_by=0, state=0, action='cancelled' WHERE role=? AND member_id=? AND state=1";
		$db->prepare($sql)->bind( array($role, $member_id) );
		$db->execute();
	}

	static function accept_request($role, $member_id)
	{
		if (!in_array($role, array('participant','team_leader', 'survey_manager', 'admin', 'astronomer', 'mentor')))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_members_roles_requests set modified=NOW(),modified_by=0, state=0, action='accepted' WHERE role=? AND member_id=? AND state=1";
		$db->prepare($sql)->bind( array($role, $member_id) );
		$db->execute();

	}
	
	static function make_request($role, $member_id, $comment)
	{
		if (!in_array($role, array('participant','team_leader', 'survey_manager', 'admin', 'astronomer', 'mentor')))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_members_roles_requests (id, role, member_id, comment, created, created_by, modified, modified_by, state, action) VALUES (NULL, ?, ?, ?, NOW(), ?, NOW(), ?, 1, NULL)";

		$db->prepare($sql)->bind( array($role, $member_id, $comment, $member_id, $member_id) );

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function pending_requests($role = null, $member_id = null)
	{
		return self::requests($role,$member_id,1);
	}

	static function requests($role = null, $member_id = null, $state = null)
	{
		if (!in_array($role, array(null, 'participant','team_leader', 'survey_manager', 'admin', 'astronomer', 'mentor')))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = "SELECT * FROM psrsearch_members_roles_requests WHERE 1 ";
		
		if ($role !== null)
		{
			$sql .= "AND role=? ";
			$binds[] = $role;
		}
		
		if ($member_id !== null)
		{
			$sql .= "AND member_id=? ";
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
    static function order($db, $order, $columns)
	{
		// Delegates to the shared DataTable helper — direction is whitelisted
		// to ASC/DESC and unsafe column names are dropped. See BUGS.md F4.
		return DataTable::order($db, $order, $columns);
	}

	static function membersList($params = array(), $filters = array())
	{
		$result = array();
		$start = $params['start'];
		$length = $params['length'];
		$columns = $params['columns'];
		$order = $params['order'];
		$search = $params['search'];
		$view_clause = '1';
		$order_clause_default = 'lastname ASC';

		if (isset($params['draw']))
		{
			$result['draw'] = $params['draw'];
		}

		$cmsdb =  \Config::get('db');

		$db = Models\Database::getPsrsearchDBO();
		$order_clause = self::order($db, $order,$columns);
		$usearch_clause = '1';
		$msearch_clause = '1';
		$binds = array();
		if ($search && isset($search['value']) && $search['value'] !== '')
		{
			// Parameterised LIKE. addcslashes neutralises the LIKE
			// metacharacters '%' and '_' (and '\' as the escape char) so a
			// user-supplied value cannot inject wildcards or SQL.
			$like = '%' . addcslashes((string) $search['value'], '\\%_') . '%';
			// SQL below has $msearch_clause first (in the psrsearch_members
			// UNION arm) and $usearch_clause second (in the jos_users arm),
			// so binds must land in that order.
			$msearch_clause = "( m.lastname LIKE ? OR m.firstname LIKE ? OR m.email LIKE ? )";
			$usearch_clause = "( u.surname LIKE ? OR u.givenName LIKE ? OR u.email LIKE ? )";
			$binds = array($like, $like, $like, $like, $like, $like);
		}

		$sql = "SELECT m.*, u.user_id, GROUP_CONCAT(mr.role) AS roles FROM psrsearch_members AS m, psrsearch_members_roles AS mr LEFT JOIN  psrsearch_usermap AS u ON u.member_id = mr.member_id WHERE  m.member_id=mr.member_id GROUP BY mr.member_id";


		$sql = "SELECT m.*, TRIM(CONCAT(m.firstname,' ',m.lastname)) AS name, u.user_id, GROUP_CONCAT(mr.role) AS roles FROM  psrsearch_members AS m, psrsearch_members_roles AS mr LEFT JOIN  psrsearch_usermap AS u ON u.member_id = mr.member_id WHERE m.member_id=mr.member_id ";

		$sql = "SELECT u.*, m.*, TRIM(CONCAT(m.firstname,' ',m.lastname)) AS name, um.user_id, GROUP_CONCAT(mr.role) AS roles FROM psrsearch_members AS m, psrsearch_members_roles AS mr LEFT JOIN  psrsearch_usermap AS um ON um.member_id = mr.member_id LEFT JOIN " . $cmsdb . ".jos_users AS u ON u.id=um.user_id WHERE m.member_id=mr.member_id ";


		$sql = "(SELECT m.member_id, 0 AS user_id, TRIM(CONCAT(m.firstname,' ',m.lastname)) AS name, m.firstname, m.lastname, m.email, GROUP_CONCAT(mr.role) AS roles FROM psrsearch_members AS m LEFT JOIN psrsearch_usermap AS um ON um.member_id = m.member_id LEFT JOIN psrsearch_members_roles AS mr ON mr.member_id=m.member_id WHERE $msearch_clause GROUP BY mr.member_id) UNION ALL " .
			   "(SELECT 0 AS member_id, u.id AS user_id, u.name, u.givenName AS firstname, u.surname AS lastname, u.email, '' AS roles FROM " . $cmsdb . ".jos_users AS u LEFT JOIN psrsearch_usermap AS um ON um.user_id=u.id WHERE um.user_id IS NULL AND $usearch_clause ) ";





		$sql .= ' ORDER BY ' . (($order_clause) ? $order_clause : $order_clause_default);
		$sql .= ' LIMIT ' . intval($start) . ',' . intval($length);

		$db->prepare($sql)->bind( $binds );
		$result['data'] = $db->loadAssocList();


		$sql = "SELECT COUNT(*) AS name FROM  psrsearch_members AS m WHERE 1";
		$count_binds = array();

		if ($search && isset($search['value']) && $search['value'] !== '')
		{
			$like = '%' . addcslashes((string) $search['value'], '\\%_') . '%';
			$sql .= " AND ( m.lastname LIKE ? OR m.firstname LIKE ? OR m.email LIKE ? ) ";
			$count_binds = array($like, $like, $like);
		}

		$db->prepare($sql)->bind( $count_binds );

		$result['recordsTotal'] = $db->loadResult();
		$result['recordsFiltered'] = $result['recordsTotal'];

		return($result);
	}

	static function change_name($member_id, $firstname = null, $lastname = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (!$member_id || ($firstname == null && $lastname == null))
		{
			return;
		}

		$sql = "UPDATE psrsearch_members SET ";
		$binds = array();

		if ($firstname)
		{
			$binds[] = $firstname;
			$sql .= "firstname=?";
		}

		if ($lastname)
		{
			$binds[] = $lastname;

			if ($firstname)
			{
				$sql .= ", ";
			}

			$sql .= "lastname=?";
		}

		$sql .= " WHERE member_id=?";
		$binds[] = $member_id;
		
		$db->prepare($sql)->bind( $binds );
		$db->execute();

		return;
	}

}
