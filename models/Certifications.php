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

class Certifications
{
	static function member_summaries()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT	psrsearch_completed_certifications.member_id, 
				firstname,
				lastname,
				MAX(cert_id) as max_cert_id,
				MAX(case when cert_id=1 then score else 0 end) as cert1_score, 
				MAX(case when cert_id=2 then score else 0 end) as cert2_score,
				MAX(case when cert_id=3 then score else 0 end) as cert3_score,
				MAX(case when cert_id=4 then score else 0 end) as cert4_score,
				MAX(case when cert_id=5 then score else 0 end) as cert5_score,
				SUM(case when cert_id=1 then 1 else 0 end) as cert1_count,
				SUM(case when cert_id=2 then 1 else 0 end) as cert2_count,
				SUM(case when cert_id=3 then 1 else 0 end) as cert3_count,
				SUM(case when cert_id=4 then 1 else 0 end) as cert4_count,
				SUM(case when cert_id=5 then 1 else 0 end) as cert5_count
			FROM psrsearch_completed_certifications, psrsearch_members
			WHERE psrsearch_completed_certifications.member_id = psrsearch_members.member_id
			GROUP BY member_id";

        $db->setQuery($sql);
        return $db->loadAssocList();
    }

	static function neoteric_certification_level($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT cert_id FROM psrsearch_completed_certifications WHERE score >= 80 AND member_id=? ORDER BY cert_id DESC LIMIT 1";

		$db->prepare($sql)->bind( array($member_id));

		$result = $db->loadResult();

		return $result;
	}

	static function legacy_certification_level($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$member = Models\Members::member($member_id);

		$sql = "SELECT status AS status, sub_test1, sub_test2 FROM psrsearch_members AS m WHERE m.member_id=?";

		$db->prepare($sql)->bind( array($member_id));

		$result = $db->loadAssoc();

		if (($result['sub_test1'] == 0) && ($result['sub_test2'] == 0))
		{
			return null;
		}

		if ($result['status'] == 2 && $result['sub_test2'])
		{
			$level = 2;
		}
		else if ($result['status'] == 1 && $result['sub_test1'])
		{
			$level = 1;
		}
		else
		{
			$level = 0;
		}

		return $level;
	}

	static function is_certified($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$member = Models\Members::member($member_id);

		$sql = "SELECT status AS status FROM psrsearch_smembers AS m WHERE where m.member_id=?";
		$db->prepare($sql, array($member_id));

		$result = $db->loadResult();

		return $result == 2;
	}

	/* ===================================================================
	 * Certification module: the attempt flow.
	 *
	 * Ported from the Flask certification app (psc/views.py). A member works
	 * through certification "levels" (cert_type 1..5: pulsar, knownpulsar,
	 * rfi, full, singlepulse). Each attempt draws up to 10 plots from the
	 * level's certification_sets into current_certification_set; the member
	 * grades each; finishing records a completed_certifications row with the
	 * score (correct/completed*100) and clears the set. Pass = score >= 80.
	 *
	 * All SQL lives here; the controller orchestrates. evaluate_answer() is
	 * pure (no DB) so the per-level scoring is unit-testable in isolation.
	 * =================================================================== */

	/**
	 * The certification row for a given cert_type (the level ladder). Used to
	 * resolve "the next level to attempt" = cert_type (level + 1).
	 *
	 * @return  array|null  {id, cert_type, cert_name, cert_title, cert_description}
	 */
	static function certification_by_type($cert_type)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT id, cert_type, cert_name, cert_title, cert_description " .
			"FROM psrsearch_certifications WHERE cert_type=? LIMIT 1";
		$db->prepare($sql)->bind(array($cert_type));

		$row = $db->loadAssoc();

		return $row ?: null;
	}

	/**
	 * Seed a fresh attempt: up to 10 random plots from the certification's set
	 * into current_certification_set (completed/is_correct left NULL).
	 *
	 * Idempotent: if the member already has any current-set rows, do nothing —
	 * this mirrors the Flask `if not current_set` guard so a page reload does
	 * not redraw the plots mid-attempt.
	 *
	 * @return  int  number of plots seeded (0 if a set already existed)
	 */
	static function start_set($member_id, $cert_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT COUNT(*) FROM psrsearch_current_certification_set WHERE member_id=?")
			->bind(array($member_id));
		if ((int) $db->loadResult() > 0)
		{
			return 0;
		}

		$db->prepare("SELECT cert_plot_id FROM psrsearch_certification_sets WHERE cert_id=? ORDER BY RAND() LIMIT 10")
			->bind(array($cert_id));
		$plot_ids = $db->loadColumn();

		foreach ($plot_ids as $plot_id)
		{
			$db->prepare("INSERT INTO psrsearch_current_certification_set (member_id, cert_plot_id, completed, is_correct) VALUES (?, ?, NULL, NULL)")
				->bind(array($member_id, $plot_id));
			$db->execute();
		}

		return count($plot_ids);
	}

	/**
	 * The member's current (first outstanding) plot, joined to its answer key.
	 *
	 * @return  array|null  the certification_plot columns plus `set_id`
	 *                      (current_certification_set.id) and `cert_plot_id`,
	 *                      or null when nothing is outstanding.
	 */
	static function current_plot($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT ccs.id AS set_id, ccs.cert_plot_id AS cert_plot_id, cp.* " .
			"FROM psrsearch_current_certification_set ccs " .
			"JOIN psrsearch_certification_plot cp ON cp.id = ccs.cert_plot_id " .
			"WHERE ccs.member_id = ? AND ccs.completed IS NULL " .
			"ORDER BY ccs.id ASC LIMIT 1";
		$db->prepare($sql)->bind(array($member_id));

		$row = $db->loadAssoc();

		return $row ?: null;
	}

	/**
	 * Progress over the member's current set.
	 *
	 * @return  array  [correct, completed]
	 */
	static function progress($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT COUNT(*) FROM psrsearch_current_certification_set WHERE member_id=? AND completed=1")
			->bind(array($member_id));
		$completed = (int) $db->loadResult();

		$db->prepare("SELECT COUNT(*) FROM psrsearch_current_certification_set WHERE member_id=? AND completed=1 AND is_correct=1")
			->bind(array($member_id));
		$correct = (int) $db->loadResult();

		return array($correct, $completed);
	}

	/**
	 * Grade the member's current plot: evaluate the answer, then mark the
	 * current-set row completed with is_correct set. No-op (returns null) if
	 * nothing is outstanding.
	 *
	 * @return  array|null  evaluate_answer() result {correct, category, feedback}
	 */
	static function grade_plot($member_id, $cert_name, array $answer)
	{
		$current = self::current_plot($member_id);
		if (!$current)
		{
			return null;
		}

		$result = self::evaluate_answer($cert_name, $current, $answer);

		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("UPDATE psrsearch_current_certification_set SET completed=1, is_correct=? WHERE id=?")
			->bind(array($result['correct'] ? 1 : 0, $current['set_id']));
		$db->execute();

		return $result;
	}

	/**
	 * Finish an attempt: record a completed_certifications row with the score
	 * (an integer percentage, correct/completed*100) and clear the current set.
	 * A failing attempt is recorded too (matches the Flask app).
	 *
	 * @return  array  {score:int, passed:bool}
	 */
	static function finish($member_id, $cert_id)
	{
		list($correct, $completed) = self::progress($member_id);
		$score = $completed > 0 ? (int) ($correct / $completed * 100) : 0;

		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("INSERT INTO psrsearch_completed_certifications (cert_id, member_id, score, `date`) VALUES (?, ?, ?, NOW())")
			->bind(array($cert_id, $member_id, $score));
		$db->execute();

		$db->prepare("DELETE FROM psrsearch_current_certification_set WHERE member_id=?")
			->bind(array($member_id));
		$db->execute();

		return array('score' => $score, 'passed' => $score >= 80);
	}

	/**
	 * Clear a member's in-progress set and their completion history — the
	 * Flask `/certification/reset` behaviour (start certification over).
	 */
	static function reset($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("DELETE FROM psrsearch_current_certification_set WHERE member_id=?")
			->bind(array($member_id));
		$db->execute();

		$db->prepare("DELETE FROM psrsearch_completed_certifications WHERE member_id=?")
			->bind(array($member_id));
		$db->execute();
	}

	/**
	 * Mark a member fully certified: set members.status = 2 (the Flask app's
	 * signal that all levels are passed) and grant the psc-certified role so
	 * cert-required surveys open immediately. Idempotent.
	 */
	static function mark_certified($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("UPDATE psrsearch_members SET status=2 WHERE member_id=?")
			->bind(array($member_id));
		$db->execute();

		Models\Roles::add_to_role($member_id, 'psc-certified');
	}

	/**
	 * Score a single answer for a level. Pure: no DB, no side effects — the
	 * per-level scoring rules ported verbatim from the Flask app (views.py).
	 *
	 * @param   string  $cert_name  pulsar | knownpulsar | rfi | full | singlepulse
	 * @param   array   $plot       the certification_plot answer key
	 *                              (pulsar, rfi, noise, jname, hint_text, plot_type)
	 * @param   array   $answer     the submission (type, jname, sub-scores)
	 * @return  array   {correct:bool, category:'success'|'warning', feedback:string}
	 */
	static function evaluate_answer($cert_name, array $plot, array $answer)
	{
		$pulsar = (int) ($plot['pulsar'] ?? 0);
		$rfi    = (int) ($plot['rfi'] ?? 0);
		$noise  = (int) ($plot['noise'] ?? 0);
		$jname  = (string) ($plot['jname'] ?? '');
		$hint   = (string) ($plot['hint_text'] ?? '');
		$ptype  = (string) ($plot['plot_type'] ?? '');
		$type   = $answer['type'] ?? null;

		switch ($cert_name)
		{
			case 'pulsar':
				if (($type === 'pulsar' && $pulsar) || ($type === 'noise' && $noise))
				{
					return self::_ok($pulsar
						? "Nice work! You've correctly identified this plot as a pulsar"
						: "Nice work! You've correctly identified this plot as not a pulsar");
				}
				return self::_no($pulsar ? ("This plot is a pulsar " . $hint) : $hint);

			case 'rfi':
				if (($type === 'RFI' && $rfi) || ($type === 'noise' && $noise))
				{
					return self::_ok("Nice work! You've correctly identified this plot as {$type}.");
				}
				return self::_no($hint);

			case 'knownpulsar':
				$name = ltrim((string) ($answer['jname'] ?? ''));
				if ($jname === $name)
				{
					return self::_ok("Nice work! You've correctly identified pulsar {$jname}");
				}
				return self::_no("This plot is pulsar {$jname}, but you've identified it as {$name}. It was detected " . $hint);

			case 'full':
				$avg = ((float) ($answer['bestprofile'] ?? 0) + (float) ($answer['dm'] ?? 0)
					+ (float) ($answer['phasetime'] ?? 0) + (float) ($answer['phasefreq'] ?? 0)) / 4.0;
				return self::_evaluate_graded($cert_name, $type, $answer, $avg, $pulsar, $rfi, $noise, $jname, $hint, $ptype);

			case 'singlepulse':
				$avg = ((float) ($answer['npdm'] ?? 0) + (float) ($answer['dm'] ?? 0)
					+ (float) ($answer['sndm'] ?? 0)) / 3.0;
				return self::_evaluate_graded($cert_name, $type, $answer, $avg, $pulsar, $rfi, $noise, $jname, $hint, $ptype);
		}

		return self::_no('Unknown certification.');
	}

	/**
	 * Shared scoring for the "full" and "singlepulse" levels: the answer must
	 * match the plot's class AND the averaged sub-plot score must agree
	 * (>= 2.0 for a pulsar, <= 2.0 for RFI/noise). Ported from views.py.
	 */
	private static function _evaluate_graded($cert_name, $type, array $answer, $avg, $pulsar, $rfi, $noise, $jname, $hint, $ptype)
	{
		if (($type === 'RFI' && $rfi) || ($type === 'noise' && $noise))
		{
			if ($avg > 2.0)
			{
				return self::_no("Although you've correctly identified this plot as {$type}, the average score you've given the sub-plots is too high.  Make sure that you carefully grade each sub-plot.");
			}
			return self::_ok("Nice work! You've correctly identified this plot as {$type}");
		}

		if ($type === 'pulsar')
		{
			$name = ltrim((string) ($answer['jname'] ?? ''));
			if ($jname === $name)
			{
				if ($avg < 2.0)
				{
					return self::_no("You've correctly identified PSR {$jname}. However, the average score you've given the sub-plots is too low. Make sure that you carefully grade each sub-plot");
				}
				return self::_ok("Nice work! You've correctly identified PSR {$jname}.");
			}

			if ($cert_name === 'full')
			{
				return self::_no("You incorrectly identified this plot as {$name}. " . $hint);
			}
			return self::_no("This is PSR {$jname}, but you've identified it as {$name}. " . $hint);
		}

		// A definite call that doesn't match the plot's actual class.
		if ($pulsar == 1)
		{
			return self::_no("This plot is pulsar {$jname}. " . $hint);
		}
		if ($cert_name === 'full')
		{
			return self::_no("This plot is {$ptype}, but you identified it as {$type}. " . $hint);
		}
		return self::_no("You incorrectly identified this plot as {$type}. " . $hint);
	}

	private static function _ok($feedback)
	{
		return array('correct' => true, 'category' => 'success', 'feedback' => $feedback);
	}

	private static function _no($feedback)
	{
		return array('correct' => false, 'category' => 'warning', 'feedback' => $feedback);
	}

	/* ===================================================================
	 * Certification content administration (CRUD).
	 *
	 * The editable content of the certification training:
	 *   certifications        the 5 levels (title/description)
	 *   certification_plot    the questions + answer key (flags, jname, hint,
	 *                         plot image path)
	 *   certification_sets    which plots belong to which level
	 *
	 * Used by the admin cert-content editor. All SQL here.
	 * =================================================================== */

	/** The editable columns of a certification_plot (whitelist for save). */
	private static $plot_columns = array(
		'pulsar', 'rfi', 'noise', 'jname', 'new', 'hint_text',
		'hint_image_name', 'hint_image_path', 'plot_type', 'plot_path', 'plot_filename',
	);

	/**
	 * The ladder rung of a certification, as a SQL expression. `sort_order`
	 * drives the sequence; it falls back to cert_type then id so legacy or
	 * not-yet-migrated rows (sort_order IS NULL) still order sanely. Alias `c`
	 * must be the psrsearch_certifications table in the surrounding query.
	 */
	const LADDER_RANK = "COALESCE(c.sort_order, c.cert_type, c.id)";

	/** All certifications (the level ladder) with how many plots each holds. */
	static function certifications_with_counts()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT c.id, c.cert_type, c.sort_order, c.required, c.cert_name, c.cert_title, c.cert_description, " .
			"COUNT(cs.cert_plot_id) AS plot_count " .
			"FROM psrsearch_certifications c " .
			"LEFT JOIN psrsearch_certification_sets cs ON cs.cert_id = c.id " .
			"GROUP BY c.id, c.cert_type, c.sort_order, c.required, c.cert_name, c.cert_title, c.cert_description " .
			"ORDER BY " . self::LADDER_RANK . ", c.id";
		$db->setQuery($sql);

		return $db->loadAssocList();
	}

	/** One certification (level) by its id. */
	static function certification($cert_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT id, cert_type, sort_order, required, cert_name, cert_title, cert_description FROM psrsearch_certifications WHERE id=?")
			->bind(array($cert_id));

		$row = $db->loadAssoc();

		return $row ?: null;
	}

	/** Edit a level's title and description. */
	static function update_certification($cert_id, $title, $description)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("UPDATE psrsearch_certifications SET cert_title=?, cert_description=? WHERE id=?")
			->bind(array((string) $title, (string) $description, $cert_id));
		$db->execute();
	}

	/* ===================================================================
	 * Certification ladder (decoupled from row id / cert_type).
	 *
	 * Historically id == cert_type == position (1..5), and the Flask app still
	 * hard-wires that assumption (it orders by cert_id). To let the granted
	 * level (cert_type) and the ladder sequence (sort_order) vary independently
	 * — while staying byte-for-byte compatible with today's data, where
	 * sort_order == cert_type == id — the PHP training flow sequences members
	 * through these helpers instead of doing arithmetic on cert_type/id.
	 *
	 * Grandfather rule for `required`: a member is fully certified once no
	 * *required* certification ranks above their highest attained rung. Optional
	 * levels never block; a new required level only affects members below it, so
	 * to force existing members to take one it must rank above the current max.
	 * =================================================================== */

	/**
	 * The member's highest attained rung: the ladder value of their highest
	 * passing (score >= 80) certification, or 0 if they have passed none.
	 * Decoupled successor to "max passed cert_id".
	 */
	static function member_rung($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT MAX(" . self::LADDER_RANK . ") " .
			"FROM psrsearch_completed_certifications cc " .
			"JOIN psrsearch_certifications c ON c.id = cc.cert_id " .
			"WHERE cc.member_id = ? AND cc.score >= 80";
		$db->prepare($sql)->bind(array($member_id));

		return (int) $db->loadResult();
	}

	/**
	 * The next certification the member should attempt: the lowest-ranked level
	 * whose ladder value exceeds their highest attained rung. Null when the
	 * ladder is cleared. Decoupled successor to certification_by_type(level+1).
	 *
	 * @return  array|null  {id, cert_type, sort_order, required, cert_name, cert_title, cert_description}
	 */
	static function next_certification($member_id)
	{
		$rung = self::member_rung($member_id);

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT c.id, c.cert_type, c.sort_order, c.required, c.cert_name, c.cert_title, c.cert_description " .
			"FROM psrsearch_certifications c " .
			"WHERE " . self::LADDER_RANK . " > ? " .
			"ORDER BY " . self::LADDER_RANK . ", c.id LIMIT 1";
		$db->prepare($sql)->bind(array($rung));

		$row = $db->loadAssoc();

		return $row ?: null;
	}

	/**
	 * True when no *required* certification ranks above the member's highest
	 * attained rung — i.e. they have passed every required level. Decoupled,
	 * grandfathered successor to the hard-coded "level >= 5" ceiling.
	 */
	static function is_fully_certified($member_id)
	{
		$rung = self::member_rung($member_id);

		// No attempts yet cannot be "fully certified" (unless the ladder is
		// empty, which is not a real configuration).
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(*) FROM psrsearch_certifications c " .
			"WHERE c.required = 1 AND " . self::LADDER_RANK . " > ?";
		$db->prepare($sql)->bind(array($rung));

		$remaining = (int) $db->loadResult();

		// Guard against the "no rung yet" case: rung 0 with required levels
		// present means there is still something above them.
		return $remaining === 0 && $rung > 0;
	}

	/**
	 * Create a new certification. Appends to the end of the ladder by default
	 * (sort_order and cert_type = current max + 1), which keeps it compatible
	 * with the legacy Flask app (contiguous ids/cert_types). Returns the new id.
	 */
	static function create_certification(array $data)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->setQuery("SELECT COALESCE(MAX(cert_type), 0) + 1 FROM psrsearch_certifications");
		$next_type = (int) $db->loadResult();

		$db->setQuery("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM psrsearch_certifications");
		$next_sort = (int) $db->loadResult();

		$cert_type  = isset($data['cert_type']) && (int) $data['cert_type'] > 0 ? (int) $data['cert_type'] : $next_type;
		$sort_order = isset($data['sort_order']) && (int) $data['sort_order'] > 0 ? (int) $data['sort_order'] : $next_sort;
		$required   = isset($data['required']) ? (int) (bool) $data['required'] : 1;

		$db->prepare("INSERT INTO psrsearch_certifications (cert_type, sort_order, required, cert_name, cert_title, cert_description) VALUES (?, ?, ?, ?, ?, ?)")
			->bind(array(
				$cert_type, $sort_order, $required,
				(string) ($data['cert_name'] ?? ''),
				(string) ($data['cert_title'] ?? ''),
				(string) ($data['cert_description'] ?? ''),
			));
		$db->execute();

		return (int) $db->insertid();
	}

	/**
	 * Edit a certification's metadata: granted level (cert_type), required flag,
	 * name, title and description. sort_order is managed separately via
	 * reorder_certifications(). Only the passed keys are written.
	 */
	static function save_certification($cert_id, array $data)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sets = array();
		$vals = array();
		$map  = array(
			'cert_type'        => 'int',
			'required'         => 'bool',
			'cert_name'        => 'string',
			'cert_title'       => 'string',
			'cert_description' => 'string',
		);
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

		$vals[] = (int) $cert_id;
		$db->prepare("UPDATE psrsearch_certifications SET " . implode(', ', $sets) . " WHERE id=?")
			->bind($vals);
		$db->execute();
	}

	/**
	 * Persist a new ladder order. $ordered_ids is the certification ids in the
	 * desired sequence; each row's sort_order is rewritten to its 1-based
	 * position. (Infrastructure for admin drag-reorder — see the admin
	 * controller for why it is gated while the Flask app is live.)
	 */
	static function reorder_certifications(array $ordered_ids)
	{
		$db = Models\Database::getPsrsearchDBO();

		$pos = 0;
		foreach ($ordered_ids as $id)
		{
			$pos++;
			$db->prepare("UPDATE psrsearch_certifications SET sort_order=? WHERE id=?")
				->bind(array($pos, (int) $id));
			$db->execute();
		}
	}

	/**
	 * The plots (questions) belonging to a certification, with their answer
	 * keys. Pass $limit to page the result ($offset from the start); omit it
	 * for the whole set. LIMIT/OFFSET are cast to int and inlined (PDO will not
	 * bind them as integers), never taken from user input directly.
	 */
	static function plots_for_certification($cert_id, $limit = null, $offset = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT cp.* FROM psrsearch_certification_plot cp " .
			"JOIN psrsearch_certification_sets cs ON cs.cert_plot_id = cp.id " .
			"WHERE cs.cert_id = ? ORDER BY cp.id";

		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}

		$db->prepare($sql)->bind(array($cert_id));

		return $db->loadAssocList();
	}

	/** How many plots belong to a certification (for pagination). */
	static function count_plots_for_certification($cert_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT COUNT(*) FROM psrsearch_certification_sets WHERE cert_id=?")
			->bind(array($cert_id));

		return (int) $db->loadResult();
	}

	/** One certification_plot (question + answer key) by id. */
	static function plot($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT * FROM psrsearch_certification_plot WHERE id=?")->bind(array($plot_id));

		$row = $db->loadAssoc();

		return $row ?: null;
	}

	/**
	 * Insert or update a certification_plot. With a positive $data['id'] it
	 * updates that row; otherwise it inserts a new one. Only whitelisted
	 * columns are written; flags are coerced to 0/1 and text to strings (so no
	 * NULLs are bound).
	 *
	 * @return  int  the plot's id
	 */
	static function save_plot(array $data)
	{
		$db = Models\Database::getPsrsearchDBO();

		$flags = array('pulsar', 'rfi', 'noise', 'new');
		$values = array();
		foreach (self::$plot_columns as $col)
		{
			$raw = $data[$col] ?? ($col === 'jname' || strpos($col, 'hint') === 0 || strpos($col, 'plot') === 0 ? '' : 0);
			$values[$col] = in_array($col, $flags) ? (int) (bool) $raw : (string) $raw;
		}

		$id = isset($data['id']) ? (int) $data['id'] : 0;

		if ($id > 0)
		{
			$set = implode(', ', array_map(function ($c) { return "`$c`=?"; }, self::$plot_columns));
			$bind = array_values($values);
			$bind[] = $id;
			$db->prepare("UPDATE psrsearch_certification_plot SET $set WHERE id=?")->bind($bind);
			$db->execute();

			return $id;
		}

		$cols = '`' . implode('`, `', self::$plot_columns) . '`';
		$placeholders = implode(', ', array_fill(0, count(self::$plot_columns), '?'));
		$db->prepare("INSERT INTO psrsearch_certification_plot ($cols) VALUES ($placeholders)")
			->bind(array_values($values));
		$db->execute();

		return (int) $db->insertid();
	}

	/** Delete a plot and remove it from every certification set. */
	static function delete_plot($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("DELETE FROM psrsearch_certification_sets WHERE cert_plot_id=?")->bind(array($plot_id));
		$db->execute();

		$db->prepare("DELETE FROM psrsearch_certification_plot WHERE id=?")->bind(array($plot_id));
		$db->execute();
	}

	/** Add a plot to a certification's set (idempotent). */
	static function assign_plot($cert_id, $plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("INSERT IGNORE INTO psrsearch_certification_sets (cert_id, cert_plot_id) VALUES (?, ?)")
			->bind(array($cert_id, $plot_id));
		$db->execute();
	}

	/** Remove a plot from a certification's set. */
	static function unassign_plot($cert_id, $plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("DELETE FROM psrsearch_certification_sets WHERE cert_id=? AND cert_plot_id=?")
			->bind(array($cert_id, $plot_id));
		$db->execute();
	}

	/** The certification ids a plot belongs to. */
	static function plot_certifications($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT cert_id FROM psrsearch_certification_sets WHERE cert_plot_id=? ORDER BY cert_id")
			->bind(array($plot_id));

		return $db->loadColumn();
	}

	/* ===================================================================
	 * Editable certification pages (rich HTML content).
	 *
	 * The overview and each level have an editable page authored in the admin
	 * with CKEditor and rendered member-side through the HubZero content
	 * pipeline (Html::content('prepare', ...)), which expands macros such as
	 * [[Video(...)]]. Keyed by slug: 'overview' or 'level-<cert_id>'.
	 * =================================================================== */

	/** The stored HTML for a certification page ('' when none set yet). */
	static function page_content($slug)
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->prepare("SELECT content FROM psrsearch_certification_pages WHERE slug=?")
			->bind(array((string) $slug));

		$content = $db->loadResult();

		return $content === null ? '' : (string) $content;
	}

	/** Insert or update a certification page's HTML content. */
	static function save_page_content($slug, $html, $member_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_certification_pages (slug, content, modified, modified_by) " .
			"VALUES (?, ?, NOW(), ?) " .
			"ON DUPLICATE KEY UPDATE content=VALUES(content), modified=NOW(), modified_by=VALUES(modified_by)";
		$db->prepare($sql)->bind(array((string) $slug, (string) $html, (int) $member_id));
		$db->execute();
	}
}
