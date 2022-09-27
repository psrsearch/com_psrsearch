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

include_once Component::path('com_forum') . DS . 'models' . DS . 'manager.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'FinishedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Requests.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

use Components\Forum\Models\Manager;
use Components\Forum\Models\Section;
use Components\Forum\Models\Category;


class Surveys extends Base
{
	function execute()
	{
		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');

		parent::execute();
	}

	function browseTask()
	{
		$surveys = Models\Surveys::all();

		Pathway::append('Browse', "/psrsearch/surveys/browse");

		$this->view
			->setLayout('browse')
			->set('surveys', $surveys)
			->display();
	}

	function displayTask()
	{
		$member = Models\Members::member($this->member_id);

		Pathway::append('My Surveys', "/psrsearch/surveys/");

		$surveys = Models\Surveys::acl($survey_id = null, $member_id = $this->member_id);

		$this->view
			->setLayout('display')
			->set('first_name', $member['lastname'])
			->set('last_name', $member['lastname'])
			->set('member_type', $member['member_type'])
			->set('surveys', $surveys)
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

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'update'))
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
			$discoverability = Request::getInt('discoverability', null);
			$join_policy = Request::getInt('join_policy', null);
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
			else if (!in_array($discoverability, array(0,1)))
			{
				$this->setError('Invaliad discoverability specified');
			}
			else if ( !in_array($join_policy, array(0,1,2,3,4)))
			{
				$this->setError('Invaliad join policy specified');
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
			$survey['discoverability'] = $discoverability;
			$survey['join_policy'] = $join_policy;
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
				Models\Surveys::accept_surveymember_request($survey['survey_id'], $approve);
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

		Models\Surveys::survey_members_experience_update($survey['survey_id']);


		$acl = Models\Surveys::acl($survey['survey_id']);
		$requests = Models\Surveys::pending_surveymember_requests($survey['survey_id']);

		$this->view
			->set('acl', $acl)
			->set('requests', $requests)
			->set('survey', $survey)
			->setLayout('manage')
			->display();
	}

	function manageMemberTask()
	{
		$survey_alias = Request::getCmd('survey', null);
		$member_id = Request::getInt('member_id', null);

		$survey = Models\Surveys::survey($survey_alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		$survey_member = Models\Surveys::survey_member($survey['survey_id'], $member_id);

		if (!$survey_member)
		{
			App::abort(404, 'Not Found');
		}

		if (Request::getMethod() == 'POST')
		{
			$action = Request::getCmd('action', null);

			if ($action == 'cancel')
			{
				App::redirect('/psrsearch/surveys/' . $survey_alias . '/manage');
			}
			else if ($action == 'submit')
			{
				$member = Request::getInt('member', 0);
				$manager = Request::getInt('manager', 0);
				$experience = Request::getInt('experience', null);

				if (!in_array($member, array(0,1)))
				{
					App::abort(404, 'Not Found');
				}

				if (!in_array($manager, array(0,1)))
				{
					App::abort(404, 'Not Found');
				}

				if (!in_array($experience, array(0,1,2,3,4,5)))
				{
					App::abort(404, 'Not Found');
				}
				
				$survey_member['member'] = $member;
				$survey_member['manager'] = $manager;
				$survey_member['experience'] = $experience;

				Models\Surveys::survey_member_update($survey['survey_id'], $member_id, $survey_member,$this->member_id);

				App::redirect('/psrsearch/surveys/' . $survey_alias . '/manage');
			}
			else
			{
				App::abort(404, 'Not Found');
			}


		}

		Pathway::append($survey['alias'], 'index.php?option=com_psrsearch&controller=surveys&survey=' . $survey['alias']);
		Pathway::append("Manage Members", 'index.php?option=com_psrsearch&controller=surveys&alias=' . $survey['alias'] . '&task=manage');
		Pathway::append($survey_member['firstname'] . ' ' . $survey_member['lastname'], 'index.php?option=com_psrsearch&controller=surveys&alias=' . $survey['alias'] . '&task=manageMember');

		$this->view
			->set('survey', $survey)
			->set('member', $survey_member)
			->set('roles', array())
			->setLayout('member')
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
			$action = Request::getCmd('action',null);
			$alias = Request::getCmd('alias', null);
			$name = Request::getVar('title', null);
			$description = Request::getVar('description', null);

			if ($action == 'cancel')
			{
				App::redirect('/psrsearch/surveys');
			}
			else if ($action == 'request')
			{
				$comment = Request::getVar('comment', null);

				Models\Requests::make_request('role','survey-creator',null,$this->member_id,$comment);

				App::redirect('/psrsearch/surveys');

			}
			else if ($action == 'cancel-request')
			{
				Models\Requests::cancel_request('role','survey-creator',null,$this->member_id);

				App::redirect('/psrsearch/surveys');

			}
			else if ($action == 'create')
			{
				if ($alias == null || $name == null || $description == null)
				{
					$this->setError('You must enter something for every field');
				}
				else
				{
					$survey_id = Models\Surveys::create_survey($alias, $name, $description);
					
					if (!$survey_id)
					{
						$this->setError('Unable to create specified survey');
					}
					else
					{
						Models\Surveys::grant_manager_access($survey_id, $this->member_id);
						Models\Surveys::grant_member_access($survey_id, $this->member_id);

						$forum = new Manager('psrsearch', 0);

						$fields = array();
						$fields['id'] = '';
						$fields['scope'] = $forum->get('scope');
						$fields['scope_id'] = $forum->get('scope_id');
						$fields['access'] = '1';
						$fields['state'] = '1';
						$fields['title'] = 'Survey: ' . trim($name);
						$fields['alias'] = 'survey-' . trim(strtolower($alias));
				
						$fields = array_map('trim', $fields);
				
						// Instantiate a new table row and bind the incoming data
						$section = Section::oneOrNew($fields['id'])->set($fields);
				
						// Check for alias duplicates
						if (!$section->isUnique())
						{
							Notify::error(Lang::txt('COM_FORUM_ERROR_SECTION_ALREADY_EXISTS'));
						}
				
						// Store new content
						if (!$section->save())
						{
							Notify::error($section->getError());
						}
				
						// Log activity
						Event::trigger('system.logActivity', [
							'activity' => [
								'action'      => ($fields['id'] ? 'updated' : 'created'),
								'scope'       => 'forum.section',
								'scope_id'    => $section->get('id'),
								'description' => Lang::txt('COM_FORUM_ACTIVITY_SECTION_' . ($fields['id'] ? 'UPDATED' : 'CREATED'), '<a href="' . Route::url('index.php?option=' . $this->_option . "&controller=forum") . '">' . $section->get('title') . '</a>'),
								'details'     => array(
									'title' => $section->get('title'),
									'url'   => Route::url('index.php?option=com_psrsearch&controller=forum')
								)
							],
							'recipients' => array(
								['forum.site', 1],
								['forum.section', $section->get('id')],
								['user', $section->get('created_by')]
							)
						]);
				
						$fields = array();
						$fields['id'] = '';
						$fields['state'] = 1;
						$fields['scope'] = $forum->get('scope');
						$fields['scope_id'] = $forum->get('scope_id');
						$fields['alias'] = 'plots';
						$fields['title'] = 'Plots Discussion';
						$fields['section_id'] = $section->get('id');
						$fields['description'] = 'Discuss individual survey plots';
				
						$fields = array_map('trim', $fields);
				
						// Instantiate a category
						$category = Category::oneOrNew($fields['id'])->set($fields);
				
						// Check for alias duplicates
						if (!$category->isUnique())
						{
							Notify::error(Lang::txt('COM_FORUM_ERROR_CATEGORY_ALREADY_EXISTS'));
						}
				
						// Store new content
						if (!$category->save())
						{
							Notify::error($category->getError());
						}
				
						// Log activity
						Event::trigger('system.logActivity', [
							'activity' => [
								'action'      => ($fields['id'] ? 'updated' : 'created'),
								'scope'       => 'forum.category',
								'scope_id'    => $category->get('id'),
								'description' => Lang::txt('COM_FORUM_ACTIVITY_CATEGORY_' . ($fields['id'] ? 'UPDATED' : 'CREATED'), '<a href="' . Route::url('index.php?option=' . $this->_option . "&controller=forum") . '">' . $category->get('title') . '</a>'),
								'details'     => array(
									'title' => $category->get('title'),
									'url'   => Route::url('index.php?option=' . $this->_option . "&controller=forum")
								)
							],
							'recipients' => array(
								['forum.site', 1],
								['forum.section', $category->get('section_id')],
								['user', $category->get('created_by')]
							)
						]);

						App::redirect('/psrsearch/surveys/' . $alias);
					}
				}
	
			}
			else
			{
				App::redirect(404, 'Not Found');
			}

		}

		Pathway::append("Create", 'index.php?option=com_psrsearch&controller=surveys&task=create');

		$pending_sc_requests = Models\Requests::pending_requests('role','survey-creator',null,$this->member_id);

		$this->view
			->set('is_survey_manager', $is_survey_manager)
			->set('pending_sc_requests', $pending_sc_requests)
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
			$comment = Request::getVar('comment', null);

			$req_id = Models\Requests::make_request('survey','member',$survey['survey_id'], $this->member_id, $comment);

			if ($survey['join_policy'] == 0) /* open survey */
			{
				Models\Requests::accept_request('survey','member',$survey['survey_id'],$this->member_id);
				Models\Surveys::grant_member_access($survey['survey_id'],$this->member_id);
			}

			App::redirect("/psrsearch/surveys/" . $survey['alias']);
		}
		else if (Request::getMethod() == 'GET')
		{
			$myacl = Models\Surveys::acl($survey['survey_id'], $this->member_id);
			$myrequest = Models\Requests::pending_requests('survey','member',$survey['survey_id'], $this->member_id);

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

		Models\Requests::cancel_request('survey','member', $survey['survey_id'],  $this->member_id);

		App::redirect("/psrsearch/surveys/" . $survey['alias']);
	}

	function leaveTask()
	{
		$survey_alias = Request::getCmd('survey', NULL);

		$survey = Models\Surveys::survey($survey_alias);

		Models\Surveys::leave($survey['survey_id'], $this->member_id);

		App::redirect("/psrsearch/surveys/" . $survey['alias']);
	}

	function surveyTask()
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
		$admin = User::authorise('core.admin', 'com_psrsearch.component') || User::authorise('core.manage', 'com_psrsearch.component');

		Pathway::append($survey['alias']);

		$myacl = Models\Surveys::acl($survey['survey_id'], $this->member_id);
		$myrequest = Models\Requests::pending_requests('survey', 'member', $survey['survey_id'], $this->member_id);

		$num_plots_reviewed = Models\FinishedPlots::finished_plots_count($survey['survey_id']);
		$num_new = Models\FinishedPlots::finished_plots_new_count($survey['survey_id']);
		$num_known = Models\FinishedPlots::finished_plots_known_count($survey['survey_id']);
		$num_rfi = Models\FinishedPlots::finished_plots_rfi_count($survey['survey_id']);
		$num_noise = Models\FinishedPlots::finished_plots_noise_count($survey['survey_id']);

		$this->view
			->set('admin', $admin)
			->set('member_id', $this->member_id)
			->set('myacl', $myacl)
			->set('myrequest', $myrequest)
			->set('survey', $survey)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_new', $num_new)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('num_noise', $num_noise)
			->setLayout('survey')
			->display();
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

	public function reloadTask()
	{
		$survey_alias = Request::getCmd('survey', NULL);
		$survey = Models\Surveys::survey($survey_alias);

		Pathway::append($survey_alias, 'index.php?option=com_psrsearch&controller=surveys&survey='.$survey_alias);
		Pathway::append('Reload Cache', 'index.php?option=com_psrsearch&controller=surveys&survey='.$survey_alias.'&task=reload');

		Models\Plots::stage_unfinished_plots($survey['survey_id'],20000);
		
		App::redirect('/psrsearch/surveys/' . $survey_alias);
	}

}
