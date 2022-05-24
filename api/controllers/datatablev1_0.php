<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'DataTable.php';
include_once 'base.php';

class Datatablev1_0 extends Base
{
	public function plotsTask()
	{
		$filters = array();
		$params = array();

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$team_id = Request::getInt('team_id', NULL);
		$member_id = Request::getInt('member_id', NULL);
		$draw = Request::getInt('draw', NULL);
		$params['start'] = Request::getInt('start',NULL);
		$params['length'] = Request::getInt('length',NULL);
		$params['columns'] = Request::getVar('columns',array());
		$params['order'] = Request::getVar('order',array());
		$params['search'] = Request::getVar('search',array());
		$filters['view'] = Request::getCmd('view',NULL);
		$finished_plots = Request::getCmd('finished_plots',0);
		$survey_id = Request::getInt('survey_id',0);

		if ($finished_plots)
		{
			$filters['finished_plots'] = $finished_plots;
		}

		if ($member_id)
		{
			$filters['member_id'] = $member_id;
		}

		if ($team_id)
		{
			$filters['team_id'] = $team_id;
		}

		if ($survey_id)
		{
			$filters['survey_id'] = $survey_id;
		}

		if ($draw)
		{
			$params['draw'] = $draw;
		}

		$this->send(Models\DataTable::plots($params, $filters));
	}

}
