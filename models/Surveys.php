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

	static function survey($survey)
	{
		$db = Models\Database::getPsrsearchDBO();

    	if (is_int($survey) || ctype_digit(strval($survey)))
		{
			$sql = "SELECT * FROM psrsearch_surveys WHERE id = ?;";

			$db->prepare($sql)->bind( array( intval($survey) ) );
		}
		else
		{
			$sql = "SELECT * FROM psrsearch_surveys WHERE alias = ?;";

			$db->prepare($sql)->bind( array( strval($survey) ) );
		}

        return $db->loadAssocList()[0];
	}


	static function isAllowed($member_id, $survey_id, $action)
	{
		$acl = self::acl($survey_id, $member_id);
		
		if (!$acl)
		{
			return false;
		}

		if ($action = 'read' && ($acl['member'] || $acl['manager']))
		{
			return true;
		}

		if (in_array($action, array('create','update','delete')) && $acl['manager'])
		{
			return true;
		}

		return false;
	}

	static function acl($survey_id, $member_id = null)
	{
		$db = Models\Database::getPsrsearchDBO();

		if (($survey_id === null) && ($member_id === null))
		{
        	$sql = "SELECT sm.*,m.firstname,m.lastname,m.email FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id";
	        $db->prepare($sql);
			$result = $db->loadAssocList();
		}
		else if ($member_id === null)
		{
        	$sql = "SELECT sm.*,m.firstname,m.lastname,m.email FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id AND survey_id=?";
	        $db->prepare($sql)->bind( array($survey_id) );
			$result = $db->loadAssocList();
		}
		else if ($survey_id === null)
		{
        	$sql = "SELECT sm.*,m.firstname,m.lastname,m.email,s.alias,s.title FROM psrsearch_surveys_members AS sm, psrsearch_members AS m, psrsearch_surveys AS s where sm.member_id=m.member_id AND sm.member_id=? AND sm.survey_id=s.survey_id";
	        $db->prepare($sql)->bind( array($member_id) );
			$result = $db->loadAssocList();

		}
		else if (($survey_id == 0) || ($member_id == 0))
		{
			return false;
		}
		else
		{
        	$sql = "SELECT sm.*,m.firstname,m.lastname,m.email,s.alias FROM psrsearch_surveys_members AS sm, psrsearch_members AS m, psrsearch_surveys AS s where sm.survey_id=?  AND sm.member_id=? AND sm.survey_id=s.survey_id";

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


	
    static function set_member_experience($survey, $member_id, $experience)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members SET experience=? WHERE survery_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($experience, $survey_id, $member_id));

		$db->execute();
		}

	static function grant_manager_access($survey_id, $member_id)
		{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_surveys_members (id, survey_id, member_id, manager, member, experience, created, created_by, modified, modified_by) VALUE (NULL,?,?,1,0,0,NOW(),0,NOW(),0) " . 
				"ON DUPLICATE KEY UPDATE manager=1";

	        $db->prepare($sql)->bind( array($survey_id, $member_id) );

		$db->execute();
			}

	static function revoke_manager_access($survey_id, $member_id)
			{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members SET manager=0 WHERE survey_id=? AND member_id=?";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();

		$sql = "DELETE FROM psrsearch_surveys_members WHERE survey_id=? AND member_id=? AND member=0 AND manager=0";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();
	}

	static function revoke_member_access($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_members SET member=0 WHERE survey_id=? AND member_id=?";
		
		$db->prepare($sql)->bind( array($survey_id, $member_id));
					
		$db->execute();

		$sql = "DELETE FROM psrsearch_surveys_members WHERE survey_id=? AND member_id=? AND member=0 AND manager=0";

		$db->prepare($sql)->bind( array($survey_id, $member_id));

		$db->execute();
	}

	static function grant_member_access($survey_id, $member_id)
		{
		$db = Models\Database::getPsrsearchDBO();
	
		$sql = "INSERT INTO psrsearch_surveys_members (id, survey_id, member_id, manager, member, experience, created, created_by, modified, modified_by) VALUE (NULL,?,?,0,1,0,NOW(),0,NOW(),0) " . 
					"ON DUPLICATE KEY UPDATE member=1";
	
		$db->prepare($sql)->bind( array($survey_id, $member_id));
	
		$db->execute();
		}

	static function cancel_request($survey_id, $member_id)
		{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_requests set modified=NOW(),modified_by=0, state=0, action='cancelled' WHERE survey_id=? AND member_id=? AND state=1";
		$db->prepare($sql)->bind( array($req_id) );
		$db->execute();
		}

	static function accept_request($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "UPDATE psrsearch_surveys_requests set modified=NOW(),modified_by=0, state=0, action='accepted' WHERE survey_id=? AND member_id=? AND state=1";
		$db->prepare($sql)->bind( array($survey_id, $member_id) );
		$db->execute();

	}
	
	static function make_request($survey_id, $member_id, $comment)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_surveys_requests (id, survey_id, member_id, comment, created, created_by, modified, modified_by, state, action) VALUES (NULL, ?, ?, ?, NOW(), ?, NOW(), ?, 1, NULL)";

		$db->prepare($sql)->bind( array($survey_id, $member_id, $comment, $member_id, $member_id) );

		$db->execute();

		$id = $db->insertid();

		if ($id < 1)
		{
			return false;
		}

		return $id;
	}

	static function get_pending_request($survey_id, $member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_surveys_requests WHERE survey_id = ? AND member_id = ? AND state != 0";
		$db->prepare($sql)->bind( array($survey_id, $member_id));
		$result = $db->loadAssocList();

		if (is_array($result) && count($result) > 0)
		{
			$result = $result[0];
		}
		else
		{
			$result = false;
	}

        return $result;
	}

	static function get_pending_requests($survey_id)
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT * FROM psrsearch_surveys_requests WHERE survey_id = ? AND state != 0";
	    $db->prepare($sql)->bind( array($survey_id) );
		$result = $db->loadAssocList();

		return $result;
	}

	static function create_survey($alias, $name, $description)
	{
		if ($alias != strtolower($alias))
		{
			return false;
		}

		if ($name == '')
		{
			return false;
		}

		if ($description == '')
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

		$sql = "INSERT INTO psrsearch_surveys (alias,title,description) VALUE (?,?,?)";

		$db->prepare($sql)->bind( array($alias,$name,$description));

		$db->execute();

		return true;
	}

	static function update($survey_id, $survey)
	{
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

		if (isset($survey['public']))
		{
			$set_clause .= ',public=?';
			$prepared_values[] = ($survey['public'] == 1);
		}

		if (isset($survey['hidden']))
		{
			$set_clause .= ',hidden=?';
			$prepared_values[] = ($survey['hidden'] == 1);
	}

		if (isset($survey['archived']))
	{
			$set_clause .= ',archived=?';
			$prepared_values[] = ($survey['archived'] == 1);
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
}

