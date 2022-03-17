<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */
namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;
use \Components\Psrsearch\Helpers; 

include_once __DIR__ . DS . 'Database.php';
include_once dirname(__DIR__) . DS . 'helpers' . DS . 'Log.php';

class Plots
{
	static function previous_plot_id($survey_id, $member_id)
	{
		if ($member_id <= 0)
		{
			return null;
		}

		$db = Models\Database::getPsrsearchDBO();

                /* most recent plot recorded in viewed_plots */

		$sql ='SELECT plot_id FROM psrsearch_viewed_plots WHERE survey_id = ? AND member_id = ? ORDER BY created DESC LIMIT 1';

		$db->prepare($sql)->bind( array($survey_id, $member_id) );

		$id = $db->loadResult();

	}

	static function next_plot_id($survey_id, $member_id, $team_id)
	{
		// state = 0, placeholder for unfinished plot (member_id = 0)
		// state = 1, current plot for given user
		// state = 2, plot has been skipped for a given user
		// state = 3, plot has been graded for a given user


		if ($member_id <= 0)
		{
			return null;
		}

		$db = Models\Database::getPsrsearchDBO();

                // state = 1 = current plot
		$sql = 'SELECT plot_id FROM psrsearch_unfinished_plots WHERE survey_id = ? AND member_id = ? AND state = 1 LIMIT 1';

		$db->prepare($sql)->bind( array($survey_id, $member_id) );

		$id = $db->loadResult();

		if ($id == null)
		{
			$sql =	'INSERT INTO psrsearch_unfinished_plots  (id, plot_id, survey_id, member_id, team_id, state, modified, created) ' .
				'SELECT NULL, plot_id, ?, ?, ?, 1, NOW(), NOW() ' .
				'FROM psrsearch_unfinished_plots ' .
				'WHERE survey_id=? ' .
				'GROUP by plot_id ';
				
			if ($team_id)
			{
				// $sql .=	'HAVING SUM(CASE WHEN member_id=0 THEN 0 WHEN team_id=? THEN 100000 WHEN member_id!=? THEN 1 ELSE 1000000 END) < 5 ' .
				//	'LIMIT 1';

				$sql .=  " HAVING SUM(team_id=?) <= 2 AND SUM(member_id=?)=0 AND SUM(team_id<>0) < 5 LIMIT 1";
				$db->prepare($sql)->bind( array($survey_id, $member_id, $team_id, $survey_id, $team_id, $member_id) );
			}
			else
			{
				$sql .=	'HAVING SUM(CASE WHEN member_id=0 THEN 0 WHEN member_id!=? THEN 1 ELSE 1000000 END) < 5 ' .
					'LIMIT 1';
				$db->prepare($sql)->bind( array($survey_id, $member_id, $team_id, $survey_id, $member_id) );
			}
	
			$db->execute();

			$id = $db->insertid();

			$sql = 'SELECT plot_id FROM psrsearch_unfinished_plots WHERE survey_id = ? AND member_id = ? AND state = 1 LIMIT 1';

			$db->prepare($sql)->bind( array($survey_id, $member_id) );

			$id = $db->loadResult();
		}

		return $id;
	}

	static function stage_unfinished_plots($survey_id, $total)
	{
		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total)");

		$total = (int) $total;

		/*
			The whole point of this is to limit the table size (otherwise you could just use psrsearch_viewed_plots)
			So we limit the total plot count to 50,000. Which will result in a maximum table size of 
			50,000 x required_grades_to_finish x number of surveys. 
		*/

