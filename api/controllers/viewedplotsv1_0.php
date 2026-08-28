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

		// F27: authorize the client-supplied filters (same rule as the F12
		// datatable plots endpoint). Without this, any logged-in member could
		// enumerate another member/team/survey's monthly grading histogram.
		//   - survey_id: caller must be allowed to read that survey.
		//   - member_id: caller must be that member, an admin, or a team
		//     mentor/leader or survey manager entitled to view them.
		//   - team_id:   caller must belong to that team.
		if ($survey_id && !$this->admin
			&& !Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new \Exception('Forbidden', 403);
		}

		if ($member_id && !$this->admin
			&& $member_id != $this->member_id
			&& !Models\Teams::canViewMember($this->member_id, $member_id)
			&& !Models\Surveys::canViewMember($this->member_id, $member_id))
		{
			throw new \Exception('Forbidden', 403);
		}

		if ($team_id && !$this->admin
			&& !array_key_exists($team_id, Models\Teams::teams_acl($this->member_id)))
		{
			throw new \Exception('Forbidden', 403);
		}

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
