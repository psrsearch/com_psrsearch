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

		$filters = array();
		$params = array();

		/*
			@SECURITY @TODO

			It's not clear how much security should be placed here and what kind.

		*/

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
