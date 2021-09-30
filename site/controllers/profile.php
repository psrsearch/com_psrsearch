<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;
use \Components\Psrsearch\Helpers;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Students.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Profile extends Base
{
        public function profileTask()
        {
		$member = Models\Members::member($this->member_id);

		$this->view
			->set('member_type', $this->member_type)
			->set('member_id', $this->member_id)
			->set('first_name', $member['firstname'])
			->set('last_name', $member['firstname'])
			->setLayout('profile')
			->display();
        }
}
