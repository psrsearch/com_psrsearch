<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once 'base.php';

class Plotsv1_0 extends Base
{
	public function plotsPreviosIdTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if ($this->member_id == 0)
		{
			App::abort(401, 'Forbidden');
		}


		if ($this->member_id == 0)
		{
			App::abort(401, 'Forbidden');
		}

		$plot_id = Models\Plots::prev_plot_id(8,$this->member_id);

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
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if ($this->member_id == 0)
		{
			App::abort(401, 'Forbidden');
		}

		$plot_id = Models\Plots::next_plot_id(8,$this->member_id,$this->team_id);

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
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$id = Models\Plots::next_plot_id(8,$this->member_id,$this->team_id);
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
                $id = Request::getCmd('id', null);

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		try
		{
			$data = Models\Plots::plot_data($id, false);
		}
		catch(Exception $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
		}

		$this->send($data);
	}

        /**
         * Record plot grades
         *
         * @apiMethod POST
         * @apiUri    /plots/:id/grade
         */

	public function plotsGradeTask()
	{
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

		if ((Request::getMethod() != 'POST') && (Request::getMethod() != 'GET'))
		{
			App::abort(404, 'Not Found');
		}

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
                $id = Request::getCmd('id', null);

		if ((Request::getMethod() != 'POST') && (Request::getMethod() != 'GET'))
		{
			App::abort(401, 'Not Found 2');
		}

		Models\Plots::skip_plot($id, $this->member_id);

		$this->send(true);
	}

}
