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

	
    public function displayTask()
    {
		if ($this->juser->isGuest())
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

		// Previous handler forced reigstration and role assignment up front

		$return = Request::getCmd('return', null);

		$login_url = 'index.php?option=com_users&view=login';

		$psrsearch_route = Route::url('index.php?option=com_psrsearch');

		if ($return)
		{
			$url = $login_url . '&return=' . $return;
		}
		else
		{
			$url = $login_url . '&return=' . base64_encode($psrsearch_route);
		}

		$link = Route::url($url, false);

		if ($this->juser->isGuest())
		{
			$this->view
				->setLayout('home')
				->display();

			return;
		}
		else if ($this->member_id == 0)
		{
			$this->view->setLayout('notregistered')->display();

			return;
		}
		else if (!$this->member_activated)
		{
			$this->view->setLayout('notactivated')->display();
			return;
		}
		else if ($this->member_type == 'admin')
		{
           	$redirect = Route::url('index.php?option=com_psrsearch&view=admin');
		}
		else
		{
           	$redirect = Route::url('index.php?option=com_psrsearch&view=dashboard');
		}

		App::redirect($redirect);
    }
}