		if ($total > 50000)
		{
			$total = 50000;
		}

		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total): staging plots");

		$db = Models\Database::getPsrsearchDBO();

		$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created) " .
			"SELECT plot_id, ?, 0, 0, NOW(), NOW() " .
			"FROM   psrsearch_plots " .
			"WHERE  survey_id = ? AND data_type = 1  " .
			"LIMIT  $total " .
			"ON DUPLICATE KEY UPDATE state=state";

		Log::debug($sql);

		$db->prepare($sql)->bind( array($survey_id, $survey_id) );

		$db->execute();

		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total): done");

		return true;
	}

	static function skip_plot($plot_id, $member_id)
	{
		Log::debug("Psrsearch\Models\Plots::skip_plot($plot_id, $member_id)");

		$db = Models\Database::getPsrsearchDBO();

		$sql = 'UPDATE psrsearch_unfinished_plots SET state=2, modified=NOW() WHERE plot_id=? AND member_id=? AND state=1';

		$db->prepare($sql)->bind( array($plot_id, $member_id) );

		$db->execute();

		return true;
	}

	static function grade_plot($plot_id, $member_id, $grade)
	{
		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): start");

		if (!\Hubzero\Utility\Validate::nonNegativeInteger($plot_id))
		{
			die('1');
			return false;
		}

		if (!\Hubzero\Utility\Validate::nonNegativeInteger($member_id))
		{
			die('2');
			return false;
		}

		if (!isset($grade->profile) or !in_array($grade->profile, array(1,2,3)))
		{
			die('4');
			return false;
		}

		if (!isset($grade->subints) or !in_array($grade->subints, array(1,2,3)))
		{
			die('5');
			return false;
		}

		if (!isset($grade->subbands) or !in_array($grade->subbands, array(1,2,3)))
		{
			die('6');
			return false;
		}

		if (!isset($grade->DM) or !in_array($grade->DM, array(1,2,3)))
		{
			die('7');
			return false;
		}

		if (!isset($grade->plotType) or !in_array($grade->plotType, array(1,2,3,4)))
		{
			die('8');
			return false;
		}

		if (!isset($grade->comment))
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
			$grade->known = null;
			$grade->new_pulsar = false;
		}
		else if ($grade->plotType == 2)
		{
			$grade->noise = 0;
			$grade->rfi = 1;
			$grade->known = null;
			$grade->new_pulsar = false;
		}
		else if ($grade->plotType == 3)
		{
			$grade->noise = 0;
			$grade->rfi = 0;
			$grade->known = null;
			$grade->new_pulsar = 1;
		}
		else if ($grade->plotType == 4)
		{
			$grade->noise = 0;
			$grade->rfi = 0;

			if ($grade->known == null)
			{
				$grade->known = '';
			}

			$grade->new_pulsar = false;
		}

		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): passed input verification");

		$db = Models\Database::getPsrsearchDBO();

		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): TRANSACTION STARTING");
		// All of the below has to complete or we need to rollback
		$db->transactionStart();

		$student_id = Models\Students::student_id($member_id);

		if ($student_id)
		{
			$team_info = Models\Teams::student_team($student_id);
			$team_id = $team_info[0]['team_id'];
		}
		else
		{
			$team_id = null;
		}
		
		// Record grade
		$sql =	'INSERT INTO psrsearch_viewed_plots ' .
			'	(viewed_plot_id, plot_id, profile, subints, subbands, dm, rfi, known, member_id, team_id, comment, new_pulsar, created	) ' .
			'VALUE	(NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW()) ';
        $db->prepare($sql)->bind( array($plot_id, $grade->profile, $grade->subints, $grade->subbands, $grade->DM, $grade->rfi, $grade->known, $member_id, $team_id, $grade->comment, $grade->new_pulsar) );
		$db->execute();
		$viewed_plot_id = $db->insertid();
		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): made viewed_plots entry [$viewed_plot_id]");

		// Mark unfinished grade as finished
		$sql = 	'UPDATE psrsearch_unfinished_plots ' .
			'SET    state = 3, ' .
			'       modified = NOW() ' .
			'WHERE  plot_id = ? ' .
			'       AND member_id = ? ' .
			'	AND state = 1 ';
        $db->prepare($sql)->bind( array($plot_id, $member_id) );
		$db->execute();
		$affectedRows = $db->getAffectedRows();
		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): marked [$affectedRows] unfinished_plots as done");

		// Count how many grades are being tracked as submitted in psrsearch_unfinished_plots
		$sql =	'SELECT COUNT(*) FROM psrsearch_unfinished_plots WHERE plot_id = ? AND state = 3';
		$db->prepare($sql)->bind( array($plot_id) );
		$count = $db->loadResult();
		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): this plot has now been graded [$count] times");

        $target_count = 5; // @TODO this should be 5
		
		// If there are 5 completed grades tracked in psrsearch_viewed_plots for the plot then we finish the plot
		if ($count >= $target_count)
		{
			// We limit the average to the first 5 grades, even if (for some reason) more got recorded.
			$sql =	'INSERT INTO psrsearch_finished_plots ( plot_id, mjd, ra_hr, ra_min, dec_deg, dec_min, period, dm, chi2, profile, subints, subbands, dmcurve, score, known, rfi, filename, status, sub_date ) ' .
				'    SELECT p.plot_id, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, p.period, p.dm, p.chi2, avg(vp.profile), avg(vp.subints), avg(vp.subbands), avg(vp.DM), avg(vp.profile)+avg(vp.subints)+avg(vp.subbands)+avg(vp.DM)), 0, sum(vp.rfi)>=3, p.filename, 0, vp.created ' . 
				'      FROM     psrsearch_viewed_plots AS vp, ' .
				'               psrsearch_plots        AS p ' .
				'      WHERE    vp.plot_id=p.plot_id ' .
				'      AND      vp.plot_id=? ' .
				'      GROUP BY vp.plot_id ORDER BY vp.created ASC limit ' . $target_count;
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();
			$affectedRows = $db->getAffectedRows();
			Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): record plot in finished_plots [affectedRows=$affectedRows]");

			// Mark plot as having been graded (data_type=3) which will prevent
			// it from being loaded into the unfinished plots table and categorize
			// it for searches and other purposes.
			$sql = 'UPDATE psrsearch_plots SET data_type=3 WHERE plot_id=?';
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();
			$affectedRows = $db->getAffectedRows();
			Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): mark plots record as done [affectedRows=$affectedRows]");

			// This concludes the grading of this plot. Remove all records of this plot
			// from the unfinished table. If for some reason there was still a pending
			// grade for this plot even though it was fully graded it will be discarded
			// and cause a grading failure if it gets submitted. This shouldn't happen
			// but is ok if it does and should be handled seemlessly.

			$sql = 'DELETE FROM psrsearch_unfinished_plots WHERE plot_id=?';
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();
			$affectedRows = $db->getAffectedRows();
			Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): remove [$affectedRows] affected grading records from unfinished_plots");
		}

		// All of the above has to complete or we need to rollback
		$db->transactionCommit();
		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): TRANSACTION COMMITTED");

		return true;
	}

	static function plot_prepfold_exists($id)
	{
                $plot = self::plot($id);

                $path_parts = pathinfo($plot->filename);

                $filename = $path_parts['filename'];

                $imgfilename = $plot->directory . '/' . $filename . ".ps.gz";

                if (!file_exists($imgfilename))
                {
			return false;
                }

		return true;
	}

	static function plot($plot_id)
	{
		if (!\Hubzero\Utility\Validate::nonNegativeInteger($plot_id))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_plots where plot_id = ? LIMIT 1";

		$db->prepare($sql)->bind( array($plot_id) );

		$result =  $db->loadObject();
	
		return $result;
	}

	static function plot_data($plot_id)
	{
		$result = self::plot($plot_id);

		if (!$result)
		{
			return $result;
		}
		
		$filename = $result->directory . "/" . $result->filename;

		if ( !is_readable($filename) ) 
		{
			$result->data = null;
		}
		else
		{
			$contents = file_get_contents($filename);

			$id = '{"id":"' . $plot_id . '",';

			$contents = $id . substr($contents,1);

			$result->data = $contents;
		}

		return $result;
	}

	static function getPlotData($plot_id, $json = true)
	{
		if (!\Hubzero\Utility\Validate::nonNegativeInteger($plot_id))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT * FROM psrsearch_plots where plot_id = ?";

                $db->prepare($sql)->bind( array($plot_id) );

                $result = $db->loadObjectList();

		if (!$result)
		{
			return false;
		}
		
		$filename = $result[0]->directory . "/" . $result[0]->filename;

		if ( !is_file($filename) ) 
		{
			return false;
		}

		$contents = file_get_contents($filename);

		if ($json)
		{
			return $contents;
		}

		$obj = json_decode($contents);

		return $obj;
	}
}

