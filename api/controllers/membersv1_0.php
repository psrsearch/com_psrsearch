<?php

namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;
use Exception;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once 'base.php';

class Membersv1_0 extends Base
{
	public function listTask()
	{
		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		// F13: this returns every member's name + email (COPPA-relevant — many
		// members are minors). Its only consumer is the admin members page, so
		// restrict it to admins.
		if (!$this->admin)
		{
			throw new Exception('Forbidden', 403);
		}

		$filters = array();
		$params = array();

		$draw = Request::getInt('draw', null);
		$params['start'] = Request::getInt('start', null);
		$params['length'] = Request::getInt('length', null);
		$params['columns'] = Request::getVar('columns', array());
		$params['order'] = Request::getVar('order', array());
		$params['search'] = Request::getVar('search', null);

		if ($draw)
		{
			$params['draw'] = $draw;
		}

		$result = Models\Members::membersList($params, $filters);

		$this->send($result);
	}
}
