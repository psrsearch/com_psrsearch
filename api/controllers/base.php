<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';

class Base extends \Hubzero\Component\ApiController
{
	public $member_id = 0;
	public $member = array();
	public $member_type = "guest";
	public $member_activated = false;
        public $user_id = 0;


        public function __construct(\Hubzero\Api\Response $response, $config=array())
	{
		parent::__construct($response, $config);

		$user = User::getInstance();

                if ($user->isGuest())
                {
                        return;
                }

                $this->user_id = User::get('id');

                $mapped_member_id = Models\Usermap::member_id($user->get('id'));
                $this->member = Models\Members::member($mapped_member_id);
                $this->member_id = ($this->member) ? $this->member['member_id'] : 0;

                if ($this->member)
                {
                        $this->member_type = $this->member['member_type'];

                        if ($this->member_type == 'student')
                        {
                                $this->team_id = Models\Teams::team_id($this->member_id);
                        }
                        else
                        {
                                $this->team_id = 0;
                        }
                }
        }
}
