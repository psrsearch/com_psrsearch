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

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE  v.student_id=st.student_id AND team_id=?';

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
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

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE student_id=?';

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function student_viewed_plots_rfi($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE student_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_rfi($team_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE  v.student_id=st.student_id AND team_id=? AND rfi=1';

		$db->prepare($sql)->bind( array($team_id));

		return $db->loadResult();
	}

	static function student_viewed_plots_known_count($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots WHERE student_id=? AND known regexp '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadResult();
	}

	static function team_viewed_plots_known_count($team_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS v, psrsearch_studentteams AS st WHERE  v.student_id=st.student_id AND team_id=? AND known regexp '[bBjJ][0-9]'";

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

		return array( 'total' => $total, 'known' => $known, 'rfi' => $rfi );
	}

	static function teacher_best_viewed_plots($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.teacher_id=? AND known NOT LIKE '%b%' and known NOT LIKE '%j%' ORDER BY (profile+subints+subbands+v.DM) DESC limit 0, 1000";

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

		$sql = 'SELECT plot_id, date_reviewed, mjd, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, period, p.DM, chi2 FROM psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.student_id=?';

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}
	static function teacher_viewed_plots($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT plot_id, date_reviewed, mjd, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, period, p.DM, chi2 FROM psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.teacher_id=?';

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadRowList();
	}

	static function student_best_viewed_plots($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.student_id=? AND known NOT LIKE '%b%' and known NOT LIKE '%j%' ORDER BY (profile+subints+subbands+v.DM) DESC limit 0, 1000";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}

	static function student_knownpulsars_viewed_plots($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.student_id=? AND known regexp '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}

	static function teacher_knownpulsars_viewed_plots($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.teacher_id=? AND known regexp '[bBjJ][0-9]'";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadRowList();
	}

	static function student_rfi_viewed_plots($student_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.student_id=? AND rfi=1";

		$db->prepare($sql)->bind( array($student_id));

		return $db->loadRowList();
	}

	static function teacher_rfi_viewed_plots($teacher_id)
	{
                $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT 0, date_reviewed, RA_hr, RA_min, RA_sec, Dec_deg, Dec_min, Dec_sec, mjd, period, p.DM, chi2, profile, subints, subbands, v.DM, rfi, known, comment from psrsearch_teacher_viewed_plots AS v, psrsearch_plots AS p WHERE p.id = v.plot_id AND v.teacher_id=? AND rfi=1";

		$db->prepare($sql)->bind( array($teacher_id));

		return $db->loadRowList();
	}

}

