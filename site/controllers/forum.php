<?php

/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2020 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

include_once Component::path('com_forum') . DS . 'models' . DS . 'manager.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'adapters' . DS . 'Psrsearch.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once 'base.php';

use Hubzero\Utility\Str;
use Hubzero\Component\SiteController;
use Components\Forum\Models\Manager;
use Components\Forum\Models\Section;
use Components\Forum\Models\Category;
use Components\Forum\Models\Post;
use Components\Forum\Models\Attachment;
use Document;
use Exception;
use Pathway;
use Request;
use Notify;
use Config;
use Route;
use User;
use Lang;
use App;

/**
 * Controller class for forum sections
 */
class Forum extends Base
{
	/**
	 * Determine task and execute
	 *
	 * @return  void
	 */
	public function execute()
	{
		$this->config->def('allow_anonymous', 1);
	
		$this->forum = new Manager('psrsearch', 0);
	
		$this->registerTask('latest', 'feed');
		$this->registerTask('latest', 'feed.rss');
		$this->registerTask('latest', 'latest.rss');

		parent::execute();
	}

	/**
	 * Display a list of sections and their categories
	 *
	 * @return  void
	 */
	public function editSectionTask()
	{
		$this->_task = 'edit';

		return $this->sectionsTask();
	}

	private function initSections()
	{
		$surveys = \Components\Psrsearch\Models\Surveys::all();

		foreach($surveys as $survey)
		{
			$section_alias = 'survey-' . trim(strtolower($survey['alias']));

			// Load the section
			$section = Section::all()
				->whereEquals('alias', $section_alias)
				->whereEquals('scope', $this->forum->get('scope'))
				->whereEquals('scope_id', $this->forum->get('scope_id'))
				->where('state', '!=', Section::STATE_DELETED)
				->row();

			if (!$section->get('id'))
			{
				$fields = array();
				$fields['id'] = '';
				$fields['scope'] = $this->forum->get('scope');
				$fields['scope_id'] = $this->forum->get('scope_id');
				$fields['access'] = '1';
				$fields['state'] = '1';
				$fields['title'] = 'Survey: ' . $survey['title'];
				$fields['alias'] = $section_alias;
	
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
							'url'   => Route::url('index.php?option=' . $this->_option . "&controller=forum")
						)
					],
					'recipients' => array(
						['forum.site', 1],
						['forum.section', $section->get('id')],
						['user', $section->get('created_by')]
					)
				]);
			}

			// Get the category
			$category = Category::all()
				->whereEquals('alias', 'plots')
				->whereEquals('scope', $this->forum->get('scope'))
				->whereEquals('scope_id', $this->forum->get('scope_id'))
				->whereEquals('section_id', $section->get('id'))
				->where('state', '!=', Category::STATE_DELETED)
				->row();

			if (!$category->get('id'))
			{
				$fields = array();
				$fields['id'] = '';
				$fields['state'] = 1;
				$fields['scope'] = $this->forum->get('scope');
				$fields['scope_id'] = $this->forum->get('scope_id');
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

			}
		}
	}

	/**
	 * Display a list of sections and their categories
	 *
	 * @return  void
	 */
	public function sectionsTask($action = NULL)
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view psrsearch forum sections.');
		}

		$section = Request::getCmd('section', null);

		// Get authorization
		$this->_authorize('section');
		$this->_authorize('category');

		self::initSections();

		// Filters
		$filters = array(
			'scope'    => $this->forum->get('scope'),
			'scope_id' => $this->forum->get('scope_id'),
			'state'    => Section::STATE_PUBLISHED,
			'search'   => '',
			'access'   => User::getAuthorisedViewLevels()
		);

		// Flag to indicate if a section is being put into edit mode

		$edit = null;

		if ($this->getTask() == 'edit' && $this->config->get('access-edit-section'))
		{
			$edit = Request::getString('section', '');
		}

		$sections = $this->forum->sections($filters);

		if (!$sections->count() && $this->config->get('access-create-section') && Request::getWord('action') == 'populate')
		{
			if (!$this->forum->setup())
			{
				$this->setError($this->forum->getError());
			}

			$sections = $this->forum->sections($filters);
		}

		$sections->order('title', 'asc');

		// Set the page title
		App::get('document')->setTitle(Lang::txt(strtoupper($this->_option)));

		// Set the pathway
		Pathway::append('Forums', 'index.php?option=' . $this->_option . '&controller=forum');
		
		if ($section)
		{
			foreach($sections as $s) 
			{
				Pathway::append($s->get('title'), 'index.php?option=' . $this->_option . '&controller=forum');
				break;
			}		
		}

		$this->view
			->setLayout('sections')
			->set('filters', $filters)
			->set('config', $this->config)
			->set('forum', $this->forum)
			->set('sections', $sections)
			->set('section', $section)
			->set('edit', $edit)
			->display();
	}

	/**
	 * Saves a section and redirects to main page afterward
	 *
	 * @return  void
	 */
	public function saveSectionTask()
	{
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to save this psrsearch forum sections');
		}

		$this->_authorize('section');

		// Permissions check
		if (!$this->config->get('access-create-section') && !$this->config->get('access-edit-section'))
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . "&controller=forum"),
				Lang::txt('COM_FORUM_NOT_AUTHORIZED'),
				'error'
			);
		}

		// Incoming posted data
		$fields = Request::getArray('fields', array(), 'post');
		$fields = array_map('trim', $fields);

		// Instantiate a new table row and bind the incoming data
		$section = Section::oneOrNew($fields['id'])->set($fields);

		// Check for alias duplicates
		if (!$section->isUnique())
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . "&controller=forum"),
				Lang::txt('COM_FORUM_ERROR_SECTION_ALREADY_EXISTS'),
				'error'
			);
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
					'url'   => Route::url('index.php?option=' . $this->_option . "&controller=forum")
				)
			],
			'recipients' => array(
				['forum.site', 1],
				['forum.section', $section->get('id')],
				['user', $section->get('created_by')]
			)
		]);

		App::redirect( Route::url('index.php?option=' . $this->_option . "&controller=forum") );
	}

	/**
	 * Deletes a section and redirects to main page afterwards
	 *
	 * @return  void
	 */
	public function deleteSectionTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to delete this psrsearch forum sectopm.');
		}

		$this->_authorize('section');

		// Load the section
		$section = Section::all()
			->whereEquals('alias', Request::getString('section'))
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->where('state', '!=', Section::STATE_DELETED)
			->row();

		// Make the sure the section exist
		if (!$section->get('id'))
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . "&controller=forum"),
				Lang::txt('COM_FORUM_MISSING_ID'),
				'error'
			);
			return;
		}

		// Check if user is authorized to delete entries
		$this->_authorize('section', $section->get('id'));

		if (!$this->config->get('access-delete-section'))
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . "&controller=forum"),
				Lang::txt('COM_FORUM_NOT_AUTHORIZED'),
				'warning'
			);
			return;
		}

		// Set the section to "deleted"
		$section->set('state', $section::STATE_DELETED);

		if (!$section->save())
		{
			Notify::error($section->getError());
		}
		else
		{
			Notify::success(Lang::txt('COM_FORUM_SECTION_DELETED'));
		}

		// Log activity
		Event::trigger('system.logActivity', [
			'activity' => [
				'action'      => 'deleted',
				'scope'       => 'forum.section',
				'scope_id'    => $section->get('id'),
				'description' => Lang::txt('PLG_GROUPS_FORUM_ACTIVITY_SECTION_DELETED', '<a href="' . Route::url('index.php?option=' . $this->_option . "&controller=forum") . '">' . $section->get('title') . '</a>'),
				'details'     => array(
					'title' => $section->get('title'),
					'url'   => Route::url('index.php?option=' . $this->_option . "&controller=forum")
				)
			],
			'recipients' => array(
				['forum.site', 1],
				['forum.section', $section->get('id')],
				['user', $section->get('created_by')]
			)
		]);

		// Redirect to main listing
		App::redirect( Route::url('index.php?option=' . $this->_option . "&controller=forum") );
	}

	/**
	 * Method to set the document path
	 *
	 * @param   object  $section
	 * @param   object  $category
	 * @param   object  $thread
	 * @return  void
	 */
	protected function buildPathway($section=null, $category=null, $thread=null)
	{
		if (Pathway::count() <= 0)
		{
			Pathway::append(
				Lang::txt(strtoupper($this->_option)),
				'index.php?option=' . $this->_option . "&controller=forum"
			);
		}
		if ($section)
		{
			Pathway::append(
				Str::truncate(stripslashes($section->get('title')), 100, array('exact' => true)),
				'index.php?option=' . $this->_option . '&controller=forum&section=' . $section->get('alias')
			);
		}
		if ($category)
		{
			Pathway::append(
				Str::truncate(stripslashes($category->get('title')), 100, array('exact' => true)),
				'index.php?option=' . $this->_option . '&controller=forum&section=' . $section->get('alias') . '&category=' . $category->get('alias')
			);
		}
		if (isset($thread) && $thread->get('id'))
		{
			Pathway::append(
				'#' . $thread->get('id') . ' - ' . Str::truncate(stripslashes($thread->get('title')), 100, array('exact' => true)),
				'index.php?option=' . $this->_option . '&controller=forum&section=' . $section->get('alias') . '&category=' . $category->get('alias') . '&thread=' . $thread->get('id')
			);
		}
	}

	/**
	 * Method to build and set the document title
	 *
	 * @param   object  $section
	 * @param   object  $category
	 * @param   object  $thread
	 * @return	void
	 */
	protected function buildTitle($section=null, $category=null, $thread=null)
	{
		$this->_title = Lang::txt(strtoupper($this->_option));

		if ($section)
		{
			$this->_title .= ': ' . Str::truncate(stripslashes($section->get('title')), 100, array('exact' => true));
		}

		if ($category)
		{
			$this->_title .= ': ' . Str::truncate(stripslashes($category->get('title')), 100, array('exact' => true));
		}

		if (isset($thread) && $thread->get('id'))
		{
			$this->_title .= ': #' . $thread->get('id') . ' - ' . Str::truncate(stripslashes($thread->get('title')), 100, array('exact' => true));
		}

		App::get('document')->setTitle($this->_title);
	}

	/**
	 * Display a list of threads for a category
	 *
	 * @return  void
	 */
	public function categoriesTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view psrsearch forum categories.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		// Incoming
		$filters = array(
			'section'    => Request::getString('section', ''),
			'category'   => Request::getCmd('category', ''),
			'search'     => Request::getString('q', ''),
			'scope'      => $this->forum->get('scope'),
			'scope_id'   => $this->forum->get('scope_id'),
			'state'      => Category::STATE_PUBLISHED,
			'parent'     => 0,
			'access'     => User::getAuthorisedViewLevels()
		);

		$filters['sortby'] = Request::getWord('sortby', 'activity');
		switch ($filters['sortby'])
		{
			case 'title':
				$filters['sort'] = 'sticky` DESC, `title';
				$filters['sort_Dir'] = strtoupper(Request::getString('sortdir', 'ASC'));
			break;

			case 'replies':
				$filters['sort'] = 'sticky` DESC, `rgt';
				$filters['sort_Dir'] = strtoupper(Request::getString('sortdir', 'DESC'));
			break;

			case 'created':
				$filters['sort'] = 'sticky` DESC, `created';
				$filters['sort_Dir'] = strtoupper(Request::getString('sortdir', 'DESC'));
			break;

			case 'activity':
			default:
				$filters['sort'] = 'sticky` DESC, `activity';
				$filters['sort_Dir'] = strtoupper(Request::getString('sortdir', 'DESC'));
			break;
		}

		if (!in_array($filters['sort_Dir'], array('ASC', 'DESC')))
		{
			$filters['sort_Dir'] = 'DESC';
		}

		// Section
		$section = Section::all()
			->whereEquals('alias', $filters['section'])
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->where('state', '!=', Section::STATE_DELETED)
			->row();

		if (!$section->get('id'))
		{
			App::abort(404, Lang::txt('COM_FORUM_SECTION_NOT_FOUND'));
		}

		// Get the category
		$category = Category::all()
			->whereEquals('alias', $filters['category'])
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->whereEquals('section_id', $section->get('id'))
			->where('state', '!=', Category::STATE_DELETED)
			->row();

		if (!$category->get('id'))
		{
			App::abort(404, Lang::txt('COM_FORUM_CATEGORY_NOT_FOUND'));
		}

		// Get authorization
		$this->_authorize('category');
		$this->_authorize('thread');

		// Check logged in status
		if (!in_array($category->get('access'), User::getAuthorisedViewLevels()))
		{
			$return = base64_encode(Route::url('index.php?option=' . $this->_option . '&controller=' . $this->_controller . '&section=' . $filters['section'] . '&category=' . $filters['category'], false, true));
			App::redirect(
				Route::url('index.php?option=com_users&view=login&return=' . $return)
			);
		}

		$threads = $category->threads()
			->select("*, (CASE WHEN last_activity IS NOT NULL THEN last_activity ELSE created END)", 'activity')
			->whereEquals('state', $filters['state'])
			->whereIn('access', $filters['access'])
			->order($filters['sort'], $filters['sort_Dir'])
			->paginated()
			->rows();

		// Set the page title
		$this->buildTitle($section, $category);

		// Set the pathway
		Pathway::append('Forums', 'index.php?option=' . $this->_option . '&controller=forum');
		$this->buildPathway($section, $category);

		// Output view
		$this->view
			->set('config', $this->config)
			->set('forum', $this->forum)
			->set('section', $section)
			->set('category', $category)
			->set('threads', $threads)
			->set('filters', $filters)
			->setErrors($this->getErrors())
			->display();
	}

	/**
	 * Search threads and display a list of results
	 *
	 * @return  void
	 */
	public function searchTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to search psrsearch forums.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		// Incoming
		$filters = array(
			'scope'      => $this->forum->get('scope'),
			'scope_id'   => $this->forum->get('scope_id'),
			'orderBy'    => Request::getWord('orderBy', 'created'),
			'orderDir'   => Request::getWord('orderDir', 'DESC'),
			'state'      => Category::STATE_PUBLISHED,
			'access'     => User::getAuthorisedViewLevels()
		);

		$section = Section::blank();
		$section->set('scope', $this->forum->get('scope'));
		$section->set('title', Lang::txt('COM_FORUM_POSTS'));
		$section->set('alias', str_replace(' ', '-', $section->get('title')));
		$section->set('alias', preg_replace("/[^a-zA-Z0-9\-]/", '', strtolower($section->get('title'))));

		// Get all sections
		$sections = array();
		foreach ($this->forum->sections($filters)->rows() as $section)
		{
			$sections[$section->get('id')] = $section;
		}

		$category = Category::blank();
		$category->set('scope', $this->forum->get('scope'));
		$category->set('scope_id', $this->forum->get('scope_id'));
		$category->set('title', Lang::txt('COM_FORUM_SEARCH'));
		$category->set('alias', str_replace(' ', '-', $category->get('title')));
		$category->set('alias', preg_replace("/[^a-zA-Z0-9\-]/", '', strtolower($category->get('title'))));

		$categories = array();
		foreach ($this->forum->categories($filters)->rows() as $category)
		{
			$categories[$category->get('id')] = $category;
		}

		$filters['search'] = Request::getString('q', '');

		if (!$filters['search'])
		{
			App::redirect(Route::url('index.php?option=' . $this->_option . "&controller=forum"));
		}

		// Get authorization
		$this->_authorize('category');
		$this->_authorize('thread');

		// Set the page title
		$this->buildTitle($section, $category);

		// Set the pathway
		$this->buildPathway($section, $category);

		$this->view
			->set('config', $this->config)
			->set('forum', $this->forum)
			->set('sections', $sections)
			->set('categories', $categories)
			->set('filters', $filters)
			->display();
	}

	/**
	 * Show a form for creating an entry
	 *
	 * @return  void
	 */
	public function newCategoryTask()
	{
		$this->editCategoryTask();
	}

	/**
	 * Show a form for editing an entry
	 *
	 * @param   object  $category
	 * @return  void
	 */
	public function editCategoryTask($category=null)
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to edit psrsearch forum categories.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		// Get the section
		$section = Section::all()
			->whereEquals('alias', Request::getString('section', ''))
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->where('state', '!=', Section::STATE_DELETED)
			->row();

		if (!$section->get('id'))
		{
			App::abort(404, Lang::txt('COM_FORUM_SECTION_NOT_FOUND'));
		}

		// Incoming
		if (!is_object($category))
		{
			$category = Category::all()
				->whereEquals('alias', Request::getString('category', ''))
				->whereEquals('scope', $this->forum->get('scope'))
				->whereEquals('scope_id', $this->forum->get('scope_id'))
				->whereEquals('section_id', $section->get('id'))
				->where('state', '!=', Category::STATE_DELETED)
				->row();
		}

		$this->_authorize('category', $category->get('id'));

		if ($category->isNew())
		{
			$category->set('created_by', User::get('id'));
			$category->set('section_id', $section->get('id'));
		}
		elseif ($category->get('created_by') != User::get('id') && !$this->config->get('access-create-category'))
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . "&controller=forum")
			);
		}

		// Output the view
		$this->view
			->set('config', $this->config)
			->set('forum', $this->forum)
			->set('category', $category)
			->set('section', $section)
			->setLayout('edit_category')
			->display();
	}

	/**
	 * Save an entry
	 *
	 * @return  void
	 */
	public function saveCategoryTask()
	{
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to save this psrsearch forum category.');
		}

		$url = 'index.php?option=' . $this->_option . "&controller=forum";

		// Incoming
		$fields = Request::getArray('fields', array(), 'post');
		$fields = array_map('trim', $fields);

		// Instantiate a category
		$category = Category::oneOrNew($fields['id'])->set($fields);

		// Double-check that the user is authorized
		$this->_authorize('category', $category->get('id'));

		if (!$this->config->get('access-edit-category'))
		{
			App::redirect(
				Route::url($url)
			);
		}

		$category->set('closed', (isset($fields['closed']) && $fields['closed']) ? 1 : 0);

		// Check for alias duplicates
		if (!$category->isUnique())
		{
			Notify::error(Lang::txt('COM_FORUM_ERROR_CATEGORY_ALREADY_EXISTS'));
			return $this->editTask($category);
		}

		// Store new content
		if (!$category->save())
		{
			Notify::error($category->getError());
			return $this->editCategoryTask($category);
		}

		// Log activity
		Event::trigger('system.logActivity', [
			'activity' => [
				'action'      => ($fields['id'] ? 'updated' : 'created'),
				'scope'       => 'forum.category',
				'scope_id'    => $category->get('id'),
				'description' => Lang::txt('COM_FORUM_ACTIVITY_CATEGORY_' . ($fields['id'] ? 'UPDATED' : 'CREATED'), '<a href="' . Route::url($url) . '">' . $category->get('title') . '</a>'),
				'details'     => array(
					'title' => $category->get('title'),
					'url'   => Route::url($url)
				)
			],
			'recipients' => array(
				['forum.site', 1],
				['forum.section', $category->get('section_id')],
				['user', $category->get('created_by')]
			)
		]);

		// Set the redirect
		App::redirect( Route::url($url) );
	}

	/**
	 * Delete a category
	 *
	 * @return  void
	 */
	public function deleteCategoryTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to delete this psrsearch forum category.');
		}

		$url = 'index.php?option=' . $this->_option . "&controller=forum";

		// Load the category
		$category = Category::all()
			->whereEquals('alias', Request::getString('category', ''))
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->where('state', '!=', Category::STATE_DELETED)
			->row();

		// Make the sure the category exist
		if (!$category->get('id'))
		{
			App::redirect(
				Route::url($url),
				Lang::txt('COM_FORUM_MISSING_ID'),
				'error'
			);
		}

		// Check if user is authorized to delete entries
		$this->_authorize('category', $category->get('id'));

		if (!$this->config->get('access-delete-category'))
		{
			App::redirect( Route::url($url), Lang::txt('COM_FORUM_NOT_AUTHORIZED'),	'warning' );
		}

		// Set the category to "deleted"
		$category->set('state', $category::STATE_DELETED);

		if (!$category->save())
		{
			App::redirect( Route::url($url), $category->getError(),	'error'	);
		}

		// Log activity
		Event::trigger('system.logActivity', [
			'activity' => [
				'action'      => 'deleted',
				'scope'       => 'forum.category',
				'scope_id'    => $category->get('id'),
				'description' => Lang::txt('COM_FORUM_ACTIVITY_CATEGORY_DELETED', '<a href="' . Route::url($url) . '">' . $category->get('title') . '</a>'),
				'details'     => array(
					'title' => $category->get('title'),
					'url'   => Route::url($url)
				)
			],
			'recipients' => array(
				['forum.site', 1],
				['forum.section', $category->get('section_id')],
				['user', $category->get('created_by')]
			)
		]);

		// Redirect to main listing
		App::redirect( Route::url($url), Lang::txt('COM_FORUM_CATEGORY_DELETED'), 'message' );
	}

	/**
	 * Set the authorization level for the user
	 *
	 * @param   string   $assetType
	 * @param   integer  $assetId
	 * @return  void
	 */
	protected function _authorize($assetType='component', $assetId=null)
	{
		$this->config->set('access-view-' . $assetType, true);

		if (!$this->member_id)
		{
			$asset  = $this->_option;

			if ($assetId)
			{
				$asset .= ($assetType != 'component') ? '.' . $assetType : '';
				$asset .= ($assetId) ? '.' . $assetId : '';
			}

			$at = '';

			if ($assetType != 'component')
			{
				$at .= '.' . $assetType;
			}

			// Admin
			$this->config->set('access-admin-' . $assetType, User::authorise('core.admin', $asset));
			$this->config->set('access-manage-' . $assetType, User::authorise('core.manage', $asset));
			
			// Permissions
			if ($assetType == 'post' || $assetType == 'thread')
			{
				$this->config->set('access-create-' . $assetType, true);
				$val = User::authorise('core.create' . $at, $asset);
				if ($val !== null)
				{
					$this->config->set('access-create-' . $assetType, $val);
				}

				$this->config->set('access-edit-' . $assetType, true);
				$val = User::authorise('core.edit' . $at, $asset);
				if ($val !== null)
				{
					$this->config->set('access-edit-' . $assetType, $val);
				}

				$this->config->set('access-edit-own-' . $assetType, true);
				$val = User::authorise('core.edit.own' . $at, $asset);
				if ($val !== null)
				{
					$this->config->set('access-edit-own-' . $assetType, $val);
				}

				$this->config->set('access-delete-' . $assetType, true);
				$val = User::authorise('core.delete' . $at, $asset);
				if ($val !== null)
				{
					$this->config->set('access-delete-' . $assetType, $val);
				}
			}
			else
			{
				$this->config->set('access-create-' . $assetType, User::authorise('core.create' . $at, $asset));
				$this->config->set('access-edit-' . $assetType, User::authorise('core.edit' . $at, $asset));
				$this->config->set('access-edit-own-' . $assetType, User::authorise('core.edit.own' . $at, $asset));
				$this->config->set('access-delete-' . $assetType, User::authorise('core.delete' . $at, $asset));
			}

			//$this->config->set('access-delete-' . $assetType, User::authorise('core.delete' . $at, $asset));
			$this->config->set('access-edit-state-' . $assetType, User::authorise('core.edit.state' . $at, $asset));
		}
	}

	/**
	 * Display a thread
	 *
	 * @return  void
	 */
	public function threadsTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view psrsearch forum threads.');
		}

		// Incoming
		$filters = array(
			'limit'    => Request::getInt('limit', 25),
			'start'    => Request::getInt('limitstart', 0),
			'section'  => Request::getCmd('section', ''),
			'category' => Request::getCmd('category', ''),
			'thread'   => Request::getInt('thread', 0),
			'state'    => Post::STATE_PUBLISHED,
			'access'   => User::getAuthorisedViewLevels()
		);

		// Section
		$section = Section::all()
			->whereEquals('alias', $filters['section'])
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->where('state', '!=', Section::STATE_DELETED)
			->row();

		if (!$section->get('id'))
		{
			App::abort(404, Lang::txt('COM_FORUM_SECTION_NOT_FOUND'));
		}

		// Get the category
		$category = Category::all()
			->whereEquals('alias', $filters['category'])
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->where('state', '!=', Category::STATE_DELETED)
			->row();

			if (!$category->get('id'))
		{
			App::abort(404, Lang::txt('COM_FORUM_CATEGORY_NOT_FOUND'));
		}

		$filters['category_id'] = $category->get('id');

		// Load the topic
		$thread = Post::oneOrFail($filters['thread']);

		// Check logged in status
		if (!in_array($thread->get('access'), User::getAuthorisedViewLevels()))
		{
			$return = base64_encode(Route::url('index.php?option=' . $this->_option . '&controller=' . $this->_controller . '&section=' . $this->view->filters['section'] . '&category=' . $this->view->filters['category'] . '&thread=' . $this->view->filters['parent'], false, true));
			App::redirect(
				Route::url('index.php?option=com_users&view=login&return=' . $return)
			);
		}

		$filters['state'] = array(1, 3);

		// Get authorization
		$this->_authorize('category', $category->get('id'));
		$this->_authorize('thread', $thread->get('id'));
		$this->_authorize('post');

		// Set the page title
		$this->buildTitle($section, $category, $thread);

		// Set the pathway
		$this->buildPathway($section, $category, $thread);

		// Output the view
		$this->view
			->set('config', $this->config)
			->set('forum', $this->forum)
			->set('section', $section)
			->set('category', $category)
			->set('thread', $thread)
			->set('filters', $filters)
			->setErrors($this->getErrors())
			->display();
	}

	/**
	 * Show a form for creating a new entry
	 *
	 * @return  void
	 */
	public function newThreadTask()
	{
		$this->editThreadTask();
	}

	/**
	 * Show a form for editing an entry
	 *
	 * @param   mixed  $post
	 * @return  void
	 */
	public function editThreadTask($post=null)
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to edit psrsearch forum threads.');
		}

		$id       = Request::getInt('thread', 0);
		$category = Request::getCmd('category', '');
		$section  = Request::getCmd('section', '');

		// Section
		$section = Section::all()
			->whereEquals('alias', $section)
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->where('state', '!=', Section::STATE_DELETED)
			->row();

		if (!$section->get('id'))
		{
			App::abort(404, Lang::txt('COM_FORUM_SECTION_NOT_FOUND'));
		}

		// Get the category
		$category = Category::all()
			->whereEquals('alias', $category)
			->whereEquals('scope', $this->forum->get('scope'))
			->whereEquals('scope_id', $this->forum->get('scope_id'))
			->whereEquals('section_id', $section->get('id'))
			->where('state', '!=', Category::STATE_DELETED)
			->row();

		if (!$category->get('id'))
		{
			App::abort(404, Lang::txt('COM_FORUM_CATEGORY_NOT_FOUND'));
		}

		// Incoming
		if (!is_object($post))
		{
			$post = Post::oneOrNew($id);
		}

		$this->_authorize('thread', $id);

		if ($post->isNew())
		{
			$post->set('scope', $this->forum->get('scope'));
			$post->set('created_by', User::get('id'));
		}
		elseif ($post->get('created_by') != User::get('id') && !$this->config->get('access-edit-thread'))
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . '&controller=forum&section=' . $section . '&category=' . $category),
				Lang::txt('COM_FORUM_NOT_AUTHORIZED'),
				'warning'
			);
		}

		// Set the page title
		$this->buildTitle($section, $category, $post);

		// Set the pathway
		$this->buildPathway($section, $category, $post);

		$this->view
			->set('config', $this->config)
			->set('forum', $this->forum)
			->set('section', $section)
			->set('category', $category)
			->set('post', $post)
			->setErrors($this->getErrors())
			->setLayout('edit_thread')
			->display();
	}

	/**
	 * Save an entry
	 *
	 * @return  void
	 */
	public function saveThreadTask()
	{
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to save this psrsearch forum thread.');
		}

		// Incoming
		$section = Request::getString('section', '');
		$fields  = Request::getArray('fields', array(), 'post', 'none', 2);
		$fields  = array_map('trim', $fields);

		$fields['sticky']    = (isset($fields['sticky']))    ? $fields['sticky']    : 0;
		$fields['closed']    = (isset($fields['closed']))    ? $fields['closed']    : 0;
		$fields['anonymous'] = (isset($fields['anonymous'])) ? $fields['anonymous'] : 0;

		// Instantiate a Post record
		$post = Post::oneOrNew($fields['id']);

		// Set authorization if the current user is the creator
		// of an existing post.
		$assetType = $fields['parent'] ? 'post' : 'thread';

		if ($post->get('id'))
		{
			if ($post->get('created_by') == User::get('id'))
			{
				$this->config->set('access-edit-' . $assetType, true);
			}
			$fields['modified'] = \Date::toSql();
			$fields['modified_by'] = User::get('id');
		}

		// Authorization check
		$this->_authorize($assetType, intval($fields['id']));

		if (!$this->config->get('access-edit-' . $assetType) && !$this->config->get('access-create-' . $assetType))
		{
			App::redirect( Route::url('index.php?option=' . $this->_option . "&controller=forum") );
		}

		// Bind data
		if (!$fields['id'])
		{
			$fields['id'] = null;
		}

		$post->set($fields);

		// Make sure the thread exists and is accepting new posts
		if ($post->get('parent') && isset($fields['thread']))
		{
			$thread = Post::oneOrFail($fields['thread']);

			if (!$thread->get('id') || $thread->get('closed'))
			{
				Notify::error(Lang::txt('COM_FORUM_ERROR_THREAD_CLOSED'));
				return $this->editTask($post);
			}
		}

		// Make sure the category exists and is accepting new posts
		$category = Category::oneOrFail($post->get('category_id'));

		if ($category->get('closed'))
		{
			Notify::error(Lang::txt('COM_FORUM_ERROR_CATEGORY_CLOSED'));
			return $this->editTask($post);
		}

		// Store new content
		if (!$post->save())
		{
			Notify::error($post->getError());
			return $this->editTask($post);
		}

		// Upload files
		if (!$this->uploadTask($post->get('thread', $post->get('id')), $post->get('id')))
		{
			Notify::error($this->getError());
			return $this->editTask($post);
		}

		// Save tags
		$post->tag(Request::getString('tags', '', 'post'), User::get('id'));

		// Determine message
		if (!$fields['id'])
		{
			$message = Lang::txt('COM_FORUM_POST_ADDED');

			if (!$fields['parent'])
			{
				$message = Lang::txt('COM_FORUM_THREAD_STARTED');
			}
		}
		else
		{
			$message = ($post->get('modified_by')) ? Lang::txt('COM_FORUM_POST_EDITED') : Lang::txt('COM_FORUM_POST_ADDED');
		}

		$url = 'index.php?option=' . $this->_option . '&controller=forum&section=' . $section . '&category=' . $category->get('alias') . '&thread=' . $post->get('thread') . '#c' . $post->get('id');

		// Record the activity
		$recipients = array(
			['forum.site', 1],
			['forum.section', $category->get('section_id')],
			['user', $post->get('created_by')]
		);
		$type = 'thread';
		$desc = Lang::txt(
			'COM_FORUM_ACTIVITY_' . strtoupper($type) . '_' . ($fields['id'] ? 'UPDATED' : 'CREATED'),
			'<a href="' . Route::url($url) . '">' . $post->get('title') . '</a>'
		);
		// If this is a post in a thread and not the thread starter...
		if ($post->get('parent'))
		{
			$thread = isset($thread) ? $thread : Post::oneOrFail($post->get('thread'));
			$thread->set('last_activity', ($fields['id'] ? $post->get('modified') : $post->get('created')));
			$thread->save();

			$type = 'post';
			$desc = Lang::txt(
				'COM_FORUM_ACTIVITY_' . strtoupper($type) . '_' . ($fields['id'] ? 'UPDATED' : 'CREATED'),
				$post->get('id'),
				'<a href="' . Route::url($url) . '">' . $thread->get('title') . '</a>'
			);

			// If the parent post is not the same as the
			// thread starter (i.e., this is a reply)
			if ($post->get('parent') != $post->get('thread'))
			{
				$parent = Post::oneOrFail($post->get('parent'));
				$recipients[] = ['user', $parent->get('created_by')];
			}
		}

		Event::trigger('system.logActivity', [
			'activity' => [
				'action'      => ($fields['id'] ? 'updated' : 'created'),
				'scope'       => 'forum.' . $type,
				'scope_id'    => $post->get('id'),
				'anonymous'   => $post->get('anonymous', 0),
				'description' => $desc,
				'details'     => array(
					'thread' => $post->get('thread'),
					'url'    => Route::url($url)
				)
			],
			'recipients' => $recipients
		]);

		// Set the redirect
		App::redirect( Route::url($url), $message, 'message' );
	}

	/**
	 * Delete an entry
	 *
	 * @return  void
	 */
	public function deleteThreadTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to delete this psrsearch forum thread.');
		}

		$section  = Request::getString('section', '');
		$category = Request::getString('category', '');

		// Incoming
		$id = Request::getInt('thread', 0);

		// Load the post
		$post = Post::oneOrFail($id);

		// Make the sure the category exist
		if (!$post->get('id'))
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . '&controller=forum&section=' . $section . '&category=' . $category),
				Lang::txt('COM_FORUM_MISSING_ID'),
				'error'
			);
		}

		// Check if user is authorized to delete entries
		$this->_authorize('thread', $id);

		if (!$this->config->get('access-delete-thread'))
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . '&controller=forum&section=' . $section . '&category=' . $category),
				Lang::txt('COM_FORUM_NOT_AUTHORIZED'),
				'warning'
			);
		}

		// Trash the post
		// Note: this will carry through to all replies
		//       and attachments
		$post->set('state', $post::STATE_DELETED);

		if (!$post->save())
		{
			App::redirect(
				Route::url('index.php?option=' . $this->_option . '&controller=forum&section=' . $section . '&category=' . $category),
				$post->getError(),
				'error'
			);
		}

		// Record the activity
		$url  = $post->link();
		$type = 'thread';
		$desc = Lang::txt(
			'COM_FORUM_ACTIVITY_' . strtoupper($type) . '_DELETED',
			'<a href="' . Route::url($url) . '">' . $post->get('title') . '</a>'
		);

		if ($post->get('parent'))
		{
			$thread = Post::oneOrFail($post->get('thread'));

			$type = 'post';
			$desc = Lang::txt(
				'COM_FORUM_ACTIVITY_' . strtoupper($type) . '_DELETED',
				$post->get('id'),
				'<a href="' . Route::url($url) . '">' . $thread->get('title') . '</a>'
			);
		}

		Event::trigger('system.logActivity', [
			'activity' => [
				'action'      => 'deleted',
				'scope'       => 'forum.' . $type,
				'scope_id'    => $post->get('id'),
				'description' => $desc,
				'details'     => array(
					'thread' => $post->get('thread'),
					'url'    => Route::url($url)
				)
			],
			'recipients' => array(
				['forum.site', 1],
				['user', $post->get('created_by')]
			)
		]);

		// Redirect to main listing
		App::redirect(
			Route::url('index.php?option=' . $this->_option . '&controller=forum&section=' . $section . '&category=' . $category),
			Lang::txt('COM_FORUM_THREAD_DELETED'),
			'message'
		);
	}

	/**
	 * Serves up files only after passing access checks
	 *
	 * @return  void
	 */
	public function downloadTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to download this  psrsearch forum attachment.');
		}

		// Incoming
		$section   = Request::getString('section', '');
		$category  = Request::getString('category', '');
		$thread_id = Request::getInt('thread', 0);
		$post_id   = Request::getInt('post', 0);
		$file      = Request::getString('file', '');

		// Instantiate an attachment object
		if (!$post_id)
		{
			$attach = Attachment::oneByThread($thread_id, $file);
		}
		else
		{
			$attach = Attachment::oneByPost($post_id);
		}

		if (!$attach->get('filename'))
		{
			App::abort(404, Lang::txt('COM_FORUM_FILE_NOT_FOUND'));
		}

		// Get the parent ticket the file is attached to
		$post = $attach->post();

		if (!$post->get('id') || $post->get('state') == $post::STATE_DELETED)
		{
			App::abort(404, Lang::txt('COM_FORUM_POST_NOT_FOUND'));
		}

		// Check logged in status
		if (User::isGuest() && !in_array($post->get('access'), User::getAuthorisedViewLevels()))
		{
			$return = base64_encode(Route::url('index.php?option=' . $this->_option . '&controller=' . $this->_controller . '&section=' . $section . '&category=' . $category . '&thread=' . $thread_id . '&post=' . $post_id . '&file=' . $file));
			App::redirect(
				Route::url('index.php?option=com_users&view=login&return=' . $return)
			);
		}

		// Load ACL
		$this->_authorize('thread', $post->get('thread'));

		// Ensure the user is authorized to view this file
		if (!$this->config->get('access-view-thread'))
		{
			App::abort(403, Lang::txt('COM_FORUM_NOT_AUTH_FILE'));
		}

		// Get the configured upload path
		$filename = $attach->path();

		// Ensure the file exist
		if (!file_exists($filename))
		{
			App::abort(404, Lang::txt('COM_FORUM_FILE_NOT_FOUND') . ' ' . substr($filename, strlen(PATH_ROOT)));
		}

		// Initiate a new content server and serve up the file
		$server = new \Hubzero\Content\Server();
		$server->filename($filename);
		$server->disposition('inline');
		$server->acceptranges(false); // @TODO fix byte range support

		if (!$server->serve())
		{
			// Should only get here on error
			App::abort(500, Lang::txt('COM_FORUM_SERVER_ERROR'));
		}

		exit;
	}

	/**
	 * Uploads a file to a given directory and returns an attachment string
	 * that is appended to report/comment bodies
	 *
	 * @param   integer  $thread_id  Directory to upload files to
	 * @param   integer  $post_id    Post ID
	 * @return  boolean
	 */
	public function uploadTask($thread_id, $post_id)
	{
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to upload files to this psrsearch forum thread.');
		}

		if (!$thread_id)
		{
			$this->setError(Lang::txt('COM_FORUM_NO_UPLOAD_DIRECTORY'));
			return false;
		}

		// Instantiate an attachment record
		$attachment = Attachment::oneOrNew(Request::getInt('attachment', 0));
		$attachment->set('description', trim(Request::getString('description', '')));
		$attachment->set('parent', $thread_id);
		$attachment->set('post_id', $post_id);

		if ($attachment->isNew())
		{
			$attachment->set('state', Attachment::STATE_PUBLISHED);
		}

		// Incoming file
		$file = Request::getArray('upload', array(), 'files');

		if (!$file || !isset($file['name']) || !$file['name'])
		{
			if ($attachment->get('id'))
			{
				// Only updating the description
				if (!$attachment->save())
				{
					$this->setError($attachment->getError());
					return false;
				}
			}
			return true;
		}

		// Get media config
		$mediaConfig = \Component::params('com_media');

		// Size limit is in MB, so we need to turn it into just B
		$sizeLimit = $mediaConfig->get('upload_maxsize', 10);
		$sizeLimit = $sizeLimit * 1024 * 1024;

		if ($file['size'] > $sizeLimit)
		{
			$max = preg_replace('/<abbr \w+=\\"\w+\\">(\w{1,3})<\\/abbr>/', '$1', \Hubzero\Utility\Number::formatBytes($sizeLimit));

			$this->setError(Lang::txt('COM_FORUM_ERROR_UPLOADING_FILE_TOO_BIG', $max));
			return false;
		}

		// Ensure file names fit.
		$ext = \Filesystem::extension($file['name']);

		// Check that the file type is allowed
		$allowed = array_values(array_filter(explode(',', $mediaConfig->get('upload_extensions'))));

		if (!empty($allowed) && !in_array(strtolower($ext), $allowed))
		{
			$this->setError(Lang::txt('COM_FORUM_ERROR_UPLOADING_INVALID_FILE', implode(', ', $allowed)));
			return false;
		}

		// Upload file
		if (!$attachment->upload($file['name'], $file['tmp_name']))
		{
			$this->setError($attachment->getError());
		}
		else
		{
			// Save entry
			if (!$attachment->save())
			{
				$this->setError($attachment->getError());
			}
		}

		return true;
	}
}
