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

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Students.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teachers.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Mentors.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Astronomers.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';


class Base extends SiteController
{
	public $redirect_notregistered = true;
	public $redirect_notactivated = true;

	public function __construct()
        {
                parent::__construct();

                $this->member_id = Models\Usermap::member_id(User::get('id'));
		$this->member = Models\Members::member($this->member_id);
                $this->member_type = $this->member['member_type'];
		$this->member_activated = $this->member['activated'];
		$this->student_id = 0;
		$this->teacher_id = 0;
		$this->mentor_id = 0;
		$this->astronomer_id = 0;
		$this->admin_id = 0;
		$this->team_id = 0;

		if ($this->redirect_notregistered && $this->member_id == 0)
		{
		        App::redirect(Route::url('index.php?option=com_psrsearch&task=register&required=1'));
		}

		if ($this->redirect_notactivated && !$this->member_activated)
		{
		        App::redirect(Route::url('index.php?option=com_psrsearch&task=dashboard'));
		}

		if ($this->member_type == 'student')
		{
                	$this->student_id = Models\Students::student_id($this->member_id);
			$this->team_id = Models\Teams::student_team_id($this->student_id);
		}
		else if ($this->member_type == 'teacher')
		{
                	$this->teacher_id = Models\Teachers::teacher_id($this->member_id);

			$selected_team = Session::get('psrsearch.teacher_team_id', 0);

			if ($selected_team == 0)
			{
				$team = Models\Teams::teacher_default_team($this->teacher_id);

				$selected_team = $team['team_id'];

				Session::set('psrsearch.teacher_team_id', $selected_team);
			}

			$this->team_id = $selected_team;
			
		}
		else if ($this->member_type == 'mentor')
		{
                	$this->teacher_id = Models\Mentors::mentor_id($this->member_id);
		}
		else if ($this->member_type == 'astronomer')
		{
                	$this->teacher_id = Models\Astronomers::mentor_id($this->member_id);
		}
		else if ($this->member_type == 'admin')
		{
                	$this->teacher_id = Models\Admins::admin_id($this->member_id);
		}
        }
}
