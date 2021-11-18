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
	static function rollupYears()
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_yearly_rollup`
  SELECT  t.team_id, 
          YEAR(p.date_reviewed),
          COUNT(p.plot_id),
          SUM(p.known<>''), 
          SUM(p.rfi<>0),
          CURRENT_TIMESTAMP
        FROM  psrsearch_viewed_plots AS p, 
              psrsearch_studentteams AS st, 
              psrsearch_teams AS t 
        WHERE p.student_id=st.student_id 
          AND st.team_id = t.team_id 
        GROUP BY team_id, YEAR(p.date_reviewed)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupMonths()
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_monthly_rollup`
  SELECT  t.team_id, 
          YEAR(p.date_reviewed),
          MONTH(p.date_reviewed),
          COUNT(p.plot_id),
          SUM(p.known<>''), 
          SUM(p.rfi<>0),
          CURRENT_TIMESTAMP
        FROM  psrsearch_viewed_plots AS p, 
              psrsearch_studentteams AS st, 
              psrsearch_teams AS t 
        WHERE p.student_id=st.student_id 
          AND st.team_id = t.team_id 
        GROUP BY team_id, YEAR(p.date_reviewed), MONTH(p.date_reviewed)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupWeeks()
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_weekly_rollup`
  SELECT  t.team_id, 
          YEAR(p.date_reviewed),
          WEEK(p.date_reviewed),
          COUNT(p.plot_id),
          SUM(p.known<>''), 
          SUM(p.rfi<>0),
          CURRENT_TIMESTAMP
        FROM  psrsearch_viewed_plots AS p, 
              psrsearch_studentteams AS st, 
              psrsearch_teams AS t 
        WHERE p.student_id=st.student_id 
          AND st.team_id = t.team_id 
        GROUP BY team_id, YEAR(p.date_reviewed), WEEK(p.date_reviewed)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupTotals()
	{
                $db = Models\Database::getPsrsearchDBO();


		$sql = "REPLACE INTO `psrsearch_teams_total_rollup`
  SELECT  t.team_id, 
          COUNT(p.plot_id), 
          SUM(p.known<>''), 
          SUM(p.rfi<>0),
          CURRENT_TIMESTAMP
        FROM  psrsearch_viewed_plots AS p, 
              psrsearch_studentteams AS st, 
              psrsearch_teams AS t 
        WHERE p.student_id=st.student_id 
          AND st.team_id = t.team_id 
        GROUP BY team_id";

		$db->setQuery($sql);

		return $db->execute();
	}



	static function team_summaries($year, $month, $week)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT t.team_name AS team, w.plot_count week, m.plot_count as month, a.plot_count AS total
                                FROM
                                        psrsearch_teams AS t 
					LEFT JOIN psrsearch_teams_total_rollup AS a ON t.team_id = a.team_id
					LEFT JOIN psrsearch_teams_weekly_rollup AS w ON t.team_id = w.team_id AND w.year = ? AND w.week = ?
					LEFT JOIN psrsearch_teams_monthly_rollup AS m ON t.team_id = m.team_id AND m.year = ? AND m.month = ?
					ORDER BY week DESC,month DESC,total DESC';

		$db->prepare($sql)->bind( array($year, $week, $year, $month) );

		$result = $db->loadAssocList();

		return $result;
	}


	static function team_viewed_plots_this_year($team_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE  v.student_id=st.student_id AND YEAR(date_reviewed) = YEAR(curdate()) and team_id=?';

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_this_month($team_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE v.student_id=st.student_id AND MONTH(date_reviewed) = MONTH(curdate()) and YEAR(date_reviewed) = YEAR(curdate()) and team_id=?';

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_this_week($team_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE v.student_id=st.student_id AND date_reviewed >= CURDATE()- INTERVAL (DAYOFWEEK(CURDATE())-1) DAY AND team_id = ?';        

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_total($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		if (is_numeric($team_id))
		{
			$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s  WHERE  v.member_id=s.member_id AND s.student_id = st.student_id AND team_id=?';
		}
		else
		{
			$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s, psrsearch_teams AS t  WHERE t.team_name=? AND v.member_id=s.member_id AND s.student_id = st.student_id AND st.team_id=t.team_id';
		}

		$db->prepare($sql)->bind( array($team_id));

		$result = $db->loadResult();

		return ($result);
	}

	static function student_viewed_plots_this_year($student_id)
	{
		$sql = 'SELECT plot_id FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE  v.student_id=st.student_id AND YEAR(date_reviewed) = YEAR(curdate()) and team_id=?';
	}

	static function student_viewed_plots_this_month($student_id)
	{
	}

	static function student_viewed_plots_this_week($student_id)
	{
	}

	static function student_viewed_plots_total($student_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=?';

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function student_viewed_plots_rfi($student_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function student_viewed_plots_newpulsar($student_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=? AND new_pulsar";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function student_viewed_plots_noise($student_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=? AND NOT rfi AND NOT known regexp '[bBjJ][0-9]' AND NOT new_pulsar";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_rfi($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=st.student_id AND team_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_noise($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=st.student_id AND team_id=? AND NOT rfi AND NOT known regexp '[bBjJ][0-9]' AND NOT new_pulsar";

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_newpulsar($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=st.student_id AND team_id=? AND new_pulsar";

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function student_viewed_plots_known_count($student_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=? AND known regexp '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_known_count($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();


		if (is_numeric($team_id))
		{
			$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s  WHERE  v.member_id=s.member_id AND s.student_id=st.student_id AND team_id=? AND known regexp '[bBjJ][0-9]'";
		}
		else
		{
			$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s, psrsearch_teams AS t  WHERE t.team_name=? AND v.member_id=s.member_id AND s.student_id=st.student_id AND st.team_id=t.team_id AND known regexp '[bBjJ][0-9]'";
		}

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}
	static function student_viewed_plots_pending($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0 FROM psrsearch_viewed_plots WHERE student_id=?;";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function student_viewed_plots_summary($student_id)
	{
        $total = self::student_viewed_plots_total($student_id);
		$known = self::student_viewed_plots_known_count($student_id);
		$rfi = self::student_viewed_plots_rfi($student_id);
		$noise = self::student_viewed_plots_noise($student_id);
		$newpulsar = self::student_viewed_plots_newpulsar($student_id);

		return array( 'total' => $total, 'known' => $known, 'rfi' => $rfi, 'noise' => $noise, 'newpulsar' => $newpulsar );
	}

	static function teacher_best_viewed_plots($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.teacher_id=? AND known NOT LIKE '%b%' and known NOT LIKE '%j%' ORDER BY (profile+subints+subbands+v.DM) DESC limit 0, 1000";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadRowList();
	}
	static function teacher_viewed_plots_total($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_teacher_viewed_plots WHERE teacher_id=?';

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}

	static function teacher_viewed_plots_rfi($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_teacher_viewed_plots WHERE teacher_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}

	static function teacher_viewed_plots_known_count($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_teacher_viewed_plots WHERE teacher_id=? AND known regexp '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}

	static function teacher_viewed_plots_pending($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0 FROM psrsearch_teacher_viewed_plots WHERE teacher_id=?;";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}
	static function all_viewed_plots_this_year($student_id)
	{
		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE  v.student_id=st.student_id AND YEAR(date_reviewed) = YEAR(curdate()) and team_id=?';
	}

	static function all_viewed_plots_this_month($student_id)
	{
	}

	static function all_viewed_plots_this_week($student_id)
	{
	}

	static function all_viewed_plots_total($student_id)
	{
	}

	static function student_viewed_plots($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT p.plot_id, date_reviewed, mjd, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, period, p.DM, chi2 FROM psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.student_id=?';

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}
	static function teacher_viewed_plots($teacher_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT p.plot_id, date_reviewed, mjd, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, period, p.DM, chi2 FROM psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.teacher_id=?';

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadRowList();
	}

	static function student_best_viewed_plots($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.student_id=? AND known NOT LIKE '%b%' and known NOT LIKE '%j%' ORDER BY (profile+subints+subbands+v.DM) DESC limit 0, 1000";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}

	static function student_knownpulsars_viewed_plots($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.student_id=? AND known regexp '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}

	static function teacher_knownpulsars_viewed_plots($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.teacher_id=? AND known regexp '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadRowList();
	}

	static function student_rfi_viewed_plots($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.student_id=? AND rfi=1";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}

	static function teacher_rfi_viewed_plots($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id AND v.teacher_id=? AND rfi=1";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadRowList();
	}

}

