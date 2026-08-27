<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

/*
	This is an improper model class.

	It is instead just a collection of static functions interacting with survey tables.
*/

class Surveys
{
	static function all()
	{
		$db = Models\Database::getPsrsearchDBO();

        $sql = "SELECT * FROM psrsearch_surveys;";

        $db->setQuery($sql);

        return $db->loadAssocList();
	}

	static function surveys($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		// @TODO add team acl check
        $sql = "SELECT *, s.* FROM psrsearch_surveys_members AS m, psrsearch_surveys AS s WHERE m.survey_id=s.survey_id AND member_id=? AND (member=1 OR team_member=1 OR owner=1 OR manager=1);";

		$db->prepare($sql)->bind( array( intval($member_id) ) );

        return $db->loadAssocList();
	}

	static function surveys_list($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		// @TODO add team acl check
        $sql = "SELECT s.survey_id FROM psrsearch_surveys_members AS m, psrsearch_surveys AS s WHERE m.survey_id=s.survey_id AND member_id=? AND (owner=1 OR member=1 OR manager=1 OR team_member=1);";

		$db->prepare($sql)->bind( array( intval($member_id) ) );

        $result = $db->loadColumn();

		return $result;
	}

	static function survey($survey)
	{
		$db = Models\Database::getPsrsearchDBO();

    	if (is_int($survey) || ctype_digit(strval($survey)))
		{
			$sql = "SELECT * FROM psrsearch_surveys WHERE survey_id = ?;";

			$db->prepare($sql)->bind( array( intval($survey) ) );
		}
		else
		{
			$sql = "SELECT * FROM psrsearch_surveys WHERE alias = ?;";

			$db->prepare($sql)->bind( array( strval($survey) ) );
		}

        $result = $db->loadAssocList();

		if (!$result)
		{
			return false;
		}

		return $result[0];
	}

	static function plot_survey($plot_id)
	{
		$db = Models\Database::getPsrsearchDBO();

    	if (!is_int($plot_id) && !ctype_digit(strval($plot_id)))
		{
			return false;
		}

		$sql = "SELECT s.* FROM psrsearch_surveys AS s, psrsearch_plots AS p WHERE p.survey_id=s.survey_id AND p.plot_id=?;";

		$db->prepare($sql)->bind( array( $plot_id ) );

        $result = $db->loadAssocList();

		if (!$result)
		{
			return false;
		}

		return $result[0];
	}

	static function owner($survey_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT member_id FROM psrsearch_surveys_members WHERE survey_id=? AND owner=1 LIMIT 1;";

        $db->prepare($sql)->bind( array($survey_id) );

        $result = $db->loadResult();

		return $result;
	}


	static function canViewMember($viewer, $target)
	{
		$db = Models\Database::getPsrsearchDBO();
		// @TODO add team acl check
        $sql = "SELECT t.survey_id FROM psrsearch_surveys_members m, psrsearch_surveys_members t WHERE m.member_id=? AND t.member_id=? AND (m.owner=1 OR m.manager=1) AND m.survey_id=t.survey_id";
        $db->prepare($sql)->bind( array($viewer, $target));
		// loadColumn() (singular); loadColumns() does not exist and was
		// swallowed by Driver::__call to null, making this always return false.
		$result = $db->loadColumn();

		return !!$result;
	}

