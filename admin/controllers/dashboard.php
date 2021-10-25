<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2020 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Admin\Controllers;

use Hubzero\Component\AdminController;

/**
 * Activity controller class for entries
 */
class Dashboard extends AdminController
{
	/**
	 *
	 * @return  void
	 */
	public function displayTask()
	{
		$this->view
                        ->setLayout('dashboard')
			->display();
	}
}
