<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';
include_once __DIR__ . DS . 'Roles.php';
include_once __DIR__ . DS . 'Certifications.php';

/**
 * The generic training engine (see PROJECT.md). A training is a laddered
 * sequence of levels a member climbs; each level draws a set of items to grade;
 * passing every required level grants the training's credential. This
 * generalizes the single hard-wired certification ladder — certification is now
 * training #1, its data migrated into the psrsearch_training_* tables.
 *
 * Storage:
 *   psrsearch_training            registry (one row per training/ladder)
 *   psrsearch_training_level      the rungs (level = granted credential number)
 *   psrsearch_training_item       the questions (answer_key = JSON)
 *   psrsearch_training_level_item level <-> item membership
 *   psrsearch_training_attempt    a member's in-progress set (scoped by training)
 *   psrsearch_training_page       editable page content per training
 *
 * Grades (passes/fails) are NOT stored in psrsearch_training_completion. Because
 * the Flask certification app is still live and only writes grades (its content
 * has been static for years), the certification training shares Flask's legacy
 * `psrsearch_completed_certifications` ledger — keyed by cert_id = the level id,
 * scoped to a training via the training_level join — so the two apps stay
 * consistent with no sync (see PROJECT.md). When a second (non-certification)
 * training is added, its grades move to psrsearch_training_completion (a planned
 * one-time migration), since writing foreign cert_ids would confuse live Flask.
 *
 * The per-level scoring rules are pure and shared with the legacy model
 * (Certifications::evaluate_answer, keyed by the level's `handler`).
 */
class Training
{
	/**
	 * A level's ladder rung, as a SQL expression: sort_order, falling back to
	 * level then id. Alias `l` must be psrsearch_training_level in the query.
	 */
	const LEVEL_RANK = "COALESCE(l.sort_order, l.level, l.id)";

	/* ===================================================================
	 * Registry
	 * =================================================================== */

