<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class UnfinishedPlots
{

		// state = 0, placeholder for unfinished plot (member_id = 0)
		// state = 1, current plot for given user
		// state = 2, plot has been skipped for a given user
		// state = 3, plot has been graded for a given user



	static function unfinished_plots_finish($plot_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		// Mark unfinished plot as finished
		$sql = 	'UPDATE psrsearch_unfinished_plots ' .
			'SET    state = 3, ' .
			'       modified = NOW() ' .
			'WHERE  plot_id = ? ' .
			'       AND member_id = ? ';
        $db->prepare($sql)->bind( array($plot_id, $member_id) );
		$db->execute();
		$affectedRows = $db->getAffectedRows();

		return $affectedRows;
	}

	static function unfinished_plots_delete($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = 'DELETE FROM psrsearch_unfinished_plots WHERE plot_id=?';

		$db->prepare($sql)->bind( array($plot_id) );

		$db->execute();

		$affectedRows = $db->getAffectedRows();

		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plotsgrade_plot($plot_id, $member_id): remove [$affectedRows] affected grading records from unfinished_plots");

		return $affectedRows;
	}

	static function unfinished_plots_count($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql =	'SELECT COUNT(*) FROM psrsearch_unfinished_plots WHERE plot_id = ? AND state = 3';

		$db->prepare($sql)->bind( array($plot_id) );

		$count = $db->loadResult();

		return $count;
	}

	/*
		unfinished_plots_sync($plot_id)

		Sync $plot_id data in table unfinished_plots to be consistent with
		corresponding data in table viewed_plots;
	*/
	
	static function unfinished_plots_viewed_plots_sync($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$survey = Models\Surveys::plot_survey($plot_id);

		// The vote threshold is the survey's grade_nmembers. (The column is
		// grade_nmembers, not 'nmembers' — the old key never existed, so this
		// silently defaulted to 5 for every survey.)
		$nmembers = isset($survey['grade_nmembers']) ? $survey['grade_nmembers'] : 5;

		if ($nmembers < 1 || $nmembers > 100)
		{
			$nmembers = 5;
		}

		// Get list of viewed_plots entries for $plot_id

		// loadResult() returns the scalar SUM. (Was loadColumn(0), which
		// returns an ARRAY; in PHP an array is always "greater than" an int,
		// so the threshold check below was always true and the work queue was
		// wiped on every grade.) SUM over no rows is NULL → cast to 0.
		$sql = 'SELECT SUM(weight) AS wcount FROM psrsearch_viewed_plots WHERE plot_id=?';
		$db->prepare($sql)->bind( array($plot_id) );
		$wcount = (float) $db->loadResult();

		// If we have reached the autoselect limit of $plot_id then
		// we can just delete the plot from unfinished_plots and be done.

		if ($wcount >= $nmembers)
		{
			$sql = 'DELETE FROM psrsearch_unfinished_plots WHERE plot_id=?';
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();

			return true;
		}

		// Get list of unfinished_plots entries for $plot_id

		$sql = 'SELECT member_id FROM psrsearch_unfinished_plots WHERE plot_id=? AND member_id<>1';
		$db->prepare($sql)->bind( array($plot_id) );
		$up_list = $db->loadColumn(0);

		// If any instance of $plot_id in unfinished_plots is not in viewed_plots then
		// mark it now as skipped (state=2).

		if ($up_list)
		{
			$set = implode(',', $up_list);

			$sql = "UPDATE psrsearch_unfinished_plots SET state=2 WHERE plot_id=? AND state=3 AND member_id NOT IN ($set)";
			$db->prepare($sql)->bind( array($plot_id) );
			$db->execute();
		}

		// Update any instance of $plot_id in unfinished_plots to match viewed_plots entries

		$sql = 'UPDATE psrsearch_unfinished_plots AS up, psrsearch_viewed_plots AS vp SET up.state=3, up.team_id=vp.team_id, up.modified=NOW(), up.weight=vp.weight ' .
			'WHERE up.plot_id=vp.plot_id ' .
			'AND up.member_id=vp.member_id ' .
			'AND up.plot_id=? ' .
			'AND (up.state <> 3 OR up.team_id <> vp.team_id) ';
		$db->prepare($sql)->bind( array($plot_id) );
		$db->execute();

		// Add any missing  instances of $plot_id to unfinished_plots from viewed_plots

		$sql = 'INSERT IGNORE INTO psrsearch_unfinished_plots (id, plot_id, survey_id, member_id, team_id, state, modified, created, weight) ' .
			'SELECT NULL, plot_id, survey_id, member_id, team_id, 3, NOW(), NOW(), weight FROM psrsearch_viewed_plots WHERE plot_id=?';
		$db->prepare($sql)->bind( array($plot_id) );
		$db->execute();
		
		// Make sure the placeholder entry exists as well
		$sql = 'INSERT IGNORE INTO psrsearch_unfinished_plots (id, plot_id, survey_id, member_id, team_id, state, modified, created, weight) ' .
			'SELECT NULL, plot_id, survey_id, 0, 0, 0, NOW(), NOW(), 0.0 FROM psrsearch_plots WHERE plot_id=?';
		$db->prepare($sql)->bind( array($plot_id) );
		$db->execute();
	}
}
