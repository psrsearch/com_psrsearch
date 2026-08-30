<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2021-2023 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;
use \Components\Psrsearch\Helpers;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Roles.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Requests.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Mail.php';
include_once 'base.php';

class Requests extends Base
{
        public function defaultTask()
        {
                if (Request::getMethod() == 'POST')
                {
                        $this->createTask();
                }

                $this->dashboardTask();
        }

        public function createTask()
        {
                if (Request::getMethod() != 'POST')
                {
                        App::abort(404, 'Not Found');                        
                }

                $id = null;
                $submit = Request::getCmd('submit','submit');
                $category = Request::getVar('category', null); 
                $type = Request::getVar('type', Request::getVar('role', null));
                $team_id = Request::getVar('team_id', null);
                $member_id = $this->member_id;
                $comment = Request::getVar('comment', null);
                $response = null;
                $created_by = $this->member_id;
                $modifief_by = $this->member_id;
                $state = 0;
                $action = null;

                $return = Request::getCmd('return', null);

                if ($return)
                {
                        $return = base64_decode($return);
                }


                if ($category == 'team')
                {
                        $target_id = Request::getVar('team_id', Request::getVar('target_id', null));

                        if (!$return)
                        {
                                $return = '/psrsearch/teams';
                        }

                        if ($submit == 'cancel')
                        {
                                App::redirect($return);
                        }

                        if (!$target_id)
                        {
                                Notify::error("No team was specified for team request.");
                                App::redirect($return);
                        }

                        if (!in_array($type, array('member','mentor','leader')))
                        {
                                Notify::error("An invalid team role was requested [$type]");
                                App::redirect($return);
                        }

                        $team = Models\Teams::teamFindByTeamId($target_id);
        
                        if (!$team)
                        {
                                Notify::error("Invalid tead identifier specified in request. [$target_id]");
                                App::redirect($return);
                        }

                        $managers = Models\Teams::managers($target_id);

                        foreach($managers as $manager)
                        {
                                if ($manager['email'])
                                {              
                                        $member = $this->member;

                                        if ($type == 'member')
                                        {
                                                $message2 = "Dear " . $manager['firstname'] . " " . $manager['lastname'] . ",\r\n\r\n";
                                                $message2 .= "I would like to be a MEMBER of your pulsar search team [" . $team['team_name'] . "].\r\n\r\n";
                                                $message2 .= "Could you please approve the request at ";
                                                $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/" . $team['team_id'] . "/manage\r\n";
                                                $message2 .= "\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a MEMBER of PSRsearch team [" .  $team['team_name'] . "]";
                                        }
                                        else if ($type == 'leader')
                                        {
                                                $message2 = "Dear " . $manager['firstname'] . " " . $manager['lastname'] . ",\r\n\r\n";
                                                $message2 .= "I would like to be a LEADER of your pulsar search team [" . $team['team_name'] . "].\r\n\r\n";
                                                $message2 .= "Could you please approve the request at ";
                                                $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/" . $team['team_id'] . "/manage\r\n";
                                                $message2 .= "\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a LEADER of PSRsearch team [" .  $team['team_name'] . "]";
                                        }
                                        else if ($type == 'mentor')
                                        {
                                                $message2 = "Dear " . $manager['firstname'] . " " . $manager['lastname'] . ",\r\n\r\n";
                                                $message2 .= "I would like to be a MENTOR of your pulsar search team [" . $team['team_name'] . "].\r\n\r\n";
                                                $message2 .= "Could you please approve the request at ";
                                                $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/" . $team['team_id'] . "/manage\r\n";
                                                $message2 .= "\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a MENTOR of PSRsearch team [" .  $team['team_name'] . "]";
                                        }

                                        $message2 = wordwrap($message2, 70, "\r\n");

                                        Helpers\Mail::rmail($manager['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                }
                        }
        
                        if (Models\Requests::make_request('team', $type, $target_id, $this->member_id, $comment))
                        {
                                Notify::success("Your request to join this team has been successfully made");
                        }
                        else
                        {
                                Notify::error("Your request to join this team failed to complete. Contact site administrator.");
                        }

                        App::redirect($return);
                }
                else if ($category == 'survey')
                {
                        $target_id = Request::getVar('survey_id', Request::getVar('target_id', null));

                        if (!$return)
                        {
                                $return = '/psrsearch/surveys';
                        }

                        if ($submit == 'cancel')
                        {
                                App::redirect($return);
                        }

                        if (!$target_id)
                        {
                                Notify::error("No survey was specified for team request.");
                                App::redirect($return);
                        }

                        $survey = Models\Surveys::survey($target_id);
        
                        if (!$survey)
                        {
                                Notify::error("Invalid survey identifier specified in request. [$target_id]");
                                App::redirect($return);
                        }

                        if ($type == 'team_member')
                        {
                                $team = Models\Teams::teamFindByTeamId($team_id);
        
                                if (!$team)
                                {
                                        Notify::error("Invalid team identifier specified in request. [$team_id]");
                                        App::redirect($return);
                                }

                                $member_id = $team['team_id'];
                        }

                        $managers = Models\Surveys::managers($survey['survey_id']);

                        foreach($managers as $manager)
                        {
                                if ($manager['email'])
                                {              
                                        $member = $this->member;

                                        if ($type == 'member')
                                        {
                                                $message2 = "I would like to be a MEMBER of your pulsar survey.  Could you please approve the request on the PSRsearch site?\r\n\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a MEMBER of survey - PSRsearch";
                                        }
                                        else if ($type == 'manager')
                                        {
                                                $message2 = "I would like to be a MANAGER of your pulsar survey.  Could you please approve the request on the PSRsearch site?\r\n\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a MANAGER of survey - PSRsearch";
                                        }
                                        else if ($type == 'owner')
                                        {
                                                $message2 = "I would like to be the OWNER of your pulsar survey.  Could you please approve the request on the PSRsearch site?\r\n\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be OWNER of survey - PSRsearch";
                                        }
                                        else if ($type == 'team_member')
                                        {
                                                $message2 = "I would like team [{$team['team_name']}] to be a MEMBER of your pulsar survey.  Could you please approve the request on the PSRsearch site?\r\n\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be OWNER of survey - PSRsearch";
                                        }

                                        $message2 = wordwrap($message2, 70, "\r\n");

                                        Helpers\Mail::rmail($manager['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                }
                        }
        
                        if (Models\Requests::make_request('survey', $type, $target_id, $member_id, $comment, $this->member_id))
                        {
                                Notify::success("Your request to join this survey has been successfully made");
                        }
                        else
                        {
                                Notify::error("Your request to join this survey failed to complete. Contact site administrator.");
                        }

                        App::redirect($return);
                }
                else if ($category == 'role')
                {
                        if (!$return)
                        {
                                $return = '/psrsearch/dashboard';
                        }

                        if ($submit == 'cancel')
                        {
                                App::redirect($return);
                        }

                        if (!in_array($type, array('team-creator','survey-creator','admin')))
                        {
                                Notify::error("An invalid role was requested [$type]");
                                App::redirect($return);
                        }


                        if ($type == 'team-creator')
                        {
                                $school_id = Request::getInt('sch_id', 0);
                                $newschool_name = trim(Request::getVar('newschool_name', ''));
                                $newschool_address = trim(Request::getVar('newschool_address', ''));
                                $rawcomment = Request::getVar('comment');
        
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

                                $school = Models\Schools::school($school_id);

                                $comment = "Organization Name [" . $school['schoolname'] . "]\n";
                                $comment .= "Organization Address [" . $school['address'] . "]\n";
                                $comment .= "\n";
                                $comment .= $rawcomment;
                        }

                        $managers = Models\Roles::admins();

                        foreach($managers as $manager)
                        {
                                if ($manager['email'])
                                {              
                                        $member = $this->member;

                                        if ($type == 'team-creator')
                                        {
                                                $message2 = "Dear " . $manager['firstname'] . " " . $manager['lastname'] . ",\r\n\r\n";
                                                $message2 .= "I would like to be able to CREATE TEAMS on the PSRsearch site.\r\n\r\n";
                                                $message2 .= "Could you please approve this request at ";
                                                $message2 .= rtrim( Request::base(),'/') . "/psrsearch/admin/requests\r\n";
                                                $message2 .= "\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a site TEAM CREATOR - PSRsearch";
                                        }
                                        else if ($type == 'survey-creator')
                                        {
                                                $message2 = "Dear " . $manager['firstname'] . " " . $manager['lastname'] . ",\r\n\r\n";
                                                $message2 .= "I would like to be able to CREATE SURVEYS on the PSRsearch site.\r\n\r\n";
                                                $message2 .= "Could you please approve this request at ";
                                                $message2 .= rtrim( Request::base(),'/') . "/psrsearch/admin/requests\r\n";
                                                $message2 .= "\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a site SURVEY CREATOR - PSRsearch";
                                        }
                                        else if ($type == 'admin')
                                        {
                                                $message2 = "Dear " . $manager['firstname'] . " " . $manager['lastname'] . ",\r\n\r\n";
                                                $message2 .= "I would like to be an ADMINISTRATOR on the PSRsearch site.\r\n\r\n";
                                                $message2 .= "Could you please approve this request at ";
                                                $message2 .= rtrim( Request::base(),'/') . "/psrsearch/admin/requests\r\n";
                                                $message2 .= "\r\nThanks,\r\n{$member['firstname']} {$member['lastname']} ({$member['email']})";
                                                $subject = "Request to be a site ADMINISTRATOR - PSRsearch";
                                        }

                                        Helpers\Mail::rmail($manager['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                }
                        }
        
                        if (Models\Requests::make_request('role', $type, null, $this->member_id, $comment))
                        {
                                Notify::success("Your request for this role has been successfully made");
                        }
                        else
                        {
                                Notify::error("Your request for this role has failed to complete. Contact site administrator.");
                        }

                        App::redirect($return);
                }
                else
                {
                        if (!$return)
                        {
                                $return = '/psrsearch/dashboard';
                        }

                        Notify::error("An unknown request category was requested [" . $category . "]");
                        App::redirect($return);
                }                      

                Notify::error("Unable to create a request like that.");
                App::redirect($return);
        }

        public function dashboardTask()
        {
		if (Request::getMethod() == 'GET')
		{
                        Pathway::append('Requests', '/psrsearch/requests');

                        $team_requests = Models\Requests::team_requests(null, null, null, 1);
                        $survey_requests = Models\Requests::survey_requests(null, null, null, 1);
                        $role_requests = Models\Requests::role_requests(null, null, null, 1);

                        $this->view
                                ->set('team_requests', $team_requests)
                                ->set('survey_requests', $survey_requests)
                                ->set('role_requests', $role_requests)
                                ->setLayout('dashboard')
                                ->display();
                }

                Notify::error("Unable to create a request like that.");
                App::redirect($return);

        }

        public function displayTask()
        {
		if (Request::getMethod() == 'POST')
                {
                        // F7 — every state-changing POST must present a valid
                        // CSRF token, matching the pattern used across
                        // admin.php / register.php / plots.php / surveys.php.
                        Request::checkToken();

                        $request_id = Request::getInt('request_id', null);
                        $return = Request::getCmd('return', null);
                        $action = Request::getCmd('action', null);

                        if (!$return)
                        {
                                $return = Request::getString("REQUEST_URI", "", "server");
                        }
                        else
                        {
                                $return = base64_decode($return);
                        }

                        $request = Models\Requests::request($request_id);

                        if (!$request)
                        {
                                Notify::error("An invalid request was requested [$request_id]");
                                App::redirect($return);
                        }

                        if (!in_array($request['category'], array('team','survey','role')))
                        {
                                Notify::error("An unknown request category was requested [" . $request['category'] . "]");
                                App::redirect($return);
                        }

                        if (!in_array($action, array('cancel','accept','reject')))
                        {
                                Notify::error("An invalid team role action was requested [$action]");
                                App::redirect($return);
                        }

                        if ($request['category'] == 'team')
                        {
                                $manager = Models\Teams::in_role($request['target_id'], $this->member_id, array('leader'));
                        }
                        else if ($request['category'] == 'survey')
                        {
                                $manager = Models\Surveys::in_role($request['target_id'], $this->member_id, array('owner','manager'));
                        }
                        else if ($request['category'] == 'role')
                        {
                                // F6 — only admins may approve role requests
                                // (which include requests for the admin role
                                // itself). Matches the GET branch below at
                                // Roles::in_role(..., array('admin')); the
                                // previous team-creator/survey-creator gate
                                // was a self-approval hole.
                                $manager = Models\Roles::in_role($this->member_id, array('admin'));
                        }

                        // Update request accordingly

                        if ($action == 'cancel')
                        {
                                if ($this->member_id != $request['member_id'] && !$this->admin)
                                {
                                        Notify::error("You are not authorized to perform action [$action] on this request.");
                                        App::redirect($return);                        
                                }

                                $result = Models\Requests::cancel_request_id($request['id'], $this->member_id);
                        }
                        else if ($action == 'accept')
                        {
                                if (!$manager && !$this->admin)
                                {
                                        Notify::error("You are not authorized to perform action [$action] on this request.");
                                        App::redirect($return);                        
                                }

                                if ($request['category'] == 'team')
                                {
                                        $team = Models\Teams::teamFindByTeamId($request['target_id']);
                                        $manager = Models\Members::member($this->member_id);
                                        $member = Models\Members::member($request['member_id']);

                                        if ($request['type'] == 'member')
                                        {
                                                $result = Models\Teams::grant_member_access($request['target_id'], $request['member_id']);

                                                if ($result)
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to join pulsar search team [{$team['team_name']}] as a MEMBER has been approved.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}\r\n";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/{$team['team_id']}\r\n";
                                                        $subject = "Request to be a MEMBER of PSRsearch team [" .  $team['team_name'] . "]";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }
                                        if ($request['type'] == 'leader')
                                        {
                                                $result = Models\Teams::grant_leader_access($request['target_id'], $request['member_id']);

                                                if ($result)
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to join pulsar search team [{$team['team_name']}] as a LEADER has been approved.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/{$team['team_id']}\r\n";
                                                        $subject = "Request to be a LEADER of PSRsearch team [" .  $team['team_name'] . "]";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }
                                        if ($request['type'] == 'mentor')
                                        {
                                                $result = Models\Teams::grant_mentor_access($request['target_id'], $request['member_id']);

                                                if ($result)
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to join pulsar search team [{$team['team_name']}] as a MENTOR has been approved.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/{$team['team_id']}\r\n";
                                                        $subject = "Request to be a MENTOR of PSRsearch team [" .  $team['team_name'] . "]";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }
                                }
                                else if ($request['category'] == 'survey')
                                {
                                        if ($request['type'] == 'owner')
                                        {
                                                $result = Models\Surveys::grant_owner_access($request['target_id'], $request['member_id']);
                                        }
                                        if ($request['type'] == 'manager')
                                        {
                                                $result = Models\Surveys::grant_manager_access($request['target_id'], $request['member_id']);
                                        }
                                        if ($request['type'] == 'member')
                                        {
                                                $result = Models\Surveys::grant_member_access($request['target_id'], $request['member_id']);
                                        }
                                        if ($request['type'] == 'team_member')
                                        {
                                                $result = Models\Surveys::grant_team_access($request['target_id'], $request['member_id']);
                                        }
                                }
                                else if ($request['category'] == 'role')
                                {
                                        $manager = Models\Members::member($this->member_id);
                                        $result = Models\Roles::add_to_role($request['member_id'], $request['type']);
					$member = $this->member;

                                        if ($result)
                                        {
                                                if ($request['type'] == 'team-creator')
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to be able to CREATE TEAMS on the PSRsearch site has been approved.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/}\r\n";
                                                        $subject = "Request to be a site TEAM CREATOR - PSRsearch";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                                else if ($request['type'] == 'team-creator')
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to be able to CREATE SURVEYS on the PSRsearch site has been approved.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/surveys/}\r\n";
                                                        $subject = "Request to be a site SURVEY CREATOR - PSRsearch";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                                else if ($request['type'] == 'admin')
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to be an ADMINISRATOR on the PSRsearch site has been approved.\r\n";
                                                        $message2 .= "\r\n- " . $manager['firstname'] . " " . $manager['lastname'];
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/admin/\r\n";
                                                        $subject = "Request to be a site ADMINISTRATOR - PSRsearch";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }

                                }

                                if (!$result)
                                {
                                        Notify::error("Unable to complete requested action");
                                }
                                else
                                {
                                        $result = Models\Requests::accept_request_id($request['id'], $this->member_id);
                                }
                        }
                        else if ($action == 'reject')
                        {
                                if (!$manager && !$this->admin)
                                {
                                        Notify::error("You are not authorized to perform action [$action] on this request.");
                                        App::redirect($return);                        
                                }

                                if ($request['category'] == 'team')
                                {
                                        $team = Models\Teams::teamFindByTeamId($request['target_id']);
                                        $manager = Models\Members::member($this->member_id);
                                        $member = Models\Members::member($request['member_id']);

                                        if ($request['type'] == 'member' && $team && $manager && $member)
                                        {
                                                $result = Models\Teams::revoke_member_access($request['target_id'], $request['member_id']);

                                                if ($result)
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to join pulsar search team [{$team['team_name']}] as a MEMBER has been declined.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/{$team['team_id']}\r\n";
                                                        $subject = "Request to be a MEMBER of PSRsearch team [" .  $team['team_name'] . "]";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }
                                        if ($request['type'] == 'leader' && $team && $manager && $member)
                                        {
                                                $result = Models\Teams::revoke_leader_access($request['target_id'], $request['member_id']);

                                                if ($result)
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to join pulsar search team [{$team['team_name']}] as a LEADRER has been declined.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/{$team['team_id']}\r\n";
                                                        $subject = "Request to be a LEADER of PSRsearch team [" .  $team['team_name'] . "]";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }
                                        if ($request['type'] == 'mentor' && $team && $manager && $member)
                                        {
                                                $result = Models\Teams::revoke_mentor_access($request['target_id'], $request['member_id']);

                                                if ($result)
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to join pulsar search team [{$team['team_name']}] as a MENTOR has been declined.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/{$team['team_id']}\r\n";
                                                        $subject = "Request to be a MENTOR of PSRsearch team [" .  $team['team_name'] . "]";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }
                                }
                                else if ($request['category'] == 'survey')
                                {
                                        if ($request['type'] == 'owner')
                                        {
                                                $result = Models\Surveys::revoke_owner_access($request['target_id'], $request['member_id']);
                                        }
                                        if ($request['type'] == 'manager')
                                        {
                                                $result = Models\Surveys::revoke_manager_access($request['target_id'], $request['member_id']);
                                        }
                                        if ($request['type'] == 'member')
                                        {
                                                $result = Models\Surveys::revoke_member_access($request['target_id'], $request['member_id']);
                                        }
                                        if ($request['type'] == 'team_member')
                                        {
                                                $result = Models\Surveys::revoke_team_access($request['target_id'], $request['member_id']);
                                        }
                                }
                                else if ($request['category'] == 'role')
                                {
                                        // $member/$manager are only set in the team branch above; a role
                                        // reject needs them for the notification email, so resolve them here
                                        // (mirrors the accept-role branch).
                                        $manager = Models\Members::member($this->member_id);
                                        $member  = Models\Members::member($request['member_id']);

                                        $result = Models\Roles::remove_from_role($request['member_id'], $request['type']);

                                        if ($result)
                                        {
                                                if ($request['type'] == 'team-creator')
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to be able to CREATE TEAMS on the PSRsearch site has been declined.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/teams/}\r\n";
                                                        $subject = "Request to be a site TEAM CREATOR - PSRsearch";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                                else if ($request['type'] == 'survey-creator')
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to be able to CREATE SURVEYS on the PSRsearch site has been declined.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch/surveys/}\r\n";
                                                        $subject = "Request to be a site SURVEY CREATOR - PSRsearch";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                                else if ($request['type'] == 'admin')
                                                {
                                                        $message2 = "Dear " . $member['firstname'] . " " . $member['lastname'] . ",\r\n\r\n";
                                                        $message2 .= "Your request to be an ADMINISRATOR on the PSRsearch site has been declined.\r\n";
                                                        $message2 .= "\r\n- {$manager['firstname']} {$manager['lastname']}";
                                                        $message2 .= rtrim( Request::base(),'/') . "/psrsearch}\r\n";
                                                        $subject = "Request to be a site ADMINISTRATOR - PSRsearch";
                                                        Helpers\Mail::rmail($member['email'], $subject, $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
                                                }
                                        }
                                }

                                if (!$result)
                                {
                                        Notify::error("Unable to complete requested action");
                                }
                                else
                                {
                                        $result = Models\Requests::reject_request_id($request['id'], $this->member_id);
                                }
                        }

                        App::redirect($return);
                }
                else if (Request::getMethod() == 'GET')
		{
                        Pathway::append('Requests', '/psrsearch/requests');

                        $request_id = Request::getInt('request_id', null);

                        $request = Models\Requests::request($request_id);

                        if ($request['category'] == 'role')
                        {
                                $manager = Models\Roles::in_role($this->member_id, array('admin'));
                        }
                        else if ($request['category'] == 'team')
                        {
                                $manager = Models\Teams::in_role($this->target_id, $this->member_id, array('leader'));
                        }
                        else if ($request['category'] == 'survey')
                        {
                                $manager = Models\Surveys::in_role($this->target_id, $this->member_id, array('owner','manager'));
                        }

                        $this->view
                                ->set('request', $request)
                                ->set('admin', $this->admin)
                                ->set('manager', $manager)
                                ->setLayout('display')
                                ->display();

                        return;
                }

                App::abort(404, 'Not Found');
        }

}
