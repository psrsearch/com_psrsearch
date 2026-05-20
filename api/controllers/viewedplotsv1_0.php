<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once 'base.php';

class ViewedPlotsv1_0 extends Base
{
	//public function totalsByMonthTask($team_id = null, $member_id = null, $start = null, $end = null)
	public function totalsByMonthTask()
	{
		if (!$this->member_id)
		{
			throw new \Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new \Exception('Method Not Allowed', 405);
		}

		$survey_id = Request::getInt('survey_id', null);
		$team_id = Request::getInt('team_id', null);
		$member_id = Request::getInt('member_id', null);
		$start = Request::getVar('start', null);
		$end = Request::getVar('end', null);

		if ($survey_id)
		{
			$data = Models\ViewedPlots::survey_total_viewed_plots_by_month($survey_id, $member_id, $start, $end);
		}
		else
		{
			$data = Models\ViewedPlots::total_viewed_plots_by_month($team_id, $member_id, $start, $end);
		}

		$this->send($data);
	}
}
