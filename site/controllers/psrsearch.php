<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 * @trademark  HUBzero is a registered trademark of The Regents of the University of California.
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;

include_once 'base.php';

class Psrsearch extends Base
{
	public function __construct()
    {
        $this->redirect_notloggedin = false;
        $this->redirect_notregistered = false;
        $this->redirect_notactivated = false;

		parent::__construct();
    }

    public function aboutTask()
    {
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		Pathway::append('About');

		$this->view
			->setLayout('home')
			->display();
    }
	
    public function displayTask()
    {
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if ($this->user_id == 0)
		{
			Pathway::append('Home');

			$this->view
				->setLayout('home')
				->display();

			return;
		}

		$redirect = Route::url('index.php?option=com_psrsearch&view=dashboard');

		App::redirect($redirect);
		
		return;
    }
}
