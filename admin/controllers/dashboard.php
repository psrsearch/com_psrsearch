<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2020 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Admin\Controllers;

use Hubzero\Component\AdminController;

class Dashboard extends AdminController
{
	public function displayTask()
	{
		$this->view
            ->setLayout('dashboard')
			->display();
	}
}
