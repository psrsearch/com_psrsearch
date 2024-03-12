<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2021-2023 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;
use \Components\Psrsearch\Helpers;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Roles.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Requests.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Mail.php';
include_once 'base.php';

class Schools extends Base
{
    function defaultTask()
	{
		if ($this->myteams_acl)
		{
			App::redirect("/psrsearch/teams/myteams");
		}
		else
		{
			App::redirect("/psrsearch/team/join");
		}
	}

    public function schoolTask()
    {
       if (Request::getMethod() != 'GET')
       {
           App::abort(404, "Not Found");
       }

       if (!$this->member_id)
       {
           App::abort(403, 'You do not have permission to view psrsearch school dashboard.');
       }

       $school_id = Request::getInt('school_id', null);


       $school = Models\Schools::school($school_id);
       $teams = Models\Teams::school_teams($school_id);

       if (!$school_id)
       {
           App::abort(404, "Not Found");
       }

       $this->view
           ->setLayout('school')
           ->setError($this->getError())
           ->set('member_id', $this->member_id)
           ->set('teams', $teams)
           ->set('school', $school)
           ->display();
   }


}