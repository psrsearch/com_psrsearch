<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Usermap
{

	static function member_id($user_id)
	{
		if ($user_id == User::get('id'))
		{
			$impersonate_id = Session::get('impersonate');

			if ($impersonate_id)
			{
				return $impersonate_id;
			}
		}

		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT member_id FROM psrsearch_usermap WHERE user_id=? LIMIT 1";

        $db->prepare($sql)->bind( array($user_id));

        return $db->loadResult();
	}

	static function user_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT user_id FROM psrsearch_usermap WHERE member_id=? LIMIT 1";

        $db->prepare($sql)->bind( array($member_id));

        return $db->loadResult();
	}

	static function create($member_id, $user_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "INSERT INTO psrsearch_usermap (user_id, member_id) VALUE (?, ?)";

        $db->prepare($sql)->bind( array($user_id, $member_id));

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function remap($member_id, $user_id)
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "INSERT INTO psrsearch_usermap (user_id, member_id) VALUE (?, ?) ON DUPLICATE KEY UPDATE member_id=?";

        $db->prepare($sql)->bind( array($user_id, $member_id, $member_id));

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function autolink_student($user_id, $email, $team_id)
	{
		// fetch user record
		// fetch members by email
		// more than one match?
		//  filter by team membership    Model\Teams::memberTeam($member_id)
		//  more than one
		//	  filter by activated   Model\Member::member($member_id)
		//    more than one
		//      more than one
		//        sort by viewed_plots  Model\ViewedPlots(total count)
		//        if tied then pick newest one

		return false;

		$user = User::getInstance($user_id);

		$members = Model\Member::membersByEmail($email);

		$best_member = false;

		$filtered_members = array();

		if (count($members) == 0)
		{
			return false;
		}

		if (count($members) == 1)
		{
			$best_member = $members[0];
		}

		if (count($members) > 1)
		{

			foreach($members as $member)
			{
				if ($member['activated'])
				{
					$filtered_members[] = $member;
				}
			}

			if (count($filtered_members) > 0)
			{
				$members = $filtered_members;
			}
		}

		if (count($members) > 1)
		{

			foreach($members as $member)
			{
				
				if ($member['activated'])
				{
					$filtered_members[] = $member;
				}
			}

			if (count($filtered_members) > 0)
			{
				$members = $filtered_members;
			}
		}


	}

	static function autolink_teacher($user_id, $school_id)
	{
		return false;

		$user = User::getInstance($user_id);

	}

}
