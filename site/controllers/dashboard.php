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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Dashboard extends Base
{	
	public function __construct()
	{
		$this->redirect_notactivated = false;

		if (1)
		{
			Request::setVar('task', 'notactivated');
		}

                parent::__construct();
	}

	public function notactivatedTask()
	{
		echo "User not activated";
	}

        public function dashboardTask()
        {
                $user = User::getInstance();

                if ($user->isGuest())
                {
                        $return   = Route::url('index.php?option=com_psrsearch&view=dashboard');
                        $redirect = Route::url('index.php?option=com_users&view=login&return=' . base64_encode($return));

                        //redirect
                        App::redirect($redirect, Lang::txt('COM_PSRSEARCH_LOGIN_TO_USE'), 'warning');
                }

		$member = Models\Members::member($this->member_id);
		$num_plots_reviewed = Models\ViewedPlots::student_viewed_plots_total($this->student_id);
		$num_known = Models\ViewedPlots::student_viewed_plots_known_count($this->student_id);
		$num_rfi = Models\ViewedPlots::student_viewed_plots_rfi($this->student_id);
                $first_name = $member['firstname'];
                $last_name = $member['lastname'];
		$activitydata = Models\EventLog::member_events($this->member_id);
		$last_activity_date = $activitydata ? $activitydata[0][0] : "None";

		if ($this->member_type == 'student')
		{
			$this->view
				->setLayout('dashboard');
		}
		else if ($this->member_type == 'teacher')
		{
			$this->teacher_id = Models\Teachers::teacher_id($this->member_id);
			$team_list = Models\Teams::teams_teacher_of($this->teacher_id);



			$checked = 0;

			for ($i = 0; $i < count($team_list); $i++)
			{
				if ($team_list[$i]['team_id'] == $this->team_id)
				{
					$team_list[$i]['checked'] = 'checked';
					$checked = $i;
				}
				else
				{
					$team_list[$i]['checked'] = '';
				}
			}

			if (!$checked)
			{
				$team_list[0]['checked'] = 'checked';
				$this->team_id = $team_list[0]['team_id'];
			        Session::set('psrsearch.teacher_team_id', $this->team_id);
			}

			$this->view
				->set('teams', $team_list)
				->setLayout('dashboard_teacher');
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('member_id', $this->member_id)
			->set('member_type', $this->member_type)
                        ->display();
        }
}
