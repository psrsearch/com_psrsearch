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

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'FinishedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Surveys extends Base
{
	function execute()
	{
		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');

		parent::execute();
	}
	function surveysTask()
	{
		/*
			/psrsearch/surveys

			List all surveys and their basic plot stats. 
			Each survey name links to survey dashboard
			Stats link to survey plots view
		*/

		$surveys = Models\Surveys::all();

		$this->view
			->set('surveys', $surveys)
			->setLayout('surveys')
			->display();

	}

	function editTask()
	{
		$alias = Request::getCmd('survey', null);

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::acl_check($survey['survey_id'], $this->member_id, 'update'))
		{
			App::abort(403, 'Forbidden');
		}

		Pathway::append($survey['alias'], 'index.php?option=com_psrsearch&controller=surveys&survey=' . $survey['alias']);
		Pathway::append("Edit", 'index.php?option=com_psrsearch&controller=surveys&alias=' . $survey['alias'] . '&task=edit');

		if ( Request::getMethod() == 'POST')
		{
			$alias = Request::getCmd('alias', null);
			$title = Request::getVar('title', null);
			$description = Request::getVar('description', null);
			$mode = Request::getCmd('mode', null);
			$hidden = Request::getInt('hidden', null);
			$archived = Request::getInt('archived', null);
			$cert_required = Request::getInt('cert_required', null);
			$exp_default = Request::getInt('exp_default', null);
			$exp_numplots = Request::getInt('exp_numplots', null);
			$exp_numplots_grants = Request::getInt('exp_numplots_grants', null);
			$exp_cert_grants = Request::getInt('exp_cert_grants', null);
			$exp_teamleader_grants = Request::getInt('exp_teamleader_grants', null);
			$exp_periodicity = Request::getInt('exp_periodicity', null);
			$exp_singlepulse = Request::getInt('exp_singlepulse', null);
			$exp_expertview = Request::getInt('exp_expertview', null);

			if ($alias === null || $alias == '')
			{
				$this->setError('Invaliad survey alias specified');
			}
			else if ($title === null || $title == '')
			{
				$this->setError('Invaliad survey title specified');
			}
			else if ($description === null || $description == '')
			{
				$this->setError('Invaliad survey description specified');
			}
			else if ($mode != 'public' && $mode != 'private')
			{
				$this->setError('Invaliad permission model specified');
			}
			else if ( $archived != 1 and $archived != null)
			{
				$this->setError('Invaliad archive option specified');
			}
			else if ( $hidden != 1 and $hidden != null)
			{
				$this->setError('Invaliad hidden option specified');
			}
			else if ( $cert_required != 1 and $cert_required != null)
			{
				$this->setError('Invaliad hidden option specified');
			}
			else if ( !in_array($exp_default, array(0,1,2,3,4,5)))
			{
				$this->setError('Invaliad default experience level specified');
			}
			else if ( !in_array($exp_cert_grants, array(0,1,2,3,4,5)))
			{
				$this->setError('Invaliad certification experience grant specified');
			}
			else if ( $exp_numplots === null || $exp_numplots < 0 )
			{
				$this->setError('Invaliad experience grading count specified');
			}
			else if ( !in_array($exp_numplots_grants, array(0,1,2,3,4,5)))
			{
				$this->setError('Invaliad grading experience grant specified');
			}
			else if ( !in_array($exp_teamleader_grants, array(0,1,2,3,4,5)))
			{
				$this->setError('Invaliad team leader grant limit specified');
			}
			else if ( !in_array($exp_periodicity, array(0,1,2,3,4,5)))
			{
				$this->setError('Invaliad periodicity experience requirement');
			}
			else if ( !in_array($exp_singlepulse, array(0,1,2,3,4,5)))
			{
				$this->setError('Invaliad single pulse experience requirement');
			}
			else if ( !in_array($exp_expertview, array(0,1,2,3,4,5)))
			{
				$this->setError('Invaliad expert view experience requirement');
			}
			
			$survey['alias'] = $alias;
			$survey['title'] = $title;
			$survey['description'] = $description;
			$survey['public'] = ($mode == 'public');
			$survey['archived'] = ($archived == 1);
			$survey['hidden'] = ($hidden == 1);
			$survey['cert_required'] = ($cert_required == 1);
			$survey['exp_default'] = $exp_default;
			$survey['exp_cert_grants'] = $exp_cert_grants;
			$survey['exp_numplots'] = $exp_numplots;
			$survey['exp_numplots_grants'] = $exp_numplots_grants;
			$survey['exp_teamleader_grants'] = $exp_teamleader_grants;
			$survey['exp_periodicity'] = $exp_periodicity;
			$survey['exp_singlepulse'] = $exp_singlepulse;
			$survey['exp_expertview'] = $exp_expertview;

			$result = Models\Surveys::update($survey['survey_id'], $survey);

			if (!$result)
			{
				$this->setError('Unable to save survey changes');
			}
			else
			{
				App::redirect("/psrsearch/surveys/" . $survey['alias']);
			}
		}

		$this->view
			->set('survey', $survey)
			->setError($this->getError())
			->setLayout('edit')
			->display();
	}
		
	function manageTask()
	{
		$survey_alias = Request::getCmd('survey', null);

		$survey = Models\Surveys::survey($survey_alias);

		if (Request::getMethod() == 'POST')
		{
			$approve = Request::getCmd('approve', null);

			if ($approve)
			{
				Models\Surveys::grant_member_access($survey['survey_id'], $approve);
				Models\Surveys::accept_request($survey['survey_id'], $approve);
			}

			$promote = Request::getCmd('promote', null);

			if ($promote)
			{
				Models\Surveys::grant_manager_access($survey['survey_id'], $promote);
			}

			$demote = Request::getCmd('demote', null);

			if ($demote)
			{
				Models\Surveys::revoke_manager_access($survey['survey_id'], $demote);
			}

			$remove = Request::getCmd('remove', null);

			if ($remove)
			{
				Models\Surveys::revoke_member_access($survey['survey_id'], $remove);
			}

			$delete = Request::getCmd('delete', null);

			if ($delete)
			{
				die('Delete action');
			}
		}

		$acl = Models\Surveys::acl($survey['survey_id']);
		$requests = Models\Surveys::get_pending_requests($survey['survey_id']);

		$this->view
			->set('acl', $acl)
			->set('requests', $requests)
			->set('survey', $survey)
			->setLayout('manage')
			->display();
	}

	function manageAccessTask()
	{
		/*
			/psrsearch/surveys/manage/access/<survey_id>

			List Pending Access Grant Requests
				Accept / Reject [with note]

			List Current Access Grants
				Remove [with note]
		*/
	}

	function createTask()
	{
		$is_survey_manager = true;

		if (Request::getMethod() == 'POST')
		{
			$alias = Request::getCmd('alias', null);
			$name = Request::getVar('name', null);
			$description = Request::getVar('description', null);

			if ($alias == null || $name == null || $description == null)
			{
				$this->setError('You must enter something for every field');
			}
			else
			{
				$result = Models\Surveys::create($alias, $name, $description);

				if (!$result)
				{
					$this->setError('Unable to create specified survey');
				}
				else
				{
					App::redirect('/psrsearch/surveys/' . $alias);
				}
			}
		}

		$this->view
			->set('is_survey_manager', $is_survey_manager)
			->setError($this->getError())
			->setLayout('create')
			->display();

	}

	function requestTask()
	{
		$survey_alias = Request::getCmd('survey', NULL);
		$survey = Models\Surveys::survey($survey_alias);

		if (Request::getMethod() == 'POST')
		{
			$comment = Request::getVar('comment', NULL);

			$req_id = Models\Surveys::make_request($survey['survey_id'], $this->member_id, $comment);

			if ($survey['survey_access'] == 2)
			{
				Models\Surveys::accept_request($req_id);
			}

			App::redirect("/psrsearch/surveys/" . $survey['alias']);
		}
		else if (Request::getMethod() == 'GET')
		{
			$myacl = Models\Surveys::acl($survey['survey_id'], $this->member_id);
			$myrequest = Models\Surveys::get_pending_request($survey['survey_id'], $this->member_id);

			$this->view
				->set('myacl', $myacl)
				->set('myrequest', $myrequest)
				->set('survey', $survey)
				->setLayout('request')
				->display();
		}
	}

	function cancelTask()
	{
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		$req = Models\Surveys::find_request($survey['survey_id'], $this->member_id);

		Models\Surveys::cancel_request($req['id']);

		App::redirect("/psrsearch/surveys/" . $survey['alias']);
	}

	function leaveTask()
	{
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		Models\Surveys::leave($survey['survey_id'], $this->member_id);

		App::redirect("/psrsearch/surveys/" . $survey['alias']);
	}

	function dashboardTask()
	{
		/*
			/psrsearch/surveys/dashboard/<survey_id>

			If no access
				<Request Access>  [ Optional reason ]

			If access request pending

				Access Request Pending since {date}     [Resend Request]


			If have access

				Show standard plot summary
				Link individual stat to plots listing

				Link to drop access to survey?


				Tab to show team leaderboard?
				Tab to show individual leaderboard?
		*/
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		Pathway::append($survey['alias']);

		$myacl = Models\Surveys::acl($survey['survey_id'], $this->member_id);
		$myrequest = Models\Surveys::get_pending_request($survey['survey_id'], $this->member_id);

		$num_plots_reviewed = Models\FinishedPlots::finished_plots_count($survey['survey_id']);
		$num_new = Models\FinishedPlots::finished_plots_new_count($survey['survey_id']);
		$num_known = Models\FinishedPlots::finished_plots_known_count($survey['survey_id']);
		$num_rfi = Models\FinishedPlots::finished_plots_rfi_count($survey['survey_id']);
		$num_noise = Models\FinishedPlots::finished_plots_noise_count($survey['survey_id']);

		$this->view
			->set('myacl', $myacl)
			->set('myrequest', $myrequest)
			->set('survey', $survey)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_new', $num_new)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('num_noise', $num_noise)
			->setLayout('dashboard')
			->display();
	}

	function dashboardTeamLeaderboardTask()
	{
		/*
			/psrsearch/surveys/dashboard/teamleaderboard/<survey_id>

			Show team leaderboard for this survey

			Team name should link to /psrsearch/teams/<team_id>
			Stat links should link to /psrsearch/teams/plots/<filter>/<teamid>
		*/
	}

	function dashboardIndividualLeaderboardTask()
	{
		/*
			/psrsearch/surveys/dashboard/leaderboard/<survey_id>

			Show individual leaderboard for this survey

			Individual name should link to /psrsearch/dashboard/<member_id>
			Stat links should link to /psrsearch/activity/plots/<filter>/<member_id>
		*/
		
	}

	public function plots($type, $survey_id)
    {
		$survey = Models\Surveys::survey($survey_id);

		Pathway::append($survey['alias'], '/psrsearch/surveys/' . $survey['alias']);
		Pathway::append('Plots (' . $type . ')');

		$this->view
			->set('survey',$survey)
			->set('view', $type)
			->setLayout('plots')
			->display();
    }

	public function plotsTask()
    {
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);


		return self::plots('all', $survey['survey_id']);
    }

	public function bestTask()
    {
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		return self::plots('best', $survey['survey_id']);
    }

    public function knownpulsarsTask()
    {
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		return self::plots('known', $survey['survey_id']);
	}

    public function newpulsarsTask()
    {
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		return self::plots('new', $survey['survey_id']);
	}

    public function noiseTask()
    {
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		return self::plots('noise', $survey['survey_id']);
	}

	public function rfiTask()
    {
		$survey_alias = Request::getCmd('survey', NULL);

		Pathway::append($survey_alias, 'index.php?option=com_psrsearch&controller=surveys&survey='.$survey_alias);
		Pathway::append('RFI', 'index.php?option=com_psrsearch&controller=surveys&survey='.$survey_alias.'&task=rfi');


		$survey = Models\Surveys::survey($survey_alias);

		return self::plots('rfi', $survey['survey_id']);
	}

}
