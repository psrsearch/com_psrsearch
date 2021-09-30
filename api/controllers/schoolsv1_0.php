<?php
namespace Components\Psrsearch\Api\Controllers;

class Schoolsv1_0 extends \Hubzero\Component\ApiController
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
		$list = Models\Schools::list();

		$this->send($list);
	}

}
