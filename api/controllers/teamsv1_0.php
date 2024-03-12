<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once 'base.php';

class Teamsv1_0 extends Base
{
        /**
         * List available schools
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/schools
         * @return    string
         */
        public function schoolteamsTask()
	{	
		// @note: this is a public request so no auth check

		if (Request::getMethod() != 'GET')
		{
			 throw new Exception('Method Not Allowed', 405);
		}

		$school_id = Request::getInt('school_id', null);

		$list = Models\Teams::school_teams($school_id);

		$this->send($list);
	}

        public function joinableteamsTask()
	{
		// @note: this is a public request so no auth check

		if (Request::getMethod() != 'GET')
		{
			 throw new Exception('Method Not Allowed', 405);
		}

		$school_id = Request::getInt('school_id', null);
                $member_id = $this->member_id;

                $allteams = Models\Teams::school_teams($school_id);
		$myteams = Models\Teams::teams($this->member_id);
                $myrequests = Models\Teams::pending_team_requests($this->member_id);
                
                $list = array();

                foreach($allteams as $t)
                {
                        $team_id = $t['team_id'];
                        $list[$team_id] = $t;
                        $list[$team_id]['member'] = isset($myteams[$team_id]) ? intval($myteams[$team_id]['member']) : 0;
                        $list[$team_id]['leader'] = isset($myteams[$team_id]) ? intval($myteams[$team_id]['leader']) : 0;
                        $list[$team_id]['mentor'] = isset($myteams[$team_id]) ? intval($myteams[$team_id]['mentor']) : 0;
                        $list[$team_id]['member_req'] = 0;
                        $list[$team_id]['leader_req'] = 0;
                        $list[$team_id]['mentor_req'] = 0;
                }

                foreach($myrequests as $r)
                {
                        $team_id = $r['target_id'];

                        if (isset($list[$team_id]))
                        {
                                $list[$team_id]['member_req'] = intval($r['type'] == 'member');
                                $list[$team_id]['leader_req'] = intval($r['type'] == 'leader');
                                $list[$team_id]['mentor_req'] = intval($r['type'] == 'mentor');
                        }
                }

		$this->send($list);
	}
}
