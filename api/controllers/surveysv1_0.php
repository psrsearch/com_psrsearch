<?php

namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;
use Exception;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once 'base.php';

class Surveysv1_0 extends Base
{
	public function membersTask()
	{
		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		$team_id = Request::getInt('team_id', null);
		$member_id = Request::getInt('member_id', null);
		$survey_id = Request::getInt('survey_id', null);

		// F13: this returns the survey's members with their emails
		// (COPPA-relevant). Its only consumer is the survey manage page, so
		// require the caller to be an owner/manager of the survey (the same
		// gate manageTask enforces) or an admin.
		if (!$this->admin
			&& !Models\Surveys::isAllowed($this->member_id, $survey_id, 'manage'))
		{
			throw new Exception('Forbidden', 403);
		}

		$draw = Request::getInt('draw', null);
		$params['start'] = Request::getInt('start', null);
		$params['length'] = Request::getInt('length', null);
		$params['columns'] = Request::getVar('columns', array());
		$params['order'] = Request::getVar('order', array());
		$params['search'] = Request::getVar('search', null);
		$filters['survey_id'] = Request::getCmd('survey_id', null);

		if ($draw)
		{
			$params['draw'] = $draw;
		}

		$result = Models\Surveys::members($params, $filters);

		$this->send($result);
	}
}
