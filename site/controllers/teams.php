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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Certifications.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Requests.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Teams extends Base
{
	static $email_debug = "";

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
		$msg->setCc("nkissebe@gmail.com");
		$msg->send();
	}

	function execute()
	{
		Pathway::append("Teams", 'index.php?option=com_psrsearch&controller=teams');

		parent::execute();
	}

	function leaveTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_id = Request::getInt('team_id', null);

		if (!$team_id)
		{
			App::abort(404, 'Not Found');
		}

		$team = Models\Teams::teamFindByTeamId($team_id);

		if (!$team)
		{
			App::abort(404, 'Not Found');
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);

			if ($action == 'leave')
			{
				Notify::success("You have been removed from the member of role of this team");
				Models\Teams::revoke_member_access($team_id, $this->member_id);
				App::redirect("/psrsearch/teams/" . $team_id);
			}

			App::abort(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			$this->view
				->setLayout('leave')
				->set('team', $team)
				->display();

			return;
		}

		App::abort(404, "Not Found");
	}

    public function joinTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);
			$team_id = Request::getInt('team_id', null);
	
			if ($action == 'cancel')
			{
				if ($team_id)
				{
					App::redirect("/psrsearch/teams/$team_id");
				}
				else
				{
					App::redirect('/psrsearch/dashboard');
				}
	
			}
			else if ($action == 'submit')
			{
				$comment = Request::getVar('comment', null);

				if (!$team_id)
				{
					App::abort(404, 'Not Found');
				}
	
				$team = Models\Teams::teamFindByTeamId($team_id);
	
				if (!$team)
				{
					App::abort(404, 'Not Found');
				}
	
				$owner_id = Models\Teams::owner($team_id);
		
				if (!$owner_id)
				{
					Notify::error("Unable to determine who the owner for the requested team is");
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}
		
				$owner = Models\Members::member($owner_id);

				if (!$owner)
				{
					Notify::error("Unable to find team owner for the requested team");
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}

				$owner_email = $owner['email'];

				if (!$owner_email)
				{
					Notify::error("Unable to find team owner's email");
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}
		
				$member = $this->member;
				$message2 = "I would like to join your pulsar search team.  Could you please approve the request on the PSRsearch site?\r\n\r\nThanks,\r\n${member['firstname']} ${member['lastname']} (${member['email']})";
				$message2 = wordwrap($message2, 70, "\r\n");
				self::rmail($owner_email, "Request to join team - PSRsearch", $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
		
				Models\Requests::make_request('team','member',$team_id,$this->member_id,$comment);
		
				Notify::success("Your request to join this team has been sent to the team leader(s)");
				App::redirect('/psrsearch/teams/' . $team_id);
			}
			
			App::abort(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			$team_id = Request::getInt('team_id', null);

			$team = Models\Teams::teamFindByTeamId($team_id);

			if ($team_id && !$team)
			{
				App::abort('Not Found');
			}

			if ($team_id == null)
			{
				Pathway::append('Join a team', "/psrsearch/teams/join");
			}
			else
			{
				Pathway::append($team['team_name'], "/psrsearch/teams/$team_id");
				Pathway::append('Join Team', "/psrsearch/teams/$team_id/join");
			}

			$schools = Models\Schools::all_with_teams();
			$team_acl = Models\Teams::team_acl($team_id, $this->member_id);
			$myteams_acl = Models\Teams::teams_acl($this->member_id);

			$this->view
				->setLayout('join')
				->set('email', $this->member['email'])
				->set('first_name', $this->member['firstname'])
				->set('last_name', $this->member['lastname'])
				->set('team_id', $team_id)
				->set('schools', $schools)
				->set('myteams_acl', $myteams_acl)
				->set('team_acl', $team_acl)
				->display();

			return;
		}

		App::abort(404, "Not Found");
	}

	public function displayTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		Pathway::append('My Teams', "/psrsearch/teams/");

		$myrequests = Models\Teams::pending_team_requests($this->member_id);

		$team_list = Models\Teams::teams($this->member_id);

		$team_data = array();

		$team_leader = False;

		foreach($team_list as $team)
		{
			$data['name'] = $team['team_name'];
			$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id']);
			$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id']);
			$data['num_new'] = Models\ViewedPlots::team_viewed_plots_newpulsar($team['team_id']);
			$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id']);
			$data['num_noise'] = Models\ViewedPlots::team_viewed_plots_noise($team['team_id']);
			$data['num_activated_members'] = Models\Teams::activated_member_count($team['team_id']);
            $data['num_inactivated_members'] = Models\Teams::inactivated_member_count($team['team_id']);
			$data['team_id'] = $team['team_id'];
			$data['leader'] = $team['leader'];
			$data['member'] = $team['member'];

			if ($team['leader'])
			{
				$team_leader = True;
			}

			$team_data[] = $data;
		}

		$this->view
			->setLayout('display')
			->set('myrequests', $myrequests)
			->set('myteams_data', $team_data)
			->set('team_leader', $team_leader)
			->set('first_name', $this->member['firstname'])
			->set('last_name', $this->member['lastname'])
			->display();
	}

	public function browseTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_list = Models\Teams::all();
	
		Pathway::append('Browse', "/psrsearch/teams/browse");

		$team_data = array();

		foreach($team_list as $team)
		{
			$data['name'] = $team['team_name'];
			$data['team_id'] = $team['team_id'];
			$team_data[] = $data;
		}

		$this->view
			->setLayout('browse')
			->set('team_data', $team_data)
			->display();
	}
	
	function createTask()
	{	
		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_creator = Models\Roles::in_role($this->member_id, 'team-creator');

		$pending_tc_requests = Models\Requests::pending_requests('role','team-creator','0',$this->member_id);

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);

			if ($action == 'cancel')
			{
				App::redirect('/psrsearch/teams');
			}
			else if ($action == 'submit-tc')
			{
				if ($team_creator)
				{
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}

				$school_id = Request::getInt('sch_id', 0);
				$newschool_name = trim(Request::getVar('newschool_name', ''));
				$newschool_address = trim(Request::getVar('newschool_address', ''));
				$comment = Request::getVar('comment');

				if (!$school_id)
				{
					if (!$newschool_name)
					{
						Notify::error('No organization was specified, unable to complete request');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
					else if (!$newschool_address)
					{
						Notify::error('No organization address was specified, unable to complete request');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}

					$school_id = Models\Schools::create($newschool_name, $newschool_address);

					if ($school_id === false)
					{
						Notify::error('Unable to create the requested new organization record');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
				}

				Models\Requests::make_request('role', 'team-creator', null, $this->member_id, $comment);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ($action == 'cancel-tc')
			{
				Models\Requests::cancel_request('role', 'team-creator', null, $this->member_id);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ($action == 'create')
			{
				if (!$team_creator && !$this->admin)
				{
					App::abort(403, "Forbidden");
				}

				$alias = Request::getCmd('alias', null);
				$name = Request::getVar('name', null);
				$description = Request::getVar('description', null);
				$school_id = Request::getInt('sch_id', null);
				$newschool_name = trim(Request::getVar('newschool_name', ''));
				$newschool_address = trim(Request::getVar('newschool_address', ''));
				$discoverability = Request::getInt('discoverability', 0);
				$join_policy = Request::getInt('join_policy', 0);

				if ($alias == null || $name == null || $description == null || $discoverability === null || $join_policy === null)
				{ 
					Notify::error('You must enter something for every field');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}
				else if (!$school_id && $newschool_name == '' && $newschool_address == '')
				{					
					Notify::error('You must identify what organization this team is associated with');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}

				if (!$school_id)
				{
					if (!$newschool_name)
					{
						Notify::error('No organization was specified, unable to complete request');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
					else if (!$newschool_address)
					{
						Notify::error('No organization address was specified, unable to complete request');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}

					$school_id = Models\Schools::create($newschool_name, $newschool_address);

					if ($school_id === false)
					{
						Notify::error('Unable to create the requested new organization record');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
				}

				$team = Models\Teams::teamFindByTeamAlias($alias);

				if ($team)
				{
					Notify::error('A team with this alias already exists');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));	
				}

				$team = array();
				$team['alias'] = $alias;
				$team['team_name'] = $name;
				$team['school_id'] = $school_id;
				$team['discoverability'] = $discoverability;
				$team['join_policy'] = $join_policy;
				$team['description'] = $description;
				$team['owner'] = $this->member_id;

				$result = Models\Teams::create($team);

				if (!$result)
				{
					Notify::error('Unable to create specified team');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}
				else
				{
					Models\Teams::grant_leader_access($result, $this->member_id);
					Models\Teams::grant_member_access($result, $this->member_id);
					App::redirect('/psrsearch/teams/' . $result);
				}
			}

			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append('Create', "/psrsearch/teams/create");

			if (!$team_creator && !$this->admin)
			{	
				if (!$pending_tc_requests)
				{
					$schools = Models\Schools::all_with_teams();

					$this->view
						->setLayout('tc-request')
						->setError($this->getError())
						->set('schools', $schools)
						->display();

					return;
				}
				else
				{
					$this->view
						->setLayout('tc-pending')
						->setError($this->getError())
						->set('pending_tc_requests', $pending_tc_requests)
						->display();

					return;
				}
			}
			else
			{
				$schools = Models\Schools::all_with_teams();

				$this->view
					->setLayout('create')
					->setError($this->getError())
					->set('schools', $schools)
					->display();

				return;
			}

		}

		App::abort(404, 'Not Found');
	}

	function editTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_id = Request::getInt('team_id', null);

		if (!$team_id)
		{
			App::abort(404, "Not Found");
		}

		$team = Models\Teams::teamFindByTeamId($team_id);

		if (!$team)
		{
			App::abort(404, "Not Found");
		}

		if (!Models\Teams::isAllowed($this->member_id, $team_id, 'manage') && !$this->admin)
		{
			App::abort(403, "Forbidden");
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);

			if ($action == 'cancel')
			{
				App::redirect('/psrsearch/teams/' . $team_id);
			}
			else if ($action == 'edit')
			{
				$alias = Request::getCmd('alias', null);
				$team_name = Request::getVar('team_name', null);
				$description = Request::getVar('description', null);
				$school_id = Request::getInt('school_id', null);
				$school_name = trim(Request::getVar('school_name', ''));
				$school_address = trim(Request::getVar('school_address', ''));
				$discoverability = Request::getInt('discoverability', 0);
				$join_policy = Request::getInt('join_policy', 0);

				if ($alias == null || $team_name == null || $description == null || $discoverability === null || $join_policy === null)
				{ 
					Notify::error('You must enter something for every field');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}
				else if (!$school_id && $school_name == '' && $school_address == '')
				{					
					Notify::error('You must identify what organization this team is associated with');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}

				if (!$school_id)
				{
					if (!$school_name)
					{
						Notify::error('No organization was specified, unable to complete request');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
					else if (!$school_address)
					{
						Notify::error('No organization address was specified, unable to complete request');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}

					$school_id = Models\Schools::create($school_name, $school_address);

					if ($school_id === false)
					{
						Notify::error('Unable to create the requested new organization record');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
				}

				$team = Models\Teams::teamFindByTeamAlias($alias);

				$team['alias'] = $alias;
				$team['team_name'] = $team_name;
				$team['school_id'] = $school_id;
				$team['discoverability'] = $discoverability;
				$team['join_policy'] = $join_policy;
				$team['description'] = $description;
				$team['member_id'] = $this->member_id;

				$result = Models\Teams::update($team);

				if (!$result)
				{
					Notify::error('Unable to update specified team');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}
				else
				{
					Notify::success('Team ' . $team['alias'] . ' was successfully updated.');
					App::redirect('/psrsearch/teams/' . $team_id);
				}
			}

			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append('Edit', "/psrsearch/teams/edit");

			$schools = Models\Schools::all();

			$this->view
				->setLayout('edit')
				->set('alias', $team['alias'])
				->set('description', $team['description'])
				->set('team_name', $team['team_name'])
				->set('discoverability', $team['discoverability'])
				->set('join_policy', $team['join_policy'])
				->set('schools', $schools)
				->set('school_id', $team['school_id'])
				->set('school_name', '')
				->set('school_address', '')
				->set('team_id', $team_id)
				->setError($this->getError())
				->display();
			
			return;
		}

		App::abort(404, 'Not Found');
	}

	public function teamTask()
 	{
		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_id = Request::getInt('team_id', null);

		if (!$team_id)
		{
			App::abort(404, "Not Found");
		}

		$team = Models\Teams::teamFindByTeamId($team_id);

		if (!$team)
		{
			App::abort(404, "Not Found");
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);
			$role = Request::getCmd('role', null);

			if (!in_array($role, array('member','mentor','leader')))
			{
				App::abort(404, "Not Found");
			}
	
			if ($action == 'cancel' || $action == 'cancel_request')
			{
				Notify::success('Your request to join team has been cancelled');
				Models\Teams::cancel_team_request($team_id, $this->member_id, $role);
				App::redirect('/psrsearch/teams/' . $team_id);
			}

			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() == 'GET')
		{		
			Pathway::append($team['team_name'], "/psrsearch/teams/" . $team['team_id']);

			$num_plots_reviewed = Models\ViewedPlots::team_viewed_plots_total($team_id);
			$num_known = Models\ViewedPlots::team_viewed_plots_known_count($team_id);
			$num_rfi = Models\ViewedPlots::team_viewed_plots_rfi($team_id);
			$num_maybe = Models\ViewedPlots::team_viewed_plots_maybe($team_id);
			$num_noise = Models\ViewedPlots::team_viewed_plots_noise($team_id);
			$num_newpulsar = Models\ViewedPlots::team_viewed_plots_newpulsar($team_id);
			$team_member_acls = Models\Teams::team_member_acls($team_id);

			$data = array();
			
			foreach($team_member_acls as $item)
			{
				/*
				if (!$item['member'])
				{
					continue;
				}
				*/
				
				$summary = Models\ViewedPlots::member_viewed_plots_summary($item['member_id']);

				$data[$item['member_id']] = array( 
					'member_id' => $item['member_id'],
					'firstname' => $item['firstname'], 
					'lastname' => $item['lastname'], 
					'total' => $summary['total'], 
					'known' => $summary['known'], 
					'rfi' => $summary['rfi'],
					'maybe' => $summary['maybe'],
					'noise' => $summary['noise'],
					'newpulsar' => $summary['newpulsar']
					);
			}

			$is_leader = isset($team_member_acls[$this->member_id]["leader"]);
			$is_member = isset($team_member_acls[$this->member_id]["member"]);

			$this->view
				->setLayout('team')
				->setError($this->getError())
				->set('member_id', $this->member_id)
				->set('team_member_acls', $team_member_acls)
				->set('team', $team)
				->set('team_summary', $data)
				->set('num_plots_reviewed', $num_plots_reviewed)
				->set('num_known', $num_known)
				->set('num_rfi', $num_rfi)
				->set('num_noise', $num_noise)
				->set('num_maybe', $num_maybe)
				->set('num_newpulsar', $num_newpulsar)
				->set('admin', $this->admin)
				->set('is_leader', $is_leader)
				->set('is_member', $is_member)
				->display();

			return;
		}

		App::abort(404, "Not Found");
    }

    public function memberTask()
    {
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_id = Request::getInt('team_id', null);

		if (!$team_id)
		{
			App::abort(404, "Not Found");
		}

		$team = Models\Teams::teamFindByTeamId($team_id);

		if (!$team)
		{
			App::abort(404, "Not Found");
		}

		$member_id = Request::getCmd('member_id', null);

		if ($member_id === null)
		{
			App::abort(404, "Not Found");
		}

		$member = Models\Members::member($member_id);

		if (!$member)
		{
			App::abort(404, "Not Found");
		}

		Pathway::append($team['team_name'], "/psrsearch/teams/" . $team_id);
		Pathway::append($member['firstname'] . ' ' . $member['lastname'], "/psrsearch/teams/" . $team_id . "/" . $member_id);

        $num_plots_reviewed = Models\ViewedPlots::team_viewed_plots_total($team_id, $member_id);
        $num_known = Models\ViewedPlots::team_viewed_plots_known_count($team_id, $member_id);
		$num_rfi = Models\ViewedPlots::team_viewed_plots_rfi($team_id, $member_id);
        $num_noise = Models\ViewedPlots::team_viewed_plots_noise($team_id, $member_id);
        $num_newpulsar = Models\ViewedPlots::team_viewed_plots_newpulsar($team_id, $member_id);

		$last_event = Models\EventLog::last_event($member_id);

		if ($last_event)
		{
			$last_seen = ($last_event['logout'] == '0000-00-00 00:00:00' ) ?  $last_event['login'] : $last_event['logout'];
		}
		else
		{
			$last_seen  = null;
		}	

		$neoteric_level = Models\Certifications::neoteric_certification_level($member_id);
		$legacy_level = Models\Certifications::legacy_certification_level($member_id);
		$certified = Models\Roles::in_role($this->member_id, 'psc-certified');

		$viewed_data = Models\ViewedPlots::total_viewed_plots_by_month($team_id, $member_id);

		$this->view
			->setLayout('member')
			->set('member_type', $member['member_type'])
			->set('member_id', $member['member_id'])
			->set('firstname', $member['firstname'])
			->set('lastname', $member['lastname'])
			->set('email', $member['email'])
			->set('last_activity_date', 'unknown')
			->set('team_name', $team['team_name'])
			->set('team_id', $team_id)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('num_noise', $num_noise)
			->set('num_newpulsar', $num_newpulsar)
			->set('last_seen', $last_seen)
			->set('certified', $certified)
			->set('neoteric_level', $neoteric_level)
			->set('legacy_level', $legacy_level)
			->set('viewed_data', $viewed_data)
            ->display();
    }

	public function leaderboardTask()
    {
		if (!$this->member_id)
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

		/* 
			@TODO There is an edge case for the first and last weeks of the year 
			where the year changes midweek
		*/

		$teamdata = Models\ViewedPlots::team_summaries(date("o"), date("n"), date("W"));

		if ($this->member_type == 'student')
		{
			$this->view->set('menu', 'student');
		}
		
		$myteams = Models\Teams::teams_list($this->member_id);

		$this->view
			->setLayout('leaderboard')
			->set('member_type', $this->member_type)
			->set('week_name', $week_name)
			->set('month_name', $month_name)
			->set('teamdata', $teamdata)
			->set('myteams', $myteams)
            ->display();
    }

	function manageTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_id = Request::getInt('team_id', null);

		if (!$team_id)
		{
			App::abort(404, "Not Found");
		}

		$team = Models\Teams::teamFindByTeamId($team_id);

		if (!$team)
		{
			App::abort(404, "Not Found");
		}

		if (!Models\Teams::isAllowed($this->member_id, $team_id, 'manage') && !$this->admin)
		{
			App::abort(403, "Forbidden");
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$approve = Request::getCmd('approve', null);

			if ($approve)
			{
				Notify::success('User has been added to group');
				Models\Teams::grant_member_access($team['team_id'], $approve);
				Models\Requests::accept_request('team','member', $team['team_id'], $approve);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			$promote = Request::getCmd('promote', null);

			if ($promote)
			{
				Models\Teams::grant_leader_access($team['team_id'], $promote);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			$demote = Request::getCmd('demote', null);

			if ($demote)
			{
				Models\Teams::revoke_leader_access($team['team_id'], $demote);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			$remove = Request::getCmd('remove', null);

			if ($remove)
			{
				Models\Teams::revoke_member_access($team['team_id'], $remove);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append(ucfirst($team['team_name']), "/psrsearch/teams/$team_id");
			Pathway::append('Manage', "/psrsearch/teams/$team_id/manage");

			$acl = Models\Teams::acl($team['team_id']);

			$requests = Models\Teams::pending_teammember_requests($team['team_id']);

			$this->view
				->setLayout('manage')
				->set('acl', $acl)
				->set('requests', $requests)
				->set('team', $team)
				->display();

			return;
		}

		App::abort(404, 'Not Found');
	}

    public function teamPlotsTask()
    {
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_id = Request::getInt('team_id', null);

		if (!$team_id)
		{
			App::abort(404, 'Not Found');
		}

		$team = Models\Teams::teamFindByTeamId($team_id);

		if (!$team)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Teams::isAllowed($this->member_id, $team_id, 'read') && !$this->admin)
		{
			App::abort(403, "Forbidden");
		}

		$filter = Request::getCmd('filter','all');

		if (!in_array($filter,array('all','best','newpulsars','knownpulsars','rfi','noise','maybe','new','known')))
		{
			App::redirect(404, "Not Found");
		}

		$plotdata = Models\ViewedPlots::viewed_plots($filter, null, $team_id);

		if ($plotdata == array())
		{
			$last_activity_date = "None";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		$this->view
			->setLayout('teamplots')
			->set('last_activity_date', $last_activity_date)
			->set('member_id', $this->member_id)
			->set('team_id', $team_id)
			->set('team_name', $team['team_name'])
			->set('first_name', $this->member['firstname'])
			->set('last_name', $this->member['lastname'])
			->set('plotdata', $plotdata)
			->set('title','Plots')
			->set('menuitem',$filter)
			->set('filters',array())
			->set('view', $filter)
			->display();
	}

    public function memberPlotsTask()
    {
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		$team_id = Request::getInt('team_id', null);

		if (!$team_id)
		{
			App::abort(404, 'Not Found');
		}

		$team = Models\Teams::teamFindByTeamId($team_id);

		if (!$team)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Teams::isAllowed($this->member_id, $team_id, 'read') && !$this->admin)
		{
			App::abort(403, "Forbidden");
		}

		$member_id = Request::getInt('member_id', $this->member_id);

		if (!$member_id)
		{
			App::abort(404, 'Not Found');
		}

		$member = Models\Members::member($member_id);

		if (!$member)
		{
			App::abort(404, "Not Found");
		}

		$filter = Request::getCmd('filter','all');

		if (!in_array($filter,array('all','best','newpulsars','knownpulsars','rfi','noise','maybe')))
		{
			App::redirect(404, "Not Found");
		}

	   	$member_type = Models\Members::member_type($member_id);

		Pathway::append($team['team_name'], "/psrsearch/teams/" . $team_id);
		Pathway::append($member['firstname'] . ' ' . $member['lastname'], "/psrsearch/teams/" . $team_id . "/" . $member_id);
		Pathway::append('Plots - ' . ucfirst($filter), "/psrsearch/teams/" . $team_id . "/" . $member_id . "/" . "plots/" . $filter);

		$plotdata = Models\ViewedPlots::viewed_plots($filter, $member_id, $team_id);
		
		if ($plotdata == array())
		{
			$last_activity_date = "None";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		$this->view
			->setLayout('memberplots')
			->set('last_activity_date', $last_activity_date)
			->set('member_id', $member_id)
			->set('team_id', $team_id)
			->set('team_name', $team['team_name'])
			->set('firstname', $member['firstname'])
			->set('lastname', $member['lastname'])
			->set('plotdata', $plotdata)
			->set('title','Plots')
			->set('menuitem',$filter)
			->set('filters',array())
			->set('view', $filter)
			->display();
	}
}