	/**
	 * Is $member_id one of the given roles on survey $survey_id?
	 *
	 * $role is a single role name or an array; the roles are composed with
	 * OR. Recognised names are 'owner', 'manager', 'member' (which matches
	 * either the `member` or `team_member` flag on psrsearch_surveys_members).
	 * Unknown role names are ignored.
	 *
	 * Returns the survey_id (a truthy int) when the member matches at least
	 * one of the requested roles, otherwise an empty array (falsy).
	 */
	static function in_role($survey_id, $member_id, $role)
	{
		if (!$role || !$survey_id)
		{
			return array();
		}

		if (!is_array($role))
		{
			$role = array($role);
		}

		$conditions = array();

		foreach ($role as $r)
		{
			if ($r == 'member')
			{
				$conditions[] = '(sm.member = 1 OR sm.team_member = 1)';
			}
			else if ($r == 'manager')
			{
				$conditions[] = 'sm.manager = 1';
			}
			else if ($r == 'owner')
			{
				$conditions[] = 'sm.owner = 1';
			}
			// Unknown role names are ignored (fail closed, don't OR-in TRUE).
		}

		if (!$conditions)
		{
			return array();
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT s.survey_id FROM psrsearch_surveys AS s
		        INNER JOIN psrsearch_surveys_members AS sm ON sm.survey_id = s.survey_id
		        WHERE s.survey_id = ? AND sm.member_id = ?
		          AND (" . implode(' OR ', $conditions) . ")
		        LIMIT 1";

		$db->prepare($sql)->bind( array($survey_id, $member_id) );

		return $db->loadResult();
	}


	static function isAllowed($member_id, $survey_id, $action)
	{
		if ( $member_id == null || $survey_id == null|| !(is_int($member_id) || ctype_digit($member_id)) || !(is_int($survey_id) || ctype_digit($survey_id)) )
		{
			return false;
		}
		
		$acl = self::acl($survey_id, $member_id);
		
		if (!$acl)
		{
			return false;
		}

		if ($acl['owner'])
		{
			return true;
		}

		if (in_array($action, array('read','search','grade')) && ($acl['member'] || $acl['manager'] || $acl['owner'] || $acl['team_member']))
		{
			if ($acl['member'] && !$acl['manager'] && !$acl['owner'])
			{
			}
			return true;
		}

		if (in_array($action, array('create','update','delete','manage')) && ($acl['manager'] || $acl['owner']))
		{
			return true;
		}

		return false;
	}

	static function survey_acl($survey_id, $member_id)
	{
		if (!$survey_id || !$member_id)
		{
			return array();
		}

		$acl = acl($survey_id, $member_id);

		$survey = self::survey($survey_id);

		if ($acl['exp_leveloverride'])
			$acl['experience'] = $acl['exp_leveloverride'];
		else
		{
			$exps = array(0);
			
			if ($acl['nplots'] > $survey['exp_numplots'])
				$exps[] = $survey['exp_numplots'];
			
			if (Models\Roles::in_role($member_id, 'psc-certified'))
				$exps[] = $survey['exp_cert_grants'];
			
			$acl['experience'] = max($exps);
		}

		return $acl;
	}


	static function surveys_acl($member_id)
	{
		$mysurveys = array();

		if (!$member_id)
		{
			return $mysurveys;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT s.*, sm.* FROM psrsearch_surveys AS s LEFT JOIN psrsearch_surveys_members AS sm ON sm.survey_id=s.survey_id WHERE sm.member_id=?";

		$db->prepare($sql)->bind( array($member_id) );
		$result = $db->loadAssocList();

		foreach($result AS $r)
		{
			$survey_id = $r['survey_id'];

			$mysurveys[$survey_id]['survey_id'] = $survey_id;
			$mysurveys[$survey_id]['title'] = $r['title'];
			$mysurveys[$survey_id]['alias'] = $r['alias'];
			$mysurveys[$survey_id]['member'] = intval($r['member']) || intval($r['team_member']);
			$mysurveys[$survey_id]['manager'] = intval($r['manager']);
			$mysurveys[$survey_id]['owner'] = intval($r['owner']);
			$mysurveys[$survey_id]['member_req'] = 0;
			$mysurveys[$survey_id]['manager_req'] = 0;
			$mysurveys[$survey_id]['owner_req'] = 0;

			if ($r['exp_leveloverride'])
				$r['experience'] = $r['exp_leveloverride'];
			else
			{
				$exps = array(0);
				
				if ($r['nplots'] > $r['exp_numplots'])
					$exps[] = $r['exp_numplots'];
				
				if (Models\Roles::in_role($member_id, 'psc-certified'))
					$exps[] = $r['exp_cert_grants'];
				
				$r['experience'] = max($exps);
			}

			$mysurveys[$survey_id]['experience'] = $r['experience'];
			$mysurveys[$survey_id]['nplots'] = $r['nplots'];
		}

		//var_dump($mysurveys);die();

		$sql = "SELECT s.survey_id, s.title, s.alias, r.type FROM psrsearch_surveys AS s, psrsearch_requests AS r WHERE r.category='survey' AND r.target_id=s.survey_id AND r.state=1 AND r.member_id=?";
		$db->prepare($sql)->bind( array($member_id) );
		$result = $db->loadAssocList();
		foreach($result as $r)
		{
			$survey_id = $r['survey_id'];
			$mysurveys[$survey_id]['survey_id'] = $survey_id;
			$mysurveys[$survey_id]['title'] = $r['title'];
			$mysurveys[$survey_id]['alias'] = $r['alias'];
			$mysurveys[$survey_id]['member'] = isset($mysurveys[$survey_id]['member']) ? $mysurveys[$survey_id]['member'] : 0;
			$mysurveys[$survey_id]['manager'] = isset($mysurveys[$survey_id]['manager']) ? $mysurveys[$survey_id]['manager'] : 0;
			$mysurveys[$survey_id]['owner'] = isset($mysurveys[$survey_id]['owner']) ? $mysurveys[$survey_id]['owner'] : 0;
			$mysurveys[$survey_id]['member_req'] = intval($r['type'] == 'member');
			$mysurveys[$survey_id]['manager_req'] = intval($r['type'] == 'leader');
			$mysurveys[$survey_id]['owner_req'] = intval($r['type'] == 'mentor');
			$mysurveys[$survey_id]['experience'] = 0;
			$mysurveys[$survey_id]['nplots'] = 0;
		}

		return $mysurveys;
	}

	static function cancel_survey_request($survey_id, $member_id, $role)
	{
		return Models\Requests::cancel_request('survey', $role, $survey_id, $member_id);
	}

    static function order($db, $order, $columns)
	{
		// Delegates to the shared DataTable helper — direction is whitelisted
		// to ASC/DESC and unsafe column names are dropped. See BUGS.md F4.
		return DataTable::order($db, $order, $columns);
	}

    static function members($params = array(), $filters = array())
	{
		$result = array();
		$start = $params['start'];
		$length = $params['length'];
		$columns = $params['columns'];
		$order = $params['order'];
		$search = $params['search'];
		$view_clause = '1';
		$order_clause_default = 'lastname ASC';
		if (isset($params['draw']))
		{
			$result['draw'] = $params['draw'];
		}


		$survey_id=$filters['survey_id'];
		$db = Models\Database::getPsrsearchDBO();
		$order_clause = self::order($db, $order,$columns);

		$sql = "SELECT sm.*,TRIM(CONCAT(m.firstname,' ',m.lastname)) AS name,m.email FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id AND survey_id=?";
		$binds = array($survey_id);

		if ($search && isset($search['value']) && $search['value'] !== '')
		{
			// Parameterised LIKE. addcslashes neutralises the LIKE
			// metacharacters '%' and '_' (and '\' as the escape char) so a
			// user-supplied value cannot inject wildcards or SQL.
			$like = '%' . addcslashes((string) $search['value'], '\\%_') . '%';
			$sql .= " AND m.lastname LIKE ? ";
			$binds[] = $like;
		}
		$sql .= ' ORDER BY ' . (($order_clause) ? $order_clause : $order_clause_default);
		$sql .= ' LIMIT ' . intval($start) . ',' . intval($length);

		$db->prepare($sql)->bind( $binds );
		$result['data'] = $db->loadAssocList();

		$sql = "SELECT COUNT(*) FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id AND survey_id=?";
		$binds = array($survey_id);
		if ($search && isset($search['value']) && $search['value'] !== '')
		{
			$like = '%' . addcslashes((string) $search['value'], '\\%_') . '%';
			$sql .= " AND m.lastname LIKE ? ";
			$binds[] = $like;
		}
		$db->prepare($sql)->bind( $binds );

		$result['recordsTotal'] = $db->loadResult();
		$result['recordsFiltered'] = $result['recordsTotal'];



		return($result);
	}

	static function managers($survey_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (intval($survey_id) == 0)
		{
			return array();			
		} 
		
       	$sql = "SELECT sm.*, m.* FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id AND survey_id=? AND (sm.manager=1 OR sm.owner=1)";
	    $db->prepare($sql)->bind( array($survey_id));
		$result = $db->loadAssocList();

		return $result;
	}

	static function acl($survey_id = null, $member_id = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (($survey_id === null) && ($member_id === null))
		{
        	$sql = "SELECT sm.*, COALESCE(sm.nplots,0) AS nplots, m.firstname,m.lastname,m.email FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id";
	        $db->prepare($sql);
			$result = $db->loadAssocList();
		}
		else if ($member_id === null)
		{
        	$sql = "SELECT sm.*, COALESCE(sm.nplots,0) AS nplots, m.firstname,m.lastname,m.email FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id AND survey_id=?";
	        $db->prepare($sql)->bind( array($survey_id) );
			$result = $db->loadAssocList();
		}
		else if ($survey_id === null)
		{
        	$sql = "SELECT sm.*, COALESCE(sm.nplots,0) AS nplots, m.firstname,m.lastname,m.email,s.alias,s.title FROM psrsearch_surveys_members AS sm, psrsearch_members AS m, psrsearch_surveys AS s where sm.member_id=m.member_id AND sm.member_id=? AND sm.survey_id=s.survey_id";
	        $db->prepare($sql)->bind( array($member_id) );
			$result = $db->loadAssocList();
		}
		else if (($survey_id == 0) || ($member_id == 0))
		{
			return false;
		}
		else
		{
			$survey = self::survey($survey_id);

			if (!$survey)
			{
				return false;
			}
        	$sql = "SELECT COALESCE(sm.nplots,0) AS nplots, sm.member, sm.team_member, sm.manager, sm.owner, sm.exp_leveloverride, m.member_id, m.firstname,m.lastname,m.email,s.alias FROM psrsearch_surveys_members AS sm, psrsearch_members AS m, psrsearch_surveys AS s where sm.survey_id=?  AND sm.member_id=? AND sm.survey_id=s.survey_id AND m.member_id=sm.member_id";

	        $db->prepare($sql)->bind( array($survey_id, $member_id) );

			$result = $db->loadAssocList();

			if (is_array($result) && count($result) > 0)
			{
				$result = $result[0];
			}
			else
			{
				return false;
			}
		}

        return $result;
	}

	static function set_surveymember_expertmode($survey_id, $member_id, $mode)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members SET expertmode=? WHERE survey_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($mode, $survey_id, $member_id));

		$db->execute();
	}

