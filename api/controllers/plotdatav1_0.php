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
                if (!$this->member_id)
                {
                        App::abort(403, 'Forbidden');
                }

                if (Request::getMethod() != 'GET')
                {
                        App::abort(404, 'Not Found');
                }

                $id = Request::getCmd('id', null);

		try
		{
                        $result = Models\Plot::getPlotData($id, false);

                        if (!Models\Survey::isAllowed($this->member_id, $result['survey_id'], 'read'))
                        {
                                App::abort(403, 'Forbidden');
                        }

			$this->send($result);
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
