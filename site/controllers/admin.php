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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Roles.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Certifications.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Admin extends Base
{
	public function __construct()
	{
		$this->redirect_notregistered = false;
		$this->redirect_notactivated = false;

		parent::__construct();
	}

	public function dashboardTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch administration dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$this->view->setLayout('dashboard')->display();
	}

	public function teamsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch teams administration dashboard.');
		}

		if (Request::getMethod() == 'POST')
		{
			// The admin/teams delete form already renders Html::input('token');
			// validate it so a cross-site auto-POST can't wipe teams.
			Request::checkToken();

			$team_id = Request::getInt('team_id');

			$result = Models\Teams::delete($team_id);

			if ($result)
			{
				Notify::success("Team [#" . $result['team_id'] . "] <strong>" . $result['team_name'] . "</strong> has been deleted (no teams were orphaned)");
			}
			else
			{
				Notify::error("Unable to delete team [#" . $team_id . "] for some reason");
			}
			
		}
		else if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}


		$month_name = date("F");
		$WeekDayNumber = date('w');
 		$WeekBegin = date("m/d",time() - ($WeekDayNumber)*60*60*24);
		$WeekEnd = date("m/d",time() + (6-$WeekDayNumber)*60*60*24);

		$week_name  = "$WeekBegin - $WeekEnd";
                
		/* @TODO: There is an edgecase for the first and last weeks of the year 
			where the year changes midweek
		*/

		$teamdata = Models\ViewedPlots::team_summaries(date("o"), date("n"), date("W"));
		$membercounts = Models\Teams::team_member_counts();

		$this->view
			->set('week_name', $week_name)
			->set('month_name', $month_name)
			->set('teamdata', $teamdata)
			->set('teammembercounts', $membercounts)
			->setLayout('teams')
			->display();
	}

	public function certificationsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch certification administration dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$summaries = Models\Certifications::member_summaries();

		$this->view
			->set('summaries', $summaries)
			->setLayout('certifications')
			->display();
	}

    public function impersonateTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to impersonate other members.');
		}

		// State-changing (pins this admin's session to another member).
		// Require POST + CSRF token so it can't be set cross-site via
		// <img src=".../impersonate/1">.
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		$member_id = Request::getInt('member_id', null);

		if ($member_id)
		{
			Session::set('impersonate', $member_id);
		}

		App::redirect("/psrsearch/admin/members");
	}

	public function unimpersonateTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to impersonate other members.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		Session::set('impersonate', null);

		App::redirect("/psrsearch/admin/members");
	}

	public function membersTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch members administration dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}
		
		//$members = Models\Members::all(array());
		$members = array();

		$this->view
			->set('members', $members)
			->setLayout('members')
			->display();
	}

    public function profileTask()
    {
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch administrative member profiles view.');
		}

		$id = Request::getInt('id', null);

		$member = Models\Members::member($id);
		$roles = Models\Roles::roles($id);

		if ($member == false)
		{
			App::abort(404, "Member not found");
		}

		$member_type = $member['member_type'];
		$isactivated = $member['activated'];

		if ( Request::getMethod() == 'POST' )
		{
			Request::checkToken();

			$admin_role = Request::getCmd('admin-role', null);
			$psc_certified_role = Request::getCmd('psc-certified-role', null);
			$team_creator_role = Request::getCmd('team-creator-role', null);
			$survey_creator_role = Request::getCmd('survey-creator-role', null);
			$member_role = Request::getCmd('member-role', null);
			$astronomer_role = Request::getCmd('astronomer-role', null);

			if ($admin_role)
			{
				Models\Roles::add_to_role($id, 'admin');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'admin');
			}

			if ($psc_certified_role)
			{
				Models\Roles::add_to_role($id, 'psc-certified');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'psc-certified');
			}

			if ($team_creator_role)
			{
				Models\Roles::add_to_role($id, 'team-creator');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'team-creator');
			}

			if ($survey_creator_role)
			{
				Models\Roles::add_to_role($id, 'survey-creator');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'survey-creator');
			}

			if ($member_role)
			{
				Models\Roles::add_to_role($id, 'member');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'member');
			}

			if ($astronomer_role)
			{
				Models\Roles::add_to_role($id, 'astronomer');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'astronomer');
			}

			App::redirect(Request::current());
		}
		else if (Request::getMethod() == 'GET')
		{
			$surveys_acl = Models\Surveys::surveys_acl($member['member_id']);
			$teams_acl = Models\Teams::teams_acl($member['member_id']);

			$teams = array();
			$data = array();

			$team_leader = False;
	
			foreach($teams_acl as $team)
			{
				$data['team_name'] = $team['team_name'];
				$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id'], $member['member_id']);
				$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id'], $member['member_id']);
				$data['num_new'] = Models\ViewedPlots::team_viewed_plots_newpulsar($team['team_id'], $member['member_id']);
				$data['num_maybe'] = Models\ViewedPlots::team_viewed_plots_maybe($team['team_id'], $member['member_id']);
				$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id'], $member['member_id']);
				$data['num_noise'] = Models\ViewedPlots::team_viewed_plots_noise($team['team_id'], $member['member_id']);
				$data['num_activated_members'] = Models\Teams::activated_member_count($team['team_id'], $member['member_id']);
				$data['num_inactivated_members'] = Models\Teams::inactivated_member_count($team['team_id'], $member['member_id']);
				$data['team_id'] = $team['team_id'];
				$data['leader'] = $team['leader'];
				$data['member'] = $team['member'];
				$data['mentor'] = $team['mentor'];
	
				if ($team['leader'])
				{
					$team_leader = True;
				}
	
				$teams[] = $data;
			}
	
			$surveys = array();
			$data = array();

			foreach($surveys_acl as $survey)
			{
				$data['alias'] = $survey['alias'];
				$data['title'] = $survey['title'];
				$data['num_plots_reviewed'] = Models\ViewedPlots::survey_viewed_plots_total($survey['survey_id'], $member['member_id']);
				$data['num_known'] = Models\ViewedPlots::survey_viewed_plots_known_count($survey['survey_id'], $member['member_id']);
				$data['num_new'] = Models\ViewedPlots::survey_viewed_plots_newpulsar($survey['survey_id'], $member['member_id']);
				$data['num_maybe'] = Models\ViewedPlots::survey_viewed_plots_maybe($survey['survey_id'], $member['member_id']);
				$data['num_rfi'] = Models\ViewedPlots::survey_viewed_plots_rfi($survey['survey_id'], $member['member_id']);
				$data['num_noise'] = Models\ViewedPlots::survey_viewed_plots_noise($survey['survey_id'], $member['member_id']);
				$data['survey_id'] = $survey['survey_id'];
				$data['owner'] = $survey['owner'];
				$data['manager'] = $survey['manager'];
				$data['member'] = $survey['member'];
				$data['experience'] = $survey['experience'];
				$data['nplots'] = $survey['nplots'];
	
				$surveys[] = $data;
			}

			$user_id = Models\Usermap::user_id($member['member_id']);

			$this->view
				->setLayout('profile')
				->set('member', $member)
				->set('roles', $roles)
				->set('member_type', $member_type)
				->set('activated', $isactivated)
				->set('surveys', $surveys)
				->set('teams', $teams)
				->set('user_id', $user_id)
				->display();

			return;
        }

		App::abort(404, "Not Found");
	}

	public function requestsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch requests administration dashboard.');
		}

		if ( Request::getMethod() != 'GET' )
		{
			App::abort(404, 'Not Found');
		}

		$filter = Request::getCmd('filter', 'all');

		if (!in_array($filter, array('all','roles','teams','surveys')))
		{
			App::abort(404, 'Not Found');
		}
		
		$team_requests = Models\Requests::team_requests(null, null, null, null, 1);
		$survey_requests = Models\Requests::survey_requests(null, null, null, null, 1);
		$survey_team_requests = Models\Requests::survey_requests(null, 'team_member', null, null, 1);
		$role_requests = Models\Requests::role_requests(null, null, null, null, 1);

		$this->view
			->set('team_requests', $team_requests)
			->set('survey_requests', $survey_requests)
			->set('survey_team_requests', $survey_team_requests)
			->set('role_requests', $role_requests)
			->set('filter', $filter)
			->setLayout('requests')
			->display();
    }

	public function schoolsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch schools administration dashboard.');
		}

		if (Request::getMethod() == 'POST')
		{
			// The admin/schools delete form already renders Html::input('token');
			// validate it so a cross-site auto-POST can't wipe schools.
			Request::checkToken();

			$school_id = Request::getInt('school_id');

			$result = Models\Schools::delete($school_id);
			
			if ($result)
			{
				Notify::success("School [#" . $result['school_id'] . "] <strong>" . $result['school_name'] . "</strong> has been deleted (no teams were orphaned)");
			}
			else
			{
				Notify::error("Unable to delete school [#" . $school_id . "] for some reason");
			}
			
		}
		else if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}


		$schools = Models\Schools::all();

		$this->view
			->set('schools', $schools)
			->setLayout('schools')
			->display();
	}
}
