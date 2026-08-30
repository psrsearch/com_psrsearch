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

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Teams.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Members.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Schools.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Roles.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Certifications.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Training.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

class Admin extends Base
{
	public function __construct()
	{
		$this->redirect_notregistered = false;
		$this->redirect_notactivated = false;

		parent::__construct();
	}

	public function dashboardTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch administration dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$weekAgo  = date('Y-m-d H:i:s', strtotime('-7 days'));
		$monthAgo = date('Y-m-d H:i:s', strtotime('-30 days'));

		// Recently created/modified schools + teams, merged and sorted by time.
		$changes = array();
		foreach (Models\Schools::recent(6) as $r) { $r['kind'] = 'school'; $changes[] = $r; }
		foreach (Models\Teams::recent(6) as $r)   { $r['kind'] = 'team';   $changes[] = $r; }
		usort($changes, function ($a, $b) { return strcmp((string) $b['ts'], (string) $a['ts']); });
		$changes = array_slice($changes, 0, 6);

		$this->view
			->set('stats', array(
				'members'   => Models\Members::admin_count(''),
				'certified' => Models\Members::certified_count(),
				'teams'     => Models\Teams::admin_count(''),
				'schools'   => Models\Schools::count_all(''),
				'trainings' => count(Models\Training::trainings_all()),
			))
			->set('pending', Models\Requests::pending_requests_count())
			->set('trends', array(
				'graded_week'   => Models\ViewedPlots::graded_since($weekAgo),
				'graded_month'  => Models\ViewedPlots::graded_since($monthAgo),
				'requests_month' => Models\Requests::created_since($monthAgo),
			))
			->set('recent_members', Models\Members::recent(6))
			->set('recent_changes', $changes)
			->setLayout('dashboard')
			->display();
	}

	/** Resolve the team in the route, or 404. */
	private function requireTeam()
	{
		$team = Models\Teams::admin_team(Request::getInt('team_id', 0));
		if (!$team)
		{
			App::abort(404, 'Team not found.');
		}
		return $team;
	}

	/** The teams list — paged, filterable, sortable (same style as schools). */
	public function teamsTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission to the psrsearch teams administration.'); }
		if (Request::getMethod() != 'GET') { App::abort(405, 'Method Not Allowed'); }

		$q    = trim(Request::getString('q', ''));
		$sort = Request::getWord('sort', 'name');
		if (!in_array($sort, array('name', 'id', 'members', 'school'), true)) { $sort = 'name'; }
		$dir  = strtolower(Request::getString('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

		$per_page = 50;
		$total    = Models\Teams::admin_count($q);
		$pages    = max(1, (int) ceil($total / $per_page));
		$page     = min(max(1, Request::getInt('page', 1)), $pages);
		$offset   = ($page - 1) * $per_page;

		$this->view
			->set('teams', Models\Teams::admin_list($per_page, $offset, $q, $sort, $dir))
			->set('q', $q)->set('sort', $sort)->set('dir', $dir)
			->set('page', $page)->set('pages', $pages)->set('total', $total)->set('per_page', $per_page)
			->setLayout('teams')
			->display();
	}

	/** A team's detail page: edit, members (paged/filterable), school + owner. */
	public function teamTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission to the psrsearch teams administration.'); }
		if (Request::getMethod() != 'GET') { App::abort(405, 'Method Not Allowed'); }

		$team = $this->requireTeam();
		$tid  = (int) $team['team_id'];

		$q        = trim(Request::getString('q', ''));
		$per_page = 25;
		$total    = Models\Teams::admin_count_members($tid, $q);
		$pages    = max(1, (int) ceil($total / $per_page));
		$page     = min(max(1, Request::getInt('page', 1)), $pages);
		$offset   = ($page - 1) * $per_page;

		$this->view
			->set('team', $team)
			->set('base', '/psrsearch/admin/teams/' . $tid)
			->set('members', Models\Teams::admin_members($tid, $per_page, $offset, $q))
			->set('schools', Models\Schools::names())
			->set('q', $q)->set('page', $page)->set('pages', $pages)->set('total', $total)->set('per_page', $per_page)
			->setLayout('team')
			->display();
	}

	/** Edit a team's name, alias, description and school. */
	public function team_editTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission to edit teams.'); }
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$team = $this->requireTeam();
		$data = array(
			'team_id'         => (int) $team['team_id'],
			'team_name'       => Request::getString('team_name', $team['team_name']),
			'alias'           => Request::getString('alias', $team['alias']),
			'description'     => Request::getString('description', (string) $team['description']),
			'school_id'       => Request::getInt('school_id', (int) $team['school_id']),
			'owner'           => (int) $team['owner'],
			'join_policy'     => (int) $team['join_policy'],
			'discoverability' => (int) $team['discoverability'],
		);

		if (Models\Teams::update($data, (int) $this->member_id))
		{
			Notify::success('Team updated.');
		}
		else
		{
			Notify::error('Could not update the team (the alias may already be in use).');
		}
		App::redirect('/psrsearch/admin/teams/' . (int) $team['team_id']);
	}

	/** Delete a team (guarded: no members, no plot activity). */
	public function team_deleteTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission to delete teams.'); }
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$team   = $this->requireTeam();
		$result = Models\Teams::delete((int) $team['team_id']);

		if ($result)
		{
			Notify::success('Team "' . $team['team_name'] . '" deleted.');
			App::redirect('/psrsearch/admin/teams');
			return;
		}

		Notify::error('This team can only be deleted once it has no members and no plot activity.');
		App::redirect('/psrsearch/admin/teams/' . (int) $team['team_id']);
	}

	/** Add a member to a team. */
	public function team_add_memberTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission to edit teams.'); }
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$team = $this->requireTeam();
		$mid  = Request::getInt('member_id', 0);
		if ($mid)
		{
			Models\Teams::admin_add_member((int) $team['team_id'], $mid);
			Notify::success('Member added to the team.');
		}
		App::redirect('/psrsearch/admin/teams/' . (int) $team['team_id']);
	}

	/** Remove a member from a team. */
	public function team_remove_memberTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission to edit teams.'); }
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$team = $this->requireTeam();
		$mid  = Request::getInt('member_id', 0);
		if ($mid)
		{
			Models\Teams::admin_remove_member((int) $team['team_id'], $mid);
			Notify::success('Member removed from the team.');
		}
		App::redirect('/psrsearch/admin/teams/' . (int) $team['team_id']);
	}

	/** JSON: members matching a query that can be added to this team. */
	public function team_member_searchTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission.'); }
		$team = $this->requireTeam();
		$rows = Models\Teams::admin_search_members_to_add((int) $team['team_id'], Request::getString('q', ''));
		return $this->uploadResult(array('results' => $rows));
	}

	/**
	 * Certification content editor — overview of the levels (the new default
	 * for the Certifications admin tab). The member pass/score report now lives
	 * under certifications_progressTask().
	 */
	/**
	 * The training the editor is acting on. Resolved from the `training` id
	 * request param so one editor serves every training (see PROJECT.md); falls
	 * back to the certification training when none is given, so the legacy
	 * /admin/certifications routes keep working.
	 */
	private function resolveTraining()
	{
		$tid = Request::getInt('training', 0);
		$t = $tid ? Models\Training::training_by_id($tid) : Models\Training::training('certification');
		if (!$t)
		{
			App::abort(404, 'Training not found.');
		}
		return $t;
	}

	/**
	 * Present a training_level row with the legacy key names the cert admin
	 * views expect (cert_type/cert_name/cert_title/cert_description/plot_count),
	 * so the editor templates are unchanged across the framework migration.
	 */
	private function legacyLevel($level)
	{
		if (!$level)
		{
			return $level;
		}
		$level['cert_type']        = $level['level'] ?? null;
		$level['cert_name']        = $level['name'] ?? '';
		$level['cert_title']       = $level['title'] ?? '';
		$level['cert_description'] = $level['description'] ?? '';
		$level['plot_count']       = $level['item_count'] ?? ($level['plot_count'] ?? 0);
		return $level;
	}

	/** legacyLevel() over a list. */
	private function legacyLevels($levels)
	{
		return array_map(array($this, 'legacyLevel'), $levels);
	}

	/** The per-training editor base path (all editor links hang off this). */
	private function trainingBase(array $training)
	{
		return '/psrsearch/admin/trainings/' . (int) $training['id'];
	}

	/** The trainings list — the top of the training admin (registry + create). */
	public function trainingsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch training administration.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$this->view
			->set('trainings', Models\Training::trainings_all())
			->setLayout('trainings')
			->display();
	}

	/** Create a training (registry row), then open its editor. */
	public function training_createTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit training content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		$name = Request::getCmd('name', '');

		if ($name === '')
		{
			Notify::error('A training needs a short name (used in its URL).');
			App::redirect('/psrsearch/admin/trainings');
			return;
		}

		if (Models\Training::training($name))
		{
			Notify::error('A training with that name already exists.');
			App::redirect('/psrsearch/admin/trainings');
			return;
		}

		$id = Models\Training::create_training(array(
			'name'            => $name,
			'title'           => Request::getString('title', $name),
			'description'     => Request::getString('description', ''),
			'credential_role' => Request::getString('credential_role', ''),
			'set_size'        => Request::getInt('set_size', 10),
			'pass_threshold'  => Request::getInt('pass_threshold', 80),
		), (int) $this->member_id);

		Notify::success('Training "' . $name . '" created. Add its levels below.');
		App::redirect('/psrsearch/admin/trainings/' . $id);
	}

	/** Edit a training's own details (title, description, credential, thresholds, active). */
	public function training_editTask()
	{
		if (!$this->admin) { App::abort(403, 'You do not have permission to edit training content.'); }
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$training = $this->resolveTraining();

		Models\Training::save_training((int) $training['id'], array(
			'title'           => Request::getString('title', $training['title']),
			'description'     => Request::getString('description', ''),
			'credential_role' => Request::getString('credential_role', ''),
			'set_size'        => max(1, Request::getInt('set_size', (int) $training['set_size'])),
			'pass_threshold'  => min(100, max(1, Request::getInt('pass_threshold', (int) $training['pass_threshold']))),
			'active'          => Request::getInt('active', 0), // unchecked checkbox posts nothing
		), (int) $this->member_id);

		Notify::success('Training details saved.');
		App::redirect($this->trainingBase($training));
	}

	public function certificationsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch certification administration dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$training       = $this->resolveTraining();
		$certifications = $this->legacyLevels(Models\Training::levels_with_counts((int) $training['id']));

		$this->view
			->set('training', $training)
			->set('base', $this->trainingBase($training))
			->set('certifications', $certifications)
			->set('reorderable', self::REORDER_ENABLED)
			->setLayout('cert_overview')
			->display();
	}

	/** The member pass/score report (formerly the Certifications tab itself). */
	public function certifications_progressTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch certification administration dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$training = $this->resolveTraining();
		$tid      = (int) $training['id'];
		$q        = trim(Request::getString('q', ''));
		$dir      = strtolower(Request::getString('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

		$per_page = 50;
		$total    = Models\Training::count_member_summaries($tid, $q);
		$pages    = max(1, (int) ceil($total / $per_page));
		$page     = min(max(1, Request::getInt('page', 1)), $pages);
		$offset   = ($page - 1) * $per_page;

		$summaries = Models\Training::member_summaries($tid, $per_page, $offset, $q, $dir);

		$this->view
			->set('training', $training)
			->set('base', $this->trainingBase($training))
			->set('summaries', $summaries)
			->set('q', $q)
			->set('dir', $dir)
			->set('page', $page)
			->set('pages', $pages)
			->set('total', $total)
			->set('per_page', $per_page)
			->setLayout('certifications')
			->display();
	}

	/** The plots (questions) belonging to one certification level. */
	public function cert_levelTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$cert_id  = Request::getInt('cert_id', 0);
		$training = $this->resolveTraining();
		$cert     = $this->legacyLevel(Models\Training::level($cert_id));

		if (!$cert)
		{
			App::abort(404, 'Certification not found');
		}

		$per_page = 24;
		$total    = Models\Training::count_items_for_level($cert_id);
		$pages    = max(1, (int) ceil($total / $per_page));
		$page     = min(max(1, Request::getInt('page', 1)), $pages);
		$offset   = ($page - 1) * $per_page;

		$plots = Models\Training::items_for_level($cert_id, $per_page, $offset);

		$this->view
			->set('training', $training)
			->set('base', $this->trainingBase($training))
			->set('cert', $cert)
			->set('certifications', $this->legacyLevels(Models\Training::levels_with_counts((int) $training['id'])))
			->set('plots', $plots)
			->set('page', $page)
			->set('pages', $pages)
			->set('total', $total)
			->set('per_page', $per_page)
			->setLayout('cert_level')
			->display();
	}

	/** Create (no plot_id) or edit (plot_id) a certification_plot. */
	public function cert_plotTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$plot_id  = Request::getInt('plot_id', 0);
		$cert_id  = Request::getInt('cert_id', 0); // optional: which level we came from
		$training = $this->resolveTraining();

		$plot = $plot_id ? Models\Training::item($plot_id) : null;

		if ($plot_id && !$plot)
		{
			App::abort(404, 'Plot not found');
		}

		$certifications = $this->legacyLevels(Models\Training::levels_with_counts((int) $training['id']));
		$assigned = $plot_id ? array_map('intval', Models\Training::item_levels($plot_id)) : ($cert_id ? array($cert_id) : array());

		$this->view
			->set('training', $training)
			->set('base', $this->trainingBase($training))
			->set('plot', $plot)
			->set('cert_id', $cert_id)
			->set('certifications', $certifications)
			->set('assigned', $assigned)
			->setLayout('cert_plot')
			->display();
	}

	/** Save a certification_plot (create or update) and its level assignments. */
	public function cert_plot_saveTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		$data = array(
			'id'            => Request::getInt('id', 0),
			'pulsar'        => Request::getInt('pulsar', 0),
			'rfi'           => Request::getInt('rfi', 0),
			'noise'         => Request::getInt('noise', 0),
			'new'           => Request::getInt('new', 0),
			'jname'         => Request::getString('jname', ''),
			'hint_text'     => Request::getString('hint_text', ''),
			'plot_type'     => Request::getString('plot_type', ''),
			'plot_path'     => Request::getString('plot_path', ''),
			'plot_filename' => Request::getString('plot_filename', ''),
		);

		$plot_id = Models\Training::save_item($data);

		// Reconcile level assignments to the checked set.
		$want = array_map('intval', (array) Request::getVar('levels', array(), 'post'));
		$have = array_map('intval', Models\Training::item_levels($plot_id));

		foreach (array_diff($want, $have) as $cid)
		{
			Models\Training::assign_item($cid, $plot_id);
		}
		foreach (array_diff($have, $want) as $cid)
		{
			Models\Training::unassign_item($cid, $plot_id);
		}

		Notify::success('Certification plot #' . $plot_id . ' saved.');

		$base   = $this->trainingBase($this->resolveTraining());
		$return = Request::getInt('cert_id', 0);
		App::redirect($return ? "$base/level/$return" : "$base/plot/$plot_id");
	}

	/** Delete a certification_plot entirely (and its level memberships). */
	public function cert_plot_deleteTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		$plot_id = Request::getInt('plot_id', 0);
		$cert_id = Request::getInt('cert_id', 0);

		if ($plot_id)
		{
			Models\Training::delete_item($plot_id);
			Notify::success('Certification plot #' . $plot_id . ' deleted.');
		}

		$base = $this->trainingBase($this->resolveTraining());
		App::redirect($cert_id ? "$base/level/$cert_id" : $base);
	}

	/** Assign or unassign a plot to a level from the level view. */
	public function cert_assignTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		$cert_id = Request::getInt('cert_id', 0);
		$plot_id = Request::getInt('plot_id', 0);
		$op      = Request::getCmd('op', 'unassign');

		if ($cert_id && $plot_id)
		{
			if ($op == 'assign')
			{
				Models\Training::assign_item($cert_id, $plot_id);
			}
			else
			{
				Models\Training::unassign_item($cert_id, $plot_id);
			}
		}

		$base = $this->trainingBase($this->resolveTraining());
		App::redirect("$base/level/$cert_id");
	}

	/**
	 * Whether admins may drag-reorder the certification ladder.
	 *
	 * OFF while the legacy Flask certification app is live: Flask hard-wires the
	 * ladder to row id / cert_type (it orders by cert_id and has no concept of
	 * sort_order), so a genuine reorder would make the two apps disagree about
	 * what a member sees next. The reorder plumbing (SortableJS + the endpoint
	 * below + Training::reorder_levels) is fully built so this can
	 * be flipped to true once Flask is retired — appending new levels above the
	 * current max stays safe either way. See PROJECT.md / the ladder model.
	 */
	const REORDER_ENABLED = false;

	/** Create a new certification level (appends to the end of the ladder). */
	public function cert_createTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		$training = $this->resolveTraining();
		$base     = $this->trainingBase($training);

		$name = Request::getCmd('cert_name', '');

		if ($name === '')
		{
			Notify::error('A certification needs a short name (used in its URL).');
			App::redirect($base);
			return;
		}

		$id = Models\Training::create_level((int) $training['id'], array(
			'name'        => $name,
			'title'       => Request::getString('cert_title', $name),
			'description' => Request::getString('cert_description', ''),
			'level'       => Request::getInt('cert_type', 0),   // 0 => default max+1
			'required'    => Request::getInt('required', 1),
			'handler'     => $name,
		));

		Notify::success('Certification "' . $name . '" created.');
		App::redirect("$base/level/$id");
	}

	/** Edit a level's metadata: granted level (cert_type), title, required flag. */
	public function cert_metaTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		$cert_id = Request::getInt('cert_id', 0);
		$cert    = Models\Training::level($cert_id);

		if (!$cert)
		{
			App::abort(404, 'Certification not found');
		}

		Models\Training::save_level($cert_id, array(
			'level'    => Request::getInt('cert_type', (int) $cert['level']),
			'required' => Request::getInt('required', 0),   // unchecked checkbox posts nothing
			'title'    => Request::getString('cert_title', $cert['title']),
		));

		Notify::success('Certification settings saved.');
		App::redirect($this->trainingBase($this->resolveTraining()));
	}

	/**
	 * Persist a new ladder order (JSON: {"order":[id,id,...]}). Gated by
	 * REORDER_ENABLED — see that constant for why. The plumbing is complete so
	 * enabling it is a one-line change once the legacy app is retired.
	 */
	public function cert_reorderTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		if (!self::REORDER_ENABLED)
		{
			return $this->uploadResult(array('error' => array(
				'message' => 'Reordering is disabled while the legacy certification app is live.',
			)));
		}

		$order = array_map('intval', (array) Request::getVar('order', array(), 'post'));

		if ($order)
		{
			Models\Training::reorder_levels($order);
		}

		return $this->uploadResult(array('ok' => true, 'order' => $order));
	}

	/**
	 * Resolve a page slug ('overview' or 'level-<id>') to its certification row
	 * (null for the overview), or 404 on an unknown slug.
	 */
	private function resolveCertPage($slug)
	{
		if ($slug === 'overview')
		{
			return null;
		}

		if (preg_match('/^level-(\d+)$/', $slug, $m))
		{
			$cert = $this->legacyLevel(Models\Training::level((int) $m[1]));

			if (!$cert)
			{
				App::abort(404, 'Certification not found');
			}

			return $cert;
		}

		App::abort(404, 'Unknown certification page');
	}

	/** Edit a certification page (overview or a level) with CKEditor. */
	public function cert_pageTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$slug     = Request::getCmd('slug', 'overview');
		$cert     = $this->resolveCertPage($slug);
		$training = $this->resolveTraining();

		$this->view
			->set('training', $training)
			->set('base', $this->trainingBase($training))
			->set('slug', $slug)
			->set('cert', $cert)
			->set('content', Models\Training::page_content((int) $training['id'], $slug))
			->setLayout('cert_page')
			->display();
	}

	/** Save a certification page's HTML content (raw, from CKEditor). */
	public function cert_page_saveTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to edit certification content.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}

		Request::checkToken();

		$slug = Request::getCmd('slug', '');
		$this->resolveCertPage($slug); // validates the slug (404 otherwise)
		$training = $this->resolveTraining();

		// The editor produces HTML; keep it verbatim (admin-authored content).
		$html = Request::getVar('content', '', 'post', 'string', 2); // 2 = JREQUEST_ALLOWRAW

		Models\Training::save_page_content((int) $training['id'], $slug, $html, $this->member_id);

		Notify::success('Certification page saved.');

		App::redirect($this->trainingBase($training) . '/page/' . $slug);
	}

	/** Where admin-uploaded certification media (images / videos) is stored. */
	const CERT_MEDIA_ROOT = '/var/www/flask/certification/psc/static/certifications/media';

	/** Upload an image from the editor (CKEditor SimpleUploadAdapter). */
	public function cert_upload_imageTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to upload certification media.');
		}
		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		$this->handleCertMediaUpload(array('png', 'jpg', 'jpeg', 'gif', 'webp'), 'image/', 8 * 1024 * 1024, 'img');
	}

	/** Upload a (self-hosted) video from the editor. */
	public function cert_upload_videoTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to upload certification media.');
		}
		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		$this->handleCertMediaUpload(array('mp4', 'webm', 'ogg', 'ogv', 'mov'), 'video/', 200 * 1024 * 1024, 'vid');
	}

	/**
	 * Validate and store an uploaded media file, then return a JSON result in
	 * the shape CKEditor's SimpleUploadAdapter expects ({url} or {error}).
	 */
	private function handleCertMediaUpload(array $exts, $mime_prefix, $max_bytes, $prefix)
	{
		$file = isset($_FILES['upload']) ? $_FILES['upload'] : null;

		if (!$file || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK)
		{
			return $this->uploadResult(array('error' => array('message' => 'No file was received.')));
		}
		if ((int) $file['size'] <= 0 || (int) $file['size'] > $max_bytes)
		{
			return $this->uploadResult(array('error' => array('message' => 'The file is empty or too large.')));
		}

		$ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
		if (!in_array($ext, $exts, true))
		{
			return $this->uploadResult(array('error' => array('message' => 'Unsupported file type.')));
		}

		// Sniff the real content type so the extension can't lie.
		if (function_exists('finfo_open'))
		{
			$fi = finfo_open(FILEINFO_MIME_TYPE);
			$mime = (string) finfo_file($fi, $file['tmp_name']);
			finfo_close($fi);

			if ($mime !== '' && strpos($mime, $mime_prefix) !== 0)
			{
				return $this->uploadResult(array('error' => array('message' => 'File content does not match its type.')));
			}
		}

		if (!is_dir(self::CERT_MEDIA_ROOT) && !@mkdir(self::CERT_MEDIA_ROOT, 0755, true))
		{
			return $this->uploadResult(array('error' => array('message' => 'The media store is not writable.')));
		}

		$name = $prefix . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
		$dest = self::CERT_MEDIA_ROOT . '/' . $name;

		if (!move_uploaded_file($file['tmp_name'], $dest))
		{
			return $this->uploadResult(array('error' => array('message' => 'Could not store the file.')));
		}
		@chmod($dest, 0644);

		return $this->uploadResult(array('url' => '/psrsearch/certmedia/' . $name));
	}

	private function uploadResult(array $data)
	{
		header('Content-Type: application/json');
		echo json_encode($data);
		exit;
	}

    public function impersonateTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to impersonate other members.');
		}

		// State-changing (pins this admin's session to another member).
		// Require POST + CSRF token so it can't be set cross-site via
		// <img src=".../impersonate/1">.
		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		$member_id = Request::getInt('member_id', null);

		if ($member_id)
		{
			Session::set('impersonate', $member_id);
		}

		App::redirect("/psrsearch/admin/members");
	}

	public function unimpersonateTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to impersonate other members.');
		}

		if (Request::getMethod() != 'POST')
		{
			App::abort(404, 'Not Found');
		}

		Request::checkToken();

		Session::set('impersonate', null);

		App::redirect("/psrsearch/admin/members");
	}

	public function membersTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch members administration dashboard.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$q    = trim(Request::getString('q', ''));
		$sort = Request::getWord('sort', 'name');
		if (!in_array($sort, array('name', 'id', 'type', 'email', 'username'), true)) { $sort = 'name'; }
		$dir  = strtolower(Request::getString('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

		$per_page = 50;
		$total    = Models\Members::admin_count($q);
		$pages    = max(1, (int) ceil($total / $per_page));
		$page     = min(max(1, Request::getInt('page', 1)), $pages);
		$offset   = ($page - 1) * $per_page;

		$this->view
			->set('members', Models\Members::admin_list($per_page, $offset, $q, $sort, $dir))
			->set('q', $q)->set('sort', $sort)->set('dir', $dir)
			->set('page', $page)->set('pages', $pages)->set('total', $total)->set('per_page', $per_page)
			->set('impersonating', Session::get('impersonate', null))
			->setLayout('members')
			->display();
	}

    public function profileTask()
    {
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch administrative member profiles view.');
		}

		$id = Request::getInt('id', null);

		$member = Models\Members::admin_member($id);
		$roles = Models\Roles::roles($id);

		if ($member == false)
		{
			App::abort(404, "Member not found");
		}

		$member_type = $member['member_type'];
		$isactivated = $member['activated'];

		// The profile has two POST forms: 'details' (name/type/activation) and
		// 'roles' (the role checkboxes). Branch so saving one never clobbers the
		// other (the roles form treats an absent checkbox as "remove").
		if ( Request::getMethod() == 'POST' && Request::getCmd('form', 'roles') === 'details' )
		{
			Request::checkToken();

			Models\Members::change_name($id, Request::getString('firstname', $member['firstname']), Request::getString('lastname', $member['lastname']));
			Models\Members::set_membertype($id, Request::getInt('member_type', (int) $member['member_type_id']));
			Models\Members::set_activated($id, Request::getInt('activated', 0));

			Notify::success('Member details saved.');
			App::redirect('/psrsearch/admin/members/' . (int) $id);
			return;
		}

		if ( Request::getMethod() == 'POST' )
		{
			Request::checkToken();

			$admin_role = Request::getCmd('admin-role', null);
			$psc_certified_role = Request::getCmd('psc-certified-role', null);
			$team_creator_role = Request::getCmd('team-creator-role', null);
			$survey_creator_role = Request::getCmd('survey-creator-role', null);
			$member_role = Request::getCmd('member-role', null);
			$astronomer_role = Request::getCmd('astronomer-role', null);

			if ($admin_role)
			{
				Models\Roles::add_to_role($id, 'admin');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'admin');
			}

			if ($psc_certified_role)
			{
				Models\Roles::add_to_role($id, 'psc-certified');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'psc-certified');
			}

			if ($team_creator_role)
			{
				Models\Roles::add_to_role($id, 'team-creator');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'team-creator');
			}

			if ($survey_creator_role)
			{
				Models\Roles::add_to_role($id, 'survey-creator');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'survey-creator');
			}

			if ($member_role)
			{
				Models\Roles::add_to_role($id, 'member');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'member');
			}

			if ($astronomer_role)
			{
				Models\Roles::add_to_role($id, 'astronomer');
			}
			else
			{
				Models\Roles::remove_from_role($id, 'astronomer');
			}

			App::redirect(Request::current());
		}
		else if (Request::getMethod() == 'GET')
		{
			$surveys_acl = Models\Surveys::surveys_acl($member['member_id']);
			$teams_acl = Models\Teams::teams_acl($member['member_id']);

			$teams = array();
			$data = array();

			$team_leader = False;
	
			foreach($teams_acl as $team)
			{
				$data['team_name'] = $team['team_name'];
				$data['num_plots_reviewed'] = Models\ViewedPlots::team_viewed_plots_total($team['team_id'], $member['member_id']);
				$data['num_known'] = Models\ViewedPlots::team_viewed_plots_known_count($team['team_id'], $member['member_id']);
				$data['num_new'] = Models\ViewedPlots::team_viewed_plots_newpulsar($team['team_id'], $member['member_id']);
				$data['num_maybe'] = Models\ViewedPlots::team_viewed_plots_maybe($team['team_id'], $member['member_id']);
				$data['num_rfi'] = Models\ViewedPlots::team_viewed_plots_rfi($team['team_id'], $member['member_id']);
				$data['num_noise'] = Models\ViewedPlots::team_viewed_plots_noise($team['team_id'], $member['member_id']);
				$data['num_activated_members'] = Models\Teams::activated_member_count($team['team_id'], $member['member_id']);
				$data['num_inactivated_members'] = Models\Teams::inactivated_member_count($team['team_id'], $member['member_id']);
				$data['team_id'] = $team['team_id'];
				$data['leader'] = $team['leader'];
				$data['member'] = $team['member'];
				$data['mentor'] = $team['mentor'];
	
				if ($team['leader'])
				{
					$team_leader = True;
				}
	
				$teams[] = $data;
			}
	
			$surveys = array();
			$data = array();

			foreach($surveys_acl as $survey)
			{
				$data['alias'] = $survey['alias'];
				$data['title'] = $survey['title'];
				$data['num_plots_reviewed'] = Models\ViewedPlots::survey_viewed_plots_total($survey['survey_id'], $member['member_id']);
				$data['num_known'] = Models\ViewedPlots::survey_viewed_plots_known_count($survey['survey_id'], $member['member_id']);
				$data['num_new'] = Models\ViewedPlots::survey_viewed_plots_newpulsar($survey['survey_id'], $member['member_id']);
				$data['num_maybe'] = Models\ViewedPlots::survey_viewed_plots_maybe($survey['survey_id'], $member['member_id']);
				$data['num_rfi'] = Models\ViewedPlots::survey_viewed_plots_rfi($survey['survey_id'], $member['member_id']);
				$data['num_noise'] = Models\ViewedPlots::survey_viewed_plots_noise($survey['survey_id'], $member['member_id']);
				$data['survey_id'] = $survey['survey_id'];
				$data['owner'] = $survey['owner'];
				$data['manager'] = $survey['manager'];
				$data['member'] = $survey['member'];
				$data['experience'] = $survey['experience'];
				$data['nplots'] = $survey['nplots'];
	
				$surveys[] = $data;
			}

			$user_id = Models\Usermap::user_id($member['member_id']);

			$this->view
				->setLayout('profile')
				->set('member', $member)
				->set('roles', $roles)
				->set('member_type', $member_type)
				->set('activated', $isactivated)
				->set('surveys', $surveys)
				->set('teams', $teams)
				->set('user_id', $user_id)
				->display();

			return;
        }

		App::abort(404, "Not Found");
	}

	/**
	 * Apply an admin accept/reject to a pending request. Self-contained (not
	 * routed through the member-facing requests endpoint): on accept it grants
	 * the requested access — team member/leader/mentor, survey owner/manager/
	 * member/team, or a PSC role — then marks the request; on reject it just
	 * marks it declined.
	 */
	private function applyRequestAction(array $req, $action)
	{
		$rid    = (int) $req['id'];
		$cat    = (string) $req['category'];
		$type   = (string) $req['type'];
		$target = (int) $req['target_id'];
		$who    = (int) $req['member_id'];   // for survey team_member this is a team id

		if ($action === 'reject')
		{
			Models\Requests::reject_request_id($rid, (int) $this->member_id);
			Notify::success('Request rejected.');
			return;
		}

		// accept: grant the requested access, then mark the request accepted.
		if ($cat === 'team')
		{
			if ($type === 'member') { Models\Teams::grant_member_access($target, $who); }
			else if ($type === 'leader') { Models\Teams::grant_leader_access($target, $who); }
			else if ($type === 'mentor') { Models\Teams::grant_mentor_access($target, $who); }
		}
		else if ($cat === 'survey')
		{
			if ($type === 'owner') { Models\Surveys::grant_owner_access($target, $who); }
			else if ($type === 'manager') { Models\Surveys::grant_manager_access($target, $who); }
			else if ($type === 'member') { Models\Surveys::grant_member_access($target, $who); }
			else if ($type === 'team_member') { Models\Surveys::grant_team_access($target, $who); }
		}
		else if ($cat === 'role')
		{
			Models\Roles::add_to_role($who, $type);
		}

		Models\Requests::accept_request_id($rid, (int) $this->member_id);
		Notify::success('Request accepted.');
	}

	public function requestsTask()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch requests administration dashboard.');
		}

		$filter = Request::getCmd('filter', 'all');
		if (!in_array($filter, array('all', 'roles', 'teams', 'surveys')))
		{
			$filter = 'all';
		}

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();
			$req    = Models\Requests::request(Request::getInt('request_id', 0));
			$action = Request::getCmd('action', '');
			if ($req && in_array($action, array('accept', 'reject')))
			{
				$this->applyRequestAction($req, $action);
			}
			App::redirect('/psrsearch/admin/requests' . ($filter === 'all' ? '' : '/' . $filter));
			return;
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$team_requests = Models\Requests::team_requests(null, null, null, null, 1);
		$survey_requests = Models\Requests::survey_requests(null, null, null, null, 1);
		$survey_team_requests = Models\Requests::survey_requests(null, 'team_member', null, null, 1);
		$role_requests = Models\Requests::role_requests(null, null, null, null, 1);

		$this->view
			->set('team_requests', $team_requests)
			->set('survey_requests', $survey_requests)
			->set('survey_team_requests', $survey_team_requests)
			->set('role_requests', $role_requests)
			->set('counts', Models\Requests::pending_requests_count())
			->set('filter', $filter)
			->setLayout('requests')
			->display();
    }

	/** Guard shared by every school admin task. */
	private function requireSchoolAdmin()
	{
		if (!$this->admin)
		{
			App::abort(403, 'You do not have permission to the psrsearch schools administration.');
		}
	}

	/** Resolve the school in the route, or 404. */
	private function requireSchool()
	{
		$school = Models\Schools::school(Request::getInt('school_id', 0));
		if (!$school)
		{
			App::abort(404, 'School not found.');
		}
		return $school;
	}

	/** The schools list — paged + filterable (same paged style as the rest). */
	public function schoolsTask()
	{
		$this->requireSchoolAdmin();

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		$q        = trim(Request::getString('q', ''));
		$sort     = Request::getWord('sort', 'name');
		if (!in_array($sort, array('name', 'id', 'members', 'teams'), true)) { $sort = 'name'; }
		$dir      = strtolower(Request::getString('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

		$per_page = 50;
		$total    = Models\Schools::count_all($q);
		$pages    = max(1, (int) ceil($total / $per_page));
		$page     = min(max(1, Request::getInt('page', 1)), $pages);
		$offset   = ($page - 1) * $per_page;

		$this->view
			->set('schools', Models\Schools::all($per_page, $offset, $q, $sort, $dir))
			->set('q', $q)
			->set('sort', $sort)
			->set('dir', $dir)
			->set('page', $page)
			->set('pages', $pages)
			->set('total', $total)
			->set('per_page', $per_page)
			->setLayout('schools')
			->display();
	}

	/** Create a school, then open its detail page. */
	public function school_createTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$name = trim(Request::getString('schoolname', ''));
		if ($name === '')
		{
			Notify::error('A school needs a name.');
			App::redirect('/psrsearch/admin/schools');
			return;
		}

		$id = Models\Schools::create($name, Request::getString('address', ''), (int) $this->member_id);
		if (!$id)
		{
			Notify::error('Could not create the school (the name may already exist).');
			App::redirect('/psrsearch/admin/schools');
			return;
		}

		Notify::success('School "' . $name . '" created.');
		App::redirect('/psrsearch/admin/schools/' . $id);
	}

	/** A school's detail page: edit, members (paged/filterable), teams. */
	public function schoolTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'GET') { App::abort(405, 'Method Not Allowed'); }

		$school = $this->requireSchool();
		$sid    = (int) $school['school_id'];

		$q        = trim(Request::getString('q', ''));
		$per_page = 25;
		$total    = Models\Schools::count_members($sid, $q);
		$pages    = max(1, (int) ceil($total / $per_page));
		$page     = min(max(1, Request::getInt('page', 1)), $pages);
		$offset   = ($page - 1) * $per_page;

		$this->view
			->set('school', $school)
			->set('base', '/psrsearch/admin/schools/' . $sid)
			->set('members', Models\Schools::members($sid, $per_page, $offset, $q))
			->set('teams', Models\Schools::teams($sid))
			->set('q', $q)
			->set('page', $page)
			->set('pages', $pages)
			->set('total', $total)
			->set('per_page', $per_page)
			->setLayout('school')
			->display();
	}

	/** Edit a school's name + address. */
	public function school_editTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$school = $this->requireSchool();
		Models\Schools::update((int) $school['school_id'], Request::getString('schoolname', $school['schoolname']), Request::getString('address', ''), (int) $this->member_id);
		Notify::success('School updated.');
		App::redirect('/psrsearch/admin/schools/' . (int) $school['school_id']);
	}

	/** Delete a school (only when it has no members or teams). */
	public function school_deleteTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$school = $this->requireSchool();
		$result = Models\Schools::delete((int) $school['school_id']);

		if ($result)
		{
			Notify::success('School "' . $result['schoolname'] . '" deleted.');
			App::redirect('/psrsearch/admin/schools');
			return;
		}

		Notify::error('Remove this school\'s members and teams before deleting it.');
		App::redirect('/psrsearch/admin/schools/' . (int) $school['school_id']);
	}

	/** Move a member into this school. */
	public function school_add_memberTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$school = $this->requireSchool();
		$mid    = Request::getInt('member_id', 0);
		if ($mid)
		{
			Models\Schools::add_member((int) $school['school_id'], $mid);
			Notify::success('Member added to the school.');
		}
		App::redirect('/psrsearch/admin/schools/' . (int) $school['school_id']);
	}

	/** Remove a member from this school (clears their school_id). */
	public function school_remove_memberTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$school = $this->requireSchool();
		$mid    = Request::getInt('member_id', 0);
		if ($mid)
		{
			Models\Schools::remove_member((int) $school['school_id'], $mid);
			Notify::success('Member removed from the school.');
		}
		App::redirect('/psrsearch/admin/schools/' . (int) $school['school_id']);
	}

	/** Move an existing team into this school. */
	public function school_add_teamTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$school = $this->requireSchool();
		$tid    = Request::getInt('team_id', 0);
		if ($tid)
		{
			Models\Schools::add_team((int) $school['school_id'], $tid);
			Notify::success('Team moved into the school.');
		}
		App::redirect('/psrsearch/admin/schools/' . (int) $school['school_id']);
	}

	/** Delete a team from this school (guarded against orphaning). */
	public function school_remove_teamTask()
	{
		$this->requireSchoolAdmin();
		if (Request::getMethod() != 'POST') { App::abort(405, 'Method Not Allowed'); }
		Request::checkToken();

		$school = $this->requireSchool();
		$tid    = Request::getInt('team_id', 0);
		if ($tid)
		{
			$res = Models\Teams::delete($tid);
			if ($res) { Notify::success('Team deleted.'); }
			else { Notify::error('Could not delete that team.'); }
		}
		App::redirect('/psrsearch/admin/schools/' . (int) $school['school_id']);
	}

	/** JSON: members matching a query that can be added to this school. */
	public function school_member_searchTask()
	{
		$this->requireSchoolAdmin();
		$school = $this->requireSchool();
		$rows = Models\Schools::search_members_to_add((int) $school['school_id'], Request::getString('q', ''));
		return $this->uploadResult(array('results' => $rows));
	}

	/** JSON: teams (in other schools) matching a query that can be moved in. */
	public function school_team_searchTask()
	{
		$this->requireSchoolAdmin();
		$school = $this->requireSchool();
		$rows = Models\Schools::teams_not_in((int) $school['school_id'], Request::getString('q', ''));
		return $this->uploadResult(array('results' => $rows));
	}
}
