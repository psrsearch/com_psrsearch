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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Requests.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'PsrsearchSession.php';
include 'base.php';


class Register extends Base
{
	static $email_debug = "nkissebe@gmail.com";

	public function __construct()
    {
        $this->redirect_notregistered = false;
        $this->redirect_notactivated = false;

        parent::__construct();
    }

	static function rmail($to, $subject, $message, $replyto = null, $from = null, $fromName= null)
	{
		if (self::$email_debug != "")
		{
			$to = self::$email_debug;
		}

        $msg = new \Hubzero\Mail\Message();
        $msg->setSubject($subject);
		if (!$from)
		{
			$from = App::get('config')->get('psrsearch_mailfrom');
			$fromName = 'Psrsearch Application';
		}
        $msg->addFrom( $from, $fromName);
		if ($replyto)
		{
			$msg->addReplyTo($replyto);
		}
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
					$teams = Models\Teams::teams($member['member_id']);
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
					$teams = Models\Teams::teams($member['member_id']);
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
				else if ($member['member_type_name'] == 'astronomer')
				{
					$member['teams'] = '';

					$member['plotcount'] = Models\ViewedPlots::member_viewed_plots_total($member['member_id']);

				}
				else if ($member['member_type_name'] == 'mentor')
				{
					$member['teams'] = '';

					$member['plotcount'] = Models\ViewedPlots::member_viewed_plots_total($member['member_id']);
				}

				$unlinked[] = $member;
			}
			
