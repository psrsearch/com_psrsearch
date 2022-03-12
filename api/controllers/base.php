<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Students.php';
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

                $this->member_id = Models\Usermap::member_id($this->user_id);

                if ($this->member_id == 0)
                {
                        return;
                }

                $this->member = Models\Members::member($this->member_id);
                $this->member_activated = $this->member['activated'];
                $this->member_type = $this->member['member_type'];

		if ($this->member_type == 'student')
                {
                        $this->student_id = Models\Students::student_id($this->member_id);
                        $this->team_id = Models\Teams::student_team_id($this->student_id);
                }
		else
		{
			$this->student_id = 0;
			$this->team_id = 0;
		}
        }
}
