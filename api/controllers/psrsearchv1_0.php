<?php
namespace Components\Psrsearch\Api\Controllers;

class PsrSearchv1_0 extends \Hubzero\Component\ApiController
{
        public function badRequestTask()
        {
            App::abort(400, "Bad Request");
        }
}
