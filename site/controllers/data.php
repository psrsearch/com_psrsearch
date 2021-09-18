<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;

include_once dirname(dirname(dirname(__DIR__))) . DS . 'models' . DS . 'Survey.php';

class Data extends SiteController
{
        public function displayTask()
        {
		if (0)   // No survey selected
		{
			$this->view
			     ->setLayout('survey')
			     ->display();

			return;
		}

		
		$data = Components\Psrsearch\Models\Plot::getPlotData(1292910, true);

		$plot_id = 0;

		$this->view
		     ->set('plot_id', $plot_id)
		     ->display();

		return;
        }
}
