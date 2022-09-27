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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Roles.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Log.php';


class Base extends SiteController
{
	public $redirect_notregistered = true;
	public $redirect_notactivated = true;
	public $redirect_notloggedin = true;
	public $member_id = 0;
	public $member = array();
	public $member_type = "guest";
	public $member_activated = false;
	public $mentor_id = 0;
	public $astronomer_id = 0;
	public $admin_id = 0;
	public $team_id = 0;


	public function execute()
	{
		try
		{
			$msg = Session::get('psrsearch.error', null);

			$this->setError( $msg );

			Session::set('psrsearch.error', null);

			$return ='/psrsearch'; //base64_encode(Request::getString('REQUEST_URI', '', 'server'));

			if ($this->juser->isGuest())
			{
				if ($this->redirect_notloggedin)
				{
					Session::set('auth.error', "You must login to use the psrsearch application");
					App::redirect( Route::url("index.php?option=com_users&view=login&return=" . base64_encode(Request::getString("REQUEST_URI", "", "server"))));
				}
			}

			$mapped_member_id = Models\Usermap::member_id($this->juser->get('id'));
			$this->member = Models\Members::member($mapped_member_id);
			$this->member_id = ($this->member) ? $this->member['member_id'] : 0;

			$this->unlinked = array();

			if ($this->member_id == 0)
			{
				$this->unlinked = Models\Members::unlinked_members(User::get('email'));

				if ($this->redirect_notregistered)
				{
					if ($this->unlinked)
					{
						App::redirect( Route::url('index.php?option=com_psrsearch&controller=register&task=link&return=' . base64_encode($return)) );
					}

					Document::set('showRegister',true);
					App::redirect( Route::url('index.php?option=com_psrsearch&controller=register&return=' . base64_encode($return)) );
				}

				parent::execute();
				return;
			}

			$event_id = Session::get('psc.session_event_id', 0);

			if ($this->member_id)
			{
				$phpdate = time();
				$mysqldate = date('Y-m-d H:i:s', $phpdate);

				if ($event_id == 0)  // first psrsearch load after login
				{
					Models\Members::login($this->member_id);

					$event_id = Models\EventLog::log(NULL, $this->member_id, $phpdate, '', $mysqldate, $mysqldate);

					Session::set('psc.session_event_id', $event_id);
				}
				else
				{
					Models\EventLog::last_seen($event_id, $phpdate, $mysqldate);
				}
			}

			$this->roles = Models\Roles::roles($this->member_id);
			$this->member_activated = $this->member['activated'];
			$this->member_type = $this->member['member_type'];
			$this->team_id = Models\Teams::team_id($this->member_id);

			Document::set('showSurveys',true);
			Document::set('showSearch',true);
			Document::set('showMessage',true);

			if ($this->member_type == 'student')
			{
				Document::set('showTeams',true);
			
			}
			else if ($this->member_type == 'teacher')
			{
				Document::set('showTeacher',true);
				Document::set('showTeams',true);
			}
			else if ($this->member_type == 'mentor')
			{
				Document::set('showMentor',true);
			}
			else if ($this->member_type == 'astronomer')
			{
			}
			else if ($this->member_type == 'admin')
			{
				Document::set('showAdmin',true);
			}

			$this->certification_status = Models\Members::certification_status($this->member_id);

			Document::set('certification_status', $this->certification_status);

			if ($this->certification_status == 2)
			{
				Document::set('showActivity',true);
			}

			parent::execute();

		}
		catch (\Exception $e)
		{
			if ($e->getCode() == 0)
			{
				throw $e;
			}
			else if ($e->getCode() == 401)
			{
				Pathway::append("Not Authorized");

				$view = new \Hubzero\Component\View;

				$view->
					setName('login')->
					setLayout('login')->
					set('code', $e->getCode())->
					set('message', $e->getMessage())->
					display();

			}
			else
			{
				Pathway::append("Error (" . $e->getCode() . ")");

				$view = new \Hubzero\Component\View;

				$view->
					setName('error')->
					setLayout('default')->
					set('option', 'com_psrsearch')->
					set('code', $e->getCode())->
					set('message', $e->getMessage())->
					display();
			}
		}
	}
}
