<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once 'base.php';

class Plotsv1_0 extends Base
{
	public function plotsPreviosIdTask()
	{
		$survey_id = Request::getInt('survey_id', null);

		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new Exception('Forbidden', 403);
		}

		$plot_id = Models\Plots::prev_plot_id($survey_id, $this->member_id);

		$this->send($plot_id);
	}

        /**
         * Get next plot id to grade
         *
         * @apiMethod GET
         * @apiUri    /plots/next/id
         */

	public function plotsNextIdTask()
	{
		$survey_id = Request::getInt('survey_id', null);

		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new Exception('Forbidden', 403);
		}

		$plot_id = Models\Plots::next_plot_id($survey_id, $this->member_id, $this->team_id);

		$this->send($plot_id);
	}

        /**
         * Get next plot data to grade
         *
         * @apiMethod GET
         * @apiUri    /plots/next/data
         */

	public function plotsNextDataTask()
	{
		$survey_id = Request::getInt('survey_id', null);

		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new Exception('Forbidden', 403);
		}

		$id = Models\Plots::next_plot_id($survey_id, $this->member_id, $this->team_id);

		$data = Models\Plots::plot_data($id, false);

		$this->send($data);
	}

        /**
         * Get plot data to grade
         *
         * @apiMethod GET
         * @apiUri    /plots/:id/data
         */

	public function plotsDataTask()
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
			$data = Models\Plots::plot_data($id);
		}
		catch(Exception $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				throw new Exception('Not Found', 404);
			}
		}

		$this->send($data->data);
	}

        /**
         * Record plot grades
         *
         * @apiMethod POST
         * @apiUri    /plots/:id/grade
         */

	public function plotsGradeTask()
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

		$grade = new stdClass();

		$grade->profile = Request::getInt('profile',null);		// 1=Not, 2=Maybe, 3=Pulsar
		$grade->subints = Request::getInt('subints',null);		// 1=Not, 2=Maybe, 3=Pulsar
		$grade->subplots = Request::getInt('subplots',null);		// 1=Not, 2=Maybe, 3=Pulsar
		$grade->DM = Request::getInt('DM',null);			// 1=Not, 2=Maybe, 3=Pulsar
		$grade->rfi = Request::getInt('rfi',null);			// 1=rfi
		$grade->known = Request::getVar('known',null);			// text
		$grade->comment = Request::getVar('comment',null);		// text
		$grade->new_pulsar = Request::getInt('new_pulsar', null);	// 1=new pulsar
		
		$result = Models\Plots::plots_grade($id, $grade);

		$this->send( $result == true );
	}

	/**
	 * Skip plot
	 *
	 * @apiMethod POST
	 * @apiUri    /plots/:id/skip
	 */

	public function plotsSkipTask()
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

		Models\Plots::skip_plot($id, $this->member_id);

		$this->send(true);
	}
}
