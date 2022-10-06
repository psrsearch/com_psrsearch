<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'DataTable.php';
include_once 'base.php';

class Datatablev1_0 extends Base
{
	public function plotsTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$filters = array();
		$params = array();

		/*
			@SECURITY @TODO

			It's not clear how much security should be placed here and what kind.

			As it stands any logged in user can fetch a list of plots which
				A) Include filters on teams and surveys and members
				B) Return team, survey and member ids

			Its unclear if this is something we want to restrict more or not.
			It gets a little complicated for cases such as a survey owner or
			manager needing to see all plots graded against their survey regardless 
			of team.

			I don't believe this is an over exposure of data so am not going
			to try to tighten the controls at this time. *njk* 10/2/2022
		*/

		$team_id = Request::getInt('team_id', null);
		$member_id = Request::getInt('member_id', null);
		$survey_id = Request::getInt('survey_id', null);

		$draw = Request::getInt('draw', null);
		$params['start'] = Request::getInt('start', null);
		$params['length'] = Request::getInt('length', null);
		$params['columns'] = Request::getVar('columns', array());
		$params['order'] = Request::getVar('order', array());
		$params['search'] = Request::getVar('search', array());
		$filters['view'] = Request::getCmd('view', null);
		$finished_plots = Request::getCmd('finished_plots', 0);
		$viewed_plots = Request::getCmd('viewed_plots', 0);
		$survey_id = Request::getInt('survey_id', 0);

		if ($finished_plots)
		{
			$filters['finished_plots'] = $finished_plots;
		}

		if ($viewed_plots)
		{
			$filters['viewed_plots'] = $viewed_plots;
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
