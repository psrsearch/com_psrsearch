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

		/* 
			It should be noted that avg() averages all non-null values, which is exactly the behavior expected
			here. AVG(COALESCE(profile,0)) would count NULL as 0, but that is NOT what we want. If the subplot
			did not get graded (expert mode) it should not count toward the subplot averages 
		*/

		/*
		   	Determine consensus of final vote.

           	Not simply highest vote.

			any new_pulsar votes: aggregatge rating is new pulsar
			otherwise any known_pulsar votes: aggregate rating is known pulsar
			otherwise combine rfi and noise votes, noting which was bigger
			compare rfi+noise to maybe votes, aggregate rating is the higher
		*/

        $sql = "
			INSERT INTO psrsearch_finished_plots (plot_id,survey_id,profile,subints,subbands,dmcurve,score,noise,rfi,maybe,known,new_pulsar,sub_date,count,wcount)
			SELECT 
				plot_id, 
				survey_id, 
				AVG(profile)   AS profile, 
				AVG(subints)   AS subints, 
				AVG(subbands)  AS subbands, 
				AVG(DM)        AS dmcurve, 
				AVG(profile)+AVG(subints)+AVG(subbands)+AVG(DM) AS score, 
				SUM(COALESCE(new_pulsar,0)) <= 0 AND SUM( known IS NOT NULL AND known <> '') <= 0 AND SUM(COALESCE(maybe,0))  < (SUM(COALESCE(noise,0)) + SUM(COALESCE(rfi,0))) AND (SUM(COALESCE(rfi,0)) < SUM(COALESCE(noise,0))) AS noise,
				SUM(COALESCE(new_pulsar,0)) <= 0 AND SUM( known IS NOT NULL AND known <> '') <= 0 AND SUM(COALESCE(maybe,0))  < (SUM(COALESCE(noise,0)) + SUM(COALESCE(rfi,0))) AND (SUM(COALESCE(rfi,0)) >= SUM(COALESCE(noise,0))) AS rfi,
				SUM(COALESCE(new_pulsar,0)) <= 0 AND SUM( known IS NOT NULL AND known <> '') <= 0 AND SUM(COALESCE(maybe,0)) >= (SUM(COALESCE(noise,0)) + SUM(COALESCE(rfi,0))) AS maybe,
				SUM(COALESCE(new_pulsar,0)) <= 0 AND SUM( known IS NOT NULL AND known <> '') > 0 AS known,
				SUM(COALESCE(new_pulsar,0)) > 0 AS new_pulsar,
				GREATEST(MAX(modified),MAX(created)) AS sub_date,
				COUNT(plot_id) AS count, 
				SUM(weight)    AS wcount
			FROM psrsearch_viewed_plots 
			GROUP BY plot_id
			WHERE plot_id=? 
			ON DUPLICATE KEY UPDATE 
				survey_id=VALUES(survey_id),
				profile=VALUES(profile),
				subints=VALUES(subints),
				subbands=VALUES(subbands),
				dmcurve=VALUES(dmcurve),
				score=VALUES(score),
				noise=VALUES(noise),
				rfi=VALUES(rfi),
				maybe=VALUES(maybe),
				known=VALUES(known),
				new_pulsar=VALUES(new_pulsar),
				sub_date=VALUES(sub_date),
				count=VALUES(count),
				wcount=VALUES(wcount);
			";

		$db->prepare($sql)->bind( array($plot_id));
		$db->execute();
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

