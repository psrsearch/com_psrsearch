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

	public function dashboardTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view your psrsearch dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		Pathway::append('Dashboard', "/psrsearch/dashboard");

		$team_list = Models\Teams::teams($this->member_id);

		$team_data = array();

		$team_leader = False;
		$show_team_request_count = False;
		$show_survey_request_count = False;

		foreach($team_list as $team)
		{
			$data['name'] = $team['team_name'];
			$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id']);
			$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id']);
			$data['num_new'] = Models\ViewedPlots::team_viewed_plots_newpulsar($team['team_id']);
			$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id']);
			$data['num_maybe'] = Models\ViewedPlots::team_viewed_plots_maybe($team['team_id']);
			$data['num_noise'] = Models\ViewedPlots::team_viewed_plots_noise($team['team_id']);
			$data['requests_pending'] = count( Models\Teams::pending_teammember_requests($team['team_id']) );
			$data['survey_requests_pending'] = count( Models\Teams::pending_survey_requests($team['team_id']) );

			$data['team_id'] = $team['team_id'];
			$data['leader'] = $team['leader'];
			$data['member'] = $team['member'];
			$data['mentor'] = $team['mentor'];

			if ($data['leader'])
			{
				$team_leader = True;

				if ($data['requests_pending'])
				{
					$show_team_request_count = True;
				}
				if ($data['survey_requests_pending'])
				{
					$show_survey_request_count = True;
				}
			}

			$team_data[] = $data;
		}

		$survey_manager = False;

		$surveys = Models\Surveys::acl(null, $this->member_id);

		foreach($surveys as &$survey)
		{
			if ($survey['owner'] || $survey['manager'])
			{
				$survey_manager = True;
			}

			$survey['requests_pending'] = count( Models\Surveys::pending_surveymember_requests($survey['survey_id']) );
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

		$teams = Models\Teams::acl(null, $this->member_id);

		$mysurvey_requests = Models\Requests::pending_requests('survey', 'member', null, $this->mmember_id);
		$myteams_requests = Models\Teams::pending_team_requests($this->member_id);
		$myteams_acl = Models\Teams::teams_acl($this->member_id);

		if ($this->member)
		{
			$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($this->member_id);
			$num_known = Models\ViewedPlots::member_viewed_plots_known_count($this->member_id);
			$num_new = Models\ViewedPlots::member_viewed_plots_newpulsar($this->member_id);
			$num_maybe = Models\ViewedPlots::member_viewed_plots_maybe($this->member_id);
			$num_rfi = Models\ViewedPlots::member_viewed_plots_rfi($this->member_id);
			$num_noise = Models\ViewedPlots::member_viewed_plots_noise($this->member_id);
			$activitydata = Models\EventLog::member_events($this->member_id);
			$last_activity_date = $activitydata ? $activitydata[0][0] : "None";
			$certification_status = Models\Members::certification_status($this->member_id);
		}

		$this->view
			->setLayout('dashboard')
			->set('team_data', $team_data)
			->set('team_leader', $team_leader)
			->set('show_team_request_count', $show_team_request_count)
			->set('show_survey_request_count', $show_survey_request_count)
			->set('survey_manager', $survey_manager)
			->set('last_activity_date', $last_activity_date)
			->set('member', $this->member)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('num_new', $num_new)
			->set('num_noise', $num_noise)
			->set('num_maybe', $num_maybe)
			->set('teams', $teams)
			->set('certification_status', $certification_status)
			->set('surveys', $surveys)
			->set('mysurvey_requests', $mysurvey_requests)
			->set('myteams_requests', $myteams_requests)
			->set('myteams_acl', $myteams_acl)
			->set('team_id', $this->team_id)
			->set('roles', $this->roles)
			->setError($this->getError())
			->display();
	}
}
