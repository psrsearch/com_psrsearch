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
			App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$list = Models\Schools::list();

		$this->send($list);
	}

}
