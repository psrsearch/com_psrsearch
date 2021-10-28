<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */
namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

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

	static function next_plot_id($survey_id, $member_id)
	{
		if ($member_id <= 0)
		{
			return null;
		}

		$db = Models\Database::getPsrsearchDBO();

                // state = 1 = current plot
		$sql = 'SELECT plot_id FROM psrsearch_plots_unfinished WHERE survey_id = ? AND member_id = ? AND state = 1 LIMIT 1';

		$db->prepare($sql)->bind( array($survey_id, $member_id) );

		$id = $db->loadResult();

		if ($id == null)
		{
			$sql = 'INSERT INTO psrsearch_plots_unfinished  (id, plot_id, survey_id, member_id, state, modified, created) SELECT NULL, plot_id, ?, ?, 1, NOW(), NOW() FROM psrsearch_plots_unfinished WHERE survey_id=? GROUP by plot_id HAVING SUM(CASE WHEN member_id=0 THEN 0 WHEN member_id!=? THEN 1 ELSE 1000000 END) < 1 LIMIT 1';

			$db->prepare($sql)->bind( array($survey_id, $member_id, $survey_id, $member_id) );
	
			$db->execute();

			$id = $db->insertid();

			$sql = 'SELECT plot_id FROM psrsearch_plots_unfinished WHERE survey_id = ? AND member_id = ? AND state = 1 LIMIT 1';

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
			50,000 x required_grades_to_finish. 
		*/

		if ($total > 50000)
		{
			$total = 50000;
		}

		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total): staging plots");

		$db = Models\Database::getPsrsearchDBO();

		$sql = 	"INSERT INTO psrsearch_plots_unfinished (plot_id, member_id, state, modified, created) " .
			"SELECT plot_id, 0, 0, NOW(), NOW() " .
			"FROM   psrsearch_plots " .
			"WHERE  survey_id = ? AND data_type = 1  " .
			"LIMIT  $total " .
			"ON DUPLICATE KEY UPDATE state=state";

		Log::debug($sql);

		$db->prepare($sql)->bind( array($survey_id) );

		$db->execute();

		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total): done");

		return true;
	}

	static function skip_plot($plot_id, $member_id)
	{
		Log::debug("Psrsearch\Models\Plots::skip_plot($plot_id, $member_id)");

		$db = Models\Database::getPsrsearchDBO();

		$sql = 'UPDATE psrsearch_plots_unfinished SET state=2, modified=NOW() WHERE plot_id=? AND member_id=? AND state=1';

		$db->prepare($sql)->bind( array($plot_id, $member_id) );

		$db->execute();

		return true;
	}

	static function grade_plot($plot_id, $member_id, $grade)
	{
		Log::debug("Psrsearch\Models\Plots::grade_plot($plot_id, $member_id, grade)");

		if (!\Hubzero\Utility\Validate::nonNegativeInteger($plot_id))
		{
			return false;
		}

		if (!\Hubzero\Utility\Validate::nonNegativeInteger($member_id))
		{
			return false;
		}

		$student_id = Models\Students::student_id($member_id);

		if (!\Hubzero\Utility\Validate::nonNegativeInteger($student_id))
		{
			return false;
		}

		if (!isset($grade->profile) or !in_array($grade->profile, array(1,2,3)))
		{
			return false;
		}

		if (!isset($grade->subints) or !in_array($grade->subints, array(1,2,3)))
		{
			return false;
		}

		if (!isset($grade->subbands) or !in_array($grade->subbands, array(1,2,3)))
		{
			return false;
		}

		if (!isset($grade->DM) or !in_array($grade->DM, array(1,2,3)))
		{
			return false;
		}

		if (!isset($grade->rfi) or !in_array($grade->rfi, array(0,1)))
		{
			return false;
		}

		if (!isset($grade->known))
		{
			return false;
		}

		if (!isset($grade->comment))
		{
			return false;
		}

		if (!isset($grade->new_pulsar) or !in_array($grade->new_pulsar, array(0,1)))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		// All of the below has to complete or we need to rollback
		$db->transactionStart();

		// Record grade
		$sql =	'INSERT INTO psrsearch_viewed_plots ' .
			'	(viewed_plot_id, plot_id, profile, subints, subbands, dm, rfi, known, student_id, comment, date_reviewed, new_pulsar	) ' .
			'VALUE	(NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?) ';
                $db->prepare($sql)->bind( array($plot_id, $grade->profile, $grade->subints, $grade->subbands, $grade->DM, $grade->rfi, $grade->known, $student_id, $grade->comment, $grade->new_pulsar) );
		$db->execute();

		// Mark unfinished grade as finished
		$sql = 	'UPDATE psrsearch_unfinished_plots ' .
			'SET    state = 3, ' .
			'       modified = NOW() ' .
			'WHERE  plot_id = ? ' .
			'       AND member_id = ? ' .
			'	AND state = 1 ';
                $db->prepare($sql)->bind( array($plot_id, $member_id) );
		$db->execute();

		// Count how many grades are being tracked as submitted in psrsearch_plots_unfinished
		$sql =	'SELECT COUNT(*) FROM psrsearch_unfinished_plots WHERE plot_id = ? AND state = 3';
		$db->prepare($sql)->bind( array($plot_id) );
		$count = $db->getResult();

		// If there are 5 completed grades tracked in psrsearch_unfinished for the plot then we finish the plot
		if ($count >= 5)
		{
			// We limit the average to the first 5 grades, even if (for some reason) more got recorded.
			$sql =	'INSERT INTO psrsearch_finished_plots ( plot_id, mjd, ra_hr, ra_min, dec_deg, dec_min, period, dm, chi2, profile, subints, subbands, dmcurve, score, known, rfi, filename, status, sub_date ) ' .
				'  VALUE ' .
				'    SELECT p.plot_id, p.mjd, p.ra_hr, p.ra_min, p.dec.deg, p.dec_min, p.period, p.dm, p.chi2, avg(profile), avg(subints), avg(subbands), avg(dm), 0, "", 0, p.filename, 0, vp.date_reviewed ' . 
				'      FROM     psrsearch_viewed_plots AS vp, ' .
				'               psrsearch_plots        AS p ' .
				'      WHERE    vp.plot_id=p.plot_id ' .
				'      AND      vp.plot_id=? ' .
				'      ORDER BY sub_date ASC limit 5 ';
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();

			// Mark plot as having been graded (data_type=3) which will prevent
			// it from being loaded into the unfinished plots table and categorize
			// it for searches and other purposes.
			$sql = 'UPDATE psrsearch_plots SET data_type=3 WHERE plot_id=?';
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();

			// This concludes the grading of this plot. Remove all records of this plot
			// from the unfinished table. If for some reason there was still a pending
			// grade for this plot even though it was fully graded it will be discarded
			// and cause a grading failure if it gets submitted. This shouldn't happen
			// but is ok if it does and should be handled seemlessly.

			$sql = 'DELETE psrsearch_plots_unfinished WHERE plot_id=?';
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();
		}

		// All of the above has to complete or we need to rollback
		$db->transactionCommit();
	}
		
	static function plot_data($plot_id, $json = true)
	{
		Log::debug("Psrsearch\Models\Plots::plot_data($plot_id)");
		if (!\Hubzero\Utility\Validate::nonNegativeInteger($plot_id))
		{
			Log::debug("Psrsearch\Models\Plots::plot_data($plot_id) bad id");
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT * FROM psrsearch_plots where plot_id = ?";

                $db->prepare($sql)->bind( array($plot_id) );

                $result =  $db->loadObjectList();

		if (!$result)
		{
			Log::debug("Psrsearch\Models\Plots::plot_data($plot_id) id not found");
			return false;
		}
		
		$filename = $result[0]->directory . "/" . $result[0]->filename;

		if ( !is_file($filename) ) 
		{
			Log::debug("Psrsearch\Models\Plots::plot_data($plot_id) file not found: $filename");
			return false;
		}

		$contents = file_get_contents($filename);

		$id = '{"id":"' . $plot_id . '",';

		$contents = $id . substr($contents,1);

		if ($json)
		{
			Log::debug("Psrsearch\Models\Plots::plot_data($plot_id) return json");
			return $contents;
		}

		$obj = json_decode($contents);

		return $obj;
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

