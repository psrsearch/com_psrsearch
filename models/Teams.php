<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once dirname(__DIR__) . DS . 'models' . DS . 'Requests.php';
include_once dirname(__DIR__) . DS . 'models' . DS . 'Surveys.php';
include_once __DIR__ . DS . 'Database.php';

class Teams
{
	static function team_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT team_id FROM psrsearch_teams_members WHERE member_id=? AND member=1 LIMIT 1";

		$db->prepare($sql)->bind( array($member_id) );

		$teams = $db->loadResult();

		return $teams;
	}

	static function create($team)
	{
		if ( !isset($team['team_name']) || !isset($team['alias']) )
		{
			return false;
		}

		if ($team['team_name'] == '' || $team['alias'] == '') 
		{
			return false;
		}

		if (!isset($team['description']) || !$team['description'])
		{
			$team['description'] = '';
		}

		if (!isset($team['school_id']) || !$team['school_id'])
		{
			$team['school_id'] = 0;
		}

		if (!isset($team['owner']) || !$team['owner'])
		{
			$team['owner'] = 0;
		}

		if (!isset($team['join_policy']) || !$team['join_policy'])
		{
			$team['join_policy'] = 0;
		}

		if (!isset($team['discoverability']) || !$team['discoverability'])
		{
			$team['discoverability'] = 0;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_teams (team_id, school_id, owner, alias, team_name, description, join_policy, discoverability, created, created_by) VALUE (?,?,?,?,?,?,?,?,NOW(),?)";

		$db->prepare($sql)->bind( array(null,$team['school_id'], $team['owner'], $team['alias'], $team['team_name'], $team['description'], $team['join_policy'], $team['discoverability'], (int) $team['owner']) );

		$db->execute();

		$id = $db->insertid();

		return $id;
	}

	static function update($team, $member_id = 0)
	{
		if ( !isset($team['team_name']) || !isset($team['alias']) || !isset($team['team_id']))
		{
			return false;
		}

		$team_original = self::teamFindByTeamId($team['team_id']);

		if (!isset($team['team_name']) || !$team['team_name'])
		{
			$team['team_name'] = $team_original['team_name'];
		}

		if (!isset($team['alias']) || !$team['alias'])
		{
			$team['alias'] = $team_original['alias'];
		}

		if ($team['team_name'] == '' || $team['alias'] == '') 
		{
			return false;
		}

		if (!isset($team['description']) || !$team['description'])
		{
			$team['description'] = $team_original['description'];
		}

		if (!isset($team['school_id']) || !$team['school_id'])
		{
			$team['school_id'] = $team_original['school_id'];
		}

		if (!isset($team['owner']) || !$team['owner'])
		{
			$team['owner'] = $team_original['owner'];
		}

		if (!isset($team['join_policy']) || !$team['join_policy'])
		{
			$team['join_policy'] = $team_original['join_policy'];
		}

		if (!isset($team['discoverability']) || !$team['discoverability'])
		{
			$team['discoverability'] = $team_original['join_policy'];
		}

		$db = Models\Database::getPsrsearchDBO();

		$alias = self::teamFindByTeamAlias($team['alias']);

		$sql = "SELECT team_id FROM psrsearch_teams WHERE alias=? AND team_id<>?";
		$db->prepare($sql)->bind( array($team['alias'],$team['team_id']));
		$alias_check = $db->loadResult();

		if ($alias_check)
		{
			return false;
		}

		$sql = "UPDATE psrsearch_teams SET school_id=?, owner=?, alias=?, team_name=?, description=?, join_policy=?, discoverability=?, modified=NOW(), modified_by=? WHERE team_id=?";

		$db->prepare($sql)->bind( array($team['school_id'], $team['owner'], $team['alias'], $team['team_name'], $team['description'], $team['join_policy'], $team['discoverability'], (int) $member_id, $team['team_id']) );

		$db->execute();

		return true;
	}

	static function all()
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT * FROM psrsearch_teams;";

        $db->setQuery($sql);

        return $db->loadAssocList();
	}

	static function team_name($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT team_name FROM psrsearch_teams WHERE team_id=?;";

        $db->prepare($sql)->bind( array($team_id));

        return $db->loadResult();
	}

	static function teamFindByTeamId($team_id)
	{
		/*
			Discoverability:
				0 = public (visible)
				1 = private (hidden)
			Join Policy
				0 = open
				1 = restricted
				2 = invite only
				3 = closed
		*/	
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT *, m.email, m.firstname, m.lastname, s.schoolname FROM psrsearch_teams AS t LEFT JOIN psrsearch_schools AS s ON s.school_id=t.school_id LEFT JOIN psrsearch_members AS m ON m.member_id=t.owner WHERE team_id=?;";

        $db->prepare($sql)->bind( array($team_id));

		$result = $db->loadAssoc();

		return $result;
	}

	static function teamFindByTeamAlias($alias)
	{
		/*
			Discoverability:
				0 = public (visible)
				1 = private (hidden)
			Join Policy
				0 = open
				1 = restricted
				2 = invite only
				3 = closed
		*/	
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT t.*, m.email, m.firstname, m.lastname, s.schoolname FROM psrsearch_teams AS t, psrsearch_members AS m, psrsearch_schools AS s WHERE s.school_id=t.school_id AND m.member_id=t.owner AND alias=?;";

        $db->prepare($sql)->bind( array($alias));

        return $db->loadAssoc();
	}

	static function canViewMember($viewer, $target)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT t.team_id FROM psrsearch_teams_members m, psrsearch_teams_members t WHERE m.member_id=? AND t.member_id=? AND (m.mentor=1 OR m.leader=1) AND m.team_id=t.team_id";
        $db->prepare($sql)->bind( array($viewer, $target));
		// loadColumn() (singular); loadColumns() does not exist and was
		// swallowed by Driver::__call to null, making this always return false.
		$result = $db->loadColumn();

		return !!$result;
	}

	static function in_role($team_id, $member_id, $roles)
	{
		$acl = self::acl($team_id, $member_id);

		if (!$acl)
		{
			return false;
		}

		if (!is_array($roles))
		{
			$roles = array($roles);
		}

		foreach($roles as $role)
		{
			if ($role == 'leader' && $acl['leader'])
				return true;
			if ($role == 'member' && $acl['member'])
				return true;
			if ($role == 'mentor' && $acl['mentor'])
				return true;
		}

		return false;
	}

	static function isAllowed($member_id, $team_id, $action)
	{

		$acl = self::acl($team_id, $member_id);

		if (!$acl)
		{
			return false;
		}

		if ($action == 'manage' && $acl['leader'])
		{
			return true;
		}

		if (in_array($action, array('read','search')) && ($acl['leader'] || $acl['manager'] || $acl['member'] || $acl['owner']))
		{
			return true;
		}

		if (in_array($action, array('create','update','delete')) && $acl['leader'])
		{
			return true;
		}

		return false;
	}

	static function acl($team_id, $member_id = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (($team_id === null) && ($member_id === null))
		{
			$sql = "SELECT st.leader, st.leader as manager, st.member, st.mentor, t.team_name, t.team_id, m.member_id, m.firstname, m.lastname, m.email FROM psrsearch_teams_members AS st, psrsearch_members AS m, psrsearch_teams AS t WHERE st.member_id=m.member_id AND st.team_id=t.team_id";
	        $db->prepare($sql);
			$result = $db->loadAssocList();
		}
		else if ($member_id === null)
		{
			$sql = "SELECT st.leader, st.leader as manager, st.member, st.mentor, t.team_name, t.team_id, m.member_id, m.firstname, m.lastname, m.email FROM psrsearch_teams_members AS st, psrsearch_members AS m, psrsearch_teams AS t WHERE st.member_id=m.member_id AND st.team_id=t.team_id AND t.team_id=?";
	        $db->prepare($sql)->bind( array($team_id) );
			$result = $db->loadAssocList();
		}
		else if ($team_id === null)
		{
			$sql = "SELECT st.leader, st.leader as manager, st.member, st.mentor, t.team_name, t.team_id, m.member_id, m.firstname, m.lastname, m.email FROM psrsearch_teams_members AS st, psrsearch_members AS m, psrsearch_teams AS t WHERE st.member_id=m.member_id AND st.team_id=t.team_id AND m.member_id=?";
	        $db->prepare($sql)->bind( array($member_id) );
			$result = $db->loadAssocList();

		}
		else if (($team_id == 0) || ($member_id == 0))
		{
			return false;
		}
		else
		{
			$sql = "SELECT st.leader, st.leader as manager, st.member, st.mentor, t.team_name, t.team_id, m.member_id, m.firstname, m.lastname, m.email FROM psrsearch_teams_members AS st, psrsearch_members AS m, psrsearch_teams AS t WHERE st.member_id=m.member_id AND st.team_id=t.team_id AND st.team_id=? AND m.member_id=?";
	       	$db->prepare($sql)->bind( array($team_id, $member_id) );
			$result = $db->loadAssocList();


			if (is_array($result) && count($result) > 0)
			{
				return $result[0];
			}
			else
			{
				return false;
			}
		}

		if (is_array($result))
		{
			$d = array();
			
			foreach($result as $r)
			{
				$d[$r['member_id']] = $r;
			}

			return $d;
		}

        return $result;
	}

	static function revoke_leader_access($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_teams_members SET leader=0 WHERE team_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($team_id, $member_id));

		$db->execute();

		$sql = "DELETE FROM psrsearch_teams_members WHERE team_id=? AND member_id=? AND member=0 AND leader=0";

		$db->prepare($sql)->bind( array($team_id, $member_id));

		$db->execute();

		Models\Surveys::reconcile_teammember_access(null, $team_id, $member_id);

		return true;
	}

	static function revoke_member_access($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_teams_members SET member=0 WHERE team_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($team_id, $member_id));
			
		$db->execute();

		$sql = "DELETE FROM psrsearch_teams_members WHERE team_id=? AND member_id=? AND member=0 AND leader=0";

		$db->prepare($sql)->bind( array($team_id, $member_id));

		$db->execute();

		Models\Surveys::reconcile_teammember_access(null, $team_id, $member_id);

		return true;
	}

	static function revoke_mentor_access($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_teams_members SET mentor=0 WHERE team_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($team_id, $member_id));
			
		$db->execute();

		$sql = "DELETE FROM psrsearch_teams_members WHERE team_id=? AND member_id=? AND member=0 AND leader=0";

		$db->prepare($sql)->bind( array($team_id, $member_id));

		$db->execute();

		Models\Surveys::reconcile_teammember_access(null, $team_id, $member_id);

		return true;
	}

	static function grant_member_access($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
	
		$sql = "INSERT INTO psrsearch_teams_members (id, member_id, team_id, leader, member) VALUE (NULL,?,?,0,1) " . 
					"ON DUPLICATE KEY UPDATE member=1";
	
		$db->prepare($sql)->bind( array($member_id, $team_id));
	
		$db->execute();

		Models\Surveys::reconcile_teammember_access(null, $team_id, $member_id);

		return true;
	}

	static function grant_leader_access($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
	
		$sql = "INSERT INTO psrsearch_teams_members (id, member_id, team_id, leader, member) VALUE (NULL,?,?,1,0) " . 
					"ON DUPLICATE KEY UPDATE leader=1";
	
		$db->prepare($sql)->bind( array($member_id, $team_id));

		$db->execute();

		Models\Surveys::reconcile_teammember_access(null, $team_id, $member_id);

		return true;
	}

	static function grant_mentor_access($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
	
		$sql = "INSERT INTO psrsearch_teams_members (id, member_id, team_id, leader, member, mentor) VALUE (NULL,?,?,0,0,1) " . 
					"ON DUPLICATE KEY UPDATE mentor=1";
	
		$db->prepare($sql)->bind( array($member_id, $team_id));

		$db->execute();

		Models\Surveys::reconcile_teammember_access(null, $team_id, $member_id);

		return true;
	}

	static function members($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT  m.member_id, user_name, email, lastname, firstname, sub_test1, sub_test2, status, m.activated FROM psrsearch_teams_members AS st, psrsearch_members AS m WHERE m.member_id = st.member_id AND st.team_id=?";

        $db->prepare($sql)->bind( array($team_id));

        return $db->loadAssocList();
	}

	static function owner($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT owner FROM psrsearch_teams WHERE team_id = ?";

        $db->prepare($sql)->bind( array($team_id) );

        $result = $db->loadResult();

		return $result;
	}

	static function inactivated_member_count($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

   		$sql = "SELECT COUNT(*) FROM psrsearch_teams_members AS st, psrsearch_members AS m WHERE st.member_id=m.member_id AND st.team_id = ? AND m.activated = 0";

        	$db->prepare($sql)->bind( array($team_id) );
        	$result = $db->loadResult();

		return $result;
	}

	static function activated_member_count($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

   		$sql = "SELECT COUNT(*) FROM psrsearch_teams_members AS st, psrsearch_members AS m WHERE st.member_id=m.member_id AND st.team_id = ? AND m.activated = 1";

        	$db->prepare($sql)->bind( array($team_id) );
        	$result = $db->loadResult();

		return $result;
	}

	static function school_teams($school_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT team_id, team_name FROM psrsearch_teams, psrsearch_schools WHERE psrsearch_schools.school_id=psrsearch_teams.school_id AND psrsearch_schools.school_id = ?";

        $db->prepare($sql)->bind( array($school_id));

        $result = $db->loadAssocList();

		return $result;
	}

	static function teams($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT t.team_id, t.team_name, s.schoolname, st.member, st.mentor, st.leader FROM psrsearch_teams AS t, psrsearch_schools AS s, psrsearch_teams_members AS st WHERE t.school_id=s.school_id AND st.team_id=t.team_id AND st.member_id=?";
		$db->prepare($sql)->bind( array($member_id) );
		$result = $db->loadAssocList();

		$teams = array();

		foreach($result as $r) {
			  $teams[(int)$r['team_id']] = $r;
		}

		return $teams;
	}

	static function teams_list($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT t.team_id FROM psrsearch_teams AS t, psrsearch_schools AS s, psrsearch_teams_members AS st WHERE t.school_id=s.school_id AND st.team_id=t.team_id AND st.member_id=?";
		$db->prepare($sql)->bind( array($member_id) );
		$result = $db->loadColumn();

		return $result;
	}

	static function cancel_team_request($team_id, $member_id, $role)
	{
		return Models\Requests::cancel_request('team', $role, $team_id, $member_id);
	}

	static function pending_teamcreator_requests()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT r.*, m.firstname, m.lastname, m.email FROM psrsearch_requests AS r, psrsearch_members AS m WHERE r.category='team' AND r.member_id=m.member_id AND type='team-creator' AND state=1";
		$db->prepare($sql)->bind( array() );
		$result = $db->loadAssocList();
		return $result;
	}

	static function cancel_teamcreator_request($member_id)
	{
		return Models\Requests::cancel_request('role', 'team-creator', null, $member_id);
	}

    static function accept_teamcreator_request($member_id)
	{
		return Models\Requests::accept_request('role', 'team-creator', null, $member_id);
	}


	static function pending_team_requests($member_id)
	{
		$reqs = Models\Requests::requests('team', null, null, $member_id, 1);

		if ($reqs)
		{
			$ps = '';
			$binds = array();

			for($i = 0; $i < count($reqs); $i++)
			{
				$ps .= "?,";
				$binds[] = $reqs[$i]['target_id'];
			}

			$ps = "team_id IN (" . trim($ps,',') . ")";

			$db = Models\Database::getPsrsearchDBO();

			$sql = "SELECT team_id, team_name, schoolname FROM psrsearch_teams AS t, psrsearch_schools AS s WHERE t.school_id=s.school_id AND " . $ps;
			$db->prepare($sql)->bind( $binds );
			$result = $db->loadAssocList();

			$teams = array();

			foreach($result as $r) {
				  $teams[(int)$r['team_id']] = $r;
			}

			for($i = 0; $i < count($reqs); $i++)
			{
				$reqs[$i]['team_name'] = $teams[$reqs[$i]['target_id']]['team_name'];
				$reqs[$i]['schoolname'] = $teams[$reqs[$i]['target_id']]['schoolname'];
			}

			return $reqs;
		}

		return array();
	}

	static function pending_teammember_requests($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT r.*, m.*, t.* FROM psrsearch_requests AS r, psrsearch_members AS m, psrsearch_teams AS t WHERE r.target_id=t.team_id AND m.member_id=r.member_id AND t.team_id=? AND state=1 AND r.category='team'";

		$db->prepare($sql)->bind( array($team_id) );
		$result = $db->loadAssocList();

		return $result;
	}

	static function pending_survey_requests($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_requests AS r, psrsearch_surveys AS s, psrsearch_teams AS t WHERE r.target_id=s.survey_id AND r.member_id=t.team_id AND r.member_id=? AND r.type='team_member' AND state=1";
		$db->prepare($sql)->bind( array($team_id) );
		$result = $db->loadAssocList();
		return $result;
	}




	static function teams_acl($member_id)
	{
		$myteams = array();

		if (!$member_id)
		{
			return $myteams;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT t.team_id, st.member_id, t.team_name, s.school_id, s.schoolname, st.member, st.mentor, st.leader FROM psrsearch_teams AS t LEFT JOIN psrsearch_teams_members AS st ON st.team_id=t.team_id AND st.member_id=?, psrsearch_schools AS s WHERE t.school_id=s.school_id AND st.team_id=t.team_id";
		$db->prepare($sql)->bind( array($member_id) );
		$result = $db->loadAssocList();

		foreach($result AS $r)
		{
			$team_id = $r['team_id'];

			$myteams[$team_id]['team_id'] = $team_id;
			$myteams[$team_id]['team_name'] = $r['team_name'];
			$myteams[$team_id]['school_id'] = $r['school_id'];
			$myteams[$team_id]['schoolname'] = $r['schoolname'];
			$myteams[$team_id]['member'] = intval($r['member']);
			$myteams[$team_id]['mentor'] = intval($r['mentor']);
			$myteams[$team_id]['leader'] = intval($r['leader']);
			$myteams[$team_id]['member_req'] = 0;
			$myteams[$team_id]['mentor_req'] = 0;
			$myteams[$team_id]['leader_req'] = 0;
		}

		$sql = "SELECT t.team_id, t.team_name, s.school_id, s.schoolname, r.type FROM psrsearch_teams AS t, psrsearch_requests AS r, psrsearch_schools AS s WHERE t.school_id=s.school_id AND r.target_id=t.team_id AND r.state=1 AND r.member_id=? AND r.category='team'";
		$db->prepare($sql)->bind( array($member_id) );
		$result = $db->loadAssocList();
		foreach($result as $r)
		{
			$team_id = $r['team_id'];
			$myteams[$team_id]['team_id'] = $team_id;
			$myteams[$team_id]['team_name'] = $r['team_name'];
			$myteams[$team_id]['school_id'] = $r['school_id'];
			$myteams[$team_id]['schoolname'] = $r['schoolname'];
			$myteams[$team_id]['member'] = isset($myteams[$team_id]['member']) ? $myteams[$team_id]['member'] : 0;
			$myteams[$team_id]['leader'] = isset($myteams[$team_id]['leader']) ? $myteams[$team_id]['leader'] : 0;
			$myteams[$team_id]['mentor'] = isset($myteams[$team_id]['mentor']) ? $myteams[$team_id]['mentor'] : 0;
			$myteams[$team_id]['member_req'] = intval($r['type'] == 'member');
			$myteams[$team_id]['leader_req'] = intval($r['type'] == 'leader');
			$myteams[$team_id]['mentor_req'] = intval($r['type'] == 'mentor');
		}

		return $myteams;
	}

	static function team_acl($team_id, $member_id)
	{
		$myteams = array();

		if (!$team_id)
		{
			return $myteams;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT t.team_id, st.member_id, t.team_name, s.school_id, s.schoolname, st.member, st.mentor, st.leader FROM psrsearch_teams AS t LEFT JOIN psrsearch_teams_members AS st ON st.team_id=t.team_id AND st.member_id=?,  psrsearch_schools AS s WHERE t.school_id=s.school_id AND t.team_id=?";
		$db->prepare($sql)->bind( array($member_id, $team_id) );
		$result = $db->loadAssocList();

		if ($result)
		{
			foreach($result AS $r)
			{
				$team_id = $r['team_id'];

				$myteams[$team_id]['team_id'] = intval($team_id);
				$myteams[$team_id]['owner'] = intval($member_id);
				$myteams[$team_id]['team_name'] = $r['team_name'];
				$myteams[$team_id]['school_id'] = intval($r['school_id']);
				$myteams[$team_id]['schoolname'] = $r['schoolname'];
				$myteams[$team_id]['member'] = intval($r['member']);
				$myteams[$team_id]['mentor'] = intval($r['mentor']);
				$myteams[$team_id]['leader'] = intval($r['leader']);
				$myteams[$team_id]['member_req'] = 0;
				$myteams[$team_id]['mentor_req'] = 0;
				$myteams[$team_id]['leader_req'] = 0;
			}
		}

		$sql = "SELECT t.team_id, r.member_id, t.team_name, s.school_id, s.schoolname, r.type FROM psrsearch_teams AS t, psrsearch_requests AS r, psrsearch_schools AS s WHERE t.school_id=s.school_id AND r.target_id=t.team_id AND r.state=1 AND r.member_id=? AND t.team_id=? AND r.category='team'";
		$db->prepare($sql)->bind( array($member_id, $team_id) );
		$result = $db->loadAssocList();

		if ($result)
		{
			foreach($result as $r)
			{
				$team_id = $r['team_id'];

				$myteams[$team_id]['team_id'] = intval($team_id);
				$myteams[$team_id]['owner'] = intval($member_id);
				$myteams[$team_id]['team_name'] = $r['team_name'];
				$myteams[$team_id]['school_id'] = $r['school_id'];
				$myteams[$team_id]['schoolname'] = $r['schoolname'];
				$myteams[$team_id]['member'] = isset($myteams[$team_id]) ? $myteams[$team_id]['member'] : 0;
				$myteams[$team_id]['leader'] = isset($myteams[$team_id]) ? $myteams[$team_id]['leader'] : 0;
				$myteams[$team_id]['mentor'] = isset($myteams[$team_id]) ? $myteams[$team_id]['mentor'] : 0;
				$myteams[$team_id]['member_req'] = intval($r['type'] == 'member');
				$myteams[$team_id]['leader_req'] = intval($r['type'] == 'leader');
				$myteams[$team_id]['mentor_req'] = intval($r['type'] == 'mentor');
			}
		}

		return $myteams;
	}

	static function managers($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (intval($team_id) == 0)
		{
			return array();			
		} 
		
       	$sql = "SELECT tm.*, m.* FROM psrsearch_teams_members AS tm, psrsearch_members AS m, psrsearch_teams AS t where tm.team_id=t.team_id AND tm.member_id=m.member_id AND t.team_id=? AND (tm.leader=1 OR tm.member_id=t.owner)";
	    $db->prepare($sql)->bind( array($team_id));
		$result = $db->loadAssocList();

		return $result;
	}

	static function team_member_acls($team_id)
	{
		$myteams = array();

		if (!$team_id)
		{
			return $myteams;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT st.member_id, m.firstname, m.lastname, t.team_id, t.team_name, s.school_id, s.schoolname, st.member, st.mentor, st.leader " . 
				"FROM psrsearch_teams AS t, psrsearch_teams_members AS st,  psrsearch_schools AS s, psrsearch_members AS m " . 
				"WHERE t.school_id=s.school_id AND st.team_id=t.team_id AND t.team_id=? AND m.member_id=st.member_id";

		$db->prepare($sql)->bind( array($team_id) );
		$result = $db->loadAssocList();

		foreach($result AS $r)
		{
			$member_id = $r['member_id'];

			$myteams[$member_id]['member_id'] = $member_id;
			$myteams[$member_id]['firstname'] = $r['firstname'];
			$myteams[$member_id]['lastname'] = $r['lastname'];
			$myteams[$member_id]['team_id'] = $r['team_id'];
			$myteams[$member_id]['team_name'] = $r['team_name'];
			$myteams[$member_id]['school_id'] = $r['school_id'];
			$myteams[$member_id]['schoolname'] = $r['schoolname'];
			$myteams[$member_id]['member'] = intval($r['member']);
			$myteams[$member_id]['mentor'] = intval($r['mentor']);
			$myteams[$member_id]['leader'] = intval($r['leader']);
			$myteams[$member_id]['member_req'] = 0;
			$myteams[$member_id]['mentor_req'] = 0;
			$myteams[$member_id]['leader_req'] = 0;
		}

		$sql = "SELECT r.member_id, m.firstname, m.lastname, t.team_id, t.team_name, s.school_id, s.schoolname, r.type " . 
			"FROM psrsearch_teams AS t, psrsearch_requests AS r, psrsearch_schools AS s, psrsearch_members AS m  " . 
			"WHERE t.school_id=s.school_id AND r.target_id=t.team_id AND r.state=1 AND t.team_id=? AND m.member_id=r.member_id AND r.category='team'";
		$db->prepare($sql)->bind( array($team_id) );
		$result = $db->loadAssocList();

		foreach($result as $r)
		{
			$member_id = $r['member_id'];

			$myteams[$member_id]['member_id'] = $member_id;
			$myteams[$member_id]['firstname'] = $r['firstname'];
			$myteams[$member_id]['lastname'] = $r['lastname'];
			$myteams[$member_id]['team_id'] = $r['team_id'];
			$myteams[$member_id]['team_name'] = $r['team_name'];
			$myteams[$member_id]['school_id'] = $r['school_id'];
			$myteams[$member_id]['schoolname'] = $r['schoolname'];
			$myteams[$member_id]['member'] = isset($myteams[$member_id]['member']) ? $myteams[$member_id]['member'] : 0;
			$myteams[$member_id]['leader'] = isset($myteams[$member_id]['leader']) ? $myteams[$member_id]['leader'] : 0;
			$myteams[$member_id]['mentor'] = isset($myteams[$member_id]['mentor']) ? $myteams[$member_id]['mentor'] : 0;
			$myteams[$member_id]['member_req'] = intval($r['type'] == 'member');
			$myteams[$member_id]['leader_req'] = intval($r['type'] == 'leader');
			$myteams[$member_id]['mentor_req'] = intval($r['type'] == 'mentor');
		}

		return $myteams;
	}

	static function is_a($member_id, $roles)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (!is_array($roles) && !empty($roles))
		{
			$roles = array($roles);
		}

		if (in_array('owner', $roles))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_teams WHERE owner=?";
			$db->prepare($sql)->bind( array($member_id) );
			$result = $db->loadResult();

			if ($result)
			{
				return true;
			}
		}

		$sql = "SELECT COUNT(*) FROM psrsearch_teams_members AS t WHERE (0=1 ";

		if (in_array('member', $roles))
		{
			$sql .= "OR t.member=1 ";
		}
		if (in_array('mentor', $roles))
		{
			$sql .= "OR t.mentor=1 ";
		}
		if (in_array('leader', $roles))
		{
			$sql .= "OR t.leader=1 ";
		}

		$sql .= ") AND member_id=?";

		$db->prepare($sql)->bind( array($member_id) );
		$result = $db->loadResult();

		if ($result)
		{
			return true;
		}

		return false;
	}


	static function team_member_counts()
	{
		$db = Models\Database::getPsrsearchDBO();
		
		$sql = "SELECT t.team_id, COUNT(member_id) AS member_count FROM psrsearch_teams AS t LEFT JOIN psrsearch_teams_members AS tm ON t.team_id=tm.team_id GROUP BY t.team_id";
		$db->prepare($sql);

		$data = $db->loadAssocList();

		$result = array();

		foreach($data as $item)
		{
			$result[ $item['team_id'] ] = $item['member_count'];
		}

		return $result;
	}

	static function delete($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT t.*, COUNT(member_id) AS member_count FROM psrsearch_teams AS t LEFT JOIN psrsearch_teams_members AS tm ON t.team_id=tm.team_id WHERE t.team_id=? GROUP BY t.team_id";
		$db->prepare($sql)->bind(array($team_id));
		$data = $db->loadAssoc();

		if (!$data || (int) $data['member_count'] > 0)
		{
			return false;
		}

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_viewed_plots AS vp WHERE vp.team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$count = $db->loadResult();

		if ($count === false || $count > 0)
		{
			return false;
		}

		$sql = "SELECT COUNT(plot_id) FROM psrsearch_unfinished_plots AS up WHERE up.team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$count = $db->loadResult();

		if ($count === false || $count > 0)
		{
			return false;
		}

		$sql = "DELETE FROM psrsearch_requests WHERE category='team' AND target_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if (!$result)
		{
			return false;
		}
		
		$sql = "DELETE FROM psrsearch_teams_members WHERE team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if (!$result)
		{
			return false;
		}
		
		$sql = "DELETE FROM psrsearch_surveys_teams WHERE team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if (!$result)
		{
			return false;
		}

		$sql = "DELETE FROM psrsearch_teams_monthly_rollup WHERE team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if (!$result)
		{
			return false;
		}

		$sql = "DELETE FROM psrsearch_teams_total_rollup WHERE team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if (!$result)
		{
			return false;
		}

		$sql = "DELETE FROM psrsearch_teams_weekly_rollup WHERE team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if (!$result)
		{
			return false;
		}

		$sql = "DELETE FROM psrsearch_teams_yearly_rollup WHERE team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if (!$result)
		{
			return false;
		}

		$sql ="DELETE FROM psrsearch_teams WHERE team_id=?";
		$db->prepare($sql)->bind(array($team_id));
		$result = $db->execute();

		if ($result)
		{
			return $data;
		}

		return false;
	}

	/* ===================================================================
	 * Admin teams area (mirrors the schools admin). Teams belong to a school
	 * (teams.school_id) and have members via psrsearch_teams_members. All SQL
	 * for the admin list/detail lives here.
	 * =================================================================== */

	/** Sortable columns for the admin teams list. */
	private static $adminSortColumns = array(
		'name'    => 't.team_name',
		'id'      => 't.team_id',
		'members' => 'member_count',
		'school'  => 'school_name',
	);

	/** A WHERE (+binds) for the admin list: optional name/alias filter. */
	private static function adminListWhere($filter)
	{
		$filter = trim((string) $filter);
		if ($filter === '')
		{
			return array('1=1', array());
		}
		$like = '%' . $filter . '%';
		return array('(t.team_name LIKE ? OR t.alias LIKE ?)', array($like, $like));
	}

	/** Teams with member count, school name and owner name — paged/filtered/sorted. */
	static function admin_list($limit = null, $offset = 0, $filter = '', $sort = 'name', $dir = 'asc')
	{
		list($where, $binds) = self::adminListWhere($filter);
		$order = self::$adminSortColumns[$sort] ?? 't.team_name';
		$dir   = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

		// member_count comes from a pre-aggregated join (one grouped pass over
		// psrsearch_teams_members) rather than a per-row correlated subquery, so
		// the count is not recomputed for every team on the page and sort-by-count
		// does not re-run a subquery per team.
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT t.team_id, t.team_name, t.alias, t.school_id, t.owner, " .
			"s.schoolname AS school_name, " .
			"TRIM(CONCAT(COALESCE(o.firstname, ''), ' ', COALESCE(o.lastname, ''))) AS owner_name, o.user_name AS owner_user, " .
			"COALESCE(mc.member_count, 0) AS member_count " .
			"FROM psrsearch_teams t " .
			"LEFT JOIN psrsearch_schools s ON s.school_id = t.school_id " .
			"LEFT JOIN psrsearch_members o ON o.member_id = t.owner " .
			"LEFT JOIN (SELECT team_id, COUNT(*) AS member_count FROM psrsearch_teams_members GROUP BY team_id) mc ON mc.team_id = t.team_id " .
			"WHERE " . $where . " " .
			"ORDER BY " . $order . " " . $dir . ", t.team_name ASC, t.team_id ASC";
		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}
		$db->prepare($sql)->bind($binds);
		return $db->loadAssocList();
	}

	/** How many teams match the (optional) filter. */
	static function admin_count($filter = '')
	{
		list($where, $binds) = self::adminListWhere($filter);
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("SELECT COUNT(*) FROM psrsearch_teams t WHERE " . $where)->bind($binds);
		return (int) $db->loadResult();
	}

	/** One team with school, owner, member count and audit by-names, or null. */
	static function admin_team($team_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT t.*, s.schoolname AS school_name, " .
			"TRIM(CONCAT(COALESCE(o.firstname, ''), ' ', COALESCE(o.lastname, ''))) AS owner_name, o.user_name AS owner_user, " .
			"TRIM(CONCAT(COALESCE(cb.firstname, ''), ' ', COALESCE(cb.lastname, ''))) AS created_by_name, cb.user_name AS created_by_user, " .
			"TRIM(CONCAT(COALESCE(mb.firstname, ''), ' ', COALESCE(mb.lastname, ''))) AS modified_by_name, mb.user_name AS modified_by_user, " .
			"(SELECT COUNT(*) FROM psrsearch_teams_members tm WHERE tm.team_id = t.team_id) AS member_count " .
			"FROM psrsearch_teams t " .
			"LEFT JOIN psrsearch_schools s ON s.school_id = t.school_id " .
			"LEFT JOIN psrsearch_members o ON o.member_id = t.owner " .
			"LEFT JOIN psrsearch_members cb ON cb.member_id = t.created_by " .
			"LEFT JOIN psrsearch_members mb ON mb.member_id = t.modified_by " .
			"WHERE t.team_id = ?";
		$db->prepare($sql)->bind(array((int) $team_id));
		$row = $db->loadAssoc();
		return $row ?: null;
	}

	/** A WHERE (+binds) for a team's members, with an optional name/email filter. */
	private static function adminMembersWhere($team_id, $filter)
	{
		$where = "tm.team_id = ?";
		$binds = array((int) $team_id);
		$filter = trim((string) $filter);
		if ($filter !== '')
		{
			$like = '%' . $filter . '%';
			$where .= " AND (m.firstname LIKE ? OR m.lastname LIKE ? OR CONCAT(m.firstname,' ',m.lastname) LIKE ? OR m.user_name LIKE ? OR m.email LIKE ?)";
			array_push($binds, $like, $like, $like, $like, $like);
		}
		return array($where, $binds);
	}

	/** A team's members (paged, filterable), ordered by name, with their role flags. */
	static function admin_members($team_id, $limit = null, $offset = 0, $filter = '')
	{
		list($where, $binds) = self::adminMembersWhere($team_id, $filter);
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT m.member_id, m.firstname, m.lastname, m.user_name, m.email, m.member_type, tm.leader " .
			"FROM psrsearch_teams_members tm JOIN psrsearch_members m ON m.member_id = tm.member_id " .
			"WHERE " . $where . " ORDER BY m.firstname, m.lastname, m.member_id";
		if ($limit !== null)
		{
			$sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
		}
		$db->prepare($sql)->bind($binds);
		return $db->loadAssocList();
	}

	/** How many members are on a team (optional filter). */
	static function admin_count_members($team_id, $filter = '')
	{
		list($where, $binds) = self::adminMembersWhere($team_id, $filter);
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT COUNT(*) FROM psrsearch_teams_members tm JOIN psrsearch_members m ON m.member_id = tm.member_id WHERE " . $where;
		$db->prepare($sql)->bind($binds);
		return (int) $db->loadResult();
	}

	/** Add a member to a team (idempotent via the unique member/team key). */
	static function admin_add_member($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("INSERT IGNORE INTO psrsearch_teams_members (member_id, team_id, leader, member, mentor) VALUES (?, ?, 0, 1, 0)")
			->bind(array((int) $member_id, (int) $team_id));
		$db->execute();
	}

	/** Remove a member from a team. */
	static function admin_remove_member($team_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->prepare("DELETE FROM psrsearch_teams_members WHERE team_id = ? AND member_id = ?")
			->bind(array((int) $team_id, (int) $member_id));
		$db->execute();
	}

	/**
	 * Recently created/modified teams for the dashboard activity feed. Each row:
	 * id, name, ts (effective timestamp), action (created|updated), by_name.
	 */
	static function recent($limit = 6)
	{
		$db = Models\Database::getPsrsearchDBO();
		$db->setQuery(
			"SELECT t.team_id AS id, t.team_name AS name, " .
			"COALESCE(t.modified, t.created) AS ts, " .
			"IF(t.modified IS NOT NULL, 'updated', 'created') AS action, " .
			"TRIM(CONCAT(COALESCE(b.firstname, ''), ' ', COALESCE(b.lastname, ''))) AS by_name " .
			"FROM psrsearch_teams t " .
			"LEFT JOIN psrsearch_members b ON b.member_id = IF(t.modified IS NOT NULL, t.modified_by, t.created_by) " .
			"WHERE t.created IS NOT NULL OR t.modified IS NOT NULL " .
			"ORDER BY ts DESC LIMIT " . (int) $limit
		);
		return $db->loadAssocList();
	}

	/** Members matching a query that are not already on this team (add-member search). */
	static function admin_search_members_to_add($team_id, $query, $limit = 20)
	{
		$query = trim((string) $query);
		if ($query === '')
		{
			return array();
		}
		$like = '%' . $query . '%';
		$db = Models\Database::getPsrsearchDBO();
		$sql = "SELECT m.member_id, m.firstname, m.lastname, m.user_name, m.email, m.member_type " .
			"FROM psrsearch_members m " .
			"WHERE m.member_id NOT IN (SELECT tm.member_id FROM psrsearch_teams_members tm WHERE tm.team_id = ?) " .
			"AND (m.firstname LIKE ? OR m.lastname LIKE ? OR CONCAT(m.firstname,' ',m.lastname) LIKE ? OR m.user_name LIKE ? OR m.email LIKE ?) " .
			"ORDER BY m.firstname, m.lastname LIMIT " . (int) $limit;
		$db->prepare($sql)->bind(array((int) $team_id, $like, $like, $like, $like, $like));
		return $db->loadAssocList();
	}
}