	static function grant_manager_access($survey_id, $member_id)
		{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_surveys_members (id, survey_id, member_id, manager, member, exp_leveloverride, created, created_by, modified, modified_by) VALUE (NULL,?,?,1,0,NULL,NOW(),0,NOW(),0) " . 
				"ON DUPLICATE KEY UPDATE manager=1";

	        $db->prepare($sql)->bind( array($survey_id, $member_id) );

		$db->execute();

		return true;
	}

	static function grant_owner_access($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_surveys_members (id, survey_id, member_id, owner, manager, member, exp_leveloverride, created, created_by, modified, modified_by) VALUE (NULL,?,?,1,0,0,NULL,NOW(),0,NOW(),0) " . 
			"ON DUPLICATE KEY UPDATE owner=1, modified=NOW()";

		$db->prepare($sql)->bind( array($survey_id, $member_id) );

		$db->execute();

		return true;
	}

	static function revoke_owner_access($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members SET owner=0 WHERE survey_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();

		$sql = "DELETE FROM psrsearch_surveys_members WHERE survey_id=? AND member_id=? AND member=0 AND manager=0 AND owner=0";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();

		return true;
	}

	static function revoke_manager_access($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members SET manager=0 WHERE survey_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();

		$sql = "DELETE FROM psrsearch_surveys_members WHERE survey_id=? AND member_id=? AND member=0 AND manager=0 AND owner=0";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();

		return true;
	}

