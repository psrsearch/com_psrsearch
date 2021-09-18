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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Users.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';

class Activity extends SiteController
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
		$this->view->display();
        }

        public function summaryTask()
        {
		$astronomer_id = Request::getInt('astronomer_id', 0);
		$student_id = Request::getInt('student_id', 0);
		$teacher_id = Request::getInt('teacher_id', 0);
		$mentor_id = Request::getInt('mentor_id', 0);
		$member_id = Request::getInt('member_id', 0);

		if ($astronomer_id)
		{
			if ($teacher_id || $student_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Astronomers::member_id($astronomer_id);
			$team_id = null;
			$member_type = 'astronomer';
			$member_type_id = $astronomer_id;
		}
		else if ($student_id)
		{
			if ($teacher_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Students::member_id($student_id);
			$team_id = Models\Teams::student_team_id($student_id);
			$member_type = 'student';
			$member_type_id = $student_id;
		}
		else if ($teacher_id)
		{
			if ($student_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Teachers::member_id($teacher_id);
			$team_id = null;
			$member_type = 'teacher';
			$member_type_id = $teacher_id;
		}
		else if ($mentor_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Mentors::member_id($mentor_id);
			$team_id = null;
			$member_type = 'mentor';
			$member_type_id = $mentor_id;
		}
		else if ($member_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $mentor_id)
				App::abort(404, "Bad parameters");

			$team_id = null;
			$member_type = 'member';
			$member_type_id = $member_id;
		}
		else
		{
			if ($this->student_id == 0)
			{
				App::abort(404);
			}

			$student_id = $this->student_id;
			$team_id = 0;
			$member_id = $this->member_id;
		}

		$member = Models\Members::member($member_id);

		if ($student_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::student_viewed_plots_total($student_id);
			$num_known = Models\ViewedPlots::student_viewed_plots_known($student_id);
			$num_rfi = Models\ViewedPlots::student_viewed_plots_rfi($student_id);
		}
		else if ($teacher_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);
			$num_known = Models\ViewedPlots::teacher_viewed_plots_known($teacher_id);
			$num_rfi = Models\ViewedPlots::teacher_viewed_plots_rfi($teacher_id);
		}
		else if ($mentor_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::mentor_viewed_plots_total($teacher_id);
			$num_known = Models\ViewedPlots::mentor_viewed_plots_known($teacher_id);
			$num_rfi = Models\ViewedPlots::mentor_viewed_plots_rfi($teacher_id);
		}
		else if ($astronomer_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::astronomer_viewed_plots_total($astronomer_id);
			$num_known = Models\ViewedPlots::mentor_viewed_plots_known($astronomer_id);
			$num_rfi = Models\ViewedPlots::mentor_viewed_plots_rfi($astronomer_id);
		}

		$activitydata = Models\EventLog::member_events($member_id);

		$first_name = $member['firstname'];
		$last_name = $member['lastname'];
		$last_activity_date = $activitydata[0][0];

		if (isset($member_type))
		{
			$this->view
				->set('member_type', $member_type)
				->set('member_type_id', $member_type_id);
		}
		else
		{
			$this->view
				->set('member_type', null)
				->set('member_type_id', null);
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('team_id', $team_id)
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
		$astronomer_id = Request::getInt('astronomer_id', 0);
		$student_id = Request::getInt('student_id', 0);
		$teacher_id = Request::getInt('teacher_id', 0);
		$mentor_id = Request::getInt('mentor_id', 0);
		$member_id = Request::getInt('member_id', 0);

		if ($astronomer_id)
		{
			if ($teacher_id || $student_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Astronomers::member_id($astronomer_id);
			$team_id = null;
			$member_type = 'astronomer';
			$member_type_id = $astronomer_id;
		}
		else if ($student_id)
		{
			if ($teacher_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Students::member_id($student_id);
			$team_id = Models\Teams::student_team_id($student_id);
			$member_type = 'student';
			$member_type_id = $student_id;
		}
		else if ($teacher_id)
		{
			if ($student_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Teachers::member_id($teacher_id);
			$team_id = null;
			$member_type = 'teacher';
			$member_type_id = $teacher_id;
		}
		else if ($mentor_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Mentors::member_id($mentor_id);
			$team_id = null;
			$member_type = 'mentor';
			$member_type_id = $mentor_id;
		}
		else if ($member_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $mentor_id)
				App::abort(404, "Bad parameters");

			$team_id = null;
			$member_type = 'member';
			$member_type_id = $member_id;
		}
		else
		{
			if ($this->student_id == 0)
			{
				App::abort(404);
			}

			$student_id = $this->student_id;
			$team_id = 0;
			$member_id = $this->member_id;
		}

		if ($student_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::student_viewed_plots_total($student_id);
			$num_plots_pending = Models\ViewedPlots::student_viewed_plots_pending($student_id);
			$plotdata = Models\ViewedPlots::student_viewed_plots($student_id);
		}
		else if ($teacher_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::teacher_viewed_plots_total($teacher_id);
			$num_plots_pending = Models\ViewedPlots::teacher_viewed_plots_pending($teacher_id);
			$plotdata = Models\ViewedPlots::teacher_viewed_plots($student_id);
		}
		else if ($mentor_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::mentor_viewed_plots_total($teacher_id);
			$num_plots_pending = Models\ViewedPlots::mentor_viewed_plots_pending($teacher_id);
			$plotdata = Models\ViewedPlots::mentor_viewed_plots($student_id);
		}
		else if ($astronomer_id)
		{
			$num_plots_reviewed = Models\ViewedPlots::astronomer_viewed_plots_total($astronomer_id);
			$num_plots_pending = Models\ViewedPlots::astronomer_viewed_plots_pending($astronomer_id);
			$plotdata = Models\ViewedPlots::astronomer_viewed_plots($student_id);
		}

		$member = Models\Members::member($member_id);

		$first_name = $member['firstname'];
		$last_name = $member['lastname'];

		$last_activity_date = $plotdata[0][1];

		if (isset($member_type))
		{
			$this->view
				->set('member_type', $member_type)
				->set('member_type_id', $member_type_id);
		}
		else
		{
			$this->view
				->set('member_type', null)
				->set('member_type_id', null);
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('team_id', $team_id)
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
		$astronomer_id = Request::getInt('astronomer_id', 0);
		$student_id = Request::getInt('student_id', 0);
		$teacher_id = Request::getInt('teacher_id', 0);
		$mentor_id = Request::getInt('mentor_id', 0);
		$member_id = Request::getInt('member_id', 0);

		if ($astronomer_id)
		{
			if ($teacher_id || $student_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Astronomers::member_id($astronomer_id);
			$team_id = null;
			$member_type = 'astronomer';
			$member_type_id = $astronomer_id;
		}
		else if ($student_id)
		{
			if ($teacher_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Students::member_id($student_id);
			$team_id = Models\Teams::student_team_id($student_id);
			$member_type = 'student';
			$member_type_id = $student_id;
		}
		else if ($teacher_id)
		{
			if ($student_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Teachers::member_id($teacher_id);
			$team_id = null;
			$member_type = 'teacher';
			$member_type_id = $teacher_id;
		}
		else if ($mentor_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Mentors::member_id($mentor_id);
			$team_id = null;
			$member_type = 'mentor';
			$member_type_id = $mentor_id;
		}
		else if ($member_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $mentor_id)
				App::abort(404, "Bad parameters");

			$team_id = null;
			$member_type = 'member';
			$member_type_id = $member_id;
		}
		else
		{
			if ($this->student_id == 0)
			{
				App::abort(404);
			}

			$student_id = $this->student_id;
			$team_id = 0;
			$member_id = $this->member_id;
		}

		if ($student_id)
		{
			$plotdata = Models\ViewedPlots::student_best_viewed_plots($student_id);
		}
		else if ($teacher_id)
		{
			$plotdata = Models\ViewedPlots::teacher_viewed_plots($student_id);
		}
		else if ($mentor_id)
		{
			$plotdata = Models\ViewedPlots::mentor_viewed_plots($student_id);
		}
		else if ($astronomer_id)
		{
			$plotdata = Models\ViewedPlots::astronomer_viewed_plots($student_id);
		}

		$member = Models\Members::member($member_id);

		$first_name = $member['firstname'];
		$last_name = $member['lastname'];
		$last_activity_date = $plotdata[0][1];

		if (isset($member_type))
		{
			$this->view
				->set('member_type', $member_type)
				->set('member_type_id', $member_type_id);
		}
		else
		{
			$this->view
				->set('member_type', null)
				->set('member_type_id', null);
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('team_id', $team_id)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('plotdata', $plotdata)
			->setLayout('bestplots')
			->display();
        }

        public function knownpulsarsTask()
        {
		// /psrsearch/activity/bestplots/astronomer/:astronomer_id
		// /psrsearch/activity/bestplots/student/:student_id
		// /psrsearch/activity/bestplots/teacher/:teacher_id
		// /psrsearch/activity/bestplots/mentor/:mentor_id
		// /psrsearch/activity/bestplots/member/:member_id

		$astronomer_id = Request::getInt('astronomer_id', 0);
		$student_id = Request::getInt('student_id', 0);
		$teacher_id = Request::getInt('teacher_id', 0);
		$mentor_id = Request::getInt('mentor_id', 0);
		$member_id = Request::getInt('member_id', 0);

		if ($astronomer_id)
		{
			if ($teacher_id || $student_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Astronomers::member_id($astronomer_id);
			$team_id = null;
			$member_type = 'astronomer';
			$member_type_id = $astronomer_id;
		}
		else if ($student_id)
		{
			if ($teacher_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Students::member_id($student_id);
			$team_id = Models\Teams::student_team_id($student_id);
			$member_type = 'student';
			$member_type_id = $student_id;
		}
		else if ($teacher_id)
		{
			if ($student_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Teachers::member_id($teacher_id);
			$team_id = null;
			$member_type = 'teacher';
			$member_type_id = $teacher_id;
		}
		else if ($mentor_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Mentors::member_id($mentor_id);
			$team_id = null;
			$member_type = 'mentor';
			$member_type_id = $mentor_id;
		}
		else if ($member_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $mentor_id)
				App::abort(404, "Bad parameters");

			$team_id = null;
			$member_type = 'member';
			$member_type_id = $member_id;
		}
		else
		{
			if ($this->student_id == 0)
			{
				App::abort(404);
			}

			$student_id = $this->student_id;
			$team_id = 0;
			$member_id = $this->member_id;
		}

		if ($student_id)
		{
			$plotdata = Models\ViewedPlots::student_knownpulsars_viewed_plots($student_id);
		}
		else if ($teacher_id)
		{
			$plotdata = Models\ViewedPlots::teacher_knownpulsars_viewed_plots($teacher_id);
		}
		else if ($mentor_id)
		{
			$plotdata = Models\ViewedPlots::mentor_knownpulsars_viewed_plots($teacher_id);
		}
		else if ($astronomer_id)
		{
			$plotdata = Models\ViewedPlots::astronomer_knownpulsars_viewed_plots($teacher_id);
		}

		$member = Models\Members::member($member_id);

		$first_name = $member['firstname'];
		$last_name = $member['lastname'];

		$last_activity_date = isset($plotdata[0]) ?  $plotdata[0][1] : null;

		if (isset($member_type))
		{
			$this->view
				->set('member_type', $member_type)
				->set('member_type_id', $member_type_id);
		}
		else
		{
			$this->view
				->set('member_type', null)
				->set('member_type_id', null);
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('team_id', $team_id)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('plotdata', $plotdata)
			->setLayout('knownpulsars')
			->display();
        }

        public function rfiTask()
        {
		$astronomer_id = Request::getInt('astronomer_id', 0);
		$student_id = Request::getInt('student_id', 0);
		$teacher_id = Request::getInt('teacher_id', 0);
		$mentor_id = Request::getInt('mentor_id', 0);
		$member_id = Request::getInt('member_id', 0);

		if ($astronomer_id)
		{
			if ($teacher_id || $student_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Astronomers::member_id($astronomer_id);
			$team_id = null;
			$member_type = 'astronomer';
			$member_type_id = $astronomer_id;
		}
		else if ($student_id)
		{
			if ($teacher_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Students::member_id($student_id);
			$team_id = Models\Teams::student_team_id($student_id);
			$member_type = 'student';
			$member_type_id = $student_id;
		}
		else if ($teacher_id)
		{
			if ($student_id || $astronomer_id || $mentor_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Teachers::member_id($teacher_id);
			$team_id = null;
			$member_type = 'teacher';
			$member_type_id = $teacher_id;
		}
		else if ($mentor_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $member_id)
				App::abort(404, "Bad parameters");

			$member_id = Models\Mentors::member_id($mentor_id);
			$team_id = null;
			$member_type = 'mentor';
			$member_type_id = $mentor_id;
		}
		else if ($member_id)
		{
			if ($student_id || $astronomer_id || $teacher_id || $mentor_id)
				App::abort(404, "Bad parameters");

			$team_id = null;
			$member_type = 'member';
			$member_type_id = $member_id;
		}
		else
		{
			if ($this->student_id == 0)
			{
				App::abort(404);
			}

			$student_id = $this->student_id;
			$team_id = 0;
			$member_id = $this->member_id;
		}

		if ($student_id)
		{
			$plotdata = Models\ViewedPlots::student_rfi_viewed_plots($student_id);
		}
		else if ($teacher_id)
		{
			$plotdata = Models\ViewedPlots::teacher_rfi_viewed_plots($teacher_id);
		}
		else if ($mentor_id)
		{
			$plotdata = Models\ViewedPlots::mentor_rfi_viewed_plots($teacher_id);
		}
		else if ($astronomer_id)
		{
			$plotdata = Models\ViewedPlots::astronomer_rfi_viewed_plots($teacher_id);
		}

		$member = Models\Members::member($member_id);

		$first_name = $member['firstname'];
		$last_name = $member['lastname'];

		$last_activity_date = isset($plotdata[0]) ?  $plotdata[0][1] : null;

		if (isset($member_type))
		{
			$this->view
				->set('member_type', $member_type)
				->set('member_type_id', $member_type_id);
		}
		else
		{
			$this->view
				->set('member_type', null)
				->set('member_type_id', null);
		}

		$this->view
			->set('last_activity_date', $last_activity_date)
			->set('team_id', $team_id)
			->set('first_name', $first_name)
			->set('last_name', $last_name)
			->set('plotdata', $plotdata)
			->setLayout('rfi')
			->display();
		$this->view->display();
        }
}
