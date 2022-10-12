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
		$result = $db->loadResult();
		return $result;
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

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE p.survey_id=? AND noise=1";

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
SELECT 	count(vp.plot_id) AS count, avg(vp.profile) AS profile, avg(vp.subints) AS subints, avg(vp.subbands) AS subbands, 
avg(vp.DM) AS dmcurve, avg(vp.profile)+avg(vp.subints)+avg(vp.subbands)+avg(vp.DM) AS score, sum(COALESCE(vp.rfi,0)) AS rfi, 
sum(COALESCE(vp.maybe,0)) AS maybe, sum(COALESCE(vp.noise,0)) AS noise, sum(COALESCE(vp.new_pulsar,0)) AS new_pulsar, SUM( CASE WHEN known THEN 1 ELSE 0 END ) AS known, 
CONCAT_WS(',',REPLACE(known,',',';')) AS known_names, CONCAT_WS(',',REPLACE(comment,',',';')) AS comment 
FROM     psrsearch_viewed_plots AS vp, 
psrsearch_plots        AS p 
WHERE    vp.plot_id=p.plot_id 
AND      vp.plot_id=1228669 
GROUP BY vp.plot_id;

*/
		$sql =	'SELECT p.survey_id, COUNT(vp.plot_id) AS count, AVG(vp.profile) AS profile, AVG(vp.subints) AS subints, AVG(vp.subbands) AS subbands, ' .
					'AVG(vp.DM) AS dmcurve, AVG(vp.profile)+AVG(vp.subints)+AVG(vp.subbands)+AVG(vp.DM) AS score, SUM(COALESCE(vp.rfi,0)) AS rfi, ' .
					'SUM(COALESCE(vp.maybe,0)) AS maybe, SUM(COALESCE(vp.noise,0)) AS noise, SUM(COALESCE(vp.new_pulsar,0)) AS new_pulsar, ' . 
					"SUM( CASE WHEN known <> '' AND known IS NOT NULL THEN 1 ELSE 0 END ) AS known, GROUP_CONCAT(REPLACE(known,',',';')) AS known_names " .
				'FROM psrsearch_viewed_plots AS vp, psrsearch_plots AS p '.
				'WHERE vp.plot_id=p.plot_id ' .
				'AND vp.plot_id=? ' .
				'GROUP BY vp.plot_id;';

		$db->prepare($sql)->bind( array($plot_id));
		$result = $db->loadAssoc();

		/* If there are no aggregate score then this plot_id has not been graded by anyone and there is nothing to update */

		if (!$result)
		{
			$sql = 'DELETE FROM psrsearch_finished_plots WHERE plot_id=?';
			$db->prepare($sql)->bind( array($plot_id));
			$db->execute();
			return false;
		}

		/*
			Determine consensus of final vote.

			Not simply highest vote.

			any new_pulsar votes: aggregatge rating is new pulsar
			otherwise any known_pulsar votes: aggregate rating is known pulsar
			otherwise combine rfi and noise votes, noting which was bigger
				compare rfi+noise to maybe votes, aggregate rating is the higher
		*/

		if ($result['new_pulsar'])
		{
			$result['new_pulsar'] = 1;
			$result['known'] = null;
			$result['maybe'] = 0;
			$result['rfi'] = 0;
			$result['noise'] = 0;
		}
		else if ($result['known'])
		{
			$result['new_pulsar'] = 0;
			$result['known'] = preg_replace('/,+/',',',trim($result['known_names'], " \n\r\t\v\x00,"));
			$result['maybe'] = 0;
			$result['rfi'] = 0;
			$result['noise'] = 0;
		}
		else
		{
			$result['new_pulsar'] = 0;
			$result['known'] = null;

			if ($result['maybe'] >= ($result['noise'] + $result['rfi']))
			{
				$result['maybe'] = 1;
				$result['noise'] = 0;
				$result['rfi'] = 0;
			}
			else if ($result['rfi'] >= $result['noise'])
			{			
				$result['maybe'] = 0;
				$result['rfi'] = 1;
				$result['noise'] = 0;
			}
			else
			{				
				$result['maybe'] = 0;
				$result['rfi'] = 0;
				$result['noise'] = 1;
			}
		}

		/* Attempt to update existing psrsearch_finished_plots record */

		$sets = array();
		$keys = array( 'survey_id', 'profile', 'subints', 'subbands', 'dmcurve', 'score', 'noise', 'rfi', 'maybe', 'known', 'new_pulsar', 'count' );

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
			$sql =	'INSERT INTO psrsearch_finished_plots ( plot_id, survey_id, profile, subints, subbands, dmcurve, score, noise, rfi, maybe, known, new_pulsar, count, sub_date) ' .
			'	VALUE (?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())';
			$db->prepare($sql)->bind( $binds  );
			$db->execute();
		}
	}

}

