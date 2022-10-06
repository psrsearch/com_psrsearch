<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';

class Base extends \Hubzero\Component\ApiController
{
        public $user_id = 0;
        public $member_id = 0;
        public $team_id = 0;
        public $member = array();
        public $admin = 0;

        public function __construct(\Hubzero\Api\Response $response, $config=array())
	{
		parent::__construct($response, $config);

                $this->admin = 0; //User::authorise('core.admin', 'com_psrsearch.component') || User::authorise('core.manage', 'com_psrsearch.component');

                $this->user_id = User::get('id');

                if ($this->user_id != 0)
                {
                        $mapped_member_id = Models\Usermap::member_id($this->user_id);

                        if ($mapped_member_id != null)
                        {
                                $this->member = Models\Members::member($mapped_member_id);

                                if ($this->member)
                                {
                                        $this->member_id = $this->member['member_id'];
                                        $this->team_id = Models\Teams::team_id($this->member_id);
                                }
                        }
                }
        }
}
