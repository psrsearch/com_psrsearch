<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';

class Teamsv1_0 extends \Hubzero\Component\ApiController
{
        /**
         * List available schools
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/schools
         * @return    string
         */
        public function schoolteamsTask()
	{
		$school_id = Request::getInt('school_id', 0);

		$list = Models\Teams::school_teams($school_id);

		$this->send($list);
	}

}
