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
include_once dirname(__DIR__) . DS . 'models' . DS . 'FinishedPlots.php';
include_once dirname(__DIR__) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(__DIR__) . DS . 'models' . DS . 'UnfinishedPlots.php';

 /*
	This is an improper model class.

	It is instead just a collection of static functions interacting with plots tables.
*/

class Plots
{
	const TRANCHE_STATE_NORMAL = 0;
	const TRANCHE_STATE_EOT = 1;

	static function plots_tranche_new()
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_new()");

		$tranche = new \stdClass();

		$tranche->data = array();
		$tranche->current = 0;
		$tranche->state = self::TRANCHE_STATE_EOT;

		return $tranche;
	}

	static function plots_tranche_set_plot_id($member_id, $survey_id = 0, $plot_id)
	{
		if (!$plot_id || !$member_id)
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$tranche = self::plots_tranche_fetch($member_id, $survey_id = 0);

		$length = count( $tranche->data );

		if ($length == 0)
		{
			return false;
		}

		if ($tranche->state == self::TRANCHE_STATE_NORMAL)
		{
			if ($tranche->data[ $tranche->current ] == $plot_id )
			{
				return $tranche->current;
			}
		}

		$match = false;

		for($i = 0; $i < $length; $i++)
		{
			if ( $tranche->data[$i] == $plot_id )
				$match = $i;
		}

		if ($match)
		{
			$tranche->current = $match;
			$tranche->state = self::TRANCHE_STATE_NORMAL;
			self::plots_tranche_save($tranche, $member_id, $survey_id);
		}
		
		return $match;
	}

	static function plots_tranche_gc()
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_gc()");
		$db = Models\Database::getPsrsearchDBO();

		$sql = 'DELETE FROM psrsearch_plots_tranche WHERE modified < DATE_SUB(CURDATE(), INTERVAL 6 MONTH)';

		$db->prepare($sql);
		$db->execute();

		$affectedRows = $db->getAffectedRows();

		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plots:plots_tranche_gc(): deleted [$affectedRows] tranches over 6 months old");
	}

	static function plots_tranche_fetch($member_id, $survey_id = 0)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_fetch($member_id,$survey_id)");

		$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT * FROM psrsearch_plots_tranche WHERE member_id=? AND survey_id=?';

		$db->prepare($sql)->bind( array($member_id,$survey_id) );

		$result = $db->loadObject();

		if (!$result)
		{
			return false;
		}

		$tranche = json_decode($result->tranche);

		if (!isset($tranche->data) || !is_array($tranche->data))
		{
			$tranche = self::plots_tranche_new();
		}

		if (!isset($tranche->current) || $tranche->current < 0 || count($tranche->data) == 0)
		{
			$tranche->current = 0;
			$tranche->state = self::TRANCHE_STATE_EOT;
		}

		if ($tranche->current > count($tranche->data))
		{
			$tranche->state = self::TRANCHE_STATE_EOT;
			$tranche->current = count($tranche->data);
		}

		if (!isset($tranche->state))
		{
			$tranche->state = self::TRANCHE_STATE_NORMAL;
		}

		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plots:plots_tranche_fetch(): retrieved " . $result->tranche_id);

		return $tranche;
	}

	static function plots_tranche_save(&$tranche, $member_id, $survey_id = 0)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_save($member_id,$survey_id)");

		$db = Models\Database::getPsrsearchDBO();

		$jsondata = json_encode($tranche);

		/*
		$sql = 'UPDATE psrsearch_plots_tranche SET tranche=?, modified=NOW() WHERE member_id=? AND survey_id=? LIMIT 1';

		$db->prepare($sql)->bind( array($jsondata,$member_id,$survey_id) );
		$db->execute();
		$affectedRows = $db->getAffectedRows();
var_dump($affectedRows);
		if ($affectedRows == 0)
		{
			$sql = 'INSERT INTO psrsearch_plots_tranche (tranche_id, member_id, survey_id, created, modified, tranche) VALUE (NULL, ?, ?, NOW(), NOW(), ?)';
			$db->prepare($sql)->bind( array($member_id, $survey_id, $jsondata) );
			$db->execute();

			$id = $db->insertid();

			if (!$id)
			{
				Helpers\PsrsearchLog::debug("Psrsearch\Models\Plots:plots_tranche_save(): inserted tranche_id " . ($id) ? $id : 'FAILED');
				return false;
			}
		}
		else
		{
			Helpers\PsrsearchLog::debug("Psrsearch\Models\Plots:plots_tranche_save(): updated $affectedRows rows");
		}
		*/

		$sql = 'INSERT INTO psrsearch_plots_tranche (tranche_id, member_id, survey_id, created, modified, tranche) VALUE (NULL, ?, ?, NOW(), NOW(), ?) ' . 
				'ON DUPLICATE KEY UPDATE tranche=?, modified=NOW()';
		$db->prepare($sql)->bind( array($member_id, $survey_id, $jsondata, $jsondata) );
		$db->execute();


		return true;
	}

	static function plots_tranche_next_plot_id(&$tranche)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_next_plot_id()");
		Log::debug("Psrsearch\Models\Plots::plot_tranche_next_plot_id()" . var_export($tranche,true));

		// data = array( 1, 2, 3 )
		// current = 2
		// length = 3
		// state = EOT

