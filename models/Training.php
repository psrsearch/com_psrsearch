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
 *   psrsearch_training_completion  passes/fails
 *   psrsearch_training_page       editable page content per training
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

	/** One training by its slug (name), or null. */
	static function training($slug)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT * FROM psrsearch_training WHERE name = ? LIMIT 1")
			->bind(array((string) $slug));
		$row = $db->loadAssoc();
		return $row ?: null;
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
			"FROM psrsearch_training_completion c " .
			"JOIN psrsearch_training_level l ON l.id = c.level_id " .
			"WHERE c.member_id = ? AND c.training_id = ? AND c.score >= ?";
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

		$db->prepare("INSERT INTO psrsearch_training_completion (member_id, training_id, level_id, score, `date`) VALUES (?, ?, ?, ?, NOW())")
			->bind(array((int) $member_id, (int) $training_id, (int) $level_id, $score));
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

		$db->prepare("DELETE FROM psrsearch_training_completion WHERE member_id = ? AND training_id = ?")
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
}