	static function revoke_member_access($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members SET member=0 WHERE survey_id=? AND member_id=?";
		
		$db->prepare($sql)->bind( array($survey_id, $member_id));
					
		$db->execute();

		$result = $db->affectedRows();

		$sql = "DELETE FROM psrsearch_surveys_members WHERE survey_id=? AND member_id=? AND member=0 AND manager=0 AND owner=0";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();

		return true;
	}

	static function grant_member_access($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();
	
		$sql = "INSERT INTO psrsearch_surveys_members (id, survey_id, member_id, manager, member, exp_leveloverride, created, created_by, modified, modified_by) VALUE (NULL,?,?,0,1,NULL,NOW(),0,NOW(),0) " . 
					"ON DUPLICATE KEY UPDATE member=1";
	
		$db->prepare($sql)->bind( array($survey_id, $member_id));
	
		$db->execute();
	
		return true;
	}

	static function create_survey($survey)
	{
		if (isset($survey['survey_id']))
		{
			return false;

		}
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

		if ( !isset($survey['alias']) || ($survey['alias'] != strtolower($survey['alias']))  )
		{
			return false;
		}

		if (!isset($survey['title']) || ($survey['title'] == ''))
		{
			return false;
		}

		if (!isset($survey['description']) || ($survey['description'] == ''))
		{
			return false;
		}

		if (!isset($survey['discoverability']))
		{
			$survey['discoverability'] = 0;
		}

		if (!isset($survey['join_policy']))
		{
			$survey['join_policy'] = 1;
		}

		if (!isset($survey['cert_required']))
		{
			$survey['cert_required'] = 1;
		}

		if (!isset($survey['exp_default']))
		{
			$survey['exp_default'] = 1;
		}

		if (!isset($survey['exp_numplots']))
		{
			$survey['exp_numplots'] = 1000;
		}

		if (!isset($survey['exp_numplots_grants']))
		{
			$survey['exp_numplots_grants'] = 2;
		}

		if (!isset($survey['exp_cert_grants']))
		{
			$survey['exp_cert_grants'] = 2;
		}

		if (!isset($survey['exp_teamleader_grants']))
		{
			$survey['exp_teamleader_grants'] = 2;
		}

		if (!isset($survey['exp_periodicity']))
		{
			$survey['exp_periodicity'] = 1;
		}

		if (!isset($survey['exp_singlepulse']))
		{
			$survey['exp_singlepulse'] = 1;
		}

		if (!isset($survey['exp_expertview']))
		{
			$survey['exp_expertview'] = 4;
		}

		if (!isset($survey['grade_nmembers']))
		{
			$survey['grade_nmembers'] = 5;
		}

		if (!isset($survey['grade_nteams']))
		{
			$survey['grade_nteams'] = 5;
		}

		$sql = "INSERT INTO psrsearch_surveys (survey_id, alias, title, description, grade_nmembers, grade_nteams, cert_required, " . 
			"exp_default,exp_numplots,exp_numplots_grants,exp_cert_grants,exp_teamleader_grants,exp_periodicity,exp_singlepulse,join_policy,discoverability) " . 
			"VALUE (NULL,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

		$prepared_values = array( $survey['alias'], $survey['title'], $survey['description'], $survey['grade_nmembers'], $survey['grade_nteams'],
			$survey['cert_required'], $survey['exp_default'], $survey['exp_numplots'], $survey['exp_numplots_grants'], $survey['exp_cert_grants'],
			$survey['exp_teamleader_grants'], $survey['exp_periodicity'], $survey['exp_singlepulse'], $survey['join_policy'], $survey['discoverability']   );
				
		$db->prepare($sql)->bind( $prepared_values );
		$db->execute();

		return $db->insertid();
	}

