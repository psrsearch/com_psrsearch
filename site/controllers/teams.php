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
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Teams extends Base
{
	static $email_debug = "nkissebe@gmail.com";

	static function rmail($to, $subject, $message, $additional_headers = [], $additional_params = "")
	{
		if (self::$email_debug != "")
		{
			$to = self::$email_debug;
		}

        $msg = new \Hubzero\Mail\Message();
        $msg->setSubject($subject);
        $msg->addFrom( App::get('config')->get('psrsearch_mailfrom'), 'Psrsearch Application');
        $msg->addPart($message, 'text/plain');
		$msg->setTo($to);
		$msg->send();
	}

	public function teamsTask()
	{
		if (!$this->member_activated)
		{
			return $this->summaryTask();
		}
		else if ($this->member_type == 'teacher')
		{
			return $this->myteamsTask();
		}
		else
		{
			return $this->viewTask();
		}
	}

    public function cancelTask()
	{
		$pending_student_id = Models\Students::student_id($this->member_id);
		$pending_team_id = Models\Teams::student_team_id($pending_student_id);

		if ($pending_team_id)
		{
			Models\Teams::remove_student($pending_team_id, $pending_student_id);
		}

		App::redirect('/psrsearch/dashboard');
	}

	public function joinTask()
	{
		$member = Models\Members::member($this->member_id);

		if (!$member)
		{
			App::redirect('/psrsearch/dashboard');
		}

		$first_name = $member['firstname'];
		$last_name = $member['lastname'];
		$email = $member['email'];

		if (Request::getMethod() == 'POST')
		{
			$team_id = Request::getInt('team_id', 0);

			$pending_student_id = Models\Students::student_id($this->member_id);

			$studentteam_id = Models\Teams::add_student($team_id, $pending_student_id);

			if (!$studentteam_id)
			{
				return $this->error_exit("Unable to add student to team", "student_fail");
			}

			$teacher_id = Models\Teams::teacher_id($team_id);

			if (!$teacher_id)
			{
				return $this->error_exit("Unable to determine who the teacher for the requested team is");
			}

			$teacher = Models\Teachers::teacher($teacher_id);
			$teacher_email = $teacher['email'];

			$message2 = "Dear Team Leader,\r\n\r\nI have registered on the PSC database site.  Could you please approve my account?\r\n\r\nThanks,\r\n$first_name $last_name ($email)";
			$message2 = wordwrap($message2, 70, "\r\n");
			self::rmail($teacher_email, "Request to activate my account - PSC database site", $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));

			App::redirect('/psrsearch/dashboard');

		}
		else if (Request::getMethod() == 'GET')
		{

			$member = Models\Members::member($this->member_id);

			$first_name = $member['firstname'];
			$last_name = $member['lastname'];

			$school = Models\Schools::school_from_team($this->team_id);

			if ($school)
			{
				$schoolname = $school['schoolname'];
			}
			else
			{
				$schoolname = '';
			}

			$schools = Models\Schools::all();

			$team_name = Models\Teams::team_name($this->team_id);

			$this->view
				->setLayout('join')
				->set('email', $member['email'])
				->set('first_name', $first_name)
				->set('last_name', $last_name)
				->set('member_type', $this->member_type)
				->set('team_id', $this->team_id)
				->set('team_name', $team_name)
				->set('schools', $schools)
				->set('activated', $member['activated'])
				->set('school_name', $schoolname)
				->display();

		}
	}

	public function myteamsTask()
	{

		if (Request::getMethod() == 'POST')
		{
			$action = Request::getCmd('action', null);
			$team_name = Request::getString('team_name', null);

			if ($action == 'create')
			{
				if (!$this->teacher_id)
				{
					App::redirect(404);
				}

				Models\Teams::create($team_name, $this->teacher_id);
			}
		}


		if ($this->member_type == 'student')
		{
			$team_list = array( Models\Teams::student_team_id($this->student_id) );
		}
		else if ($this->member_type == 'teacher')
		{
			$team_list = Models\Teams::teams_teacher_of($this->teacher_id);
		}

		$team_data = array();

		foreach($team_list as $team)
		{
			$data['name'] = $team['team_name'];
			$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id']);
			$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id']);
			$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id']);
			$data['num_activated_members'] = Models\Teams::activated_member_count($team['team_id']);
			$data['num_inactivated_members'] = Models\Teams::inactivated_member_count($team['team_id']);
        		$data['num_noise'] = Models\ViewedPlots::team_viewed_plots_noise($team['team_id']);
        		$data['num_new'] = Models\ViewedPlots::team_viewed_plots_newpulsar($team['team_id']);
			$data['team_id'] = $team['team_id'];
			$team_data[] = $data;
		}

		$member = Models\Members::member($this->member_id);

		$first_name = $member['firstname'];
		$last_name = $member['lastname'];

		$this->view
			->set('team_data', $team_data)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('member_type', $this->member_type)
			->setLayout('myteams')
			->display();
	}

    public function viewTask()
    {
		$team_id = Request::getCmd('team_id', $this->team_id);

		if ($team_id == 0)
		{
			return $this->summaryTask();
		}

		$team_name = Models\Teams::team_name($team_id);

        $num_plots_reviewed = Models\ViewedPlots::team_viewed_plots_total($team_id);
        $num_known = Models\ViewedPlots::team_viewed_plots_known_count($team_id);
        $num_rfi = Models\ViewedPlots::team_viewed_plots_rfi($team_id);
        $num_noise = Models\ViewedPlots::team_viewed_plots_noise($team_id);
        $num_newpulsar = Models\ViewedPlots::team_viewed_plots_newpulsar($team_id);

		$team_members = Models\Teams::members($team_id);

		$data = array();

		foreach($team_members as $item)
		{
			$summary = Models\ViewedPlots::member_viewed_plots_summary($item['member_id']);

			$data[] = array( 
				'member_id' => $item['member_id'],
				'firstname' => $item['firstname'], 
				'lastname' => $item['lastname'], 
				'total' => $summary['total'], 
				'known' => $summary['known'], 
				'rfi' => $summary['rfi'],
				'noise' => $summary['noise'],
				'newpulsar' => $summary['newpulsar']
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
			->set('num_noise', $num_noise)
			->set('num_newpulsar', $num_newpulsar)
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
		$team_id = $this->team_id;
		$team_name = Models\Teams::team_name($team_id);

		/* @TODO: There is an edgecase for the first and last weeks of the year 
			where the year changes midweek
		*/

		$teamdata = Models\ViewedPlots::team_summaries(date("o"), date("n"), date("W"));

		if ($this->student_id)
		{
			$this->view->set('menu', 'student');
		}
		
		$this->view
			->set('member_type', $this->member_type)
			->set('team_name', $team_name)
			->set('team_id', $team_id)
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

		if (Request::getMethod() == 'POST')
		{
			$activate = Request::getCmd('activate');
			$inactivate = Request::getCmd('inactivate');

			if ($activate)
			{
				Models\Members::set_activated($activate,1);
			}
			else if ($inactivate)
			{
				Models\Members::set_activated($inactivate,0);
			}
		}

		$team_members = Models\Teams::members($team_id);

		if (!$team_name)
		{
			App::abort(404, "Not Found");
		}

		$this->view
			->set('team_name', $team_name)
			->set('member_type', $this->member_type)
			->set('team_id', $team_id)
			->set('team_members', $team_members)
			->set('menu', 'teacher')
                        ->setLayout('manage')
                        ->display();
	}

    	public function plots($type)
    	{
		if (!in_array($type,array('all','best','new','known','rfi','noise')))
		{
			return false;
		}

		$team_id = Request::getCmd('team_id', NULL);
		$member_id = Request::getCmd('member_id', $this->member_id);
	    	$member_type = Models\Members::member_type($member_id);
		$member = Models\Members::member($member_id);
		$team_name = Models\Teams::team_name($team_id);

		if ($member_type == 'student')
		{
			$prefix = 'member';
			$id = $member_id;
		}
		else if ($member_type == 'teacher')
		{
			$prefix = 'teacher';
			$id = Models\Teachers::teacher_id($member_id);
		}
		else if ($member_type == 'mentor')
		{
			$prefix = 'mentor';
			$id = Models\Mentors::mentor_id($member_id);
		}
		else if ($member_type == 'astronomer')
		{
			$prefix = 'member';
			$id = $member_id;
		}
		else
		{
			$id = 0;
		}
		

		$plotdata = Models\ViewedPlots::viewed_plots($type, $prefix, $id);
		
		$member = Models\Members::member($member_id);

		if ($member)
		{
			$first_name = $member['firstname'];
			$last_name = $member['lastname'];
		}
		else
		{
			$first_name = 'Guest';
			$last_name = '';
		}

		if ($plotdata == array())
		{
			$last_activity_date = "None";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('member_id', $member_id)
			->set('team_id', $team_id)
			->set('team_name', $team_name)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('plotdata', $plotdata)
			->set('title','Plots')
			->set('menuitem',$type)
			->set('filters',array())
			->set('view', $type)
			->setLayout('plots')
			->display();
	}

	public function plotsTask()
	{
		return self::plots('all');
	}

	public function allTask()
	{
		return self::plots('all');
	}

	public function bestTask()
	{
		return self::plots('best');
	}

	public function knownpulsarsTask()
	{
		return self::plots('known');
	}

	public function newpulsarsTask()
	{
		return self::plots('new');
	}

	public function noiseTask()
	{
		return self::plots('noise');
	}

	public function rfiTask()
	{
		return self::plots('rfi');
	}

}
