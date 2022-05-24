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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Dashboard extends Base
{
	public function __construct()
	{
			//$this->redirect_notloggedin = false;
			$this->redirect_notregistered = false;
			$this->redirect_notactivated = false;

			parent::__construct();
	}

        public function dashboardTask()
        {

				//Models\Plots::stage_unfinished_plots(8,50000);

				//die();

                $user = User::getInstance();

                if (False && $user->isGuest())
                {
                        $return   = Route::url('index.php?option=com_psrsearch&view=dashboard');
                        $redirect = Route::url('index.php?option=com_users&view=login&return=' . base64_encode($return));

                        //redirect
                        App::redirect($redirect, Lang::txt('COM_PSRSEARCH_LOGIN_TO_USE'), 'warning');
                }

				if ($this->member_type == 'student')
				{
					$team_list = Models\Teams::student_team($this->student_id);
				}
				else if ($this->member_type == 'teacher')
				{
					$team_list = Models\Teams::teams_teacher_of($this->teacher_id);
				}
				else
				{
					$team_list = array();
				}
				$team_data = array();

				foreach($team_list as $team)
				{
					$data['name'] = $team['team_name'];
					$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id']);
					$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id']);
					$data['num_new'] = Models\ViewedPlots::team_viewed_plots_newpulsar($team['team_id']);
					$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id']);
					$data['num_noise'] = Models\ViewedPlots::team_viewed_plots_noise($team['team_id']);
					$data['team_id'] = $team['team_id'];
					$team_data[] = $data;
				}

				$pending_student_id = 0;
				$pending_teacher_id = 0;
				$pending_team_id = 0;
				$pending_team_name = '';
				$first_name = "Guest";
				$last_name = '';
				$num_plots_reviewed = 0;
				$num_known = 0;
				$num_new = 0;
				$num_rfi = 0;
				$num_noise = 0;
				$activity_data = array();
				$last_activity_date = 'None';
				$certification_status = 0;

				$surveys = Models\Surveys::acl(NULL, $this->member_id);

				if ($this->member_id)
				{
					$member = Models\Members::member($this->member_id);
					$first_name = $member['firstname'];
					$last_name = $member['lastname'];

					if (!$this->member_activated)
					{
						$pending_teacher_id = Models\Teachers::teacher_id($this->member_id);
						$pending_student_id = Models\Students::student_id($this->member_id);
						$pending_team_id = Models\Teams::student_team_id($pending_student_id);
						$pending_team_name= Models\Teams::team_name($pending_team_id);
					}

					$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($this->member_id);
					$num_known = Models\ViewedPlots::member_viewed_plots_known_count($this->member_id);
					$num_new = Models\ViewedPlots::member_viewed_plots_newpulsar($this->member_id);
					$num_rfi = Models\ViewedPlots::member_viewed_plots_rfi($this->member_id);
					$num_noise = Models\ViewedPlots::member_viewed_plots_noise($this->member_id);
					$activitydata = Models\EventLog::member_events($this->member_id);
					$last_activity_date = $activitydata ? $activitydata[0][0] : "None";
					$certification_status = Models\Members::certification_status($this->member_id);
				}

				$this->view
					->setLayout('dashboard')
					->set('team_data', $team_data)
					->set('last_activity_date', $last_activity_date)
					->set('first_name', $first_name)
					->set('last_name', $last_name)
					->set('num_plots_reviewed', $num_plots_reviewed)
					->set('num_known', $num_known)
					->set('num_rfi', $num_rfi)
					->set('num_new', $num_new)
					->set('num_noise', $num_noise)
					->set('member_id', $this->member_id)
					->set('member_type', $this->member_type)
					->set('team_id', $this->team_id)
					->set('activated', $this->member_activated)
					->set('certification_status', $certification_status)
					->set('pending_team_id', $pending_team_id)
					->set('pending_team_name', $pending_team_name)
					->set('pending_student_id', $pending_student_id)
					->set('pending_teacher_id', $pending_teacher_id)
					->set('member_activated', $this->member_activated)
					->set('unlinked', $this->unlinked)
					->set('surveys', $surveys)
					->setError($this->getError())
	                ->display();
			}
}
