<?php
namespace Components\Psrsearch\Api\Controllers;

include_once 'base.php';

class Schoolsv1_0 extends Base
{
	/**
	 * List available schools
	 *
	 * @apiMethod GET
	 * @apiUri    /psrsearch/schools/list
	 * @return    array
	 */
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

		$list = Models\Schools::list();

		$this->send($list);
	}

}
