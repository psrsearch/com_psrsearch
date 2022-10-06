<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;

include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';

include 'base.php';

class Faq extends Base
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
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

                Pathway::append('Frequently Ask Questions', '/psrsearch/faq');

		$this->view
                        ->setLayout('display')
			->display();
        }
}
