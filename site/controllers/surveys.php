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
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Mail.php';
include_once 'base.php';

use Components\Forum\Models\Manager;
use Components\Forum\Models\Section;
use Components\Forum\Models\Category;

class Surveys extends Base
{
	public function browseTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view this list of surveys.');
		}

		$surveys = Models\Surveys::all();

		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
		Pathway::append('Browse', "/psrsearch/surveys/browse");

		$this->view
			->setLayout('browse')
			->set('surveys', $surveys)
			->display();
	}

	function defaultTask()
	{
		if ($this->mysurveys_acl)
		{
			App::redirect("/psrsearch/surveys/mysurveys");
		}
		else
		{
			App::redirect("/psrsearch/surveys/join");
		}
	}


	public function mysurveysTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view these surveys.');
		}

		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
		Pathway::append('My Surveys', "/psrsearch/surveys/mysurveys");

		$surveys = Models\Surveys::acl(null, $this->member_id);

		$this->view
			->setLayout('mysurveys')
			->set('first_name', $this->member['lastname'])
			->set('last_name', $this->member['lastname'])
			->set('member_type', $this->member['member_type'])
			->set('surveys', $surveys)
			->set('mysurveys_acl', $this->mysurveys_acl)
			->display();
	}

	public function editTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to edit this survey.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'manage') && !$this->admin)
		{
			Notify::error('You do not have permission to edit this survey (not a manager or the owner).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}

		if ( Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$forum = new Manager('psrsearch', 0);
			$section_alias =  'survey-' . trim(strtolower($survey['alias'])); 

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
			$grade_nmembers = Request::getInt('grade_nmembers', null);
			$grade_nteams = Request::getInt('grade_nteams', null);

			if ($alias === null || $alias == '')
			{
				Notify::error('Invaliad survey alias specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ($title === null || $title == '')
			{
				Notify::error('Invaliad survey title specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ($description === null || $description == '')
			{
				Notify::error('Invaliad survey description specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if (!in_array($discoverability, array(0,1)))
			{
				Notify::error('Invaliad discoverability specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($join_policy, array(0,1,2,3,4)))
			{
				Notify::error('Invaliad join policy specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( $cert_required != 1 and $cert_required != null)
			{
				Notify::error('Invaliad hidden option specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($exp_default, array(0,1,2,3,4,5)))
			{
				Notify::error('Invaliad default experience level specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($exp_cert_grants, array(0,1,2,3,4,5)))
			{
				Notify::error('Invaliad certification experience grant specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( $exp_numplots === null || $exp_numplots < 0 )
			{
				Notify::error('Invaliad experience grading count specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($exp_numplots_grants, array(0,1,2,3,4,5)))
			{
				Notify::error('Invaliad grading experience grant specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($exp_teamleader_grants, array(0,1,2,3,4,5)))
			{
				Notify::error('Invaliad team leader grant limit specified');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($exp_periodicity, array(0,1,2,3,4,5)))
			{
				Notify::error('Invaliad periodicity experience requirement');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($exp_singlepulse, array(0,1,2,3,4,5)))
			{
				Notify::error('Invaliad single pulse experience requirement');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( !in_array($exp_expertview, array(0,1,2,3,4,5)))
			{
				Notify::error('Invaliad expert view experience requirement');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( $grade_nmembers <= 0 || $grade_nmembers > 20 )
			{
				Notify::error('Invaliad number of graders required per plot');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ( $grade_nteams <= 0 || $grade_nteams > 20)
			{
				Notify::error('Invaliad number of teams required to grade plot');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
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
			$survey['grade_nteams'] = $grade_nteams;
			$survey['grade_nmembers'] = $grade_nmembers;

			$result = Models\Surveys::update($survey['survey_id'], $survey);

			if ($result)
			{
				$fields = array();
				$fields['title'] = 'Survey: ' . trim($title);
				$fields['alias'] = 'survey-' . trim(strtolower($alias));
		
				$fields = array_map('trim', $fields);
		
				$section = Section::all()
					->whereEquals('alias', $section_alias)
					->whereEquals('scope', $forum->get('scope'))
					->whereEquals('scope_id', $forum->get('scope_id'))
					->where('state', '!=', Section::STATE_DELETED)
					->row();

				if (!$section->get('id'))
				{
					Notify::error('Survey updated, however we couldn\'t find the corresponding forum');
				}
				else
				{
					$section->set($fields);

					if (!$section->save())
					{
						Notify::error('Survey updated, however we could\'t update the corresponding forum sections');
					}
					else
					{
						// Log activity
						Event::trigger('system.logActivity', [
							'activity' => [
								'action'      => 'updated',
								'scope'       => 'forum.section',
								'scope_id'    => $section->get('id'),
								'description' => Lang::txt('COM_FORUM_ACTIVITY_SECTION_UPDATED', '<a href="' . Route::url('index.php?option=' . $this->_option . "&controller=forum") . '">' . $section->get('title') . '</a>'),
								'details'     => array(
									'title' => $section->get('title'),
									'url'   => Route::url('index.php?option=com_psrsearch&controller=forum')
								)
							],
							'recipients' => array(
								['forum.site', 1],
								['forum.section', $section->get('id')],
								['user', $section->get('modified_by')]
							)
						]);
					}
				}
			}
		
			if (!$result)
			{
				Notify::error('Unable to save survey changes');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			App::redirect("/psrsearch/surveys/" . $survey['alias']);
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
			Pathway::append($survey['alias'], 'index.php?option=com_psrsearch&controller=surveys&survey=' . $survey['alias']);
			Pathway::append("Edit", 'index.php?option=com_psrsearch&controller=surveys&alias=' . $survey['alias'] . '&task=edit');
	
			$this->view
				->set('survey', $survey)
				->setError($this->getError())
				->setLayout('edit')
				->display();
			
			return;
		}

		App::abort(404, 'Not Found');
	}
		
	public function manageTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to manage this survey.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'manage') && !$this->admin)
		{
			Notify::error('You do not have permission to manage this survey (not a manager or the owner).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$approve = Request::getCmd('approve', null);

			if ($approve)
			{
				Models\Surveys::grant_member_access($survey['survey_id'], $approve);
				Models\Surveys::accept_surveymember_request($survey['survey_id'], $approve);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			$reject = Request::getCmd('reject', null);

			if ($reject)
			{
				Models\Surveys::revoke_member_access($survey['survey_id'], $reject);
				Models\Surveys::cancel_surveymember_request($survey['survey_id'], $reject);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			$promote = Request::getCmd('promote', null);

			if ($promote)
			{
				Models\Surveys::grant_manager_access($survey['survey_id'], $promote);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			// The survey owner outranks managers: a manager must not be able to
			// demote or remove the owner. Only the owner acting on themselves,
			// or an admin, may target the owner.
			$owner_id = Models\Surveys::owner($survey['survey_id']);

			$demote = Request::getCmd('demote', null);

			if ($demote)
			{
				if ($demote == $owner_id && $this->member_id != $owner_id && !$this->admin)
				{
					Notify::error('You do not have permission to demote the survey owner.');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}

				Models\Surveys::revoke_manager_access($survey['survey_id'], $demote);

				if ($demote == $this->member_id)
				{
					App::redirect('/psrsearch/surveys/' . $survey['alias']);
				}

				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			$remove = Request::getCmd('remove', null);

			if ($remove)
			{
				if ($remove == $owner_id && $this->member_id != $owner_id && !$this->admin)
				{
					Notify::error('You do not have permission to remove the survey owner.');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}

				Models\Surveys::revoke_member_access($survey['survey_id'], $remove);
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			App::abort(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');

			$acl = false;
			$requests = Models\Surveys::pending_surveymember_requests($survey['survey_id']);
			$surveys_teams_requests = Models\Requests::survey_requests(null, 'team_member', $survey['survey_id'], null, 1);

			$this->view
				->set('acl', $acl)
				->set('requests', $requests)
				->set('survey', $survey)
				->set('survey_id', $survey['survey_id'])
				->set('surveys_teams_requests', $surveys_teams_requests)
				->setLayout('manage')
				->display();

			return;
		}

		App::abort(404, 'Not Found');
	}

	public function memberTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to manage this survey member.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		$member_id = Request::getInt('member_id', null);

		if (!$member_id)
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
			Request::checkToken();

			if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'manage') && !$this->admin)
			{
				Notify::error('You do not have permission to manage members of this survey (not a manager or the owner).');
				App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
			}
	
			$action = Request::getCmd('action', null);

			if ($action == 'cancel')
			{
				App::redirect('/psrsearch/surveys/' . $survey_alias . '/manage');
			}
			else if ($action == 'submit')
			{
				$member = Request::getInt('member', 0);
				$manager = Request::getInt('manager', 0);
				$exp_leveloverride = Request::getInt('exp_leveloverride', null);

				if (!in_array($member, array(0,1)))
				{
					App::abort(404, 'Not Found');
				}

				if (!in_array($manager, array(0,1)))
				{
					App::abort(404, 'Not Found');
				}

				if (!in_array($exp_leveloverride, array(0,1,2,3,4,5)))
				{
					App::abort(404, 'Not Found');
				}
				
				$survey_member['member'] = $member;
				$survey_member['manager'] = $manager;
				$survey_member['exp_leveloverride'] = $exp_leveloverride;

				Models\Surveys::survey_member_update($survey['survey_id'], $member_id, $survey_member,$this->member_id);

				App::redirect('/psrsearch/surveys/' . $survey['alias'] . '/manage');
			}

			App::abort(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
			Pathway::append($survey['alias'], 'index.php?option=com_psrsearch&controller=surveys&survey=' . $survey['alias']);
			Pathway::append($survey_member['firstname'] . ' ' . $survey_member['lastname'], 'index.php?option=com_psrsearch&controller=surveys&alias=' . $survey['alias'] . '&task=manageMember');

			$num_plots_reviewed = Models\ViewedPlots::survey_viewed_plots_total($survey['survey_id'], $member_id);
			$num_known = Models\ViewedPlots::survey_viewed_plots_known_count($survey['survey_id'], $member_id);
			$num_rfi = Models\ViewedPlots::survey_viewed_plots_rfi($survey['survey_id'], $member_id);
			$num_noise = Models\ViewedPlots::survey_viewed_plots_noise($survey['survey_id'], $member_id);
			$num_maybe = Models\ViewedPlots::survey_viewed_plots_maybe($survey['survey_id'], $member_id);
			$num_newpulsar = Models\ViewedPlots::survey_viewed_plots_newpulsar($survey['survey_id'], $member_id);

			$viewed_data = Models\ViewedPlots::survey_total_viewed_plots_by_month($survey['survey_id'], $member_id);

			if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'manage') && !$this->admin)
			{
				$manager = false;
			}
			else
			{
				$manager = true;
			}

			if ($this->member_id == $member_id)
			{
				$self = true;
			}
			else
			{
				$self = false;
			}
	
			$this->view
				->setLayout('member')
				->set('survey', $survey)
				->set('member', $survey_member)
				->set('roles', array())
				//->set('member_type', $member['member_type'])
				->set('member_id', $member_id)
				//->set('firstname', $member['firstname'])
				//->set('lastname', $member['lastname'])
				//->set('email', $member['email'])
				//->set('last_activity_date', 'unknown')
				//->set('team_name', $team['team_name'])
				->set('survey_id', $survey['survey_id'])
				->set('num_plots_reviewed', $num_plots_reviewed)
				->set('num_known', $num_known)
				->set('num_rfi', $num_rfi)
				->set('num_maybe', $num_maybe)
				->set('num_noise', $num_noise)
				->set('num_newpulsar', $num_newpulsar)
				//->set('last_seen', $last_seen)
				//->set('certified', $certified)
				//->set('neoteric_level', $neoteric_level)
				//->set('legacy_level', $legacy_level)
				->set('manager', $manager)
				->set('self', $self)
				->set('viewed_data', $viewed_data)
				->display();
				
			return;
		}

		App::abort(404, 'Not Found');
	}

	public function createTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to create surveys.');
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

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

				Models\Requests::make_request('role', 'survey-creator', null, $this->member_id, $comment);

				App::redirect('/psrsearch/surveys');
			}
			else if ($action == 'cancel-request')
			{
				Models\Requests::cancel_request('role', 'survey-creator', null, $this->member_id);

				App::redirect('/psrsearch/surveys');
			}
			else if ($action == 'create')
			{
				if (!Models\Roles::in_role($this->member_id, 'survey-creator') && !$this->admin)
				{
					App::abort(403, 'You do not have permission to create surveys.');

				}
		
				if ($alias == null || $name == null || $description == null)
				{
					Notify::error('You must enter something for every field');
					App::redirect(Request::getString("REQUEST_URI", "", "server"));
				}
				else
				{
					$survey = array();
					$survey['alias'] = $alias;
					$survey['title'] = $name;
					$survey['description'] = $name;
					$survey['grade_nmembers'] = Request::getInt('grade_nmembers', 5);
					$survey['grade_nteams'] = Request::getInt('grade_nteams', 5);
					$survey['cert_required'] = Request::getInt('cert_required', 1);
					$survey['exp_default'] = Request::getInt('exp_default', 1);
					$survey['exp_numplots'] = Request::getInt('exp_numplots', 1000);
					$survey['exp_numplots_grants'] = Request::getInt('exp_numplots_grants', null);
					$survey['exp_cert_grants'] = Request::getInt('exp_cert_grants', null);
					$survey['exp_teamleader_grants'] = Request::getInt('exp_teamleader_grants', null);
					$survey['exp_periodicity]'] = Request::getInt('exp_periodicity', null);
					$survey['exp_singlepulse'] = Request::getInt('exp_singlepulse', null);
					$survey['exp_expertview'] = Request::getInt('exp_expertview', null);
					$survey['join_policy'] = Request::getInt('join_policy', null);
					$survey['discoverabiity'] = Request::getInt('discoverabiity', null);

					$survey_id = Models\Surveys::create_survey($survey);
					
					if (!$survey_id)
					{
						Notify::error('Unable to create specified survey');
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}
					else
					{
						Models\Surveys::grant_owner_access($survey_id, $this->member_id);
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
						$fields['title'] = 'Candidates Discussion';
						$fields['section_id'] = $section->get('id');
						$fields['description'] = 'Discuss individual survey candidates';
				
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

			App::redirect(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
			Pathway::append("Create", 'index.php?option=com_psrsearch&controller=surveys&task=create');

			$pending_sc_requests = Models\Requests::pending_requests('role','survey-creator',null,$this->member_id);

			$this->view
				->set('survey_creator', Models\Roles::in_role($this->member_id, 'survey-creator'))
				->set('admin', $this->admin)
				->set('pending_sc_requests', $pending_sc_requests)
				->setError($this->getError())
				->setLayout('create')
				->display();

			return;
		}

		App::abort(404,'Not Found');
	}

	public function requestTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to make survey requests.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$comment = Request::getVar('comment', null);

			$req_id = Models\Requests::make_request('survey', 'member', $survey['survey_id'], $this->member_id, $comment);

			if ($survey['join_policy'] == 0) /* open survey */
			{
				Models\Requests::accept_request('survey','member',$survey['survey_id'],$this->member_id);
				Models\Surveys::grant_member_access($survey['survey_id'],$this->member_id);
				Notify::success('You have been granted access to survey ' . $survey['survey_id']);
			}

			App::redirect("/psrsearch/surveys/" . $survey['alias']);
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
			
			$myacl = Models\Surveys::acl($survey['survey_id'], $this->member_id);
			$myrequest = Models\Requests::pending_requests('survey','member',$survey['survey_id'], $this->member_id);

			$this->view
				->set('myacl', $myacl)
				->set('myrequest', $myrequest)
				->set('survey', $survey)
				->setLayout('request')
				->display();
			
			return;
		}

		App::abort(404, 'Not Found');
	}

	public function cancelTask()
	{
		// State-changing: require POST + CSRF token so it can't be triggered
		// cross-site via <img>/GET.
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to cancel survey requests.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (Models\Requests::cancel_request('survey','member', $survey['survey_id'],  $this->member_id))
		{
			Notify::success('Your request to join survey ' . $survey['alias'] . ' has been cancelled.');
		}

		App::redirect("/psrsearch/surveys/" . $survey['alias']);
	}

	function leaveTask()
	{
		// State-changing: require POST + CSRF token so it can't be triggered
		// cross-site via <img>/GET.
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to leave this survey.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (Models\Surveys::revoke_member_access($survey['survey_id'], $this->member_id))
		{
			Notify::success('You have dropped your membership role to survey ' . $survey['alias']);
		}

		App::redirect("/psrsearch/surveys/" . $survey['alias']);
	}

	public function surveyTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view this survey.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);
			$role = Request::getCmd('role', null);
			$return = Request::getCmd('return', null);

			if (!in_array($role, array('member','manager','owner')))
			{
				App::abort(404, "Not Found");
			}
	
			if ($action == 'cancel' || $action == 'cancel_request')
			{
				Notify::success('Your request to join survey has been cancelled');
				Models\Surveys::cancel_survey_request($survey['survey_id'], $this->member_id, $role);

				if ($return)
				{
					$return = base64_decode($return);
				}
				else
				{
					$return = '/psrsearch/surveys/' . $survey['survey_id'];
				}

				App::redirect( $return );
			}

			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		

		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
		Pathway::append($survey['alias']);

		$myacl = Models\Surveys::acl($survey['survey_id'], $this->member_id);
		$myrequest = Models\Requests::pending_requests('survey', 'member', $survey['survey_id'], $this->member_id);

		if (0)
		{
			$num_plots_reviewed = Models\FinishedPlots::finished_plots_count($survey['survey_id']);
			$num_new = Models\FinishedPlots::finished_plots_new_count($survey['survey_id']);
			$num_known = Models\FinishedPlots::finished_plots_known_count($survey['survey_id']);
			$num_rfi = Models\FinishedPlots::finished_plots_rfi_count($survey['survey_id']);
			$num_noise = Models\FinishedPlots::finished_plots_noise_count($survey['survey_id']);
			$num_maybe = Models\FinishedPlots::finished_plots_maybe_count($survey['survey_id']);
		}

		$canManage = Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'manage') || $this->admin;
		$canGrade = Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'grade') || $this->admin;

		if ($canGrade && $survey["cert_required"] && 0)
		{
			$canGrade = false;
		}

		if (1)
		{
			$totals = Models\Surveys::survey_totals($survey['survey_id']);

			$num_plots_reviewed = $totals ? $totals['plot_count'] : 0;
			$num_new = $totals ? $totals['new_count'] : 0;
			$num_known = $totals ? $totals['known_count'] : 0;
			$num_rfi = $totals ? $totals['rfi_count'] : 0;
			$num_noise = $totals ? $totals['noise_count'] : 0;
			$num_maybe = $totals ? $totals['maybe_count'] : 0;
		}

		$this->view
			->set('canGrade', $canGrade)
			->set('canManage', $canManage)
			->set('member_id', $this->member_id)
			->set('myacl', $myacl)
			->set('myrequest', $myrequest)
			->set('survey', $survey)
			->set('num_plots_reviewed', $num_plots_reviewed)
			->set('num_new', $num_new)
			->set('num_known', $num_known)
			->set('num_rfi', $num_rfi)
			->set('num_noise', $num_noise)
			->set('num_maybe', $num_maybe)
			->set('num_ungraded', $totals['ungraded_count'])
			->set('roles', $this->roles)
			->setLayout('survey')
			->display();
	}

	public function gradeTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to grade plots in this survey.');
		}

		$survey_id = Request::getCmd('survey_id', null);

		if (!$survey_id)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'grade') && !$this->admin)
		{
			Notify::error('You do not have permission to grade plots in this survey (not a member, manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}

		$plot_id = Models\Plots::current_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);
	
		if (!$plot_id)
		{
			$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);
		}

		if ($plot_id)
		{
			App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=grade&mode=psc&plot_id=' . $plot_id) );
		}
	
		Notify::error("There are no plots remaining in this survey meeting your criteria for grading.");
		App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
	}

    public function surveyPlotsTask()
    {
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view plots in this suurvey.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'read') && !$this->admin)
		{
			Notify::error('You do not have permission to view plots in this survey (not a member, manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}

		$filter = Request::getCmd('filter','all');

		if (!in_array($filter,array('all','best','newpulsars','knownpulsars','rfi','noise','maybe','ungraded')))
		{
			App::redirect(404, "Not Found");
		}

		$member_id = Request::getCmd('member_id', $this->member_id);

		// F26: only view another member's data if you're an admin, a team
		// mentor/leader of them, or a survey manager/owner of them (same rule
		// as com_psrsearch activity). Otherwise a survey member could read any
		// other member's history by changing member_id in the URL.
		if ($member_id != $this->member_id && !$this->admin
			&& !Models\Teams::canViewMember($this->member_id, $member_id)
			&& !Models\Surveys::canViewMember($this->member_id, $member_id))
		{
			App::abort(403, 'You do not have permission to view another member\'s plots in this survey.');
		}

		$member = Models\Members::member($member_id);

		/*
			@TODO  We can't preload the entire match as it can be (and is) too big to
		   	process. The DataTables javascript will load a paginated view. We could
		   	restore this and the last_activity_date by loading the last 1000
		   	entries, but we probably need to review passing options to viewed_plots().
			*njk* 10/5/2022
		*/

		$plotdata = array();

		/*
		$plotdata = Models\ViewedPlots::viewed_plots($filter, null, null, $survey_id);
		*/

		if ($plotdata == array())
		{
			$last_activity_date = "Unknown";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
		Pathway::append($survey['alias'], 'index.php?option=com_psrsearch&controller=surveys&survey='.$survey['alias']);

		if (0 && $member)
		{
			Pathway::append('Plots - ' . ucfirst($filter) . ' - ' . $member['firstname'] . ' ' . $member['lastname']);
		}
		else
		{
			Pathway::append('Plots - ' . ucfirst($filter));
		}

		$this->view
			->setLayout('surveyplots')
			->set('last_activity_date', $last_activity_date)
			->set('member_id', $member_id)
			->set('survey_id', $survey['survey_id'])
			->set('survey_alias', $survey['alias'])
			->set('first_name', $member['firstname'])
			->set('last_name', $member['lastname'])
			->set('plotdata', $plotdata)
			->set('title','Plots')
			->set('menuitem',$filter)
			->set('filters',array())
			->set('view', $filter)
			->display();
	}

	public function reloadTask()
	{
		// State-changing and expensive (stages up to 20k rows). Require POST +
		// CSRF token so it can't be triggered cross-site via <img>/GET — that
		// vector let any page force the 20k-row staging job on each view.
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to reload plots in this survey.');
		}

		$alias = Request::getCmd('survey', null);

		if (!$alias)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($alias);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'read') && !$this->admin)
		{
			Notify::error('You do not have permission to reload plots in this survey (not a manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}

		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
		Pathway::append($survey['alias'], 'index.php?option=com_psrsearch&controller=surveys&survey='.$survey['alias']);
		Pathway::append('Reload Cache', 'index.php?option=com_psrsearch&controller=surveys&survey='.$survey['alias'].'&task=reload');

		Models\Plots::stage_unfinished_plots($survey['survey_id'],20000);
		Notify::success('Staged unfinished plots for survey ' . $survey['alias']);

		App::redirect('/psrsearch/surveys/' . $survey['alias']);
	}

	public function memberPlotsTask()
    {
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view member plots in this survey.');
		}

		$survey_id = Request::getInt('survey_id', null);

		if (!$survey_id)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'read') && !$this->admin)
		{
			Notify::error('You do not have permission to view member plots in this survey (not a member, manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}

		$member_id = Request::getInt('member_id', $this->member_id);

		if (!$member_id)
		{
			App::abort(404, 'Not Found');
		}

		// F26: only view another member's grade history if you're an admin, a
		// team mentor/leader of them, or a survey manager/owner of them (same
		// rule as com_psrsearch activity). Otherwise a survey member could read
		// any other member's plots/discoveries by changing member_id in the URL.
		if ($member_id != $this->member_id && !$this->admin
			&& !Models\Teams::canViewMember($this->member_id, $member_id)
			&& !Models\Surveys::canViewMember($this->member_id, $member_id))
		{
			App::abort(403, 'You do not have permission to view another member\'s plots in this survey.');
		}

		$member = Models\Members::member($member_id);

		if (!$member)
		{
			App::abort(404, "Not Found");
		}

		$filter = Request::getCmd('filter','all');

		if (!in_array($filter,array('all','best','newpulsars','knownpulsars','rfi','noise','maybe')))
		{
			App::redirect(404, "Not Found");
		}

	   	$member_type = Models\Members::member_type($member_id);

		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
		Pathway::append($survey['alias'], "/psrsearch/surveys/" . $survey['alias']);
		Pathway::append($member['firstname'] . ' ' . $member['lastname'], "/psrsearch/surveys/" . $survey['alias'] . "/" . $member_id);
		Pathway::append('Plots - ' . ucfirst($filter), "/psrsearch/surveys/" . $survey['alias'] . "/" . $member_id . "/" . "plots/" . $filter);

		$plotdata = Models\ViewedPlots::viewed_plots($filter, $member_id, 0, $survey_id);
		
		if ($plotdata == array())
		{
			$last_activity_date = "None";
		}
		else
		{
			$last_activity_date = $plotdata[0][1];
		}

		$this->view
			->setLayout('memberplots')
			->set('last_activity_date', $last_activity_date)
			->set('member_id', $member_id)
			->set('survey_id', $survey_id)
			->set('survey_alias', $survey['alias'])
			->set('firstname', $member['firstname'])
			->set('lastname', $member['lastname'])
			->set('plotdata', $plotdata)
			->set('title','Plots')
			->set('menuitem',$filter)
			->set('filters',array())
			->set('view', $filter)
			->display();
	}

	public function viewPlotTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id || !$this->team_id)
		{
			App::abort(403, 'You do not have permission to view plots in this survey.');
		}

		$plot_id = Request::getInt('plot_id', null);

		$plot = Models\Plots::plot_data($plot_id);

		if (!$plot)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($plot->survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read'))
		{
			Notify::error('You do not have permission to view plots in this survey (not a member, manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}

		if (!Models\Roles::in_role($this->member_id, 'psc-certified') && $survey['cert_required'])
		{
			App::abort(403, 'You do not have permission to view plots in this survey (reqquired to have passed PSC certification.');
		}

		// Update breadcrumbs

		Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');
		Pathway::append($survey['alias'], "/psrsearch/surveys/" . $survey['alias']);
		Pathway::append('View');

		if ($plot->plot_type == 1)
		{
			$layout = 'prepfold';
		}
		else if ($plot->plot_type == 2)
		{
			$layout = 'singlepulse';
		}

		$prepfold = Models\Plots::plot_prepfold_exists($plot->plot_id);
		$json = Models\Plots::plot_json_exists($plot->plot_id);

		$this->view
			->setName('plot')
			->setLayout($layout)
			->set('task', 'view')
			->set('data', $plot)
			->set('survey', $survey)
			->set('experience', 0)
			->set('mode', 0)
			->set('plot_id', $plot_id)
			->set('prepfold', $prepfold)
			->set('json', $json)
			->display();

		return;
    }

	public function joinTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to join a survey');
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);
			$survey_id = Request::getInt('survey_id', null);
	
			if ($action == 'cancel')
			{
				if ($survey_id)
				{
					App::redirect("/psrsearch/surveys/$survey_id");
				}
				else
				{
					App::redirect('/psrsearch/dashboard');
				}
	
			}
			else if ($action == 'submit')
			{
				$comment = Request::getVar('comment', null);

				if (!$survey_id)
				{
					App::abort(404, 'Not Found');
				}
	
				$survey = Models\Surveys::survey($survey_id);
	
				if (!$survey)
				{
					App::abort(404, 'Not Found');
				}
	
				$owner_id = Models\Surveys::owner($survey_id);
				$owner = ($owner_id) ? Models\Members::member($owner_id) : null;
				$owner_email = ($owner) ? $owner['email'] : null;

				if ($owner_email && $survey['join_policy'] == 0)
				{
					$member = $this->member;
					$message2 = "I would like to join your pulsar search survey.  Could you please approve the request on the PSRsearch site?\r\n\r\nThanks,\r\n${member['firstname']} ${member['lastname']} (${member['email']})";
					$message2 = wordwrap($message2, 70, "\r\n");
					Helpers\Mail::rmail($owner_email, "Request to join survey - PSRsearch", $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
				}

				Models\Requests::make_request('survey','member',$survey_id,$this->member_id,$comment);

				if ($survey['join_policy'] == 0) /* open survey */
				{
					Models\Requests::accept_request('survey','member',$survey['survey_id'],$this->member_id);
					Models\Surveys::grant_member_access($survey['survey_id'],$this->member_id);
					Notify::success('You have been granted access to survey ' . $survey['survey_id']);
				}
				else
				{
					Notify::success("You have requested to join this survey");
				}

				App::redirect('/psrsearch/surveys/' . $survey_id);
			}
			
			App::abort(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			$survey_id = Request::getInt('survey_id', null);

			$survey = Models\Surveys::survey($survey_id);

			if ($survey_id && !$survey)
			{
				App::abort('Not Found');
			}

			Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');

			if ($survey_id == null)
			{
				Pathway::append('Join a survey', "/psrsearch/surveys/join");
			}
			else
			{
				Pathway::append($team['title'], "/psrsearch/surveys/$survey_id");
				Pathway::append('Join Survey', "/psrsearch/teams/$survey_id/join");
			}

			$survey_acl = Models\Surveys::survey_acl($survey_id, $this->member_id);
			$mysurveys_acl = Models\Surveys::surveys_acl($this->member_id);
			$surveys = Models\Surveys::all();

			$this->view
				->setLayout('join')
				->set('email', $this->member['email'])
				->set('first_name', $this->member['firstname'])
				->set('last_name', $this->member['lastname'])
				->set('survey_id', $survey_id)
				->set('mysurveys_acl', $mysurveys_acl)
				->set('survey_acl', $survey_acl)
				->set('surveys', $surveys)
				->display();

			return;
		}

		App::abort(404, "Not Found");
	}

	public function join2Task()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to join surveys');
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$action = Request::getCmd('action', null);
			$survey_id = Request::getInt('survey_id', null);
	
			if ($action == 'cancel')
			{
				if ($survey_id)
				{
					App::redirect("/psrsearch/surveys/$survey_id");
				}
				else
				{
					App::redirect('/psrsearch/dashboard');
				}
	
			}
			else if ($action == 'submit')
			{
				$comment = Request::getVar('comment', null);

				if (!$survey_id)
				{
					App::abort(404, 'Not Found');
				}
	
				$survey = Models\Surveys::survey($survey_id);
	
				if (!$survey)
				{
					App::abort(404, 'Not Found');
				}
	
				$owner_id = Models\Surveys::owner($survey_id);
				$owner = ($owner_id) ? Models\Members::member($owner_id) : null;
				$owner_email = ($owner) ? $owner['email'] : null;

				if ($owner_email && $survey['join_policy'] == 0)
				{
					$member = $this->member;
					$message2 = "I would like to join your pulsar search survey.  Could you please approve the request on the PSRsearch site?\r\n\r\nThanks,\r\n${member['firstname']} ${member['lastname']} (${member['email']})";
					$message2 = wordwrap($message2, 70, "\r\n");
					self::rmail($owner_email, "Request to join survey - PSRsearch", $message2, "From: ". App::get('config')->get('psrsearch_mailfrom'));
				}

				Models\Requests::make_request('survey','member',$survey_id,$this->member_id,$comment);

				if ($survey['join_policy'] == 0) /* open survey */
				{
					Models\Requests::accept_request('survey','member',$survey['survey_id'],$this->member_id);
					Models\Surveys::grant_member_access($survey['survey_id'],$this->member_id);
					Notify::success('You have been granted access to survey ' . $survey['survey_id']);
				}
				else
				{
					Notify::success("You have requested to join this survey");
				}

				App::redirect('/psrsearch/surveys/' . $survey_id);
			}
			
			App::abort(404, 'Not Found');
		}
		else if (Request::getMethod() == 'GET')
		{
			$survey_id = Request::getInt('survey_id', null);

			$survey = Models\Surveys::survey($survey_id);

			if ($survey_id && !$survey)
			{
				App::abort('Not Found');
			}

			Pathway::append("Surveys", 'index.php?option=com_psrsearch&controller=surveys');

			if ($survey_id == null)
			{
				Pathway::append('Join a survey', "/psrsearch/surveys/join2");
			}
			else
			{
				Pathway::append($team['title'], "/psrsearch/surveys/$survey_id");
				Pathway::append('Join Survey', "/psrsearch/teams/$survey_id/join2");
			}

			$survey_acl = Models\Surveys::survey_acl($survey_id, $this->member_id);
			$mysurveys_acl = Models\Surveys::surveys_acl($this->member_id);
			$surveys = Models\Surveys::all();

			$this->view
				->setLayout('join2')
				->set('email', $this->member['email'])
				->set('first_name', $this->member['firstname'])
				->set('last_name', $this->member['lastname'])
				->set('survey_id', $survey_id)
				->set('mysurveys_acl', $mysurveys_acl)
				->set('survey_acl', $survey_acl)
				->set('surveys', $surveys)
				->display();

			return;
		}

		App::abort(404, "Not Found");
	}
}
