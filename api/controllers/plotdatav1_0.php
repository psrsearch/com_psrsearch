<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once 'base.php';

class Plotdatav1_0 extends Base
{
        /**
         * List available surveys
         *
         * @apiMethod GET
         * @apiUri    /plot/:id
         * @return    string
         */
        public function plotDataTask()
        {
                if (!$this->member_id)
                {
                        throw new Exception('Unauthorized', 401);
                }

                if (Request::getMethod() != 'GET')
                {
                        throw new Exception('Method Not Allowed', 405);
                }

                $id = Request::getCmd('id', null);

		try
		{
                        $result = Models\Plot::getPlotData($id, false);

                        if (!Models\Survey::isAllowed($this->member_id, $result['survey_id'], 'read'))
                        {
                        	throw new Exception('Forbidden', 403);
                        }
                        $result = str_ireplace("-Infinity","0",$result);
			$this->send($result);
		}
		catch(Exception $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
                        	throw new Exception('Not Found', 404);
			}
		}
        }
}
