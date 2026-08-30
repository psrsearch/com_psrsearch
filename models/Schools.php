<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

/**
 * Schools. In the live psrsearch schema a school (psrsearch_schools) has many
 * members (psrsearch_members.school_id) and many teams (psrsearch_teams.school_id).
 * There is no separate students table — "students" are members (member_type 3;
 * 4 = teacher, 5 = mentor). The admin schools area manages schools and their
 * membership; all SQL lives here.
 */
class Schools
{
	/** Member type codes used across the psrsearch schema. */
	const TYPE_STUDENT = 3;
	const TYPE_TEACHER = 4;
	const TYPE_MENTOR  = 5;

	/**
	 * A WHERE fragment (+ binds) for the schools list: optional name/address
	 * substring filter.
	 *
	 * @return array [sql, binds]
	 */
	private static function listWhere($filter)
	{
		$filter = trim((string) $filter);
		if ($filter === '')
		{
			return array('1=1', array());
		}
		$like = '%' . $filter . '%';
		return array('(s.schoolname LIKE ? OR s.address LIKE ?)', array($like, $like));
	}

	/**
	 * Schools with member + team counts, ordered by name. Optionally paged
	 * ($limit) and filtered by name/address ($filter).
	 */
	/** Sortable columns for the list, mapped to their ORDER BY expression. */
	private static $sortColumns = array(
		'name'    => 's.schoolname',
		'id'      => 's.school_id',
		'members' => 'member_count',
		'teams'   => 'team_count',
	);

	static function all($limit = null, $offset = 0, $filter = '', $sort = 'name', $dir = 'asc')
	{
		list($where, $binds) = self::listWhere($filter);

		$order = self::$sortColumns[$sort] ?? 's.schoolname';
		$dir   = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

		// Counts come from pre-aggregated joins (one grouped pass per child
		// table) rather than per-row correlated subqueries, so the work does not
		// grow with the number of schools on the page and sort-by-count does not
		// re-run a subquery for every school. team_count and team_names share a
		// single psrsearch_teams aggregation.
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT s.school_id, s.schoolname, s.address, " .
			"COALESCE(mc.member_count, 0) AS member_count, " .
			"COALESCE(tc.team_count, 0) AS team_count, " .
			// team id+name pairs (\"id\\tname\"), most-recent first (higher id),
			// newline-separated — for the inline team pills on the list. The count
			// above stays authoritative for \"+N more\" even if this hits
			// group_concat_max_len.
			"tc.team_names " .
			"FROM psrsearch_schools s " .
			"LEFT JOIN (SELECT school_id, COUNT(*) AS member_count FROM psrsearch_members GROUP BY school_id) mc ON mc.school_id = s.school_id " .
			"LEFT JOIN (SELECT school_id, COUNT(*) AS team_count, " .
			"GROUP_CONCAT(CONCAT(team_id, CHAR(9), team_name) ORDER BY team_id DESC SEPARATOR '\\n') AS team_names " .
			"FROM psrsearch_teams GROUP BY school_id) tc ON tc.school_id = s.school_id " .
			"WHERE " . $where . " " .
			"ORDER BY " . $order . " " . $dir . ", s.schoolname ASC, s.school_id ASC";

		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}

