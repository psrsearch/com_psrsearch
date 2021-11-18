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

				if ($this->member_type == 'student')
				{
					$team_list = array( Models\Teams::student_team_id($this->student_id) );
				}
				else if ($this->member_type == 'teacher')
				{
					$team_list = Models\Teams::teams_teacher_of($this->teacher_id);
				}

				foreach($team_list as $team)
				{
					$data['name'] = $team['team_name'];
					$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id']);
					$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id']);
					$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id']);
					$data['team_id'] = $team['team_id'];
					$team_data[] = $data;
				}

				$member = Models\Members::member($this->member_id);
				$first_name = $member['firstname'];
				$last_name = $member['lastname'];


				$num_plots_reviewed = Models\ViewedPlots::student_viewed_plots_total($this->student_id);
				$num_known = Models\ViewedPlots::student_viewed_plots_known_count($this->student_id);
				$num_rfi = Models\ViewedPlots::student_viewed_plots_rfi($this->student_id);
				$activitydata = Models\EventLog::member_events($this->member_id);
				$last_activity_date = $activitydata ? $activitydata[0][0] : "None";

				$this->view
					->setLayout('dashboard')
					->set('team_data', $team_data)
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