		static function update($survey_id, $survey)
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

		$set_clause = '';

		if (isset($survey['alias']))
		{
			$set_clause .= ',alias=?';
			$prepared_values[] = $survey['alias'];
		}

		if (isset($survey['title']))
		{
			$set_clause .= ',title=?';
			$prepared_values[] = $survey['title'];			
		}

		if (isset($survey['description']))
		{
			$set_clause .= ',description=?';
			$prepared_values[] = $survey['description'];
		}

		if (isset($survey['discoverability']))
		{
			$set_clause .= ',discoverability=?';
			$prepared_values[] = ($survey['discoverability']);
		}

		if (isset($survey['join_policy']))
		{
			$set_clause .= ',join_policy=?';
			$prepared_values[] = ($survey['join_policy']);
		}

		if (isset($survey['cert_required']))
		{
			$set_clause .= ',cert_required=?';
			$prepared_values[] = ($survey['cert_required'] == 1);
		}

		if (isset($survey['exp_default']))
		{
			$set_clause .= ',exp_default=?';
			$prepared_values[] = $survey['exp_default'];
	}

		if (isset($survey['exp_numplots']))
		{
			$set_clause .= ',exp_numplots=?';
			$prepared_values[] = $survey['exp_numplots'];
		}

		if (isset($survey['exp_numplots_grants']))
		{
			$set_clause .= ',exp_numplots_grants=?';
			$prepared_values[] = $survey['exp_numplots_grants'];
		}

		if (isset($survey['exp_cert_grants']))
		{
			$set_clause .= ',exp_cert_grants=?';
			$prepared_values[] = $survey['exp_cert_grants'];
		}

		if (isset($survey['exp_teamleader_grants']))
		{
			$set_clause .= ',exp_teamleader_grants=?';
			$prepared_values[] = $survey['exp_teamleader_grants'];
		}

		if (isset($survey['exp_periodicity']))
		{
			$set_clause .= ',exp_periodicity=?';
			$prepared_values[] = $survey['exp_periodicity'];
		}

		if (isset($survey['exp_singlepulse']))
		{
			$set_clause .= ',exp_singlepulse=?';
			$prepared_values[] = $survey['exp_singlepulse'];
		}

		if (isset($survey['exp_expertview']))
		{
			$set_clause .= ',exp_expertview=?';
			$prepared_values[] = $survey['exp_expertview'];
		}

		if (isset($survey['grade_nmembers']))
		{
			$set_clause .= ',grade_nmembers=?';
			$prepared_values[] = $survey['grade_nmembers'];
		}