		$db->prepare($sql)->bind($binds);
		return $db->loadAssocList();
	}

	/**
	 * Schools that have at least one team, ordered by name — used by the
	 * registration/team forms where a student picks a school to join.
	 */
	static function all_with_teams()
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery(
			"SELECT s.* FROM psrsearch_schools s " .
			"WHERE EXISTS (SELECT 1 FROM psrsearch_teams t WHERE t.school_id = s.school_id) " .
			"ORDER BY s.schoolname"
		);
		return $db->loadAssocList();
	}

	/**
	 * Recently created/modified schools for the dashboard activity feed. Each
	 * row: id, name, ts (effective timestamp), action (created|updated), by_name.
	 */
	static function recent($limit = 6)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery(
			"SELECT s.school_id AS id, s.schoolname AS name, " .
			"COALESCE(s.modified, s.created) AS ts, " .
			"IF(s.modified IS NOT NULL, 'updated', 'created') AS action, " .
			"TRIM(CONCAT(COALESCE(b.firstname, ''), ' ', COALESCE(b.lastname, ''))) AS by_name " .
			"FROM psrsearch_schools s " .
			"LEFT JOIN psrsearch_members b ON b.member_id = IF(s.modified IS NOT NULL, s.modified_by, s.created_by) " .
			"WHERE s.created IS NOT NULL OR s.modified IS NOT NULL " .
			"ORDER BY ts DESC LIMIT " . (int) $limit
		);
		return $db->loadAssocList();
	}

	/** Lightweight id+name list of all schools, ordered by name (for dropdowns). */
	static function names()
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery("SELECT school_id, schoolname FROM psrsearch_schools ORDER BY schoolname");
		return $db->loadAssocList();
	}

	/** How many schools match the (optional) filter. */
	static function count_all($filter = '')
	{
		list($where, $binds) = self::listWhere($filter);
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_schools s WHERE " . $where)->bind($binds);
		return (int) $db->loadResult();
	}

	/**
	 * One school with its member + team counts and audit info (created/modified
	 * timestamps and the resolved names of who did each), or null.
	 */
	static function school($school_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT s.school_id, s.schoolname, s.address, s.created, s.modified, s.created_by, s.modified_by, " .
			"TRIM(CONCAT(COALESCE(cb.firstname, ''), ' ', COALESCE(cb.lastname, ''))) AS created_by_name, cb.user_name AS created_by_user, " .
			"TRIM(CONCAT(COALESCE(mb.firstname, ''), ' ', COALESCE(mb.lastname, ''))) AS modified_by_name, mb.user_name AS modified_by_user, " .
			"(SELECT COUNT(*) FROM psrsearch_members m WHERE m.school_id = s.school_id) AS member_count, " .
			"(SELECT COUNT(*) FROM psrsearch_teams t WHERE t.school_id = s.school_id) AS team_count " .
			"FROM psrsearch_schools s " .
			"LEFT JOIN psrsearch_members cb ON cb.member_id = s.created_by " .
			"LEFT JOIN psrsearch_members mb ON mb.member_id = s.modified_by " .
			"WHERE s.school_id = ?";
		$db->prepare($sql)->bind(array((int) $school_id));
		$row = $db->loadAssoc();
		return $row ?: null;
	}

	/** Create a school (name required, address optional). Returns the new id or false. */
	static function create($schoolname, $address = '', $member_id = 0)
	{
		$schoolname = trim((string) $schoolname);
		if ($schoolname === '')
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("INSERT INTO psrsearch_schools (schoolname, address, created, created_by) VALUES (?, ?, NOW(), ?)")
			->bind(array($schoolname, (string) $address, (int) $member_id));
		$db->execute();

		$id = (int) $db->insertid();
		return $id > 0 ? $id : false;
	}

	/** Edit a school's name and address, recording who/when. */
	static function update($school_id, $schoolname, $address = '', $member_id = 0)
	{
		$schoolname = trim((string) $schoolname);
		if ($schoolname === '')
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("UPDATE psrsearch_schools SET schoolname = ?, address = ?, modified = NOW(), modified_by = ? WHERE school_id = ?")
			->bind(array($schoolname, (string) $address, (int) $member_id, (int) $school_id));
		$db->execute();
		return true;
	}

	/**
	 * Delete a school. Refuses (returns false) while it still has members or
	 * teams, so nothing is orphaned — the admin must reassign/remove those first.
	 * Returns the deleted school row on success.
	 */
	static function delete($school_id)
	{
		$school = self::school($school_id);
		if (!$school)
		{
			return false;
		}
		if ((int) $school['member_count'] > 0 || (int) $school['team_count'] > 0)
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("DELETE FROM psrsearch_schools WHERE school_id = ?")->bind(array((int) $school_id));
		$db->execute();

		return $school;
	}

	/* ---- members in a school ---- */

	/** A WHERE (+binds) for a school's members, with an optional name/email filter. */
	private static function membersWhere($school_id, $filter)
	{
		$where = "m.school_id = ?";
		$binds = array((int) $school_id);

		$filter = trim((string) $filter);
		if ($filter !== '')
		{
			$like = '%' . $filter . '%';
			$where .= " AND (m.firstname LIKE ? OR m.lastname LIKE ? OR CONCAT(m.firstname,' ',m.lastname) LIKE ? OR m.user_name LIKE ? OR m.email LIKE ?)";
			array_push($binds, $like, $like, $like, $like, $like);
		}

		return array($where, $binds);
	}

	/** Members of a school (paged, filterable), ordered by name. */
	static function members($school_id, $limit = null, $offset = 0, $filter = '')
	{
		list($where, $binds) = self::membersWhere($school_id, $filter);
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT m.member_id, m.firstname, m.lastname, m.user_name, m.email, m.member_type " .
			"FROM psrsearch_members m WHERE " . $where . " " .
			"ORDER BY m.firstname, m.lastname, m.member_id";
		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}
		$db->prepare($sql)->bind($binds);
		return $db->loadAssocList();
	}

	/** How many members are in a school (optional filter). */
	static function count_members($school_id, $filter = '')
	{
		list($where, $binds) = self::membersWhere($school_id, $filter);
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_members m WHERE " . $where)->bind($binds);
		return (int) $db->loadResult();
	}

	/** Move a member into a school (sets members.school_id). */
	static function add_member($school_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("UPDATE psrsearch_members SET school_id = ? WHERE member_id = ?")
			->bind(array((int) $school_id, (int) $member_id));
		$db->execute();
	}

	/** Remove a member from a school (clears members.school_id, only if in this school). */
	static function remove_member($school_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("UPDATE psrsearch_members SET school_id = NULL WHERE member_id = ? AND school_id = ?")
			->bind(array((int) $member_id, (int) $school_id));
		$db->execute();
	}

	/**
	 * Find members to add to a school: name / username / email match, not
	 * already in this school. For the "add member" search box.
	 */
	static function search_members_to_add($school_id, $query, $limit = 20)
	{
		$query = trim((string) $query);
		if ($query === '')
		{
			return array();
		}
		$like = '%' . $query . '%';
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT m.member_id, m.firstname, m.lastname, m.user_name, m.email, m.member_type, m.school_id " .
			"FROM psrsearch_members m " .
			"WHERE (m.school_id IS NULL OR m.school_id <> ?) " .
			"AND (m.firstname LIKE ? OR m.lastname LIKE ? OR CONCAT(m.firstname,' ',m.lastname) LIKE ? OR m.user_name LIKE ? OR m.email LIKE ?) " .
			"ORDER BY m.firstname, m.lastname LIMIT " . (int) $limit;
		$db->prepare($sql)->bind(array((int) $school_id, $like, $like, $like, $like, $like));
		return $db->loadAssocList();
	}

	/* ---- teams in a school ---- */

	/** Teams belonging to a school, with a member count (via psrsearch_teams_members). */
	static function teams($school_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT t.team_id, t.team_name, t.alias, " .
			"(SELECT COUNT(*) FROM psrsearch_teams_members tm WHERE tm.team_id = t.team_id) AS member_count " .
			"FROM psrsearch_teams t WHERE t.school_id = ? ORDER BY t.team_name";
		$db->prepare($sql)->bind(array((int) $school_id));
		return $db->loadAssocList();
	}

	/** Move a team into a school (sets teams.school_id). */
	static function add_team($school_id, $team_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("UPDATE psrsearch_teams SET school_id = ? WHERE team_id = ?")
			->bind(array((int) $school_id, (int) $team_id));
		$db->execute();
	}

	/**
	 * Reassign a team out of this school to another school. Teams require a
	 * school (teams.school_id NOT NULL), so removal is a move, not an unset.
	 */
	static function move_team($team_id, $to_school_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("UPDATE psrsearch_teams SET school_id = ? WHERE team_id = ?")
			->bind(array((int) $to_school_id, (int) $team_id));
		$db->execute();
	}

	/** Teams not in this school (for the "add team" picker). */
	static function teams_not_in($school_id, $query = '', $limit = 20)
	{
		$db = Models\Database::getPsrsearchDBO();
		$binds = array((int) $school_id);
		$where = "t.school_id <> ?";
		$query = trim((string) $query);
		if ($query !== '')
		{
			$like = '%' . $query . '%';
			$where .= " AND (t.team_name LIKE ? OR t.alias LIKE ?)";
			array_push($binds, $like, $like);
		}
		$sql = "SELECT t.team_id, t.team_name, t.alias, t.school_id FROM psrsearch_teams t WHERE " . $where .
			" ORDER BY t.team_name LIMIT " . (int) $limit;
		$db->prepare($sql)->bind($binds);
		return $db->loadAssocList();
	}
}
