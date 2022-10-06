<?php
namespace Components\Psrsearch\Api\Controllers;

class Schoolsv1_0 extends \Hubzero\Component\ApiController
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
