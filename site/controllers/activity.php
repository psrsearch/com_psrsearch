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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Students.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teachers.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Activity extends Base 
{
    public function summaryTask()
    {
		$member_id = Request::getCmd('member_id', $this->member_id);
	    $member_type = Models\Members::member_type($member_id);
		$member = Models\Members::member($member_id);

		if ($member_type == 'student')
		{
			$student_id = Models\Students::student_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($member_id);
			$num_known = Models\ViewedPlots::member_viewed_plots_known_count($member_id);
			$num_rfi = Models\ViewedPlots::member_viewed_plots_rfi($member_id);
		}
		else if ($member_type == 'teacher')
		{
			$teacher_id = Models\Teachers::teacher_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);
			$num_known = Models\ViewedPlots::teacher_viewed_plots_known_count($teacher_id);
			$num_rfi = Models\ViewedPlots::teacher_viewed_plots_rfi($teacher_id);
		}
		else if ($member_type == 'mentor')
		{
			$mentor_id = Models\Mentors::mentor_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::mentor_viewed_plots_total($mentor_id);
			$num_known = Models\ViewedPlots::mentor_viewed_plots_known($mentor_id);
			$num_rfi = Models\ViewedPlots::mentor_viewed_plots_rfi($mentor_id);
		}
		else if ($member_type == 'astronomer')
		{
			$astronoment_id = Models\Astronomers::astronomer_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::astronomer_viewed_plots_total($astronomer_id);
			$num_known = Models\ViewedPlots::mentor_viewed_plots_known($astronomer_id);
			$num_rfi = Models\ViewedPlots::mentor_viewed_plots_rfi($astronomer_id);
		}
		else
		{
			$num_plots_reviewed = 0;
			$num_known = 0;
			$num_rfi = 0;
		}

		$activitydata = Models\EventLog::member_events($member_id);

		if ($member)
		{
			$first_name = $member['firstname'];
			$last_name = $member['lastname'];
		}
		else
		{
			$first_name = "Guest";
			$last_name = '';
		}

		if ($activitydata == array())
		{
			$last_activity_date = 'None';
		}
		else
		{
			$last_activity_date = $activitydata[0][0];
		}

		$this->view
			->set('member_id', $member_id)
			->set('member_type', $member_type)
			->set('last_activity_date', $last_activity_date)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('activitydata', $activitydata)
			->setLayout('summary')
			->display();
    }

    public function plotsTask()
    {
		$member_id = Request::getCmd('member_id', $this->member_id);
	    $member_type = Models\Members::member_type($member_id);

		$member = Models\Members::member($member_id);

		if ($member_type == 'student')
		{
			$student_id = Models\Students::student_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($member_id);
			$num_plots_pending = Models\ViewedPlots::member_viewed_plots_pending($member_id);
			$plotdata = Models\ViewedPlots::member_viewed_plots($member_id);
		}
		else if ($member_type == 'teacher')
		{
			$teacher_id = Models\Teachers::teacher_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);
			$num_plots_pending = Models\ViewedPlots::teacher_viewed_plots_pending($member_id);
			$plotdata = Models\ViewedPlots::teacher_viewed_plots($teacher_id);
		}
		else if ($member_type == 'mentor')
		{
			$mentor_id = Models\Teachers::mentor_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::mentor_viewed_plots_total($mentor_id);
			$num_plots_pending = Models\ViewedPlots::mentor_viewed_plots_pending($member_id);
			$plotdata = Models\ViewedPlots::mentor_viewed_plots($mentor_id);
		}
		else if ($member_type == 'astronomer')
		{
			$astronomer_id = Models\Teachers::astronomer_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::astronomer_viewed_plots_total($astronomer_id);
			$num_plots_pending = Models\ViewedPlots::astronomer_viewed_plots_pending($astronomer_id);
			$plotdata = Models\ViewedPlots::astronomer_viewed_plots($astronomer_id);
		}
		else
		{
			$num_plots_reviewed = 0;
			$num_plots_pending = 0;
			$plotdata = array();
		}

		$member = Models\Members::member($member_id);

		if ($member)
		{
			$first_name = $member['firstname'];
			$last_name = $member['lastname'];
		}
		else
		{
			$first_name = 'Guest';
			$last_name = '';
		}

		if ($plotdata == array())
		{
			$last_activity_date = "None";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('member_type', $member_type)
			->set('member_id', $member_id)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_plots_pending', $num_plots_pending)
			->set('plotdata', $plotdata)
			->setLayout('plots')
			->display();
    }

	public function bestplotsTask()
    {
		$member_id = Request::getCmd('member_id', $this->member_id);
	    $member_type = Models\Members::member_type($member_id);

		$member = Models\Members::member($member_id);

		if ($member_type == 'student')
		{
			$student_id = Models\Students::student_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($member_id);
			$num_plots_pending = Models\ViewedPlots::member_viewed_plots_pending($member_id);
			$plotdata = Models\ViewedPlots::member_best_viewed_plots($member_id);
		}
		else if ($member_type == 'teacher')
		{
			$teacher_id = Models\Teachers::teacher_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);
			$num_plots_pending = Models\ViewedPlots::teacher_viewed_plots_pending($teacher_id);
			$plotdata = Models\ViewedPlots::teacher_best_viewed_plots($teacher_id);
		}
		else if ($member_type == 'mentor')
		{
			$mentor_id = Models\Teachers::mentor_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::mentor_viewed_plots_total($mentor_id);
			$num_plots_pending = Models\ViewedPlots::mentor_viewed_plots_pending($mentor_id);
			$plotdata = Models\ViewedPlots::mentor_best_viewed_plots($mentor_id);
		}
		else if ($member_type == 'astronomer')
		{
			$astronomer_id = Models\Teachers::astronomer_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::astronomer_viewed_plots_total($astronomer_id);
			$num_plots_pending = Models\ViewedPlots::astronomer_viewed_plots_pending($astronomer_id);
			$plotdata = Models\ViewedPlots::astronomer_best_viewed_plots($astronomer_id);
		}
		else
		{
			$num_plots_reviewed = 0;
			$num_plots_pending = 0;
			$plotdata = array();
		}

		$member = Models\Members::member($member_id);

		if ($member)
		{
			$first_name = $member['firstname'];
			$last_name = $member['lastname'];
		}
		else
		{
			$first_name = 'Guest';
			$last_name = '';
		}

		if ($plotdata == array())
		{
			$last_activity_date = "None";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('member_type', $member_type)
			->set('member_id', $member_id)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_plots_pending', $num_plots_pending)
			->set('plotdata', $plotdata)
			->setLayout('bestplots')
			->display();
    }

    public function knownpulsarsTask()
    {
		$member_id = Request::getCmd('member_id', $this->member_id);
	    $member_type = Models\Members::member_type($member_id);

		$member = Models\Members::member($member_id);

		if ($member_type == 'student')
		{
			$student_id = Models\Students::student_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($member_id);
			$num_plots_pending = Models\ViewedPlots::member_viewed_plots_pending($member_id);
			$plotdata = Models\ViewedPlots::member_knownpulsars_viewed_plots($member_id);
		}
		else if ($member_type == 'teacher')
		{
			$teacher_id = Models\Teachers::teacher_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);
			$num_plots_pending = Models\ViewedPlots::teacher_viewed_plots_pending($teacher_id);
			$plotdata = Models\ViewedPlots::teacher_knownpulsars_viewed_plots($teacher_id);
		}
		else if ($member_type == 'mentor')
		{
			$mentor_id = Models\Teachers::mentor_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::mentor_viewed_plots_total($mentor_id);
			$num_plots_pending = Models\ViewedPlots::mentor_viewed_plots_pending($mentor_id);
			$plotdata = Models\ViewedPlots::mentor_knownpulsars_viewed_plots($mentor_id);
		}
		else if ($member_type == 'astronomer')
		{
			$astronomer_id = Models\Teachers::astronomer_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::astronomer_viewed_plots_total($astronomer_id);
			$num_plots_pending = Models\ViewedPlots::astronomer_viewed_plots_pending($astronomer_id);
			$plotdata = Models\ViewedPlots::astronomer_knownpulsars_viewed_plots($astronomer_id);
		}
		else
		{
			$num_plots_reviewed = 0;
			$num_plots_pending = 0;
			$plotdata = array();
		}

		$member = Models\Members::member($member_id);

		if ($member)
		{
			$first_name = $member['firstname'];
			$last_name = $member['lastname'];
		}
		else
		{
			$first_name = 'Guest';
			$last_name = '';
		}

		$this->view
			->set('last_activity_date', 'None')
			->set('member_type', $member_type)
			->set('member_id', $member_id)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_plots_pending', $num_plots_pending)
			->set('plotdata', $plotdata)
			->setLayout('knownpulsars')
			->display();
	}

    public function rfiTask()
    {
		$member_id = Request::getCmd('member_id', $this->member_id);
	    $member_type = Models\Members::member_type($member_id);

		$member = Models\Members::member($member_id);

		if ($member_type == 'student')
		{
			$student_id = Models\Students::student_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($member_id);
			$num_plots_pending = Models\ViewedPlots::member_viewed_plots_pending($member_id);
			$plotdata = Models\ViewedPlots::member_rfi_viewed_plots($member_id);
		}
		else if ($member_type == 'teacher')
		{
			$teacher_id = Models\Teachers::teacher_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);
			$num_plots_pending = Models\ViewedPlots::teacher_viewed_plots_pending($teacher_id);
			$plotdata = Models\ViewedPlots::teacher_rfi_viewed_plots($teacher_id);
		}
		else if ($member_type == 'mentor')
		{
			$mentor_id = Models\Teachers::mentor_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::mentor_viewed_plots_total($mentor_id);
			$num_plots_pending = Models\ViewedPlots::mentor_viewed_plots_pending($mentor_id);
			$plotdata = Models\ViewedPlots::mentor_rfi_viewed_plots($mentor_id);
		}
		else if ($member_type == 'astronomer')
		{
			$astronomer_id = Models\Teachers::astronomer_id($member_id);
			$num_plots_reviewed = Models\ViewedPlots::astronomer_viewed_plots_total($astronomer_id);
			$num_plots_pending = Models\ViewedPlots::astronomer_viewed_plots_pending($astronomer_id);
			$plotdata = Models\ViewedPlots::astronomer_rfi_viewed_plots($astronomer_id);
		}
		else
		{
			$num_plots_reviewed = 0;
			$num_plots_pending = 0;
			$plotdata = array();
		}

		$member = Models\Members::member($member_id);

		if ($member)
		{
			$first_name = $member['firstname'];
			$last_name = $member['lastname'];
		}
		else
		{
			$first_name = 'Guest';
			$last_name = '';
		}

		$this->view
			->set('last_activity_date', 'None')
			->set('member_type', $member_type)
			->set('member_id', $member_id)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_plots_pending', $num_plots_pending)
			->set('plotdata', $plotdata)
			->setLayout('rfi')
			->display();
        }

}

