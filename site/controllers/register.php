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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Hubs.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teachers.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Students.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Astronomers.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Mentors.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'PsrsearchSession.php';
include 'base.php';

class Register extends Base
{
	static $email_debug = "";

	public function __construct()
    {
        $this->redirect_notregistered = false;
        $this->redirect_notactivated = false;

        parent::__construct();
    }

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

	function error_exit($msg, $layout)
	{
		$this->view
			->set('message', $msg)
			->setLayout($layout)
			->display();
	}

	public function linkTask()
	{
		if (Request::getMethod() == 'POST')
		{
			$action = Request::getCmd('action', null);

			if ($action == 'register')
			{
				App::redirect('/psrsearch/register');
			}

			if ($action == 'link')
			{
				$member_id = Request::getInt('member_id', null);

				if ($member_id )
				{
					Models\Usermap::create( $member_id, User::get('id') );
					App::redirect('/psrsearch/dashboard');
				}
			}

			App::redirect('/psrsearch/register/link');
		}
		else
		{
			$unlinked = array();

			foreach($this->unlinked as $member)
			{
				$member['member_type_name'] = Models\Members::to_member_type($member['member_type']);

				if ($member['member_type_name'] == 'student')
				{
					$student_id = Models\Students::student_id($member['member_id']);
					$teams = Models\Students::teams($student_id);
					$member['teams'] = '';
					foreach($teams as $team)
					{
						$member['teams'] .= ' ' . $team['team_name'];
					}
					$member['teams'] = trim($member['teams']);

					$status = Models\Members::certification_status($member['member_id']);

					$member['status'] = 'uncertified';

					if ($status == 2)
					{
						$member['status'] = 'certified';
					}

					$member['plotcount'] = Models\ViewedPlots::member_viewed_plots_total($member['member_id']);

				}
				else if ($member['member_type_name'] == 'teacher')
				{
					$teacher_id = Models\Teachers::teacher_id($member['member_id']);
					$teams = Models\Teachers::teams($teacher_id);
					$member['teams'] = '';
					foreach($teams as $team)
					{
						$member['teams'] .= ' ' . $team['team_name'];
					}
					$member['teams'] = trim($member['teams']);
					$status = Models\Members::certification_status($member['member_id']);
					$member['status'] = 'uncertified';

					if ($status == 2)
					{
						$member['status'] = 'certified';
					}

					$member['plotcount'] = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);

				}
				else if ($member['member_type_name'] == 'astronomer')
				{
					$member['teams'] = '';

					$member['plotcount'] = Models\ViewedPlots::member_viewed_plots_total($member['member_id']);

				}
				else if ($member['member_type_name'] == 'mentor')
				{
					$mentor_id = Models\Mentors::mentor_id($member['member_id']);
					$member['teams'] = '';
					$status = Models\Members::certification_status($member['member_id']);
					$member['status'] = 'uncertified';

					if ($status == 2)
					{
						$member['status'] = 'certified';
					}

					$member['plotcount'] = Models\ViewedPlots::mentor_viewed_plots_total($mentor_id);
				}

				$unlinked[] = $member;
			}
			
			$this->view
				->set('unlinked', $unlinked)
				->setLayout('link')
				->display();
		}
	}

    public function registrationTask()
    {
		if ($this->member_type != 'guest')
		{
			Session::set('psrsearch.error', 'You are already registered as a psrsearch member');
			App::redirect('/psrsearch/dashboard');
		}

		if (Request::getMethod() == 'GET')
		{
			$required = Request::getCmd('required', 0);

			$user = User::getInstance();


			$hubs = Models\Hubs::all();
			$schools = Models\Schools::all();

			$this->view->set('hubs', $hubs);
			$this->view->set('schools', $schools);
			$this->view->required = $required;
			$this->view->firstName = $user->get('givenName');
			$this->view->lastName = $user->get('surname');
			$this->view->email = $user->get('email');
			$this->view->orcid = $user->get('orcid');
			$this->view->username = $user->get('username');
			$this->view->display();
		}
		else if (Request::getMethod() == 'POST')
		{
			$member_type = Request::getCmd('member_type', '');

			$fname = User::get('givenName');
			$lname = User::get('surname');
			$email = User::get('email');
			$username = User::get('username');

			if ($member_type == 'student')
			{
				$school_id = Request::getInt('sch_id', 0);
				$rank = Request::getCmd('rank', '');
				$team_id = Request::getInt('team_id', 0);
				$birthday = Request::getString('birthday', '');

				$teacher_id = Models\Teams::teacher_id($team_id);

				if (!$teacher_id)
				{
					return $this->error_exit("Unable to determine who the team leader for the requested team is");
				}

				$teacher = Models\Teachers::teacher($teacher_id);
				$teacher_email = $teacher['email'];

				if (!$teacher_email)
				{
					return $this->error_exit("Unable to determine how to email the team leader for the requested team");
				}

				$member_id = Models\Members::create($username, $email, $lname, $fname, $member_type);

				if ($member_id === false)
				{
					return $this->error_exit("Unable to create new Psrsearch member (already exists?)", "student_fail");
				}

				$student_id = Models\Students::create($member_id, $school_id, $rank);

				if (!$student_id)
				{
					return $this->error_exit("Unable to create new Psrsearch student", "student_fail");
				}

				$studentteam_id = Models\Teams::add_student($team_id, $student_id);

				if (!$studentteam_id)
				{
					return $this->error_exit("Unable to add student to team", "student_fail");
				}

				/* Email Notification to Maura */

				$to="maura.mclaughlin@mail.wvu.edu";
				$subject="New Student Registration - PSRSearch Application";
				$message = "$fname $lname ($email) has registered at pulsars.nanograv.org";
				$message = wordwrap($message, 70, "\r\n");
                self::rmail($to, $subject, $message, "From: " .  App::get('config')->get('psrsearch_mailfrom') );

				$message2 = "Dear Team Leader,\r\n\r\nI have registered for the PSRSearch Application.  Could you please approve my account?\r\n\r\nThanks,\r\n$fname $lname ($email)";
        	    $message2 = wordwrap($message2, 70, "\r\n");
				self::rmail($teacher_email, "Request to activate my account - PSRSearch Application site", $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));

                $message3 = "$fname $lname, Thank you for registering on the PSRSearch Application. Your team leader can activate your account and give you access to begin pulsar training.";
				$message3 = wordwrap($message3, 70, "\r\n");
				self::rmail($email, "Welcome to the PSC", $message3, "From: " . App::get('config')->get('psrsearch_mailfrom') );

        	    $to = "listserv@listserv.wvu.edu";
				$subject = "";
				$message = "SUBSCRIBE PSCSTUDENTS $fname $lname";
                self::rmail($to, $subject, $message, "From: " . $email);

				Models\Usermap::create( $member_id, User::get('id') );

				Helpers\PsrsearchSession::set_certification_cookie();

		        $this->view
					->set('name', "$fname $lname")
					->setLayout('student_success')
					->display();
			}
			else if ($member_type == 'teacher')
			{
				$school_id = Request::getInt('sch_id', 0);
				$newschool_name = Request::getVar('newschool_name', '');
				$newschool_address = Request::getVar('newschool_address', '');

				if (!$school_id)
				{
					$school_id = Models\Schools::create($newschool_name, $newschool_address);

					if ($school_id === false)
					{
						return $this->error_exit("Unable to create the requested new school record", "teacher_fail");
					}
				}

				$member_id = Models\Members::create($username, $email, $lname, $fname, $member_type);

				if ($member_id === false)
				{
					return $this->error_exit("Unable to create new Psrsearch member (already exists?)", "teacher_fail");
				}

				$teacher_id = Models\Teachers::create($member_id, $school_id);

				if ($teacher_id === false)
				{
					return $this->error_exit("Unable to create a team leader record", "teacher_fail");
				}

               	$to = $email;
				$subject="Welcome - PSRSearch Appplication";
				$message = "Welcome to the PSC! Please follow these steps to get started in making pulsar discoveries.\n\nAs a requirement to be a full-fledged PSC member, all new members should attend a six week online workshop (1 hr per week) and then work through the pulsar certifications. Once that is done, members can start analyzing pulsar candidate plots (by logging in to the database) to search for pulsars. The PSC webpage has recorded videos online under the 'Workshop' tab. Members can watch the recorded videos online if you were not able to attend in person.\n\nWe also assign homework to members. Please complete the homework as you work through the tutorials and post the answers in your workshop's slack channel https://join.slack.com/t/pulsarsearchc-nuj2956/shared_invite/zt-yudyqapj-GK41FyTWOI4X90Gpk~4t7w. Once you pass the tests, you can start scoring the pulsar plots and making discoveries!\n\nThanks,\nPSC Team";
				self::rmail($to, $subject, $message, "From: " . App::get('config')->get('psrsearch_mailfrom'));

				$to = "listserv@listserv.wvu.edu";
				$subject = "";
				$message = "SUBSCRIBE PSCTEACHERS $fname $lname";
				self::rmail($to,$subject,$message,"From: ".$email);

				Models\Usermap::create( $member_id, User::get('id') );

				Helpers\PsrsearchSession::set_certification_cookie();

		        $this->view
					->set('name', "$fname $lname")
					->setLayout('teacher_success')
					->display();
			}
			else if ($member_type == 'mentor')
			{
				$hub_id = Request::getInt('hub_id', 0);

				$member_id = Models\Members::create($username, $email, $lname, $fname, $member_type);

				if ($member_id === false)
				{
					return $this->error_exit("Unable to create new Psrsearch member (already exists?)", "mentor_fail");
				}

				$mentor_id = Models\Mentors::create($member_id, $hub_id);

				if ($mentor_id === false)
				{
					return $this->error_exit("Unable to create new mentor record)", "mentor_fail");
				}

				$to = "maura.mclaughlin@mail.wvu.edu, sheather@nrao.edu";
				$subject = "New Mentor Registration - PSRSearch Application";
				$message = "$fname $lname has registered at pulsars.nanograv.org.";
				$message = wordwrap($message, 70, "\r\n");
				self::rmail($to, $subject ,$message, "From: " .  App::get('config')->get('psrsearch_mailfrom') );

				$to = "listserv@listserv.wvu.edu";
				$subject = "";
				$message = "SUBSCRIBE PSCMENTORS $fname $lname";
				self::rmail($to, $subject, $message, "From: $email");

				Models\Usermap::create( $member_id, User::get('id') );
				Helpers\PsrsearchSession::set_certification_cookie();

                $this->view
					->set('name', "$fname $lname")
					->setLayout('mentor_success')
					->display();
			}
			else if ($member_type == 'astronomer')
			{
				$member_id = Models\Members::create($username, $email, $lname, $fname, $member_type);

				if ($member_id === false)
				{
					return $this->error_exit("Unable to create new Psrsearch member (already exists?)", "astronomer_fail");
				}

				$astronomer_id = Models\Astronomers::create($member_id);

				if ($astronomer_id === false)
				{
					return $this->error_exit("Unable to create new astronomer record", "astronomer_fail");
				}

				Models\Usermap::create( $member_id, User::get('id') );
				Helpers\PsrsearchSession::set_certification_cookie();

                $this->view
					->set('name', "$fname $lname")
					->setLayout('astronomer_success')
					->display();
			}
			else
			{
				return $this->error_exit("Unable to create a new Psrsearch member of this type", "unknown_fail");
			}
		}
	}
}
