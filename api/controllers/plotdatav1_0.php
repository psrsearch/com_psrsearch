<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';

class Plotdatav1_0 extends \Hubzero\Component\ApiController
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
                $id = Request::getCmd('id', null);

		try
		{
			$this->send(Models\Plot::getPlotData($id, false));
		}
		catch(Exception $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
		}
        }
}
