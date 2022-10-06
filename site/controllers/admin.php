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
			App::abort(403, 'Forbidden');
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
			App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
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

		$this->view
			->set('week_name', $week_name)
			->set('month_name', $month_name)
			->set('teamdata', $teamdata)
			->setLayout('teams')
			->display();
	}

	public function certificationsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'Forbidden');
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
			App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$member_id = Request::getInt('member_id', null);

		if ($member_id)
		{
			Session::set('impersonate', $member_id);
		}

		App::redirect("/psrsearch/admin/members");
	}

	public function membersTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}
		
		$members = Models\Members::all(array());

		$this->view
			->set('members', $members)
			->setLayout('members')
			->display();
	}

    public function profileTask()
    {
		if (!$this->admin)
		{
			App::abort(403, 'Forbidden');
		}

		$id = Request::getInt('id', null);

		$member = Models\Members::member($id);
		$roles = Models\Roles::roles($id);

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
			$this->view
				->setLayout('profile')
				->set('member', $member)
				->set('roles', $roles)
				->set('member_type', $member_type)
				->set('activated', $isactivated)
				->display();

			return;
        }

		App::abort(404, "Not Found");
	}

	public function requestsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'Forbidden');
		}

		if ( Request::getMethod() == 'POST' )
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);
			$request = Request::getCmd('request', null);
	
			list($action, $member_id) = explode('-',$action, 2);

			if ($request != 'survey-creator' && $request != 'team-creator')
			{
				App::abort(404, "Not Found");
			}

			if ($action != 'reject' && $action != 'accept')
			{
				App::abort(404, "Not Found");
			}

			if (!ctype_digit($member_id))
			{
				App::abort(404, "Not Found");
			}

			if ($request == 'survey-creator')
			{
				if ($action == 'accept')
				{
					Models\Surveys::accept_surveycreator_request($member_id);
					Models\Roles::add_to_role($member_id, 'survey-creator');
				}
				else if ($action == 'reject')
				{
					Models\Surveys::cancel_surveycreator_request($member_id);
					Models\Roles::remove_from_role($member_id, 'survey-creator');				
				}

				App::redirect('/psrsearch/admin/requests');
			}

			if ($request == 'team-creator')
			{
				if ($action == 'accept')
				{
					Models\Teams::accept_teamcreator_request($member_id);
					Models\Roles::add_to_role($member_id, 'team-creator');

				}
				else if ($action == 'reject')
				{
					Models\Teams::cancel_teamcreator_request($member_id);
					Models\Roles::remove_from_role($member_id, 'team-creator');					
				}

				App::redirect('/psrsearch/admin/requests');
			}

			App::abort(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			$pending_sc_requests = Models\Surveys::pending_surveycreator_requests();
			$pending_tc_requests = Models\Teams::pending_teamcreator_requests();

			$this->view
				->set('pending_sc_requests', $pending_sc_requests)
				->set('pending_tc_requests', $pending_tc_requests)
				->setLayout('requests')
				->display();

			return;
		}

		App::abort(404, 'Not Found');
    }

	public function schoolsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$schools = Models\Schools::all();

		$this->view
			->set('schools', $schools)
			->setLayout('schools')
			->display();
	}
}
