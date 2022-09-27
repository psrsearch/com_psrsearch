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

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Requests.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Dashboard extends Base
{
	public function __construct()
	{
			$this->redirect_notactivated = false;

			parent::__construct();
	}

	public function isAllowed($member_id, $task)
	{
		if (!in_array($task, array('dashboard')))
		{
			return false;
		}

		/*
			If you let anyone other than the user see their dashboard
			page it will show incorrect actions as some of them are
			based on who the current logged in user is.

			Use /psrsearch/activity/:member_id if you want to view
			information about a user's activity.
		*/

		if ($this->member_id == $member_id)
		{
			return true;
		}

		return false;
	}

	public function dashboardTask()
	{

		if (!self::isAllowed($this->member_id, 'dashboard'))
		{
			App::abort(403, "Not authorized");
		}

		$member = Models\Members::member($this->member_id);

		Pathway::append('Dashboard', "/psrsearch/dashboard");

		$team_list = Models\Teams::teams($this->member_id);

		$team_data = array();

		foreach($team_list as $team)
		{
			$data['name'] = $team['team_name'];
			$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id']);
			$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id']);
			$data['num_new'] = Models\ViewedPlots::team_viewed_plots_newpulsar($team['team_id']);
			$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id']);
			$data['num_noise'] = Models\ViewedPlots::team_viewed_plots_noise($team['team_id']);
			$data['team_id'] = $team['team_id'];
			$data['leader'] = $team['leader'];
			$data['member'] = $team['member'];
			$team_data[] = $data;
		}

		$pending_team_id = 0;
		$pending_team_name = '';
		$first_name = "Guest";
		$last_name = '';
		$num_plots_reviewed = 0;
		$num_known = 0;
		$num_new = 0;
		$num_rfi = 0;
		$num_noise = 0;
		$activity_data = array();
		$last_activity_date = 'None';
		$certification_status = 0;

		$surveys = Models\Surveys::acl(null, $this->member_id);
		$teams = Models\Teams::acl(null, $this->member_id);

		$survey_requests = Models\Requests::pending_requests('survey', 'member', null, $this->mmember_id);
		$myteam_requests = Models\Teams::pending_team_requests($this->member_id);
		$myteams_acl = Models\Teams::teams_acl($this->member_id);

		if ($member)
		{
			$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($this->member_id);
			$num_known = Models\ViewedPlots::member_viewed_plots_known_count($this->member_id);
			$num_new = Models\ViewedPlots::member_viewed_plots_newpulsar($this->member_id);
			$num_rfi = Models\ViewedPlots::member_viewed_plots_rfi($this->member_id);
			$num_noise = Models\ViewedPlots::member_viewed_plots_noise($this->member_id);
			$activitydata = Models\EventLog::member_events($this->member_id);
			$last_activity_date = $activitydata ? $activitydata[0][0] : "None";
			$certification_status = Models\Members::certification_status($this->member_id);
		}

		$this->view
			->setLayout('dashboard')
			->set('team_data', $team_data)
			->set('last_activity_date', $last_activity_date)
			->set('member', $member)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('num_new', $num_new)
			->set('num_noise', $num_noise)
			->set('teams', $teams)
			->set('certification_status', $certification_status)
			->set('surveys', $surveys)
			->set('survey_requests', $survey_requests)
			->set('myteam_requests', $myteam_requests)
			->set('myteams_acl', $myteams_acl)
			->set('team_id', $this->team_id)
			->set('roles', $this->roles)
			->setError($this->getError())
			->display();
	}
}
