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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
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
		$this->view->setLayout('dashboard')->display();
	}

	public function teamsTask()
	{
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
		$summaries = Models\Certifications::member_summaries();

		$this->view
			->set('summaries', $summaries)
			->setLayout('certifications')
			->display();
	}

        public function membersTask()
        {
		$filters = array();

                $filters['search'] = Request::getString('q', '');
                $filters['sortby'] = strtolower(Request::getWord('sortby', 'title'));
                $filters['limit']  = Request::getInt('limit', Config::get('list_limit'));
                $filters['limit']  = ($filters['limit']) ? $filters['limit'] : 'all';
                $filters['offset'] = Request::getInt('limitstart', 0);
                $filters['index'] = '/testindex';

		$total = Models\Members::count();
		$members = Models\Members::all($filters);

		$this->view
			->set('total', $total)
			->set('members', $members)
			->set('filters', $filters)
			->setLayout('members')
			->display();
        }

       /**
         * Find a user id by orcid
         *
         * @param   string  $orcid  ORCiD to look up
         * @return  mixed   False if not found, string if found
         */
        public static function find_by_orcid($orcid)
        {
                if (empty($orcid))
                {
                        return false;
                }

                $db = \App::get('db');
                $db->setQuery("SELECT uidNumber FROM `#__xprofiles` WHERE `orcid`=" . $db->quote($orcid));

                $result = $db->loadResult();

                if (empty($result))
                {
                        return false;
                }

                return $result;
        }

        public function members_createTask()
        {
		if ( Request::getMethod() == 'POST' )
		{

			$orcid = Request::getCmd('orcid', null);
			$userid = self::find_by_orcid($orcid);

			if (!$userid)
			{
				$this->view
					->setLayout('members_notcreated')
					->display();

				return;
			}

			$profile = \Hubzero\User\Profile::getInstance($userid);

			$id = Models\Members::create($profile->get('username'), $profile->get('email'), $profile->get('surname'), $profile->get('givenName'), 0);


			Models\Usermap::create($id, $userid);

			if (!$id)
			{
				$this->view
					->setLayout('members_notcreated')
					->display();

				return;
			}

			App::redirect( Route::url('index.php?option=com_psrsearch&controller=admin&view=members&id=' . $id) );

			return;
		}

		$this->view
			->setLayout('members_create')
			->display();
        }

        public function members_detailsTask()
        {
		$id = Request::getInt('id', null);

		$member = Models\Members::member($id);
		$member_type = $member['member_type'];
		$isactivated = $member['activated'];

		if ( Request::getMethod() == 'POST' )
		{
			$admin = Request::getCmd('admin', null);

			if (($admin === null) || ($admin == 'on' && $member_type == 'admin') || ($admin === "" && $member_type != 'admin'))
			{
				// do nothing
			}
			else
			{
				Models\Members::set_membertype($id, $admin ? 'admin' : 'guest');
				$member = Models\Members::member($id);
				$member_type = $member['member_type'];
			}

			$activated = Request::getCmd('activated', null);

			if (($activated === null) || ($activated == 'on' && $isactivated) || ($activated === "" && !$isactivated))
			{
				// do nothing
			}
			else
			{
				Models\Members::set_activated($id, $activated);
				$member = Models\Members::member($id);
				$member_type = $member['member_type'];
				$isactivated = $member['activated'];
			}

			App::redirect(Request::current());


		}

		$this->view
			->setLayout('members_details')
			->set('member', $member)
			->set('member_type', $member_type)
			->set('activated', $isactivated)
			->display();
        }



        public function teachersTask()
        {
		if ( Request::getMethod() == 'POST' )
		{
			$state = Request::getCmd('state', null);
			$id = Request::getCmd('id', null);

			if ($state == 'active' || $state == '1')
			{
				Models\Teachers::activate($id);
			}
			else if ($state == 'inactive' || $state == '0')
			{
				Models\Teachers::inactivate($id);
			}
			else
			{
				App::abort(404, "Not Found");
			}
		}

		$activated = Models\Teachers::activated();
		$inactivated = Models\Teachers::inactivated();

		$this->view
			->set('activated', $activated)
			->set('inactivated', $inactivated)
			->setLayout('teachers')
			->display();
        }

	public function mentorsTask()
	{
		if ( Request::getMethod() == 'POST' )
		{
			$state = Request::getCmd('state', null);
			$id = Request::getCmd('id', null);

			if ($state == 'active' || $state == '1')
			{
				Models\Mentors::activate($id);
			}
			else if ($state == 'inactive' || $state == '0')
			{
				Models\Mentors::inactivate($id);
			}
			else
			{
				App::abort(404, "Not Found");
			}
		}

		$activated = Models\Mentors::activated();
		$inactivated = Models\Mentors::inactivated();

		$this->view
			->set('activated', $activated)
			->set('inactivated', $inactivated)
			->setLayout('mentors')
			->display();
	}

	public function astronomersTask()
	{
		if ( Request::getMethod() == 'POST' )
		{
			$state = Request::getCmd('state', null);
			$id = Request::getCmd('id', null);

			if ($state == 'active' || $state == '1')
			{
				Models\Astronomers::activate($id);
			}
			else if ($state == 'inactive' || $state == '0')
			{
				Models\Astronomers::inactivate($id);
			}
			else
			{
				App::abort(404, "Not Found");
			}
		}

		$activated = Models\Astronomers::activated();
		$inactivated = Models\Astronomers::inactivated();

		$this->view
			->set('activated', $activated)
			->set('inactivated', $inactivated)
			->setLayout('astronomers')
			->display();
	}

	public function schoolsTask()
	{
		$schools = Models\Schools::all();

		$this->view
			->set('schools', $schools)
			->setLayout('schools')
			->display();
	}
}
