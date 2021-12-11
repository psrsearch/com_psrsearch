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
			SELECT t.team_id, 
    	    	YEAR(p.created),
        		COUNT(p.plot_id),
	        	SUM(p.known<>''), 
    	    	SUM(p.rfi<>0),
        		CURRENT_TIMESTAMP
	        FROM psrsearch_viewed_plots AS p, 
				psrsearch_students AS s, 
    	        psrsearch_studentteams AS st,
        	    psrsearch_teams AS t 
	        WHERE s.student_id=st.student_id 
			  AND p.member_id=s.member_id
    	      AND st.team_id = t.team_id 
        	GROUP BY team_id, YEAR(p.created)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupMonths()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_monthly_rollup`
  			SELECT  t.team_id, 
          		YEAR(p.created),
          		MONTH(p.created),
          		COUNT(p.plot_id),
          		SUM(p.known<>''), 
          		SUM(p.rfi<>0),
          		CURRENT_TIMESTAMP
        	FROM  psrsearch_viewed_plots AS p, 
            	psrsearch_studentteams AS st,
				psrsearch_students AS s, 
            	psrsearch_teams AS t 
        	WHERE s.student_id=st.student_id 
			 	AND p.member_id=s.member_id
          		AND st.team_id = t.team_id 
        	GROUP BY team_id, YEAR(p.created), MONTH(p.created)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupWeeks()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_weekly_rollup`
  			SELECT t.team_id, 
        		YEAR(p.created),
        		WEEK(p.created),
        		COUNT(p.plot_id),
        		SUM(p.known<>''), 
        		SUM(p.rfi<>0),
        		CURRENT_TIMESTAMP
        	FROM psrsearch_viewed_plots AS p, 
            	psrsearch_studentteams AS st, 
				psrsearch_students AS s, 
            	psrsearch_teams AS t 
        	WHERE s.student_id=st.student_id 
				AND p.member_id=s.member_id
          		AND st.team_id = t.team_id 
        	GROUP BY team_id, YEAR(p.created), WEEK(p.created)";

		$db->setQuery($sql);

		return $db->execute();
	}

	static function rollupTotals()
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "REPLACE INTO `psrsearch_teams_total_rollup`
  			SELECT t.team_id, 
          		COUNT(p.plot_id), 
          		SUM(p.known<>''), 
          		SUM(p.rfi<>0),
          		CURRENT_TIMESTAMP
        	FROM psrsearch_viewed_plots AS p, 
            	psrsearch_studentteams AS st, 
				psrsearch_students AS s, 
            	psrsearch_teams AS t 
        	WHERE s.student_id=st.student_id 
				AND p.member_id=s.member_id
    	  		AND st.team_id = t.team_id 
        	GROUP BY team_id";

		$db->setQuery($sql);

		return $db->execute();
	}



	static function team_summaries($year, $month, $week)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT t.team_name AS team, w.plot_count week, m.plot_count as month, a.plot_count AS total
        	FROM psrsearch_teams AS t 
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

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE  v.member_id=st.member_id AND YEAR(created) = YEAR(curdate()) and team_id=?';

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_this_month($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE v.member_id=st.member_id AND MONTH(created) = MONTH(curdate()) and YEAR(created) = YEAR(curdate()) and team_id=?';

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_this_week($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE v.member_id=st.member_id AND created >= CURDATE()- INTERVAL (DAYOFWEEK(CURDATE())-1) DAY AND team_id = ?';        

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

	static function teacher_viewed_plots_rfi($teacher_id)
	{
  		$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_teacher_viewed_plots AS v WHERE v.teacher_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}

	static function mentor_viewed_plots_rfi($mentor_id)
	{
  		$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_mentor_viewed_plots AS v WHERE v.mentor_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($mentor_id));

		return $db->loadResult();
	}

	static function teacher_viewed_plots_rfi($teacher_id)
	{
  		$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_teacher_viewed_plots AS v WHERE v.teacher_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($teacher_id));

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

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=? AND NOT rfi AND ( (known IS NULL) OR (known NOT REGEXP '[bBjJ][0-9]')) AND NOT new_pulsar";

		$db->prepare($sql)->bind( array($member_id));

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

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s  WHERE v.member_id=s.member_id AND s.student_id=st.student_id AND team_id=? AND NOT rfi AND ( (known IS NULL ) OR (known NOT REGEXP '[bBjJ][0-9]')) AND NOT new_pulsar";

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

	static function member_viewed_plots_known_count($member_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v WHERE v.member_id=? AND known REGEXP '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($member_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_known_count($team_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		if (is_numeric($team_id))
		{
			$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s  WHERE  v.member_id=s.member_id AND s.student_id=st.student_id AND team_id=? AND known REGEXP '[bBjJ][0-9]'";
		}
		else
		{
			$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st, psrsearch_students AS s, psrsearch_teams AS t  WHERE t.team_name=? AND v.member_id=s.member_id AND s.student_id=st.student_id AND st.team_id=t.team_id AND known REGEXP '[bBjJ][0-9]'";
		}

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function member_viewed_plots_summary($member_id)
	{
	    $total = self::member_viewed_plots_total($member_id);
		$known = self::member_viewed_plots_known_count($member_id);
		$rfi = self::member_viewed_plots_rfi($member_id);
		$noise = self::member_viewed_plots_noise($member_id);
		$newpulsar = self::member_viewed_plots_newpulsar($member_id);

		$result = array( 'total' => $total, 'known' => $known, 'rfi' => $rfi, 'noise' => $noise, 'newpulsar' => $newpulsar );

		return $result;
	}

	static function teacher_viewed_plots_total($teacher_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_teacher_viewed_plots WHERE teacher_id=?';

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}

	static function mentor_viewed_plots_total($mentor_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_mentor_viewed_plots WHERE mentor_id=?';

		$db->prepare($sql)->bind( array($mentor_id));

		return $db->loadResult();
	}

	static function teacher_viewed_plots_known_count($teacher_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_teacher_viewed_plots WHERE teacher_id=? AND known REGEXP '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadResult();
	}

	static function mentor_viewed_plots_known_count($mentor_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_mentor_viewed_plots WHERE mentor_id=? AND known REGEXP '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($mentor_id));

		return $db->loadResult();
	}

	static function viewed_plots($filter, $member_type, $id)
	{
        $db = Models\Database::getPsrsearchDBO();

		if (in_array($member_type,array('member','student','astronomer')))
		{
			$member_type = 'member';
			$table = 'psrsearch_viewed_plots';
		}
		else if ($member_type == 'teacher')
		{
			$table = 'psrsearch_teacher_viewed_plots';
		}
		else if ($member_type == 'mentor')
		{
			$table = 'psrsearch_mentor_viewed_plots';
		}
		else
		{
			return array();
		}

		$select_values = '0, created, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment';
		$id_clause = "AND v.${member_type}_id=?";

		if ($filter == 'all')
		{
			$filter_clause = ' AND 1 ';
		}
		else if ($filter == 'best')
		{
			$filter_clause = " AND known NOT LIKE '%b%' and known NOT LIKE '%j%' ORDER BY (profile+subints+subbands+v.DM) DESC limit 0, 1000";
		}
		else if ($filter == 'known')
		{
			$filter_clause = " AND known REGEXP '[bBjJ][0-9]'";

		}
		else if ($filter == 'rfi')
		{
			$filter_clause = " AND rfi=1";
		}
		else if ($filter == 'noise')
		{
			$filter_clause = " AND rfi=0 AND (known IS NULL OR NOT known REGEXP '[bBjJ][0-9]')";
		}
		else
		{
			return array();
		}

		$sql = "SELECT ${select_values} FROM ${table} AS v, psrsearch_plots AS p WHERE p.plot_id = v.plot_id ${id_clause} ${filter_clause}";

		$db->prepare($sql)->bind( array($id));

		return $db->loadRowList();
	}

}

