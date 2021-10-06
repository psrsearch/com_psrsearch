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
		Document::set('showAdmin',true);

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
