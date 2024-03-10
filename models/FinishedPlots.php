<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class FinishedPlots
{

	static function finished_plots_known_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE p.survey_id=? AND fp.known=1";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_rfi_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE p.survey_id=? AND rfi=1";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_maybe_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE p.survey_id=? AND maybe=1";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}


	static function finished_plots_noise_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE p.survey_id=? AND rfi=0 AND fp.known=0 AND new_pulsar=0";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_new_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE p.survey_id=? AND new_pulsar=1";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE p.survey_id=?";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	/*
		finish_plots_update($plot_id)

		Update the aggregate grades in table 'psrsearch_finished_plots' for plot 'plot_id'

		This function should probably only be called from within a transaction because
		of the TOCTOU-like race condition between computing the aggregate score and saving 
		them. The consequence of such a race is likely minor. We call this from 
		Plots::grade_plot which is transactioned.

		@TODO: In the future we may put the entire request into a transaction starting from
		the base controller. 
	*/

	static function finished_plots_viewed_plots_sync($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		/* Calculate aggregate grade from individual grades of this plot */


		/* It should be noted that avg() averages all non-null values, which is exactly the behavior expected
		   here. AVG(COALESCE(profile,0)) would count NULL as 0, but that is NOT what we want. If the subplot
		   did not get graded (expert mode) it should not count toward the subplot averages */

		$sql = 'SELECT 	p.plot_id, p.plot_type, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, p.period, p.dm, p.chi2, avg(vp.profile) AS profile, avg(vp.subints) AS subints, avg(vp.subbands) AS subbands, 
						avg(vp.DM) AS dmcurve, avg(vp.profile)+avg(vp.subints)+avg(vp.subbands)+avg(vp.DM) AS score, 0 AS known, sum(vp.rfi)>=3 AS rfi, p.filename, 0 AS status, max(vp.created) AS sub_date,
						count(p.plot_id) AS count, SUM(weight) AS wcount ' .
		'      FROM     psrsearch_viewed_plots AS vp, ' .
		'               psrsearch_plots        AS p ' .
		'      WHERE    vp.plot_id=p.plot_id ' .
		'      AND      vp.plot_id=? ' .
		'      GROUP BY vp.plot_id';

		$db->prepare($sql)->bind( array($plot_id));
		$result = $db->loadAssoc();

		/* If there are no aggregate score then this plot_id has not been graded by anyone and there is nothing to update */

		if (!$result)
		{
			$result = array( "profile" => null, "subints" => null, "subbands" => null, "dmcurve" => null, "score" => null, "known" => 0, "rfi" => 0, "count" => 0, "wcount" => 0 );
		}

		/* Attempt to update existing psrsearch_finished_plots record */

		$sets = array();
		$keys = array( 'profile', 'subints', 'subbands', 'dmcurve', 'score', 'known', 'rfi', 'count', 'wcount' );

		foreach($keys as $k)
		{
			$sets[] = "$k=?";
			$binds[] = $result[$k];
		}

		$binds[] = $plot_id;

		$sql = 'UPDATE psrsearch_finished_plots SET ' . implode(',',$sets) . ',sub_date=NOW() WHERE plot_id=?';
		$db->prepare($sql)->bind( $binds  );
		$db->execute();

		/* The record did not exist in psrsearch_finished_plots, so create a new record */

		if ($db->getAffectedRows() == 0)
		{
			array_pop($binds);
			array_unshift($binds,$plot_id);
			$sql =	'INSERT INTO psrsearch_finished_plots ( plot_id, profile, subints, subbands, dmcurve, score, known, rfi, count, wcount) ' .
			'	VALUE (?,?,?,?,?,?,?,?,?,?)';
			$db->prepare($sql)->bind( $binds  );
			$db->execute();
		}
	}

	static function finished_plots_get($plot_id)
	{
	    $db = Models\Database::getPsrsearchDBO();

		$sql = " SELECT fp.*, s.alias AS survey_alias" .
			   " FROM psrsearch_finished_plots AS fp " . 
			   "     JOIN psrsearch_surveys AS s ON s.survey_id=fp.survey_id " .
		       " WHERE fp.plot_id=? ";

		$db->prepare($sql)->bind( array($plot_id));
		
		$result = $db->loadObjectList();

		return $result;
	}

}

