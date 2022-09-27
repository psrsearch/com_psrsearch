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

include_once dirname(dirname(__DIR__)) . DS . 'models'  . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models'  . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models'  . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models'  . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models'  . DS . 'EventLog.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Activity extends Base 
{
	public function isAllowed($member_id, $task)
	{
		if (!in_array($task, array('summary','plots')))
		{
			return false;
		}

		if (User::authorize('core.admin',$this->_option))
		{
			return true;
		}

		if ($this->member_id == $member_id)
		{
			return true;
		}

		return false;
	}

    public function summaryTask()
    {
		$member_id = Request::getCmd('member_id', null);

		if ($member_id == null)
		{
			App::redirect('/psrsearch/activity/' . $this->member_id);
		}

		$member = Models\Members::member($member_id);

		if (!$member)
		{
			App::abort(404, "Not Found");
		}

		if (!self::isAllowed($member_id, 'summary'))
		{
			App::abort(403, "Not authorized");
		}

		Pathway::append('Activity', "/psrsearch/activity");
		Pathway::append($member['firstname'] . ' ' . $member['lastname'], "/psrsearch/activity/" . $member_id);

		$num_plots_reviewed = Models\ViewedPlots::member_viewed_plots_total($member_id);
		$num_known = Models\ViewedPlots::member_viewed_plots_known_count($member_id);
		$num_rfi = Models\ViewedPlots::member_viewed_plots_rfi($member_id);
		$num_noise = Models\ViewedPlots::member_viewed_plots_noise($member_id);
		$num_new = Models\ViewedPlots::member_viewed_plots_newpulsar($member_id);

		$activitydata = Models\EventLog::member_events($member_id);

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
			->set('member_type', $member['member_type'])
			->set('last_activity_date', $last_activity_date)
			->set('first_name', $member['firstname'])
			->set('last_name', $member['lastname'])
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('num_noise', $num_noise)
			->set('num_new', $num_new)
			->set('activitydata', $activitydata)
			->setLayout('summary')
			->display();
    }

    public function plotsTask()
    {
		$member_id = Request::getCmd('member_id', $this->member_id);
		$filter = Request::getCmd('filter', 'all');

		if (!$member_id)
		{
			App::abort(404, "Not Found");
		}

		if (!in_array($filter,array('all','best','newpulsars','knownpulsars','rfi','noise')))
		{
			App::abort(404, "Not Found");
		}

		if (!self::isAllowed($member_id, 'plots'))
		{
			App::abort(403, "Not authorized");
		}

		$member = Models\Members::member($member_id);

		Pathway::append('Activity', "/psrsearch/activity");
		Pathway::append($member['firstname'] . ' ' . $member['lastname'], "/psrsearch/activity/" . $member_id);
		Pathway::append('Plots - ' . ucfirst($filter), "/psrsearch/activity/" . $member_id . "/" . "plots/" . $filter);

		$plotdata = Models\ViewedPlots::viewed_plots($filter, $member_id);
		

		if ($plotdata == array())
		{
			$last_activity_date = "None";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		$this->view
			->setLayout('plots')
			->set('last_activity_date', $last_activity_date)
			->set('member_type', $member['member_type'])
			->set('member_id', $member_id)
			->set('first_name', $member['firstname'])
			->set('last_name', $member['lastname'])
			->set('plotdata', $plotdata)
			->set('title','Plots')
			->set('menuitem',$filter)
			->set('filters',array())
			->set('view', $filter)
			->display();
    }

	public function allTask()
    {
		return self::plots('all');
    }

	public function plotsTask()
    {
		return self::plots('all');
    }

	public function bestTask()
    {
		return self::plots('best');
    }

    public function knownpulsarsTask()
    {
		return self::plots('known');
	}

    public function newpulsarsTask()
    {
		return self::plots('new');
	}

    public function noiseTask()
    {
		return self::plots('noise');
	}

	public function rfiTask()
    {
		return self::plots('rfi');
	}

}