			$this->view
				->set('unlinked', $unlinked)
				->setLayout('link')
				->display();
		}
	}

    public function displayTask()
    {
		if ($this->member_id)
		{
			Notify::error("You are already registered to use PSRsearch");
			App::redirect('/psrsearch/dashboard');
		}

		Document::set('showRegister',true);

		if (Request::getMethod() == 'GET')
		{
			$schools = Models\Schools::all_with_teams();

			Pathway::append("Register: " . User::get('givenName') . ' ' . User::get('surname') , 'index.php?option=com_psrsearch&controller=register');

			/* this is an ugly hack to determine if there is a notification */
			/* we peek if there is a <dl> element */
			/* surely there is a better way. = */
			
			Document::set('showMessage',false);

			$message = Document::getBuffer('message');

			if (!strpos($message,'dl'))
			{
				$message = '';
			}

			$this->view
				->set('schools', $schools)
				->set('firstName', User::get('givenName'))
				->set('lastName', User::get('surname'))
				->set('email', User::get('email'))
				->set('orcid', User::get('orcid'))
				->set('username', User::get('username'))
				->set('message', $message)
				->display();
		}
		else if (Request::getMethod() == 'POST')
		{
			$member_type = Request::getCmd('member_type', '');
			$action = Request::getCmd('action', null);

			if ($action == 'cancel')
			{
				App::redirect('/psrsearch/dashboard');
			}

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

				$owner_id = Models\Teams::owner($team_id);

				if (!$owner_id)
				{
					return $this->error_exit("Unable to determine who the team owner is for the requested team is");
				}

				$owner = Models\Members::member($owner_id);
				$owner_email = $owner['email'];

				if (!$owner_email)
				{
					return $this->error_exit("Unable to determine how to email the team owner for the requested team");
				}

				$member_id = Models\Members::create($username, $email, $lname, $fname, $member_type);

				if ($member_id === false)
				{
					return $this->error_exit("Unable to create new Psrsearch member (already exists?)", "student_fail");
				}

				Models\Requests::make_request('teams', 'member', $team_id, $member_id, 'Registration request');

				if (!$fname)
				{
					$fname = '(no-firstname)';
				}

				if (!$lname)
				{
					$lname = '(no-lastname)';
				}

				/* Email Notification to Maura */

				$to="maura.mclaughlin@mail.wvu.edu";
				$subject="New Student Registration - PSRSearch Application";
				$message = "$fname $lname ($email) has registered at pulsars.nanograv.org";
				$message = wordwrap($message, 70, "\r\n");
                self::rmail($to, $subject, $message, "From: " .  App::get('config')->get('psrsearch_mailfrom') );

				$message2 = "Dear Team Leader,\r\n\r\nI have registered for the PSRSearch Application.  Could you please approve my account?\r\n\r\nThanks,\r\n$fname $lname ($email)";
        	    $message2 = wordwrap($message2, 70, "\r\n");
				self::rmail($owner_email, "Request to activate my account - PSRSearch Application site", $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));

                $message3 = "$fname $lname, Thank you for registering on the PSRSearch Application. Your team leader can activate your account and give you access to begin pulsar training.";
				$message3 = wordwrap($message3, 70, "\r\n");
				self::rmail($email, "Welcome to the PSC", $message3, "From: " . App::get('config')->get('psrsearch_mailfrom') );

        	    $to = "listserv@listserv.wvu.edu";
				$subject = "";
				$message = "SUBSCRIBE PSCSTUDENTS $fname $lname";
                self::rmail($to, $subject, $message, "From: " . $email);

				Models\Usermap::create( $member_id, User::get('id') );

				Helpers\PsrsearchSession::set_certification_cookie();

				Notify::success('You have successfully registered as a PSRsearch team member. Your team leader has been notified of your request to join.');
				App::redirect('/psrsearch/dashboard');
			}
			else if ($member_type == 'teacher')
			{
				$school_id = Request::getInt('sch_id', 0);
				$newschool_name = trim(Request::getVar('newschool_name', ''));
				$newschool_address = trim(Request::getVar('newschool_address', ''));
				$over13  = trim(Request::getCmd('over13',''));

				if (!$over13)
				{
					Notify::error('You must be 13 or older and indicate so in order to register.');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}

				if (!$school_id)
				{
					if (!$newschool_name)
					{
						Notify::error('No organization was specified, unable to complete registration');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
					else if (!$newschool_address)
					{
						Notify::error('No organization address was specified, unable to complete registration');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}

					$school_id = Models\Schools::create($newschool_name, $newschool_address);

					if ($school_id === false)
					{
						Notify::error('Unable to create the requested new school record');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
				}

				if (!$this->member_id)
				{
					$member_id = Models\Members::create($username, $email, $lname, $fname, $member_type);

					if ($member_id === false)
					{
						Notify::error('Unable to create new Psrsearch member (already exists?)');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}

					$this->member_id = $member_id;
				}

				Models\Requests::make_request('role', 'team-creator', null, $this->member_id, 'Registration request');

				if (!$fname)
				{
					$fname = '(no-firstname)';
				}

				if (!$lname)
				{
					$lname = '(no-lastname)';
				}

				/* Email Notification to Maura */
				$to="maura.mclaughlin@mail.wvu.edu";
				$subject="New team leader registration - PSRSearch Application";
				$message = "$fname $lname ($email) has registered at pulsars.nanograv.org to be a team leader.\n" . 
					"\n" .
					"Please review request at your earliest convienence.";
				$message = wordwrap($message, 70, "\r\n");
                self::rmail($to, $subject, $message);

				/* Email the user */
				$subject="Welcome - PSRSearch Appplication";
				$message = "Welcome to the PSC! Please follow these steps to get started in making pulsar discoveries.\n" . 
					"\n" .
					"As a requirement to be a full-fledged PSC member, all new members should attend a six week online workshop " . 
					"(1 hr per week) and then complete pulsar search certification. Once that is done, members can start analyzing " . 
					"pulsar candidate plots (by logging in to the database) to search for pulsars. The PSC webpage has recorded " . 
					"videos online under the 'Workshop' tab. Members can watch the recorded videos online if you were not able " . 
					"to attend in person.\n\nWe also assign homework to members. Please complete the homework as you work through " . 
					"the tutorials and post the answers in your workshop's slack channel " . 
					"https://join.slack.com/t/pulsarsearchc-nuj2956/shared_invite/zt-yudyqapj-GK41FyTWOI4X90Gpk~4t7w. " . 
					"Once you pass the tests, you can start scoring the pulsar plots and making discoveries!\n" . 
					"\n" . 
					"Thanks,\n" . 
					"\tPSC Team";
				self::rmail($email, $subject, $message);

				/* Email the listserv */
				$to = "listserv@listserv.wvu.edu";
				$subject = "PSCTEACHERS";
				$message = "SUBSCRIBE PSCTEACHERS $fname $lname";
				self::rmail($to,$subject,$message,$email,$email);

				Models\Usermap::remap( $this->member_id, User::get('id') );

				Helpers\PsrsearchSession::set_certification_cookie();

				Notify::success('You have successfully registered for a team leader role, the PSRsearch administrators have been notified.');
				App::redirect('/psrsearch/dashboard');
			}
			else
			{
				App::abort(404, "Not Found");
			}
		}
	}
}