		if (isset($survey['grade_nteams']))
		{
			$set_clause .= ',grade_nteams=?';
			$prepared_values[] = $survey['grade_nteams'];
		}

		$set_clause = trim($set_clause,',');

		if (!$set_clause)
		{
			return true;
		}

		$sql = "UPDATE psrsearch_surveys SET " . $set_clause . " WHERE survey_id=?";

		$prepared_values[] = $survey_id;

		$db->prepare($sql)->bind( $prepared_values );

		$db->execute();

		return true;
	}

    static function cancel_surveycreator_request($member_id)
	{
		return Models\Requests::cancel_request('role', 'survey-creator', null, $member_id);
	}

    static function accept_surveycreator_request($member_id)
	{
		return Models\Requests::accept_request('role', 'survey-creator', null, $member_id);
	}

	static function pending_surveycreator_requests()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT r.member_id, r.comment, m.firstname, m.lastname, m.email FROM psrsearch_requests AS r, psrsearch_members AS m WHERE r.member_id=m.member_id AND type='survey-creator' AND state=1";
		$db->prepare($sql)->bind( array() );
		$result = $db->loadAssocList();
		return $result;
	}

    static function cancel_surveymember_request($survey_id, $member_id)
	{
		return Models\Requests::cancel_request('survey', 'member', $survey_id, $member_id);
	}

    static function accept_surveymember_request($survey_id, $member_id)
	{
		return Models\Requests::accept_request('survey', 'member', $survey_id, $member_id);
	}

	static function pending_surveymember_requests($survey_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT r.*, m.*, s.* FROM psrsearch_requests AS r, psrsearch_members AS m, psrsearch_surveys AS s WHERE r.target_id=s.survey_id AND m.member_id=r.member_id AND s.survey_id=? AND state=1 AND r.category='survey'";

		$db->prepare($sql)->bind( array($survey_id) );
		$result = $db->loadAssocList();

		return $result;
	}

	static function survey_members_viewed_plots($survey_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_surveys_members AS sm, psrsearch_viewed_plots WHERE sm.survey_id=?";

		$db->prepare($sql)->bind( array($survey_id) );
		
		$result = $db->loadColumn();

		return $result;

	}
	
	static function survey_member($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			return false;
		}

		$sql = "SELECT sm.*, m.email, m.firstname, m.lastname FROM psrsearch_surveys_members AS sm, psrsearch_members AS m WHERE sm.member_id=m.member_id AND sm.survey_id=? AND sm.member_id=? LIMIT 1";

		$db->prepare($sql)->bind( array($survey_id, $member_id) );
		$result = $db->loadAssoc();

		if ($result)
		{
			$created_by = Models\Members::member($result['created_by']);
			$modified_by = Models\Members::member($result['modified_by']);

			$result['created_by_name'] = ($created_by) ? $created_by['firstname'] . ' ' . $created_by['lastname'] : 'N/A';
			$result['modified_by_name'] = ($modified_by) ? $modified_by['firstname'] . ' ' . $modified_by['lastname'] : 'N/A';

			if ($result['exp_leveloverride'])
				$result['experience'] = $result['exp_leveloverride'];
			else
			{
				$exps = array(0);

				if ($result['nplots'] > $survey['exp_numplots'])
					$exps[] = $survey['exp_numplots'];

				if (Models\Roles::in_role($member_id, 'psc-certified'))
					$exps[] = $survey['exp_cert_grants'];

				$result['experience'] = max($exps);
			}
		}

		return $result;

	}

	static function survey_totals($survey_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		if ($survey_id)
		{
			$sql = "SELECT *, plot_count-new_count-known_count-maybe_count-rfi_count-noise_count AS ungraded_count FROM psrsearch_surveys_total_rollup WHERE survey_id=?";
			$db->prepare($sql)->bind( array($survey_id) );
		}
		else
		{
			$sql = "SELECT *, plot_count-new_count-known_count-maybe_count-rfi_count-noise_count AS ungraded_count FROM psrsearch_surveys_total_rollup;";
			$db->prepare($sql)->bind();
		}

		$result = $db->loadAssocList();

		if (!$result)
		{
			return array();
		}

		if ($survey_id)
		{
			return $result[0];
		}

		return $result;
	}

	static function survey_member_update($survey_id, $member_id, $survey_member, $modified_by = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$set = array();
		$binds = array();

		if (isset($survey_member['member']))
		{
			$set[] .= 'member=?';
			$binds[] = $survey_member['member'];
		}

		if (isset($survey_member['manager']))
		{
			$set[] = 'manager=?';
			$binds[] = $survey_member['manager'];
		}

		if (isset($survey_member['exp_leveloverride']))
		{
			$set[] = 'exp_leveloverride=?';
			$binds[] = $survey_member['exp_leveloverride'];
		}

		if ($set)
		{
			$set = implode(',', $set);

			$sql = "UPDATE psrsearch_surveys_members SET $set, modified=NOW(), modified_by=? WHERE survey_id=? AND member_id=? LIMIT 1";

			$binds[] = $modified_by;
			$binds[] = $survey_id;
			$binds[] = $member_id;
		}

		$db->prepare($sql)->bind( $binds );
		$db->execute();

		return true;
	}

	/*	
	static function survey_members_experience_update($survey_id, $member_id = 0)
	{
		$db = Models\Database::getPsrsearchDBO();

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			return false;
		}

		//  
		//	Update Default Experience 
		//
		//	Apply exp_default to all survey members with NULL experience
		//

		$sql = 'UPDATE psrsearch_surveys_members AS sm, psrsearch_surveys AS s ' . 
				'SET sm.experience=s.exp_default ' .
				'WHERE sm.survey_id=s.survey_id ' . 
					'AND sm.experience IS NULL ' . 
					'AND s.survey_id=? ' . 
					'AND sm.member_id';

		$sql .= ($member_id == 0) ? '>?' : '=?';

		$db->prepare($sql)->bind( array($survey_id, $member_id) );
		$db->execute();

		// 	
		//	Update experience for being in certified role 
		//
		//	If survey member has psc-certified role then grant them experience level exp_cert_grants if it is greater than their current experience level
		//

		$sql = 'UPDATE psrsearch_surveys_members AS sm, psrsearch_surveys AS s, psrsearch_members_roles AS mr ' . 
				'SET sm.experience=s.exp_cert_grants ' .
				'WHERE sm.survey_id=s.survey_id ' . 
					'AND mr.member_id=sm.member_id ' . 
					'AND mr.role="psc-certified" ' . 
					'AND s.exp_cert_grants>sm.experience ' . 
					'AND s.survey_id=? ' .
					'AND sm.member_id';

		$sql .= ($member_id == 0) ? '>?' : '=?';

		$db->prepare($sql)->bind( array($survey_id, $member_id) );
		$db->execute();
				
		// 	
		//	Update experience for having plotted exp_numplots plots
		//
		//	If survey member has graded exp_numplots plots then grant them experience level exp_numplots_grants if it is greater than their current experience level
		//

		$cond = ($member_id == 0) ? '>?' : '=?';

		$sql = 'UPDATE psrsearch_surveys_members AS sm, psrsearch_surveys AS s ' . 
				'SET sm.experience=s.exp_numplots_grants ' . 
				'WHERE s.exp_numplots_grants>sm.experience ' . 
					'AND s.survey_id=? ' . 
					'AND sm.member_id IN ( ' .
						'SELECT member_id ' . 
							'FROM ' . 
								'(SELECT vp.member_id, s.exp_numplots ' . 
									'FROM psrsearch_surveys_members AS sm, psrsearch_viewed_plots AS vp,  psrsearch_surveys AS s ' . 
										'WHERE sm.member_id' . $cond . ' ' . 
											'AND s.survey_id=? ' . 
											'AND vp.survey_id=s.survey_id ' . 
											'AND vp.member_id=sm.member_id ' .
											'GROUP BY vp.member_id ' . 
											'HAVING count(vp.plot_id)>=s.exp_numplots) AS m' .
								')';
		//die($sql);
		$db->prepare($sql)->bind( array($survey_id, $member_id, $survey_id) );
		$db->execute();
	}
	*/

	static function check_team_access($survey_id, $team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT id FROM psrsearch_surveys_teams WHERE survey_id=? AND team_id=?;";

		$db->prepare($sql)->bind( array($survey_id, $team_id) );

		$result = $db->loadColumn();

		if ($result)
			return true;

		return false;
	}

	static function grant_team_access($survey_id, $team_id, $actor_id = 0)
	{
		if (self::check_team_access($survey_id, $team_id))
		{
			return true;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_surveys_teams (id, survey_id, team_id, created, created_by, modified, modified_by) VALUE (NULL, ?, ?, NOW(), ?, NOW(), ?);";

		$db->prepare($sql)->bind( array($survey_id, $team_id, $actor_id, $actor_id) );

		$db->execute();

		self::reconcile_teammember_access($survey_id, $team_id);

		return true;
	}

	static function revoke_team_access($survey_id, $team_id)
	{
		if (!self::check_team_access($survey_id, $team_id))
		{
			return true;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "DELETE FROM psrsearch_surveys_teams WHERE survey_id=? AND team_id=?;";

		$db->prepare($sql)->bind( array($survey_id, $team_id) );

		$db->execute();

		self::reconcile_teammember_access($survey_id, $team_id);

		return true;
	}

	static function reconcile_teammember_access($survey_id = null, $team_id = null, $member_id = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		// Reconcile: Missing survey membership based on team memberships

		$sql = "INSERT INTO psrsearch_surveys_members (id, survey_id, member_id, team_member, modified, modified_by, created, created_by) 
			(SELECT NULL, st.survey_id,tm.member_id,SUM(tm.member=1)>0 AS team_member ,NOW(), 0, NOW(), 0
				FROM psrsearch_surveys_teams AS st, 
					psrsearch_teams_members AS tm 
				WHERE st.team_id=tm.team_id ";

		$binds = array();

		if ($survey_id)
		{
			$sql .= ' AND st.survey_id=? ';
			$binds[] = $survey_id;
		}

		if ($team_id)
		{
			$sql .= ' AND tm.team_id=? ';
			$binds[] = $team_id;
		}

		if ($member_id)
		{
			$sql .= ' AND tm.member_id=? ';
			$binds[] = $member_id;
		}

		$sql .= " GROUP BY st.survey_id, tm.member_id) 
			ON DUPLICATE KEY UPDATE team_member=team_member>0, modified=NOW(), modified_by=0;";

		$db->prepare($sql)->bind( $binds )->execute();

		// Reconcile: Update team count (how many teams member belong to which grant access to survey)

		$sql = "UPDATE psrsearch_surveys_members AS sm1 
			JOIN 
				(SELECT sm.survey_id,sm.member_id,SUM(tm.member=1) AS team_member 
				FROM psrsearch_surveys_members AS sm, 
					psrsearch_surveys_teams AS st, 
					psrsearch_teams_members AS tm 
				WHERE st.team_id=tm.team_id AND st.survey_id=sm.survey_id AND tm.member_id=sm.member_id ";


		$binds = array();

		if ($survey_id)
		{
			$sql .= ' AND sm.survey_id=?';
			$binds[] = $survey_id;
		}

		if ($team_id)
		{
			$sql .= ' AND tm.team_id=?';
			$binds[] = $team_id;
		}

		if ($member_id)
		{
			$sql .= ' AND tm.member_id=?';
			$binds[] = $member_id;
		}

		$sql .= " GROUP BY sm.survey_id, sm.member_id) AS sm2 
			ON sm1.survey_id=sm2.survey_id AND sm1.member_id=sm2.member_id 
			SET sm1.team_member=sm2.team_member>0, modified=NOW(), modified_by=0 
			WHERE sm1.team_member<>COALESCE(sm2.team_member,0);";


		$db->prepare($sql)->bind( $binds )->execute();
	}

	function surveys_teams($survey_id, $team_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT s.*, t.*,s.alias as survey_alias,t.alias as team_alias,s.description as survey_description, t.description as team_description FROM psrsearch_surveys AS s, psrsearch_teams AS t, psrsearch_surveys_teams AS st WHERE st.team_id=t.team_id AND st.survey_id=s.survey_id ";

		$binds = array();

		if ($survey_id)
		{
			$sql .= " AND s.survey_id=? ";
			$binds[] = $survey_id;
		}

		if ($team_id)
		{
			$sql .= " AND t.team_id=? ";
			$binds[] = $team_id;
		}

		$db->prepare($sql)->bind( $binds );

		$result = $db->loadAssocList();

		return $result;
	}

	static function is_a($member_id, $roles)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (!is_array($roles) && !empty($roles))
		{
			$roles = array($roles);
		}

		$sql = "SELECT COUNT(*) FROM psrsearch_surveys_members AS s WHERE (0=1 ";

		if (in_array('member', $roles))
		{
			$sql .= "OR s.member=1 ";
		}
		if (in_array('team_member', $roles))
		{
			$sql .= "OR s.team_member=1 ";
		}
		if (in_array('manager', $roles))
		{
			$sql .= "OR s.manager=1 ";
		}
		if (in_array('owner', $roles))
		{
			$sql .= "OR s.owner=1 ";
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

}
