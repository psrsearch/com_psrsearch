<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class ViewedPlots
{
	static function rollupViews()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members AS sm, 
			(
				SELECT COUNT(member_id) AS nplots, member_id, survey_id 
				FROM psrsearch_viewed_plots 
				GROUP BY member_id, survey_id
			) AS n 
			SET sm.nplots = n.nplots 
			WHERE sm.member_id=n.member_id AND sm.survey_id=n.survey_id;";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupYears()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_yearly_rollup`
			SELECT team_id, 
    	    	YEAR(p.created),
        		COUNT(p.plot_id),
	        	SUM(p.known<>''), 
    	    	SUM(p.rfi<>0),
        		CURRENT_TIMESTAMP
	        FROM psrsearch_viewed_plots AS p
        	GROUP BY team_id, YEAR(p.created)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupMonths()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_monthly_rollup`
  			SELECT  team_id, 
          		YEAR(p.created),
          		MONTH(p.created),
          		COUNT(p.plot_id),
          		SUM(p.known<>''), 
          		SUM(p.rfi<>0),
          		CURRENT_TIMESTAMP
        	FROM  psrsearch_viewed_plots AS p
        	GROUP BY team_id, YEAR(p.created), MONTH(p.created)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupWeeks()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_weekly_rollup`
  			SELECT team_id, 
        		YEAR(p.created),
        		WEEK(p.created),
        		COUNT(p.plot_id),
        		SUM(p.known<>''), 
        		SUM(p.rfi<>0),
        		CURRENT_TIMESTAMP
        	FROM psrsearch_viewed_plots AS p
        	GROUP BY team_id, YEAR(p.created), WEEK(p.created)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupTeamTotals()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_total_rollup`
  			SELECT team_id, 
          		COUNT(p.plot_id), 
          		SUM(p.known<>''), 
          		SUM(p.rfi<>0),
          		CURRENT_TIMESTAMP
        	FROM psrsearch_viewed_plots AS p
        	GROUP BY team_id";

		$db->setQuery($sql);

		return $db->execute();
	}

	/**
	 * Recompute psrsearch_surveys_total_rollup from ground truth. Run every
	 * few minutes by cron. Also acts as a safety net for the incremental
	 * writers in viewed_plots_record_grade / finished_plots_viewed_plots_sync /
	 * plots_viewed_plots_sync: if any of them drift, the next cron tick
	 * corrects the row.
	 *
	 * viewed_plots rows are pre-aggregated in a derived table so that plots
	 * with multiple graders do not multiply the consensus SUMs from
	 * finished_plots (naive multi-join bug).
	 */
	static function rollupSurveyTotals()
	{
		$db = Models\Database::getPsrsearchDBO();

		$db->transactionStart();

		$sql = "REPLACE INTO psrsearch_surveys_total_rollup
				(survey_id, plot_count, finished_count, view_count,
				 known_count, rfi_count, noise_count, maybe_count, new_count,
				 created, modified)
			SELECT
				p.survey_id,
				SUM(p.data_type IN (1,3,10)),
				SUM(p.data_type = 3),
				COALESCE(SUM(vp.view_count), 0),
				SUM(COALESCE(fp.known, 0)),
				SUM(COALESCE(fp.rfi, 0)),
				SUM(COALESCE(fp.noise, 0)),
				SUM(COALESCE(fp.maybe, 0)),
				SUM(COALESCE(fp.new_pulsar, 0)),
				CURRENT_TIMESTAMP,
				CURRENT_TIMESTAMP
			FROM psrsearch_plots AS p
			LEFT JOIN psrsearch_finished_plots AS fp
				ON fp.plot_id = p.plot_id
			LEFT JOIN (
				SELECT plot_id, COUNT(*) AS view_count
				FROM psrsearch_viewed_plots
				GROUP BY plot_id
			) AS vp ON vp.plot_id = p.plot_id
			WHERE p.data_type IN (1,3,10)
			GROUP BY p.survey_id";

		$db->setQuery($sql);
		$db->execute();

		$db->transactionCommit();
	}

	/** How many plots were graded (viewed_plots) since a datetime — dashboard trend. */
	static function graded_since($since)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_viewed_plots WHERE created >= ?")->bind(array((string) $since));
		return (int) $db->loadResult();
	}

	static function team_summaries($year, $month, $week)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT t.team_id AS team_id, t.team_name AS team, w.plot_count week, m.plot_count as month, a.plot_count AS total
        	FROM psrsearch_teams AS t 
				LEFT JOIN psrsearch_teams_total_rollup AS a ON t.team_id = a.team_id
				LEFT JOIN psrsearch_teams_weekly_rollup AS w ON t.team_id = w.team_id AND w.year = ? AND w.week = ?
				LEFT JOIN psrsearch_teams_monthly_rollup AS m ON t.team_id = m.team_id AND m.year = ? AND m.month = ?
			ORDER BY week DESC,month DESC,total DESC';

		$db->prepare($sql)->bind( array($year, $week, $year, $month) );

		$result = $db->loadAssocList();

		return $result;
	}

	static function team_viewed_plots_this_year($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE YEAR(created) = YEAR(curdate()) and team_id=? ';
		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= " AND member_id=?";
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		return $db->loadResult();
	}

	static function team_viewed_plots_this_month($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE MONTH(created) = MONTH(curdate()) and YEAR(created) = YEAR(curdate()) and team_id=?';

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= " AND member_id=?";
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		return $db->loadResult();
	}

	static function team_viewed_plots_this_week($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$binds = array();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE created >= CURDATE()- INTERVAL (DAYOFWEEK(CURDATE())-1) DAY AND team_id = ?';

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= " AND member_id=?";
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		return $db->loadResult();
	}

	static function total_viewed_plots_by_month($team_id = null, $member_id = null, $start = null, $end = null)
	{
		$db = Models\Database::getPsrsearchDBO();
		
		$where_clause = "WHERE 1";
		$binds = array();

		if ($team_id !== null)
		{
			$where_clause .= " AND team_id=?";
			$binds[] = $team_id;
		}

		if ($member_id !== null)
		{
			$where_clause .= " AND member_id=?";
			$binds[] = $member_id;
		}

		if ($start !== null)
		{
			$where_clause .= " AND created >= ?";
			$binds[] = $start;
		}

		if ($end !== null)
		{
			$where_clause .= " AND created <= ?";
			$binds[] = $end;
		}

		$sql = "SELECT DATE_FORMAT(created, '%m/%Y') AS month, COUNT(plot_id) AS count FROM psrsearch_viewed_plots $where_clause GROUP BY YEAR(created),month(created);";

		$db->prepare($sql)->bind( $binds );
		$result = $db->loadAssocList();

		return $result;
	}
	
	static function survey_total_viewed_plots_by_month($survey_id = null, $member_id = null, $start = null, $end = null)
	{
		$db = Models\Database::getPsrsearchDBO();
		
		$where_clause = "WHERE 1";
		$binds = array();

		if ($survey_id !== null)
		{
			$where_clause .= " AND survey_id=?";
			$binds[] = $survey_id;
		}

		if ($member_id !== null)
		{
			$where_clause .= " AND member_id=?";
			$binds[] = $member_id;
		}

		if ($start !== null)
		{
			$where_clause .= " AND created >= ?";
			$binds[] = $start;
		}

		if ($end !== null)
		{
			$where_clause .= " AND created <= ?";
			$binds[] = $end;
		}

		$sql = "SELECT DATE_FORMAT(created, '%m/%Y') AS month, COUNT(plot_id) AS count FROM psrsearch_viewed_plots $where_clause GROUP BY YEAR(created),month(created);";

		$db->prepare($sql)->bind( $binds );
		$result = $db->loadAssocList();

		return $result;
	}

	static function member_viewed_plots_total($member_id)
	{
      	$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=?';

		$db->prepare($sql)->bind( array($member_id));

		$result = $db->loadResult();

		return $result;
	}

	static function member_viewed_plots_rfi($member_id)
	{
  		$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($member_id));

		return $db->loadResult();
	}

	static function member_viewed_plots_maybe($member_id)
	{
  		$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=? AND maybe=1';

		$db->prepare($sql)->bind( array($member_id));

		return $db->loadResult();
	}

	static function member_viewed_plots_newpulsar($member_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=? AND new_pulsar";

		$db->prepare($sql)->bind( array($member_id));

		return $db->loadResult();
	}

	static function member_viewed_plots_noise($member_id)
	{
        $db = Models\Database::getPsrsearchDBO();

	$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=? AND noise";

		$db->prepare($sql)->bind( array($member_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_total($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE team_id=?';

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function survey_viewed_plots_total($survey_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE survey_id=?';

		$binds[] = $survey_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function team_viewed_plots_rfi($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE team_id=? AND rfi=1';

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function survey_viewed_plots_maybe($survey_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE survey_id=? AND maybe=1';

		$binds[] = $survey_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function survey_viewed_plots_rfi($survey_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE survey_id=? AND rfi=1';

		$binds[] = $survey_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function team_viewed_plots_noise($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE team_id=? AND noise=1";

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function team_viewed_plots_maybe($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE team_id=? AND maybe=1";

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function survey_viewed_plots_noise($survey_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE survey_id=? AND noise=1";

		$binds[] = $survey_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function team_viewed_plots_newpulsar($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE team_id=? AND new_pulsar=1";

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function survey_viewed_plots_newpulsar($survey_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE survey_id=? AND new_pulsar=1";

		$binds[] = $survey_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function team_viewed_plots_known_count($team_id, $member_id = null)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE team_id=? AND known IS NOT NULL AND known != ''";

		$binds[] = $team_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function survey_viewed_plots_known_count($survey_id, $member_id = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE survey_id=? AND (known REGEXP '[bBjJ][0-9]' OR known REGEXP '[a-z][a-z][a-z]\\\+[0-9][0-9]')";

		$binds[] = $survey_id;

		if ($member_id)
		{
			$sql .= ' AND member_id=?';
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadResult();

		return ($result);
	}

	static function member_viewed_plots_known_count($member_id)
	{
        	$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=? AND (known REGEXP '[bBjJ][0-9]' OR known REGEXP '[a-z][a-z][a-z]\\\+[0-9][0-9]')";

		$db->prepare($sql)->bind( array($member_id));

		return $db->loadResult();
	}

	static function member_viewed_plots_summary($member_id)
	{
	        $total = self::member_viewed_plots_total($member_id); 
		$known = self::member_viewed_plots_known_count($member_id); 
		$rfi = self::member_viewed_plots_rfi($member_id);
		$noise = self::member_viewed_plots_noise($member_id);
		$newpulsar = self::member_viewed_plots_newpulsar($member_id);
		$maybe = self::member_viewed_plots_maybe($member_id);

		$result = array( 'total' => $total, 'known' => $known, 'rfi' => $rfi, 'noise' => $noise, 'maybe' => $maybe, 'newpulsar' => $newpulsar );

		return $result;
	}

	static function team_viewed_plots_summary($team_id, $member_id = null)
	{
	    $total = self::team_viewed_plots_total($team_id, $member_id);
		$known = self::team_viewed_plots_known_count($team_id, $member_id);
		$rfi = self::team_viewed_plots_rfi($team_id, $member_id);
		$noise = self::team_viewed_plots_noise($team_id, $member_id);
		$newpulsar = self::team_viewed_plots_newpulsar($team_id, $member_id);
		$maybe = self::team_viewed_plots_maybe($team_id, $member_id);

		$result = array( 'total' => $total, 'known' => $known, 'rfi' => $rfi, 'noise' => $noise, 'maybe' => $maybe, 'newpulsar' => $newpulsar );

		return $result;
	}

	static function viewed_plots($filter, $member_id = null, $team_id = null, $survey_id = null)
	{
		$binds = array();
	    $db = Models\Database::getPsrsearchDBO();

		$select_values = 'v.plot_id, created, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment';

		if ($member_id)
		{
			$id_clause = "AND v.member_id=?";
			$binds[] = $member_id;
		}
		else
		{
			$id_clause = "";
		}

		if ($team_id)
		{
			$team_id_clause = "AND v.team_id=?";
			$binds[] = $team_id;
		}
		else
		{
			$team_id_clause = "";
		}

		if ($survey_id)
		{
			$survey_id_clause = "AND v.survey_id=?";
			$binds[] = $survey_id;
		}
		else
		{
			$survey_id_clause = "";
		}

		if ($filter == 'all')
		{
			$filter_clause = ' AND 1 ';
		}
		else if ($filter == 'best')
		{
			$filter_clause = " AND 1 ORDER BY (profile+subints+subbands+v.DM) DESC limit 0, 1000";
		}
		else if ($filter == 'known' || $filter == 'knownpulsars')
		{
			$filter_clause = " AND (known REGEXP '[bBjJ][0-9]' OR known REGEXP '[a-z][a-z][a-z]\\\+[0-9][0-9]')";
		}
		else if ($filter == 'new' || $filter == 'newpulsars')
		{
			$filter_clause = " AND new_pulsar=1";
		}
		else if ($filter == 'new')
		{
			$filter_clause = " AND new_pulsar=1";

		}
		else if ($filter == 'rfi')
		{
			$filter_clause = " AND rfi=1";
		}
		else if ($filter == 'noise')
		{
			$filter_clause = " AND noise=1";
		}
		else
		{
			return array();
		}

		$sql = "SELECT ${select_values} FROM psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id ${id_clause} ${team_id_clause} ${survey_id_clause} ${filter_clause}";
		$db->prepare($sql)->bind( $binds );
		$result = $db->loadRowList();
		return $result;
	}

	static function viewed_plot_get_grade($plot_id, $member_id)
	{
	    $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT vp.*, p.plot_type FROM psrsearch_viewed_plots AS vp, psrsearch_plots AS p WHERE p.plot_id=vp.plot_id and vp.plot_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($plot_id, $member_id));
		
		$result = $db->loadObject();

		$grade = new \stdClass();
		$grade->plot1 = 0;
		$grade->plot2 = 0;
		$grade->plot3 = 0;
		$grade->plot4 = 0;
		$grade->comment = '';
		$grade->known = '';
		$grade->plotType = 0;

		if ($result)
		{
			$grade->plot1 = $result->profile;
			$grade->plot2 = $result->subints;
			$grade->plot3 = $result->subbands;
			$grade->plot4 = $result->DM;
			$grade->comment = $result->comment;
	
			if ($result->new_pulsar)
			{
				$grade->plotType = 3;
			}
			else if ($result->known)
			{
				$grade->plotType = 4;
				$grade->known = $result->known;
			}
			else if ($result->rfi)
			{
				$grade->plotType = 2;
			}
			else if ($result->maybe)
			{
				$grade->plotType = 5;
			}
			else
			{
				$grade->plotType = 1;
			}

			return $grade;
		}

		return false;

	}

	static function viewed_plots_get($plot_id)
	{
	    $db = Models\Database::getPsrsearchDBO();

		$sql = " SELECT vp.*, vp.DM AS dmcurve, s.alias AS survey_alias, m.*, t.*" .
			   " FROM psrsearch_viewed_plots AS vp " . 
			   "     JOIN psrsearch_surveys AS s ON s.survey_id=vp.survey_id " .
			   "     JOIN psrsearch_teams AS t ON t.team_id=vp.team_id " . 
			   "     JOIN psrsearch_members AS m ON m.member_id=vp.member_id " .
		       " WHERE vp.plot_id=? " .
		       " ORDER BY vp.modified ASC ";

		$db->prepare($sql)->bind( array($plot_id));
		
		$result = $db->loadObjectList();

		return $result;
	}

	static private function gradeName($grade)
	{
		if (!$grade)
		{
			return '';
		}

		if (isset($grade->noise) && $grade->noise)
		{
			return 'noise';
		}

		if (isset($grade->rfi) && $grade->rfi)
		{
			return 'rfi';
		}

		if (isset($grade->maybe) && $grade->maybe)
		{
			return 'maybe';
		}

		if (isset($grade->known) && $grade->known)
		{
			return 'known';
		}

		if (isset($grade->new) && $grade->new)
		{
			return 'new';
		}

		return '';
	}

	/**
	 * Incrementally maintain psrsearch_surveys_total_rollup.view_count in step
	 * with psrsearch_viewed_plots. Consensus verdict counts (known/rfi/…) are
	 * NOT touched here — those follow finished_plots consensus, and are
	 * adjusted in FinishedPlots::finished_plots_viewed_plots_sync. This split
	 * mirrors what rollupSurveyTotals() derives from ground truth, so a drift
	 * (from a lost update, a race, etc.) is corrected by the next cron tick.
	 *
	 * $delta is +1 on a new grade, -1 on an ungrade. Not called for regrades.
	 */
	private static function bump_view_count($survey_id, $delta)
	{
		if (!$survey_id || !$delta) return;

		$db = Models\Database::getPsrsearchDBO();

		// GREATEST guards against underflow if the rollup row is temporarily
		// stale (cron creates rows lazily on its first tick for new surveys).
		$sql = "UPDATE psrsearch_surveys_total_rollup
		        SET view_count = GREATEST(view_count + ?, 0)
		        WHERE survey_id = ?";
		$db->prepare($sql)->bind(array((int) $delta, $survey_id));
		$db->execute();
	}

	static function viewed_plots_record_grade($plot_id, $member_id, $grade)
	{
		$db = Models\Database::getPsrsearchDBO();

		$survey = Models\Surveys::plot_survey($plot_id);

		if ($grade === null)
		{
			// Ungrade path. Decrement view_count only if a row actually exists
			// to remove — otherwise the DELETE below is a no-op and we would
			// wrongly under-count.
			$sql = 'SELECT viewed_plot_id FROM psrsearch_viewed_plots WHERE plot_id=? AND member_id=?';
			$db->prepare($sql)->bind( array($plot_id, $member_id) );
			$had_row = (bool) $db->loadResult();

			$sql =	'DELETE FROM psrsearch_viewed_plots WHERE plot_id=? AND member_id=?';
			$db->prepare($sql)->bind( array($plot_id, $member_id) );
			$db->execute();

			$sql = 'UPDATE psrsearch_surveys_members SET nplots=nplots-1 WHERE survey_id=? AND member_id=?';
			$db->prepare($sql)->bind(array($survey['survey_id'], $member_id));
			$db->execute();

			if ($had_row)
			{
				self::bump_view_count($survey['survey_id'], -1);
			}

			return true;
		}

		if (!isset($grade->expert) || !$grade->expert)
		{
			if (!isset($grade->plot1) or !in_array($grade->plot1, array(null,1,2,3)))
			{
				return false;
			}

			if (!isset($grade->plot2) or !in_array($grade->plot2, array(null,1,2,3)))
			{
				return false;
			}

			if (!isset($grade->plot3) or !in_array($grade->plot3, array(null,1,2,3)))
			{
				return false;
			}

			if (!isset($grade->plot4) or !in_array($grade->plot4, array(null,1,2,3)))
			{
				return false;
			}
		}
		else
		{
			$grade->plot1 = null;
			$grade->plot2 = null;
			$grade->plot3 = null;
			$grade->plot4 = null;
		}

		if (!isset($grade->plotType) or !in_array($grade->plotType, array(1,2,3,4,5)))
		{
			return false;
		}

		if (!isset($grade->comment) || $grade->comment == '')
		{
			$grade->comment = null;
		}

		if (!isset($grade->known))
		{
			$grade->known = null;
		}

		if ($grade->plotType == 1)
		{
			$grade->noise = 1;
			$grade->rfi = 0;
			$grade->maybe = 0;
			$grade->known = null;
			$grade->new_pulsar = 0;
		}
		else if ($grade->plotType == 2)
		{
			$grade->noise = 0;
			$grade->rfi = 1;
			$grade->maybe = 0;
			$grade->known = null;
			$grade->new_pulsar = 0;
		}
		else if ($grade->plotType == 3)
		{
			$grade->noise = 0;
			$grade->rfi = 0;
			$grade->maybe = 0;
			$grade->known = null;
			$grade->new_pulsar = 1;
		}
		else if ($grade->plotType == 4)
		{
			$grade->noise = 0;
			$grade->rfi = 0;
			$grade->maybe = 0;

			if ($grade->known == '')
			{
				$grade->known = null;
			}

			$grade->new_pulsar = 0;
		}
		else if ($grade->plotType == 5)
		{
			$grade->noise = 0;
			$grade->rfi = 0;
			$grade->known = null;
			$grade->new_pulsar = 0;
			$grade->maybe = 1;
		}

		$team_id = Models\Teams::team_id($member_id);
		$survey_member = Models\Surveys::survey_member($survey['survey_id'], $member_id);

		$weight = ($survey_member['experience'] >= $survey['exp_expertview']) ? $survey['grade_expweight'] : 1.0;

		// Detect whether this INSERT will be a new row vs an update to an
		// existing grade, so we only bump view_count on true new inserts.
		// The lookup is not perfectly race-free against a concurrent grade by
		// the same member for the same plot, but that pair is prevented from
		// double-INSERTing by the unique key on (plot_id, member_id) anyway,
		// and any drift is corrected by rollupSurveyTotals().
		$sql = 'SELECT viewed_plot_id FROM psrsearch_viewed_plots WHERE plot_id=? AND member_id=?';
		$db->prepare($sql)->bind( array($plot_id, $member_id) );
		$is_new_grade = !((bool) $db->loadResult());

		$sql =	'INSERT INTO psrsearch_viewed_plots ' .
			'	(viewed_plot_id, plot_id, survey_id, profile, subints, subbands, dm, noise, rfi, maybe, known, member_id, team_id, comment, new_pulsar, created, modified,weight	) ' .
			'VALUE	(NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(),NOW(),?) ON DUPLICATE KEY UPDATE survey_id=?,profile=?,subints=?,subbands=?,dm=?,noise=?, rfi=?,maybe=?,known=?,team_id=?,comment=?,new_pulsar=?,modified=NOW(),weight=?';

		$db->prepare($sql)->bind( array($plot_id, $survey['survey_id'], $grade->plot1, $grade->plot2, $grade->plot3, $grade->plot4, $grade->noise,  $grade->rfi, $grade->maybe, $grade->known, $member_id, $team_id, $grade->comment, $grade->new_pulsar, $weight,
		$survey['survey_id'], $grade->plot1, $grade->plot2, $grade->plot3, $grade->plot4, $grade->noise, $grade->rfi, $grade->maybe, $grade->known, $team_id,$grade->comment,$grade->new_pulsar, $weight) );
		$db->execute();

		$viewed_plot_id = $db->insertid();

		$sql = 'UPDATE psrsearch_surveys_members SET nplots=nplots+1 WHERE survey_id=? AND member_id=?';
		$db->prepare($sql)->bind(array($survey['survey_id'], $member_id));
		$db->execute();

		if ($is_new_grade)
		{
			self::bump_view_count($survey['survey_id'], +1);
		}
		// Consensus verdict counts (known/rfi/…) are adjusted in
		// FinishedPlots::finished_plots_viewed_plots_sync, which the caller
		// (Plots::grade_plot) runs immediately after this returns.

		return $viewed_plot_id;
	}
}
