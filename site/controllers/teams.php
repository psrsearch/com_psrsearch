<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;
use \Components\Psrsearch\Helpers;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Students.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Teams extends Base
{
	public function teamsTask()
	{
		if ($this->member_type == 'teacher')
		{
			return $this->myteamsTask();
		}
		else
		{
			return $this->viewTask();
		}
	}

	public function myteamsTask()
	{
		if ($this->member_type == 'teacher')
                {
                        $team_list = Models\Teams::teams_teacher_of($this->teacher_id);
		}

		$this->view
			->set('teams', $team_list)
			->setLayout('myteams')
			->display();
	}

        public function viewTask()
        {
		$team_id = Request::getCmd('team_id', $this->team_id);
		$team_name = Models\Teams::team_name($team_id);

		if (empty($team_name))
		{
			App::abort(404);
		}

                $num_plots_reviewed = Models\ViewedPlots::team_viewed_plots_total($team_id);
                $num_known = Models\ViewedPlots::team_viewed_plots_known_count($team_id);
                $num_rfi = Models\ViewedPlots::team_viewed_plots_rfi($team_id);

		$team_members = Models\Teams::members($team_id);

		$data = array();
		foreach($team_members as $item)
		{
			$summary = Models\ViewedPlots::student_viewed_plots_summary($item['student_id']);
			$data[] = array( 
				'firstname' => $item['firstname'], 
				'lastname' => $item['lastname'], 
				'total' => $summary['total'], 
				'known' => $summary['known'], 
				'rfi' => $summary['rfi']
				);
		}

		if ($this->member_type == 'student')
		{
			if ($this->team_id == $team_id)
			{
				$this->view->set('menu', 'student');
			}
			else
			{
				$this->view->set('menu', False);
			}
		}
		else if ($this->member_type == 'teacher')
		{
			if ($this->team_id == $team_id)
			{
				$this->view->set('menu', 'teacher');
			}
			else
			{
				$this->view->set('menu', False);
			}
		}

		$this->view
			->set('member_type', $this->member_type)
			->set('last_activity_date', 'unknown')
			->set('team_name', $team_name)
			->set('team_id', $team_id)
			->set('team_summary', $data)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
                       	->setLayout('view')
                       	->display();
        }

        public function summaryTask()
        {
		$month_name = date("F");
                $WeekDayNumber = date('w');
                $WeekBegin = date("m/d",time() - ($WeekDayNumber)*60*60*24);
                $WeekEnd = date("m/d",time() + (6-$WeekDayNumber)*60*60*24);

        	$week_name  = "$WeekBegin - $WeekEnd";

		$teams = Models\Teams::all();

		$teamdata = array();

		//foreach($teams as $index => $team)
		foreach(array() as $index => $team)
		{
			$yearcnt = Models\ViewedPlots::team_viewed_plots_this_year($team['team_id']);

			if ($yearcnt == 0) 
			{
				continue;
			}

			$item[0] = $team['team_name'];
			$item[1] = Models\ViewedPlots::team_viewed_plots_this_week($team['team_id']);
			$item[2] = Models\ViewedPlots::team_viewed_plots_this_month($team['team_id']);
			$item[3] = Models\ViewedPlots::team_viewed_plots_total($team['team_id']);

			$teamdata[] = $item;
		}

		if ($this->student_id)
		{
			$this->view->set('menu', 'student');
		}
		
		$this->view
			->set('week_name', $week_name)
			->set('month_name', $month_name)
			->set('teamdata', $teamdata)
                        ->setLayout('leaderboard')
                        ->display();
        }

	public function manageTask()
	{
		$team_id = Request::getInt('team_id', $this->team_id);

		if (!$team_id)
		{
			App::abort(404, "Not Found");
		}

		$team_name = Models\Teams::team_name($team_id);
		$team_members = Models\Teams::members($team_id);

		if (!$team_name)
		{
			App::abort(404, "Not Found");
		}

		$this->view
			->set('team_name', $team_name)
			->set('team_id', $team_id)
			->set('team_members', $team_members)
			->set('menu', 'teacher')
                        ->setLayout('manage')
                        ->display();
	}
}