//if ($tranche->current==0) $tranche->current=205;
		if (count($tranche->data) == 0)
		{
			$tranche->current = 0;
			$tranche->state = self::TRANCHE_STATE_EOT;
			Log::debug("Psrsearch\Models\Plots::plot_tranche_next_plot_id(): tranche EMPTY current=0 EOT");
		}
		else if ($tranche->current == 0 && $tranche->state == self::TRANCHE_STATE_EOT && count($tranche->data)>0)
		{
			$tranche->state = self::TRANCHE_STATE_NORMAL;
		}
		else if ($tranche->current >= (count($tranche->data)-1))
		{
			$tranche->current = count($tranche->data) - 1;
			$tranche->state = self::TRANCHE_STATE_EOT;
			Log::debug("Psrsearch\Models\Plots::plot_tranche_next_plot_id(): END OF TRANCHE current = count -1");
		}
		else
		{
			$tranche->current++;
			Log::debug("Psrsearch\Models\Plots::plot_tranche_next_plot_id(): NEXT IS " . $tranche->current);
			$tranche->state = self::TRANCHE_STATE_NORMAL;	
		}

		Log::debug("Psrsearch\Models\Plots::plot_tranche_next_plot_id()" . var_export($tranche,true));

		if ($tranche->state == self::TRANCHE_STATE_EOT)
		{
			return false;
		}

		Log::debug("Psrsearch\Models\Plots::plot_tranche_next_plot_id(): " . $tranche->current . " id= " . $tranche->data[$tranche->current]);
		
		return( $tranche->data[$tranche->current] );
	}

	static function plots_tranche_current_plot_id(&$tranche)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_previous_plot()");
		Log::debug("Psrsearch\Models\Plots::plot_tranche_previous_plot()" . var_export($tranche,true));
	
		if ($tranche->state == self::TRANCHE_STATE_EOT)
		{
			return false;
		}

		return $tranche->data[$tranche->current];
	}
	

	static function plots_tranche_previous_plot_id(&$tranche)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_previous_plot()");

		$tranche->current--;

		if ( ($tranche->current < 0) || (count($tranche->data) == 0) )
		{
			$tranche->current = 0;
			$tranche->state = self::TRANCHE_STATE_EOT;
			return false;
		}

		return( $tranche->data[$tranche->current] );
	}

	static function plots_tranche_remove_plot(&$tranche, $plot_id)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_remove_plot($plot_id)");

		$length = count( $tranche->data );
		$shift = 0;

		for($i = 0; $i < $length; $i++)
		{
			if ($tranche->data[$i] == $plot_id)
			{
					unset($tranche->data[$i]);

					if ($tranche->current >= $i)
					{
						$shift++;
					}
			}
		}

		$tranche->data = array_values($tranche->data);
		$tranche->current -= $shift;

		return $count;
	}

	static function plots_tranche_push(&$tranche, $plot_id)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_push($plot_id)");

		array_push($tranche->data, $plot_id);
	}

	static function plots_tranche_shift(&$tranche, $count = 1)
	{
		Log::debug("Psrsearch\Models\Plots::plot_tranche_shift($count)");

		for($i = 0; $i < $count; $i++)
		{
			array_shift($tranche->data);
			$tranche->current--;
		}

		if ($tranche->current < 0)
		{
			$tranche->current = 0;
			$tranche->state = self::TRANCHE_STATE_EOT;
		}
	}

	static function plot($plot_id)
	{
		Log::debug("Psrsearch\Models\Plots::plot($plot_id)");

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

	static function previous_psc_plot_id($survey_id, $member_id, $team_id)
	{
		Log::debug("Psrsearch\Models\Plots::previous_plot_id($survey_id, $member_id, $team_id)");

		$tranche = self::plots_tranche_fetch($member_id, $survey_id);

		if ($tranche === false)
		{
			$tranche = self::plots_tranche_new($member_id, $survey_id);
		}

		$plot_id = self::plots_tranche_previous_plot_id($tranche);

		self::plots_tranche_save($tranche, $member_id, $survey_id);

		return $plot_id;
	}

	static function previous_sr_plot_id($member_id)
	{
		Log::debug("Psrsearch\Models\Plots::previous_sr_plot_id($member_id)");

		$tranche = self::plots_tranche_fetch($member_id, 0);

		if ($tranche === false)
		{
			$tranche = self::plots_tranche_new($member_id, 0);
		}

		$plot_id = self::plots_tranche_previous_plot_id($tranche);

		self::plots_tranche_save($tranche, $member_id, 0);

		return $plot_id;
	}

	static function next_sr_plot_id($member_id)
	{
		Log::debug("Psrsearch\Models\Plots::next_sr_plot_id($member_id)");

		$tranche = self::plots_tranche_fetch($member_id, 0);

		if ($tranche === false)
		{
			$tranche = self::plots_tranche_new($member_id, 0);
		}

		$plot_id  = self::plots_tranche_next_plot_id($tranche);
		
		self::plots_tranche_save($tranche, $member_id, 0);

		return $plot_id;
	}
/*
	static function plot_psc_eligible($plot_id, $member_id, $team_id)
	{
		$viewed_plots = Psrsearch\Models\ViewedPlots::plot_views($plot_id);

		// $survey = 

		$num_grades = count($viewed_plots);

		foreach($viewed_plots as $view)
		{
			$members[] = $view['member_id];
			$teams[] = $view['team_id'];
			$weight += $view['weight'];
		}

		if (in_array($members, $member_id))
		{
			return false;
		}


		$member_count = count( array_unique( $members ) );
		$team_count = count( array_unique( $teams ) );

		$myteam_count = array_count_values($teams)[$team_id];

		$weight = 0;

		
	}
*/
	static function next_psc_plot_id($survey_id, $member_id, $team_id)
	{
		Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id)");

		$tranche = self::plots_tranche_fetch($member_id, $survey_id);

		$survey = Models\Surveys::survey($survey_id);

		$nmembers = $survey['grade_nmembers'] > 0 ? intval($survey['grade_nmembers']) : 5;
		$nteams = $survey['grade_nteams'] > 0 ? intval($survey['grade_nteams']) : 1;
		$weight = $survey['grade_expweight'] >= 0 ? floatval($survey['grade_expweight']) : 1.0;

		if ($tranche === false)
		{
			$tranche = self::plots_tranche_new($member_id, $survey_id);
		}

		while(1)
		{
			$plot_id = self::plots_tranche_next_plot_id($tranche);	

			// Check if plot is still eligible under psc/survey conditions

			if (1 || self::plots_psc_eligible($plot_id, $member_id, $survey_id))
			{
				//Models\UnfinishedPlots::unfinished_plots_viewed_plots_sync($plot_id);
				break;
			}
		}

		Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id): " . intval($plot_id) . " " . var_export($tranche,true) );
		
		// We have reached the end of the tranche without finding an eligible plot
		// so select a new  plot from unfinished_plots table

		if ($plot_id === false)
		{
			Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id): TRANCHE EMPTY! REFILL");

			// state = 0, placeholder for unfinished plot (member_id = 0)
			// state = 1, current plot for given user
			// state = 2, plot has been skipped for a given user
			// state = 3, plot has been graded for a given user

			$db = Models\Database::getPsrsearchDBO();

			// Mark our current unfinished plot as skipped
			$sql = 'UPDATE psrsearch_unfinished_plots SET state=2 WHERE survey_id = ? AND member_id = ? AND state = 1';
			$db->prepare($sql)->bind( array($survey_id, $member_id) );
			$db->execute();

			// Select an eligible plot and mark it as current
			$sql =	'INSERT INTO psrsearch_unfinished_plots (id, plot_id, survey_id, member_id, team_id, state, modified, created, weight) ' .
				'SELECT NULL, plot_id, ?, ?, ?, 1, NOW(), NOW(), 0.0 ' .
				'FROM psrsearch_unfinished_plots ' .
				'WHERE survey_id=? AND (state IN (0,3) OR member_id=?)' .
				'GROUP by plot_id ';

			if ($team_id)
			{
				Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id): FIND ELIGIBLE TEAM PLOTS");
				// Graded by team_id no more than $nteams times
				// Not graded by $member_id
				// Weighted grade count less than $weight
				$sql .=  " HAVING SUM(COALESCE(team_id,0)=?) < " . $nteams . " AND SUM(member_id=?)=0 AND SUM(weight) < " . $nmembers . " LIMIT 1";
				$db->prepare($sql)->bind( array($survey_id, $member_id, $team_id, $survey_id, $member_id, $team_id, $member_id) );
				Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id): $sql $survey_id $member_id $team_id $survey_id $member_id $team_id $member_id");
			}
			else
			{
				Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id): FIND ELIGIBLE INDIVIDUAL PLOTS");
				// Graded by
				// Not graded by member_id
				// Graded by less than grade_nmembers members
				//$sql .=  " HAVING SUM(member_id<>0) < 5 AND SUM(member_id=?)=0 AND SUM(team_id<>0) < 5 LIMIT 1";

				$sql .=  " HAVING SUM(member_id=?)=0 AND SUM(weight) < " . $weight . " LIMIT 1";
				$db->prepare($sql)->bind( array($survey_id, $member_id, $team_id, $survey_id, $member_id, $member_id) );
			}
	
			$db->execute();
			$id = $db->insertid();
			Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id): FOUND UNFINISHED $id");

			// Read back what plot we marked as current

			$sql = 'SELECT plot_id FROM psrsearch_unfinished_plots WHERE survey_id = ? AND member_id = ? AND state = 1 LIMIT 1';
			$db->prepare($sql)->bind( array($survey_id, $member_id) );
			$plot_id = $db->loadResult();
			Log::debug("Psrsearch\Models\Plots::next_psc_plot_id($member_id, $survey_id, $team_id): FOUND PLOT $plot_id");

			// Add it to the tranche and return it

			if ($plot_id)
			{
				self::plots_tranche_push($tranche, $plot_id);

				$plot_id = self::plots_tranche_next_plot_id($tranche);
			}

		}

		self::plots_tranche_save($tranche, $member_id, $survey_id);
		return $plot_id;
	}

	static function current_psc_plot_id($survey_id = 0, $member_id)
	{
		Log::debug("Psrsearch\Models\Plots::current_plot_id($member_id, $survey_id)");

		$tranche = self::plots_tranche_fetch($member_id, $survey_id);

		if ($tranche === false)
		{
			Log::debug("Psrsearch\Models\Plots::current_plot_id() no tranche");
			$tranche = self::plots_tranche_new($member_id, $survey_id);
			self::plots_tranche_save($tranche, $member_id, $survey_id);
		}

		if ($tranche->current < 0)
		{
			Log::debug("Psrsearch\Models\Plots::current_plot_id() tranche is empty");
			return false;
		}

		$result = $tranche->data[$tranche->current];
		Log::debug("Psrsearch\Models\Plots::current_plot_id($member_id, $survey_id): " . var_export($tranche,true));
		Log::debug("Psrsearch\Models\Plots::current_plot_id($member_id, $survey_id): $result");

		return $result;

	}

	static function current_sr_plot_id($member_id)
	{
		Log::debug("Psrsearch\Models\Plots::current_sr_plot_id($member_id)");

		$tranche = self::plots_tranche_fetch($member_id, 0);

		if ($tranche === false)
		{
			$tranche = self::plots_tranche_new($member_id, 0);
		}

		self::plots_tranche_save($tranche, $member_id, 0);

		if ($tranche->current < 0)
		{
			return false;
		}

		$result = $tranche->data[$tranche->current];

		Log::debug("Psrsearch\Models\Plots::current_sr_plot_id($member_id): $result");

		return $result;
	}


	static function skip_psc_plot_id($plot_id, $member_id)
	{
		Log::debug("Psrsearch\Models\Plots::skip_plot($plot_id, $member_id)");

		$db = Models\Database::getPsrsearchDBO();

		$sql = 'UPDATE psrsearch_unfinished_plots SET state=2, modified=NOW() WHERE plot_id=? AND member_id=? AND state=1';

		$db->prepare($sql)->bind( array($plot_id, $member_id) );

		$db->execute();

		return true;
	}

	static function _current_psc_plot_id($survey_id, $member_id, $team_id)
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

		return $id;
	}


	function plot_psc_eligible($plot_id, $member_id, $team_id)
	{
		$sql =	'SELECT plot_id ' .
					'FROM psrsearch_unfinished_plots ' .
					'WHERE survey_id=? ' .
					'AND plot_id=?' .
					'GROUP by plot_id ';
				
		if ($team_id)
		{
			$sql .=  " HAVING SUM(team_id=?) <= 2 AND SUM(member_id=?)=0 AND SUM(team_id<>0) < 5 LIMIT 1";
			$db->prepare($sql)->bind( array($survey_id, $plot_id, $team_id, $member_id) );
		}
		else
		{
			$sql .=	'HAVING SUM(CASE WHEN member_id=0 THEN 0 WHEN member_id!=? THEN 1 ELSE 1000000 END) < 5 LIMIT 1';
			$db->prepare($sql)->bind( array($survey_id, $plot_id, $member_id) );
		}
	
		$db->execute();

		$id = $db->fetchResult();

		return $plot_id == $id;
	}

	/* 
		Determining next available plot to grade is a database bottleneck.

		Brute force might try a complex query to find a plot viewed less than
		$grade_nmember times, not viewed by self, not viewed by team member and failing that 
		take next plot not in viewed plots. There are a number of problems with
		the brute force approach:

			1) The query is slow
			2) The query is complex
			3) There can be race conditions with multiple viewers getting
			   the same plot to grade (2 members of same team, etc).

		UPDATE: The complexity has been greatly reduced by directly storing the 
		team_id in viewed_plots, which was added to resolve issues with members 
		changing teams over time. A quick test with over 4 million viewed_plots rows
		took over 10 seconds for the basic query. It is possible this could
		be optimized but it appears that sticking with the following method is
		superior.

		The chosen method maintains an unfinished_plots table in parallel
		to viewed_plots. We keep the table as a work queue of plots to grade
		and a track of how many times the plots have been graded. When there are
		$grade_nmember grades in unfinished_plots for a plot then it gets removed from the
		table and the final scores recorded in finished_plots. viewed_plots table
		is maintained in parallel (grading event stored in both tables)

		Updating the queue is pretty simple. A cms cron job runs periodically
		to stage plots for each survey. Staging simply copies X unfinished plots
		from the plots table to the staging table, ignoring duplicates.
	*/

	static function stage_unfinished_plots($survey_id, $total)
	{
		$maintain_proportions = true;

		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total)");

		$total = intval($total);

		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total): staging plots");

		$db = Models\Database::getPsrsearchDBO();

		/*
			Initially plots were imported as a group of prepfold data and then a group
			of singlepulse plots. Rather than going through these sequentially and seeing 
			large runs of only single pulse and only prepfold plots we would like to
			see them mixed together better.



			Rather than selecting by natural database order we will order them by MJD and then
			ra_hr, ra_min, ra_sec, dec_deg, dec_min, dec_sec.

			Since we are starting with an imbalance of sp vs prepfold plots we will refill the
			unfinished plot queue so that it contains an equal sp to prepfol plot ratio as
			the overall unfinished plots.

			Get overall count of ungraded sp and prepfold plots

			Get count of sp and prepfold plots in unfinished queue (this will overlap the count above)
			select plot_type, COUNT(*) from psrsearch_unfinished_plots group by plot_type;	

			ratio = overall_prepfold / overall_sp

			target_sp = total * ratio
			target_prepfold = total / ratio

			if target_sp > unfinished_sp
				load target_sp - unfinished_sp

			load total prepfold plots
		*/

			/*
				Count how many single pulse and prepfold survey plots are ungraded in the psrsearch_plots table. 

				Numbers don't need to be exact or technically even close so we aren't concerned with
				simultaneous changes occurring within the database between queries.
			*/

			$sql = "SELECT plot_type, COUNT(*) AS count FROM psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id WHERE p.survey_id=? AND p.data_type=1 AND up.id IS NULL GROUP BY plot_type";	
			$db->prepare($sql)->bind( array($survey_id) );
			$result = $db->loadAssocList();

			$plots_total = 0;
			$plots_count[1] = $plots_count[2] = 0;

			foreach($result as $item)
			{
				$plots_count[ $item['plot_type'] ] = $item['count'];
				$plots_total += $item['count'];
			}

			if ($plots_total <= 0)
			{
				echo "All plots in survey $survey_id are complete (data_type != 1)<br>";
				return true;
			}

			/*
				Count how many single pulse and prepfold survey plots are in the psrsearch_unfinished_plots table. 

				Numbers don't need to be exact or technically even close so we aren't concerned with
				simultaneous changes occurring within the database between queries.
			*/

			$sql = "SELECT plot_type, COUNT(*) AS count FROM psrsearch_plots AS p RIGHT JOIN psrsearch_unfinished_plots AS up ON up.plot_id=p.plot_id WHERE p.survey_id=? AND up.state=0 GROUP BY p.plot_type";	
			$db->prepare($sql)->bind( array($survey_id) );
			$result = $db->loadAssocList();

			$unfinished_total = 0;
			$unfinished_count[1] = $unfinished_count[2] = 0;

			foreach($result as $item)
			{
				$unfinished_count[ $item['plot_type'] ] = $item['count'];
				$unfinished_total += $item['count'];
			}

		// Check if we already have at least the requested number of plots in unfinished_plots table
		
		if ($unfinished_total >= $total)	
		{
			//return;
		}

		// Limit request to number of plots we have

		if ($total > $unfinished_total + $plots_total)
		{
			$total = $unfinished_total + $plots_total;
		}

		if ($maintain_proportions)
		{
			/*
				Compute single pulse and prepfold plot percentage of ungraded plots.
				We will try to maintain the same percentage in the unfinished_plots table.
			 */

			$prepfold_pct = ($plots_count[1] + $unfinished_count[1]) / ($plots_total + $unfinished_total);
			$sp_pct = ($plots_count[2] + $unfinished_count[2]) / ($plots_total + $unfinished_total);

			/*
				This will determine how many more of each type of plot needs to be loaded to meet the
				desired proportion.
	
				Calculate ideal target counts for number of single pulse and prepfold plots
				needed to fill work queue. The total count is limited by the number of currently 
				unfinished plots plus the number of available plots.
			*/

			$target_count[1] = intval($total * $prepfold_pct);
			$target_count[2] = intval($total * $sp_pct);

			/* 
				Calculate how many single pulse and prepfold plots we should add to the
				unfinished plots table limited by the number of ungraded plots available

				If there are not enough plots available to match target proportions we need
				to add back enough to fullfill the entire request to the limit of availble
				plots overall.
			*/

			$add_count[1] = $target_count[1] - $unfinished_count[1];
			$add_count[2] = $target_count[2] - $unfinished_count[2];

			// If there aren't enough prepfold plots add the overflow to singlepulse

			if ($add_count[1] > $plots_count[1])
			{
				$add_count[2] += $add_count[1] - $plot_count[1];
				$add_count[1]  = $plots_count[1];
			}

			// If there aren't enough singlepulse plots add the overflow to prepfold

			if ($add_count[2] > $plots_count[2])
			{
				$add_count[1] += $add_count[2] - $plot_count[2];

				if ($add_count[1] > $plots_count[1])
				{
					$add_count[1]  = $plots_count[1];
				}

				$add_count[2]  = $plots_count[2];
			}


			echo "Plots single pulse percentage is $sp_pct  and plots prepfold plot percentage is $prepfold_pct<br>";
			echo "Unfinished queue should have $target_count[2] single pulse plots and $target_count[1] prepfold plots<br>";

			echo "Have $plots_count[1] prepfold plots in plots table<br>";
			echo "Have $plots_count[2] single pulse plots in plots table<br>";

			echo "Have $unfinished_count[1] prepfold plots in queue<br>";
			echo "Have $unfinished_count[2] single pulse plots in queue<br>";

			echo "Need " . ($target_count[1] - $unfinished_count[1]) . " single pulse plots added to queue<br>";
			echo "Need " . ($target_count[2] - $unfinished_count[2]) . " prepfold plots added to queue<br>";

			echo "Add $add_count[1] prepfold plots in plots table<br>";
			echo "Add $add_count[2] single pulse plots in plots table<br>";

			/*  
				// old version
				$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created, weight) " .
					"SELECT p.plot_id, p.survey_id, 0, 0, NOW(), NOW(), 0.0 " .
					"FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id " .
					"WHERE  p.survey_id = ? AND p.data_type = 1 AND p.plot_type=1 AND up.id IS NULL " .
					"ORDER BY p.RA_hr ASC, p.RA_min ASC, p.RA_sec ASC, p.Dec_deg ASC, p.Dec_min ASC, p.Dec_sec ASC " .
					"LIMIT  $add_count[1] " .
					"ON DUPLICATE KEY UPDATE state=up.state";

				// new version
				$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created, weight) " .
					"SELECT p.plot_id, p.survey_id, 0, 0, NOW(), NOW(), 0.0 " .
					"FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id " .
					"LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " .
					"WHERE  p.survey_id = ? AND p.data_type = 1 AND p.plot_type=1 AND (fp.count<5 OR fp.count IS NULL) AND up.id IS NULL " .
					"ORDER BY fp.count DESC, p.RA_hr ASC, p.RA_min ASC, p.RA_sec ASC, p.Dec_deg ASC, p.Dec_min ASC, p.Dec_sec ASC " .
					"LIMIT  $add_count[1] " .
					"ON DUPLICATE KEY UPDATE state=up.state";


SELECT fp.count, p.plot_id, p.survey_id, 0, 0, NOW(), NOW() 
FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id 
LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id 
WHERE  p.survey_id = 8 AND p.data_type = 1 AND p.plot_type=1 AND (fp.count<5 OR fp.count IS NULL) AND up.id IS NULL
ORDER BY fp.count DESC, p.RA_hr ASC, p.RA_min ASC, p.RA_sec ASC, p.Dec_deg ASC, p.Dec_min ASC, p.Dec_sec ASC 
LIMIT  10;


			*/
			if ($add_count[1] > 0)
			{
				$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created, weight) " .
					"SELECT p.plot_id, p.survey_id, 0, 0, NOW(), NOW(), 0.0 " .
					"FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id " .
					"LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " .
					"WHERE  p.survey_id = ? AND p.data_type = 1 AND p.plot_type=1 AND (fp.count<5 OR fp.count IS NULL) AND up.id IS NULL " .
					"ORDER BY fp.count DESC, p.RA_hr ASC, p.RA_min ASC, p.RA_sec ASC, p.Dec_deg ASC, p.Dec_min ASC, p.Dec_sec ASC " .
					"LIMIT  $add_count[1] " .
					"ON DUPLICATE KEY UPDATE state=up.state";

				Log::debug($sql);
				$db->prepare($sql)->bind( array($survey_id) );
				$db->execute();	
			}

			if ($add_count[2] > 0)
			{
				/*
				$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created, weight) " .
					"SELECT p.plot_id, p.survey_id, 0, 0, NOW(), NOW(), 0.0 " .
					"FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id " .
					"WHERE  p.survey_id = ? AND p.data_type = 1 AND p.plot_type=2 AND up.id IS NULL AND p.filename NOT LIKE '%.png' " .
					"ORDER BY p.RA_hr ASC, p.RA_min ASC, p.RA_sec ASC, p.Dec_deg ASC, p.Dec_min ASC, p.Dec_sec ASC " .
					"LIMIT  $add_count[2] " .
					"ON DUPLICATE KEY UPDATE state=up.state";
				*/

				$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created, weight) " .
					"SELECT p.plot_id, p.survey_id, 0, 0, NOW(), NOW(), 0.0 " .
					"FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id " .
					"LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " .
					"WHERE  p.survey_id = ? AND p.data_type = 1 AND p.plot_type=2 AND (fp.count<5 OR fp.count IS NULL) AND up.id IS NULL " .
					"ORDER BY fp.count DESC, p.RA_hr ASC, p.RA_min ASC, p.RA_sec ASC, p.Dec_deg ASC, p.Dec_min ASC, p.Dec_sec ASC " .
					"LIMIT  $add_count[2] " .
					"ON DUPLICATE KEY UPDATE state=up.state";

				Log::debug($sql);
				$db->prepare($sql)->bind( array($survey_id) );
				$db->execute();	
			}

		}
		else
		{
			$add_total = $total - $unfinished_total;

			/*
			$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created, weight) " .
				"SELECT p.plot_id, p.survey_id, 0, 0, NOW(), NOW(), 0.0 " .
				"FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id " .
				"WHERE  p.survey_id = ? AND p.data_type = 1 AND up.id IS NULL " .
				"ORDER  BY RA_hr ASC, RA_min ASC, RA_sec ASC, Dec_deg ASC, Dec_min ASC, Dec_sec ASC " .
				"LIMIT  $add_total " .
				"ON DUPLICATE KEY UPDATE state=up.state";
			*/

			$sql = 	"INSERT INTO psrsearch_unfinished_plots (plot_id, survey_id, member_id, state, modified, created, weight) " .
				"SELECT p.plot_id, p.survey_id, 0, 0, NOW(), NOW(), 0.0 " .
				"FROM   psrsearch_plots AS p LEFT JOIN psrsearch_unfinished_plots AS up ON p.plot_id=up.plot_id " .
				"LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " .
				"WHERE  p.survey_id = ? AND p.data_type = 1 AND (fp.count<5 OR fp.count IS NULL) AND up.id IS NULL " .
				"ORDER BY fp.count DESC, RA_hr ASC, RA_min ASC, RA_sec ASC, Dec_deg ASC, Dec_min ASC, Dec_sec ASC " .
				"LIMIT  $add_total " .
				"ON DUPLICATE KEY UPDATE state=up.state";

			Log::debug($sql);
			$db->prepare($sql)->bind( array($survey_id) );
			$db->execute();
		}

		Log::debug("Psrsearch\Models\Plots::stage_unfinished_plots($survey_id, $total): done");

		return true;
	}

	static function plots_viewed_plots_sync($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$survey = Models\Surveys::plot_survey($plot_id);

		$nmembers = isset($survey['nmembers']) ? $survey['nmembers'] : 5;

		if ($nmembers < 1 || $nmembers > 100)
		{
			$nmembers = 5;
		}

		// Get list of viewed_plots entries for $plot_id

		$sql = 'SELECT SUM(weight) AS wcount FROM psrsearch_viewed_plots WHERE plot_id=?';
		$db->prepare($sql)->bind( array($plot_id) );
		$wcount = $db->loadColumn(0);

		$data_type = ($wcount >= $nmembers) ? 3 : 1;

		// Update data_type state in plots table to match state of viewed_plots
				
		$sql = 'UPDATE psrsearch_plots SET data_type=? WHERE plot_id=? AND data_type!=? AND data_type IN (3,1)';
		$db->prepare($sql)->bind( array($data_type, $plot_id, $data_type) );
		$db->execute();

		if ($db->getAffectedRows())
		{
			if ($data_type == 3)
			{
				$sql = "UPDATE psrsearch_surveys_total_rollup SET finished_count=finished_count+1 WHERE survey_id=?";
			}
			else
			{
				$sql = "UPDATE psrsearch_surveys_total_rollup SET finished_count=finished_count-1 WHERE survey_id=?";
			}
			$db->prepare($sql)->bind( array($survey['survey_id']) );
			$db->execute();
		}

		return true;
	}

	static function survey_id($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = 'SELECT survey_id FROM psrsearch_plots WHERE plot_id=?';
		$db->prepare($sql)->bind( array($plot_id) );
		$result = $db->loadResult();

		return $result;
	}

	static function grade_plot($plot_id, $member_id, $grade)
	{
		Log::debug("Psrsearch\Models\Plots::grade_plot($plot_id, $member_id): start");
		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plots::grade_plot($plot_id, $member_id): start");

		$db = Models\Database::getPsrsearchDBO();

		$db->transactionStart();

		$status = Models\ViewedPlots::viewed_plots_record_grade($plot_id, $member_id, $grade);

		if ($status == false)
		{
			$db->transactionRollback();
			return false;
		}

		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plots::plots_grade_plot($plot_id, $member_id): psrsearch_viewed_plot recorded at viewed_plot_id $plot_id");

		Models\FinishedPlots::finished_plots_viewed_plots_sync($plot_id);
		Models\UnfinishedPlots::unfinished_plots_viewed_plots_sync($plot_id);
		self::plots_viewed_plots_sync($plot_id);

		// All of the above has to complete or we need to rollback
		$db->transactionCommit();

		Helpers\PsrsearchLog::debug("Psrsearch\Models\Plots::grade_plot($plot_id, $member_id): TRANSACTION COMMITTED");
		Log::debug("Psrsearch\Models\Plots::grade_plot($plot_id, $member_id): TRANSACTION COMMITTED");

		return true;
	}

	static function plot_prepfold_exists($id)
	{
		$plot = self::plot($id);

		$path_parts = pathinfo($plot->filename);

		$filename = $path_parts['filename'];

		$imgfilename = $plot->directory . '/' . $filename . ".ps.gz";
		if (file_exists($imgfilename))
		{
			return true;
		}

		$imgfilename = $plot->directory . '/' . $filename . ".ps";

		if (file_exists($imgfilename))
		{
			return true;
		}

		return false;
	}

	static function plot_json_exists($id)
	{
		$plot = self::plot($id);

		$path_parts = pathinfo($plot->filename);

		$filename = $path_parts['filename'];

		$filename = $plot->directory . '/' . $filename . ".json";

		if (file_exists($filename))
		{
			return true;
		}

		return false;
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

	static function set_post($plot_id, $post_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_plots SET post=? WHERE plot_id=?";
		
		$db->prepare($sql)->bind( array($post_id, $plot_id) );
		$db->execute();
	}
}
