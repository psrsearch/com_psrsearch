<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;

class Register extends SiteController
{
        public function registrationTask()
        {
		$user = User::getInstance();

		$this->view->firstName = $user->get('givenName');
		$this->view->lastName = $user->get('surname');
		$this->view->email = $user->get('email');
		$this->view->orcid = $user->get('orcid');
		$this->view->username = $user->get('username');

		$this->view->display();
        }
}
