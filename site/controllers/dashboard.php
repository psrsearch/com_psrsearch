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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Users.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';


class Dashboard extends SiteController
{
	public function __construct()
        {
                parent::__construct();

                $this->member_id = Models\Users::member_id(User::get('id'));
                $this->user_type = Models\Members::member_type($this->member_id);
                $this->student_id = Models\Students::student_id($this->member_id);
        }

        public function displayTask()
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
		$num_known = Models\ViewedPlots::student_viewed_plots_known($this->student_id);
		$num_rfi = Models\ViewedPlots::student_viewed_plots_rfi($this->student_id);
                $first_name = $member['firstname'];
                $last_name = $member['lastname'];
		$activitydata = Models\EventLog::member_events($this->member_id);
		$last_activity_date = $activitydata[0][0];

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->setLayout('dashboard')
                        ->display();
        }
}
