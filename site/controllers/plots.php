<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include 'base.php';

class Plots extends Base
{
        public function gradeTask()
        {
		$id = Request::getInt('id', 0);

		if ($id == 0)
		{
			$id = Models\Plots::next_plot_id(8, $this->member_id);
			//$id = 1292911;
		}

                //$data = Models\Plots::getPlotData($id, true);
                $data = Models\Plots::plot_data($id, true);

		$this->view
			->set('task', 'grade')
			->set('data', $data)
			->set('plot_id', $id)
			->setLayout('grade')
			->display();

		return;
	}

        public function displayTask()
        {
		$id = Request::getInt('id', 0);

		if ($id == 0)
		{
			$id = 1292911;
		}

                $data = Models\Plots::getPlotData($id, true);

		$this->view
			->set('task', 'grade')
			->set('data', $data)
			->set('plot_id', $id)
			->setLayout('display')
			->display();

		return;
	}

        public function viewTask()
        {
		$id = Request::getInt('id', 0);

		if ($id == 0)
		{
			$id = 1292911;
		}

                $data = Models\Plot::getPlotData($id, true);

//var_dump($data);die();
		if ($data == false)
		{
			$this->view->set('error', 'Data for this plot is not available');
		}
		else
		{
			$this->view->set('error', false);
		}

		$this->view
			->set('task', 'view')
			->set('data', $data)
			->set('plot_id', $id)
			->setLayout('view')
			->display();

		return;
        }
}

