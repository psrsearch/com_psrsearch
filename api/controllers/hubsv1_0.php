<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Hubs.php';

class Hubsv1_0 extends \Hubzero\Component\ApiController
{
        /**
         * List available schools
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/schools
         * @return    string
         */
        public function listTask()
	{
		$list = Models\Hubs::all();

		$this->send($list);
	}

}