	/** All active trainings, in display order. */
	static function trainings()
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery(
			"SELECT * FROM psrsearch_training WHERE active = 1 ORDER BY COALESCE(sort_order, id), id"
		);
		return $db->loadAssocList();
	}

	/**
	 * Every training (active or not), in display order, each with its level count
	 * and audit info (created/modified timestamps + resolved by-names).
	 */
	static function trainings_all()
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery(
			"SELECT t.*, " .
			"(SELECT COUNT(*) FROM psrsearch_training_level l WHERE l.training_id = t.id) AS level_count, " .
			"TRIM(CONCAT(COALESCE(cb.firstname, ''), ' ', COALESCE(cb.lastname, ''))) AS created_by_name, cb.user_name AS created_by_user, " .
			"TRIM(CONCAT(COALESCE(mb.firstname, ''), ' ', COALESCE(mb.lastname, ''))) AS modified_by_name, mb.user_name AS modified_by_user " .
			"FROM psrsearch_training t " .
			"LEFT JOIN psrsearch_members cb ON cb.member_id = t.created_by " .
			"LEFT JOIN psrsearch_members mb ON mb.member_id = t.modified_by " .
			"ORDER BY COALESCE(t.sort_order, t.id), t.id"
		);
		return $db->loadAssocList();
	}

	/**
	 * Create a training (registry row). Appends to the end of the training list
	 * by default, recording who/when created. Returns the new training id.
	 */
	static function create_training(array $data, $member_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->setQuery("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM psrsearch_training");
		$next_sort = (int) $db->loadResult();

		$sort = isset($data['sort_order']) && (int) $data['sort_order'] > 0 ? (int) $data['sort_order'] : $next_sort;

		$db->prepare("INSERT INTO psrsearch_training (name, title, description, sort_order, credential_role, set_size, pass_threshold, active, created, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)")
			->bind(array(
				(string) ($data['name'] ?? ''),
				(string) ($data['title'] ?? ''),
				(string) ($data['description'] ?? ''),
				$sort,
				($data['credential_role'] ?? '') !== '' ? (string) $data['credential_role'] : null,
				isset($data['set_size']) && (int) $data['set_size'] > 0 ? (int) $data['set_size'] : 10,
				isset($data['pass_threshold']) && (int) $data['pass_threshold'] > 0 ? (int) $data['pass_threshold'] : 80,
				isset($data['active']) ? (int) (bool) $data['active'] : 1,
				(int) $member_id,
			));
		$db->execute();

		return (int) $db->insertid();
	}

	/**
	 * Edit a training's metadata (title, description, credential role, set_size,
	 * pass_threshold, active), recording who/when. Only the passed keys are
	 * written. The slug (name) is intentionally not editable here — it is the
	 * training's URL identity.
	 */
	static function save_training($training_id, array $data, $member_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sets = array();
		$vals = array();
		$map  = array(
			'title'           => 'string',
			'description'     => 'string',
			'credential_role' => 'nullable',
			'set_size'        => 'int',
			'pass_threshold'  => 'int',
			'active'          => 'bool',
		);
		foreach ($map as $col => $type)
		{
			if (!array_key_exists($col, $data))
			{
				continue;
			}
			$sets[] = "`$col` = ?";
			if ($type === 'int')          { $vals[] = (int) $data[$col]; }
			elseif ($type === 'bool')     { $vals[] = (int) (bool) $data[$col]; }
			elseif ($type === 'nullable') { $vals[] = ((string) $data[$col]) !== '' ? (string) $data[$col] : null; }
			else                          { $vals[] = (string) $data[$col]; }
		}
		if (!$sets)
		{
			return;
		}

		$sets[] = "modified = NOW()";
		$sets[] = "modified_by = ?";
		$vals[] = (int) $member_id;
		$vals[] = (int) $training_id;

		$db->prepare("UPDATE psrsearch_training SET " . implode(', ', $sets) . " WHERE id = ?")->bind($vals);
		$db->execute();
	}

	/** One training by its slug (name), or null. */
	static function training($slug)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT * FROM psrsearch_training WHERE name = ? LIMIT 1")
			->bind(array((string) $slug));
		$row = $db->loadAssoc();
		return $row ?: null;
	}

	/**
	 * Convenience: a member's highest attained rung in the training named by
	 * $slug (0 if none, or the training is unknown). Lets callers that only know
	 * the slug avoid resolving the training id themselves.
	 */
	static function rung_for($member_id, $slug)
	{
		$t = self::training($slug);
		return $t ? self::member_rung($member_id, (int) $t['id']) : 0;
	}

	/** One training by id, or null. */
	static function training_by_id($training_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT * FROM psrsearch_training WHERE id = ? LIMIT 1")
			->bind(array((int) $training_id));
		$row = $db->loadAssoc();
		return $row ?: null;
	}

	/**
	 * A WHERE fragment (and its binds) for the score report: always scoped to
	 * the training, optionally filtered by a member name substring (matched
	 * against first, last, and "first last").
	 *
	 * @return array [sql_fragment, binds]
	 */
	private static function summariesWhere($training_id, $name)
	{
		$where = "l.training_id = ?";
		$binds = array((int) $training_id);

		$name = trim((string) $name);
		if ($name !== '')
		{
			$like = '%' . $name . '%';
			$where .= " AND (m.firstname LIKE ? OR m.lastname LIKE ? OR CONCAT(m.firstname, ' ', m.lastname) LIKE ?)";
			$binds[] = $like;
			$binds[] = $like;
			$binds[] = $like;
		}

		return array($where, $binds);
	}

	/**
	 * Per-member score/attempt summary for a training's admin progress report.
	 * Pivots on the level number (1..5 for certification), reproducing the
	 * columns the existing report view expects, from the new tables. Optionally
	 * paged ($limit) and filtered by member name ($name).
	 */
	static function member_summaries($training_id, $limit = null, $offset = 0, $name = '', $dir = 'asc')
	{
		list($where, $binds) = self::summariesWhere($training_id, $name);
		$dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT cc.member_id, m.firstname, m.lastname, " .
			"MAX(l.level) AS max_cert_id, " .
			"MAX(CASE WHEN l.level=1 THEN cc.score ELSE 0 END) AS cert1_score, " .
			"MAX(CASE WHEN l.level=2 THEN cc.score ELSE 0 END) AS cert2_score, " .
			"MAX(CASE WHEN l.level=3 THEN cc.score ELSE 0 END) AS cert3_score, " .
			"MAX(CASE WHEN l.level=4 THEN cc.score ELSE 0 END) AS cert4_score, " .
			"MAX(CASE WHEN l.level=5 THEN cc.score ELSE 0 END) AS cert5_score, " .
			"SUM(CASE WHEN l.level=1 THEN 1 ELSE 0 END) AS cert1_count, " .
			"SUM(CASE WHEN l.level=2 THEN 1 ELSE 0 END) AS cert2_count, " .
			"SUM(CASE WHEN l.level=3 THEN 1 ELSE 0 END) AS cert3_count, " .
			"SUM(CASE WHEN l.level=4 THEN 1 ELSE 0 END) AS cert4_count, " .
			"SUM(CASE WHEN l.level=5 THEN 1 ELSE 0 END) AS cert5_count " .
			"FROM psrsearch_completed_certifications cc " .
			"JOIN psrsearch_training_level l ON l.id = cc.cert_id " .
			"JOIN psrsearch_members m ON m.member_id = cc.member_id " .
			"WHERE " . $where . " " .
			"GROUP BY cc.member_id, m.firstname, m.lastname " .
			// Sort by the displayed order (Firstname Lastname).
			"ORDER BY m.firstname $dir, m.lastname $dir, cc.member_id";

		// LIMIT/OFFSET are cast to int and inlined (PDO will not bind them as
		// integers), never taken from user input directly.
		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}

		$db->prepare($sql)->bind($binds);
		return $db->loadAssocList();
	}

	/** How many members match the score report (training + optional name filter). */
	static function count_member_summaries($training_id, $name = '')
	{
		list($where, $binds) = self::summariesWhere($training_id, $name);

		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT COUNT(DISTINCT cc.member_id) " .
			"FROM psrsearch_completed_certifications cc " .
			"JOIN psrsearch_training_level l ON l.id = cc.cert_id " .
			"JOIN psrsearch_members m ON m.member_id = cc.member_id " .
			"WHERE " . $where;
		$db->prepare($sql)->bind($binds);
		return (int) $db->loadResult();
	}

	/* ===================================================================
	 * The ladder (per training)
	 * =================================================================== */

	/** A training's levels in ladder order, each with its item count. */
	static function levels_with_counts($training_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT l.*, COUNT(li.item_id) AS item_count " .
			"FROM psrsearch_training_level l " .
			"LEFT JOIN psrsearch_training_level_item li ON li.level_id = l.id " .
			"WHERE l.training_id = ? " .
			"GROUP BY l.id " .
			"ORDER BY " . self::LEVEL_RANK . ", l.id";
		$db->prepare($sql)->bind(array((int) $training_id));
		return $db->loadAssocList();
	}

	/** One level by id, or null. */
	static function level($level_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT * FROM psrsearch_training_level WHERE id = ? LIMIT 1")
			->bind(array((int) $level_id));
		$row = $db->loadAssoc();
		return $row ?: null;
	}

	/**
	 * The member's highest attained rung in a training: the ladder value of
	 * their highest passing level, or 0 if none. "Passing" uses the training's
	 * pass_threshold.
	 */
	static function member_rung($member_id, $training_id)
	{
		$threshold = self::pass_threshold($training_id);
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT MAX(" . self::LEVEL_RANK . ") " .
			"FROM psrsearch_completed_certifications cc " .
			"JOIN psrsearch_training_level l ON l.id = cc.cert_id " .
			"WHERE cc.member_id = ? AND l.training_id = ? AND cc.score >= ?";
		$db->prepare($sql)->bind(array((int) $member_id, (int) $training_id, (int) $threshold));
		return (int) $db->loadResult();
	}

	/**
	 * The next level a member should attempt in a training: the lowest-ranked
	 * level whose ladder value exceeds their current rung, or null when the
	 * ladder is cleared.
	 */
	static function next_level($member_id, $training_id)
	{
		$rung = self::member_rung($member_id, $training_id);
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT l.* FROM psrsearch_training_level l " .
			"WHERE l.training_id = ? AND " . self::LEVEL_RANK . " > ? " .
			"ORDER BY " . self::LEVEL_RANK . ", l.id LIMIT 1";
		$db->prepare($sql)->bind(array((int) $training_id, $rung));
		$row = $db->loadAssoc();
		return $row ?: null;
	}

	/**
	 * True when no *required* level ranks above the member's current rung — i.e.
	 * they have passed every required level of the training (grandfathered).
	 */
	static function is_complete($member_id, $training_id)
	{
		$rung = self::member_rung($member_id, $training_id);
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT COUNT(*) FROM psrsearch_training_level l " .
			"WHERE l.training_id = ? AND l.required = 1 AND " . self::LEVEL_RANK . " > ?";
		$db->prepare($sql)->bind(array((int) $training_id, $rung));
		$remaining = (int) $db->loadResult();
		return $remaining === 0 && $rung > 0;
	}

	/** Number of levels in a training (for progress display). */
	static function level_count($training_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_training_level WHERE training_id = ?")
			->bind(array((int) $training_id));
		return (int) $db->loadResult();
	}

	/** A training's pass threshold (default 80). */
	private static function pass_threshold($training_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT pass_threshold FROM psrsearch_training WHERE id = ?")
			->bind(array((int) $training_id));
		$v = $db->loadResult();
		return $v === null ? 80 : (int) $v;
	}

	/* ===================================================================
	 * The attempt flow (per training)
	 * =================================================================== */

	/**
	 * Seed a fresh attempt: up to the training's set_size random items from the
	 * level into psrsearch_training_attempt. Idempotent: does nothing if the
	 * member already has an attempt in this training.
	 *
	 * @return  int  number of items seeded (0 if an attempt already existed)
	 */
	static function start_attempt($member_id, $training_id, $level_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT COUNT(*) FROM psrsearch_training_attempt WHERE member_id = ? AND training_id = ?")
			->bind(array((int) $member_id, (int) $training_id));
		if ((int) $db->loadResult() > 0)
		{
			return 0;
		}

		$db->prepare("SELECT set_size FROM psrsearch_training WHERE id = ?")
			->bind(array((int) $training_id));
		$size = (int) $db->loadResult();
		$size = $size > 0 ? $size : 10;

		$db->prepare("SELECT item_id FROM psrsearch_training_level_item WHERE level_id = ? ORDER BY RAND() LIMIT " . (int) $size)
			->bind(array((int) $level_id));
		$item_ids = $db->loadColumn();

		foreach ($item_ids as $item_id)
		{
			$db->prepare("INSERT INTO psrsearch_training_attempt (member_id, training_id, level_id, item_id, completed, is_correct) VALUES (?, ?, ?, ?, NULL, NULL)")
				->bind(array((int) $member_id, (int) $training_id, (int) $level_id, (int) $item_id));
			$db->execute();
		}

		return count($item_ids);
	}

	/**
	 * The member's current (first outstanding) item in a training, joined to its
	 * item row. The answer_key JSON is decoded and the item is presented with
	 * the legacy plot column names (plot_filename/plot_type/jname/pulsar/...) so
	 * existing level views and the shared scorer work unchanged.
	 *
	 * @return  array|null  item fields + set_id (attempt id), level_id, or null
	 */
	static function current_item($member_id, $training_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT a.id AS set_id, a.level_id AS level_id, a.item_id AS cert_plot_id, ti.* " .
			"FROM psrsearch_training_attempt a " .
			"JOIN psrsearch_training_item ti ON ti.id = a.item_id " .
			"WHERE a.member_id = ? AND a.training_id = ? AND a.completed IS NULL " .
			"ORDER BY a.id ASC LIMIT 1";
		$db->prepare($sql)->bind(array((int) $member_id, (int) $training_id));
		$row = $db->loadAssoc();

		return $row ? self::present_item($row) : null;
	}

	/**
	 * Map a training_item row (with JSON answer_key) onto the legacy plot shape
	 * the views and scorer expect: plot_filename/plot_path/plot_type/jname/
	 * hint_text plus the decoded pulsar/rfi/noise/new answer flags.
	 */
	private static function present_item(array $row)
	{
		$key = array();
		if (isset($row['answer_key']) && $row['answer_key'] !== '' && $row['answer_key'] !== null)
		{
			$decoded = json_decode((string) $row['answer_key'], true);
			if (is_array($decoded))
			{
				$key = $decoded;
			}
		}

		$row['id']            = (int) $row['id'];
		$row['plot_filename'] = $row['media_filename'];
		$row['plot_path']     = $row['media_path'];
		$row['plot_type']     = $row['media_type'];
		$row['jname']         = $row['label'];
		$row['pulsar']        = (int) ($key['pulsar'] ?? 0);
		$row['rfi']           = (int) ($key['rfi'] ?? 0);
		$row['noise']         = (int) ($key['noise'] ?? 0);
		$row['new']           = (int) ($key['new'] ?? 0);

		return $row;
	}

	/**
	 * Progress over the member's current attempt in a training.
	 *
	 * @return  array  [correct, completed]
	 */
	static function progress($member_id, $training_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT COUNT(*) FROM psrsearch_training_attempt WHERE member_id = ? AND training_id = ? AND completed = 1")
			->bind(array((int) $member_id, (int) $training_id));
		$completed = (int) $db->loadResult();

		$db->prepare("SELECT COUNT(*) FROM psrsearch_training_attempt WHERE member_id = ? AND training_id = ? AND completed = 1 AND is_correct = 1")
			->bind(array((int) $member_id, (int) $training_id));
		$correct = (int) $db->loadResult();

		return array($correct, $completed);
	}

	/**
	 * Grade the member's current item in a training: evaluate the answer via the
	 * level's handler, mark the attempt row completed. No-op (null) if nothing
	 * is outstanding.
	 *
	 * @param   array  $level   the level row (supplies `handler` and training_id)
	 * @return  array|null  evaluate_answer() result {correct, category, feedback}
	 */
	static function grade($member_id, array $level, array $answer)
	{
		$current = self::current_item($member_id, (int) $level['training_id']);
		if (!$current)
		{
			return null;
		}

		$result = Certifications::evaluate_answer((string) $level['handler'], $current, $answer);

		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("UPDATE psrsearch_training_attempt SET completed = 1, is_correct = ? WHERE id = ?")
			->bind(array($result['correct'] ? 1 : 0, (int) $current['set_id']));
		$db->execute();

		return $result;
	}

	/**
	 * Finish an attempt: record a completion row with the score
	 * (correct/completed*100) and clear the member's attempt for this training.
	 * A failing attempt is recorded too.
	 *
	 * @return  array  {score:int, passed:bool}
	 */
	static function finish($member_id, $training_id, $level_id)
	{
		list($correct, $completed) = self::progress($member_id, $training_id);
		$score = $completed > 0 ? (int) ($correct / $completed * 100) : 0;

		$db = Models\Database::getPsrsearchDBO();

		// Record the grade in the shared legacy ledger (cert_id = the level id).
		$db->prepare("INSERT INTO psrsearch_completed_certifications (cert_id, member_id, score, `date`) VALUES (?, ?, ?, NOW())")
			->bind(array((int) $level_id, (int) $member_id, $score));
		$db->execute();

		$db->prepare("DELETE FROM psrsearch_training_attempt WHERE member_id = ? AND training_id = ?")
			->bind(array((int) $member_id, (int) $training_id));
		$db->execute();

		$threshold = self::pass_threshold($training_id);

		return array('score' => $score, 'passed' => $score >= $threshold);
	}

	/** Clear a member's in-progress attempt and completion history for a training. */
	static function reset($member_id, $training_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("DELETE FROM psrsearch_training_attempt WHERE member_id = ? AND training_id = ?")
			->bind(array((int) $member_id, (int) $training_id));
		$db->execute();

		// Clear this training's grades from the shared legacy ledger, scoped via
		// the level join so only this training's completions are removed.
		$db->prepare("DELETE cc FROM psrsearch_completed_certifications cc " .
			"JOIN psrsearch_training_level l ON l.id = cc.cert_id " .
			"WHERE cc.member_id = ? AND l.training_id = ?")
			->bind(array((int) $member_id, (int) $training_id));
		$db->execute();
	}

	/**
	 * Grant a training's credential on completion. Adds the training's
	 * credential_role (if any). For the certification training, also sets the
	 * legacy members.status = 2 that other systems (and the retiring Flask app)
	 * read — a documented back-compat shim keyed on the training slug.
	 *
	 * @param  array  $training  the training row (name, credential_role)
	 */
	static function grant_credential($member_id, array $training)
	{
		if (!empty($training['credential_role']))
		{
			Models\Roles::add_to_role($member_id, (string) $training['credential_role']);
		}

		if (($training['name'] ?? '') === 'certification')
		{
			$db = Models\Database::getPsrsearchDBO();
			$db->prepare("UPDATE psrsearch_members SET status = 2 WHERE member_id = ?")
				->bind(array((int) $member_id));
			$db->execute();
		}
	}

	/* ===================================================================
	 * Page content (per training)
	 * =================================================================== */

	/** A training page's HTML ('' when none). */
	static function page_content($training_id, $slug)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT content FROM psrsearch_training_page WHERE training_id = ? AND slug = ?")
			->bind(array((int) $training_id, (string) $slug));
		$content = $db->loadResult();
		return $content === null ? '' : (string) $content;
	}

	/** Insert or update a training page's HTML. */
	static function save_page_content($training_id, $slug, $html, $member_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = "INSERT INTO psrsearch_training_page (training_id, slug, content, modified, modified_by) " .
			"VALUES (?, ?, ?, NOW(), ?) " .
			"ON DUPLICATE KEY UPDATE content = VALUES(content), modified = NOW(), modified_by = VALUES(modified_by)";
		$db->prepare($sql)->bind(array((int) $training_id, (string) $slug, (string) $html, (int) $member_id));
		$db->execute();
	}

	/* ===================================================================
	 * Admin editing: levels and items.
	 *
	 * Items are stored with a JSON answer_key but presented to the admin views
	 * in the legacy plot shape (pulsar/rfi/noise/new/jname/plot_*), the same as
	 * the member flow, so the existing editor templates work unchanged.
	 * =================================================================== */

	/** The items (questions) in a level, presented in legacy plot shape. Pages when $limit given. */
	static function items_for_level($level_id, $limit = null, $offset = 0)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT ti.* FROM psrsearch_training_item ti " .
			"JOIN psrsearch_training_level_item li ON li.item_id = ti.id " .
			"WHERE li.level_id = ? ORDER BY ti.id";
		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}
		$db->prepare($sql)->bind(array((int) $level_id));

		return array_map(array(self::class, 'present_item'), $db->loadAssocList());
	}

	/** How many items a level holds. */
	static function count_items_for_level($level_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_training_level_item WHERE level_id = ?")
			->bind(array((int) $level_id));
		return (int) $db->loadResult();
	}

	/** One item by id, in legacy plot shape, or null. */
	static function item($item_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT * FROM psrsearch_training_item WHERE id = ?")->bind(array((int) $item_id));
		$row = $db->loadAssoc();
		return $row ? self::present_item($row) : null;
	}

	/**
	 * Insert or update an item. Accepts the legacy plot field names (from the
	 * existing editor form) and folds the answer flags into the JSON answer_key.
	 *
	 * @return  int  the item id
	 */
	static function save_item(array $data)
	{
		$db = Models\Database::getPsrsearchDBO();

		$answer_key = json_encode(array(
			'pulsar' => (int) (bool) ($data['pulsar'] ?? 0),
			'rfi'    => (int) (bool) ($data['rfi'] ?? 0),
			'noise'  => (int) (bool) ($data['noise'] ?? 0),
			'new'    => (int) (bool) ($data['new'] ?? 0),
		));

		$cols = array(
			'media_type'      => (string) ($data['plot_type'] ?? ''),
			'media_path'      => (string) ($data['plot_path'] ?? ''),
			'media_filename'  => (string) ($data['plot_filename'] ?? ''),
			'label'           => (string) ($data['jname'] ?? ''),
			'hint_text'       => (string) ($data['hint_text'] ?? ''),
			'hint_image_name' => (string) ($data['hint_image_name'] ?? ''),
			'hint_image_path' => (string) ($data['hint_image_path'] ?? ''),
			'answer_key'      => $answer_key,
		);

		$id = isset($data['id']) ? (int) $data['id'] : 0;

		if ($id > 0)
		{
			$set = implode(', ', array_map(function ($c) { return "`$c` = ?"; }, array_keys($cols)));
			$bind = array_values($cols);
			$bind[] = $id;
			$db->prepare("UPDATE psrsearch_training_item SET $set WHERE id = ?")->bind($bind);
			$db->execute();
			return $id;
		}

		$names = '`' . implode('`, `', array_keys($cols)) . '`';
		$ph    = implode(', ', array_fill(0, count($cols), '?'));
		$db->prepare("INSERT INTO psrsearch_training_item ($names) VALUES ($ph)")->bind(array_values($cols));
		$db->execute();
		return (int) $db->insertid();
	}

	/** Delete an item and remove it from every level. */
	static function delete_item($item_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("DELETE FROM psrsearch_training_level_item WHERE item_id = ?")->bind(array((int) $item_id));
		$db->execute();
		$db->prepare("DELETE FROM psrsearch_training_item WHERE id = ?")->bind(array((int) $item_id));
		$db->execute();
	}

	/** Add an item to a level (idempotent). */
	static function assign_item($level_id, $item_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("INSERT IGNORE INTO psrsearch_training_level_item (level_id, item_id) VALUES (?, ?)")
			->bind(array((int) $level_id, (int) $item_id));
		$db->execute();
	}

	/** Remove an item from a level. */
	static function unassign_item($level_id, $item_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("DELETE FROM psrsearch_training_level_item WHERE level_id = ? AND item_id = ?")
			->bind(array((int) $level_id, (int) $item_id));
		$db->execute();
	}

	/** The level ids an item belongs to. */
	static function item_levels($item_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT level_id FROM psrsearch_training_level_item WHERE item_id = ? ORDER BY level_id")
			->bind(array((int) $item_id));
		return $db->loadColumn();
	}

	/**
	 * Create a new level in a training. Appends to the end of the ladder by
	 * default (level number and sort_order = current max + 1 within the
	 * training). Returns the new level id.
	 */
	static function create_level($training_id, array $data)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT COALESCE(MAX(level), 0) + 1 FROM psrsearch_training_level WHERE training_id = ?")
			->bind(array((int) $training_id));
		$next_level = (int) $db->loadResult();

		$db->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM psrsearch_training_level WHERE training_id = ?")
			->bind(array((int) $training_id));
		$next_sort = (int) $db->loadResult();

		$level    = isset($data['level']) && (int) $data['level'] > 0 ? (int) $data['level'] : $next_level;
		$sort     = isset($data['sort_order']) && (int) $data['sort_order'] > 0 ? (int) $data['sort_order'] : $next_sort;
		$required = isset($data['required']) ? (int) (bool) $data['required'] : 1;
		$name     = (string) ($data['name'] ?? '');

		$db->prepare("INSERT INTO psrsearch_training_level (training_id, level, sort_order, required, name, title, description, handler) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
			->bind(array(
				(int) $training_id, $level, $sort, $required,
				$name,
				(string) ($data['title'] ?? ''),
				(string) ($data['description'] ?? ''),
				(string) ($data['handler'] ?? $name),
			));
		$db->execute();

		return (int) $db->insertid();
	}

	/** Edit a level's metadata (level number, required flag, title). */
	static function save_level($level_id, array $data)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sets = array();
		$vals = array();
		$map  = array('level' => 'int', 'required' => 'bool', 'title' => 'string', 'description' => 'string', 'handler' => 'string');
		foreach ($map as $col => $type)
		{
			if (!array_key_exists($col, $data))
			{
				continue;
			}
			$sets[] = "`$col` = ?";
			$vals[] = $type === 'int' ? (int) $data[$col]
				: ($type === 'bool' ? (int) (bool) $data[$col] : (string) $data[$col]);
		}
		if (!$sets)
		{
			return;
		}
		$vals[] = (int) $level_id;
		$db->prepare("UPDATE psrsearch_training_level SET " . implode(', ', $sets) . " WHERE id = ?")->bind($vals);
		$db->execute();
	}

	/** Persist a new ladder order: rewrite each level's sort_order to its 1-based position. */
	static function reorder_levels(array $ordered_ids)
	{
		$db = Models\Database::getPsrsearchDBO();
		$pos = 0;
		foreach ($ordered_ids as $id)
		{
			$pos++;
			$db->prepare("UPDATE psrsearch_training_level SET sort_order = ? WHERE id = ?")
				->bind(array($pos, (int) $id));
			$db->execute();
		}
	}
}
