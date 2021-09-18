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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Users.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Students.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';


class Teams extends SiteController
{
        public function __construct()
        {
                parent::__construct();

                $this->member_id = Models\Users::member_id(User::get('id'));
                $this->user_type = Models\Members::member_type($this->member_id);
                $this->student_id = Models\Students::student_id($this->member_id);
		$this->team_id = Models\Teams::student_team_id($this->student_id);
		$this->team_name = Models\Teams::team_name($this->team_id);
        }

        public function overviewTask()
        {
                $num_plots_reviewed = Models\ViewedPlots::team_viewed_plots_total($this->team_id);
                $num_known = Models\ViewedPlots::team_viewed_plots_known($this->team_id);
                $num_rfi = Models\ViewedPlots::team_viewed_plots_rfi($this->team_id);

		$team_members = Models\Teams::members($this->team_id);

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

		if ($this->student_id)
		{

			$this->view
				->set('team_name', $this->team_name)
				->set('team_id', $this->team_id)
				->set('team_summary', $data)
				->set('num_plots_reviewed', $num_plots_reviewed)
				->set('num_known', $num_known)
				->set('num_rfi', $num_rfi)
				->set('menu', 'teams')
				->setLayout('overview')
                        	->display();
		}
		/*
		if (AM STUDENT)
		{
			$this->view
				->set('title', $team_name)
				->set('menu', 'teams')
		}
		if (AM TEACHER)
		{
			$this->view
				->set('title', 'Teams');
				->set('menu', 'teams');
		}

		if (display team)
		{
			$this->view
				->set('title', 'Teams');
				->set('menu', 'team'); 
		}

		*/
		else
		{
			$this->view
                        	->setLayout('display')
                        	->display();
		}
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

               $this->view
			->set('week_name', $week_name)
			->set('month_name', $month_name)
			->set('teamdata', $teamdata)
                        ->setLayout('summary')
                        ->display();
        }

	public function displayTask()
	{
               $this->view
                        ->setLayout('overview')
                        ->display();
	}

	public function manageTask()
	{
               $this->view
                        ->setLayout('manage')
                        ->display();
	}
}
