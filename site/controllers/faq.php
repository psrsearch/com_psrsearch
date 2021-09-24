<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;

include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';

class Faq extends SiteController
{
        public function faqTask()
        {
		$this->view
                        ->setLayout('faq')
			->display();
        }
}
