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

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Training.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

/**
 * The training controller (see PROJECT.md). A member works through a laddered
 * "training", identified by its slug in the URL (the `module` segment). Today
 * the registry holds one training — `certification`, migrated from the legacy
 * Flask app into the psrsearch_training_* tables — but the flow is generic:
 * additional trainings appear here automatically once registered.
 *
 * URLs (router.php):
 *   GET  /psrsearch/training[/<slug>]                 overview / resume
 *   GET  /psrsearch/training/<slug>/<level>           a level's current item / result
 *   GET  /psrsearch/training/<slug>/<level>/intro     the level's intro page
 *   POST /psrsearch/training/<slug>/start             begin the next level
 *   POST /psrsearch/training/<slug>/grade             grade the current item
 *   POST /psrsearch/training/<slug>/reset             start the training over
 *
 * All state changes are POST + CSRF token; reads are GET. All SQL is in
 * models/Training.php.
 */
class Training extends Base
{
	/**
	 * Guard + resolve: this controller is members-only, and the `module` URL
	 * segment names a training in the registry. Returns the training row or
	 * aborts.
	 */
	private function training()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You must be a registered psrsearch member to train.');
		}

		$slug = Request::getCmd('module', 'certification');
		$training = Models\Training::training($slug);

		if (!$training)
		{
			App::abort(404, 'Unknown training.');
		}

		return $training;
	}

	/** The member's highest attained ladder rung in a training (0 if none). */
	private function level($training_id)
	{
		return (int) Models\Training::member_rung($this->member_id, (int) $training_id);
	}

	/**
	 * If the member has passed every required level of the training, grant its
	 * credential and bounce to the dashboard. Returns true when it redirected
	 * (caller should stop).
	 */
	private function completeIfDone(array $training)
	{
		if (Models\Training::is_complete($this->member_id, (int) $training['id']))
		{
			Models\Training::grant_credential($this->member_id, $training);
			App::redirect('/psrsearch');
			return true;
		}
		return false;
	}

	/**
	 * Present a training_level row with the legacy plot/level key names
	 * (cert_type/cert_name/cert_title/cert_description) the member views expect,
	 * so the rendering layer is unchanged across the framework migration.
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
		return $level;
	}

	/** Base path for this training's links. */
	private function base($module)
	{
		return '/psrsearch/training/' . $module;
	}

	/**
	 * Landing page: intro + "Get Started" (which POSTs to start). Shows the
	 * member's current level.
	 */
	public function overviewTask()
	{
		$training = $this->training();
		$module   = $training['name'];
		$tid      = (int) $training['id'];

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		if ($this->completeIfDone($training))
		{
			return;
		}

		$level = $this->level($tid);
		$next  = $this->legacyLevel(Models\Training::next_level($this->member_id, $tid));
		$total = Models\Training::level_count($tid);

		Pathway::append($training['title'], $this->base($module));

		$this->view
			->setLayout('overview')
			->set('module', $module)
			->set('base', $this->base($module))
			->set('level', $level)
			->set('total', $total)
			->set('next', $next)
			->set('member', $this->member)
			->set('page_content', Models\Training::page_content($tid, 'overview'))
			->setError($this->getError())
			->display();
	}

	/**
	 * Begin the next level: seed a fresh set (idempotent) and send the member to
	 * that level's intro page.
	 */
	public function startTask()
	{
		$training = $this->training();
		$module   = $training['name'];
		$tid      = (int) $training['id'];

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		if ($this->completeIfDone($training))
		{
			return;
		}

		$next = Models\Training::next_level($this->member_id, $tid);

		if (!$next)
		{
			App::redirect('/psrsearch');
			return;
		}

		Models\Training::start_attempt($this->member_id, $tid, (int) $next['id']);

		// Show the level's intro/instructions page before grading begins.
		App::redirect($this->base($module) . '/' . $next['name'] . '/intro');
	}

	/**
	 * The per-level intro/instructions page shown after "Get started", before
	 * grading. Renders the level's editable page content (slug level-<id>).
	 */
	public function introTask()
	{
		$training = $this->training();
		$module   = $training['name'];
		$tid      = (int) $training['id'];

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		if ($this->completeIfDone($training))
		{
			return;
		}

		$level = $this->level($tid);
		$cert  = $this->legacyLevel(Models\Training::next_level($this->member_id, $tid));

		if (!$cert)
		{
			App::redirect('/psrsearch');
			return;
		}

		// Can't view an intro for a level you're not on.
		$requested = Request::getCmd('level_name', $cert['cert_name']);
		if ($requested !== $cert['cert_name'])
		{
			App::redirect($this->base($module) . '/' . $cert['cert_name'] . '/intro');
			return;
		}

		Pathway::append($training['title'], $this->base($module));
		Pathway::append($cert['cert_title'], $this->base($module) . '/' . $cert['cert_name'] . '/intro');

		$this->view
			->setLayout('intro')
			->set('module', $module)
			->set('base', $this->base($module))
			->set('cert', $cert)
			->set('level', $level)
			->set('member', $this->member)
			->set('page_content', Models\Training::page_content($tid, 'level-' . (int) $cert['id']))
			->setError($this->getError())
			->display();
	}

	/**
	 * Render one level: the current item to grade, or — when the set is
	 * exhausted (a result was just flashed) — the pass/fail result.
	 */
	public function levelTask()
	{
		$training = $this->training();
		$module   = $training['name'];
		$tid      = (int) $training['id'];

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		if ($this->completeIfDone($training))
		{
			return;
		}

		$level = $this->level($tid);
		$cert  = $this->legacyLevel(Models\Training::next_level($this->member_id, $tid));

		if (!$cert)
		{
			App::redirect('/psrsearch');
			return;
		}

		// Can't pick a level you're not on: redirect to your actual next level.
		$requested = Request::getCmd('level_name', $cert['cert_name']);
		if ($requested !== $cert['cert_name'])
		{
			App::redirect($this->base($module) . '/' . $cert['cert_name']);
			return;
		}

		// A just-finished attempt stashes its result for this one render.
		$result   = Session::get('psc.cert.result', null);
		$feedback = Session::get('psc.cert.feedback', null);
		Session::set('psc.cert.result', null);
		Session::set('psc.cert.feedback', null);

		Pathway::append($training['title'], $this->base($module));
		Pathway::append($cert['cert_title'], $this->base($module) . '/' . $cert['cert_name']);

		if ($result)
		{
			// Finished: show score + pass/fail.
			$this->view
				->setLayout($cert['cert_name'])
				->set('module', $module)
				->set('base', $this->base($module))
				->set('cert', $cert)
				->set('level', $level)
				->set('member', $this->member)
				->set('finished', true)
				->set('passed', (bool) $result['passed'])
				->set('score', (int) $result['score'])
				->set('feedback', $feedback)
				->setError($this->getError())
				->display();
			return;
		}

		$plot = Models\Training::current_item($this->member_id, $tid);

		// No item and no result means no attempt in progress — start one.
		if (!$plot)
		{
			App::redirect($this->base($module));
			return;
		}

		list($correct, $completed) = Models\Training::progress($this->member_id, $tid);

		$this->view
			->setLayout($cert['cert_name'])
			->set('module', $module)
			->set('base', $this->base($module))
			->set('cert', $cert)
			->set('level', $level)
			->set('member', $this->member)
			->set('plot', $plot)
			->set('correct', $correct)
			->set('completed', $completed)
			->set('feedback', $feedback)
			->set('finished', false)
			->setError($this->getError())
			->display();
	}

	/**
	 * Grade the current item, then advance: back to the same level for the next
	 * item, or — if that was the last — finish and show the result.
	 */
	public function gradeTask()
	{
		$training = $this->training();
		$module   = $training['name'];
		$tid      = (int) $training['id'];

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		if ($this->completeIfDone($training))
		{
			return;
		}

		$cert = Models\Training::next_level($this->member_id, $tid);

		if (!$cert)
		{
			App::redirect('/psrsearch');
			return;
		}

		$answer = array(
			'type'        => Request::getString('type', null),
			'jname'       => Request::getString('jname', ''),
			'bestprofile' => Request::getFloat('bestprofile', 0),
			'dm'          => Request::getFloat('dm', 0),
			'phasetime'   => Request::getFloat('phasetime', 0),
			'phasefreq'   => Request::getFloat('phasefreq', 0),
			'npdm'        => Request::getFloat('npdm', 0),
			'sndm'        => Request::getFloat('sndm', 0),
		);

		$result = Models\Training::grade($this->member_id, $cert, $answer);

		if ($result)
		{
			Session::set('psc.cert.feedback', $result);
		}

		// Was that the last item? Finish the attempt and stash the outcome.
		if (Models\Training::current_item($this->member_id, $tid) === null)
		{
			$fin = Models\Training::finish($this->member_id, $tid, (int) $cert['id']);
			Session::set('psc.cert.result', $fin);
		}

		App::redirect($this->base($module) . '/' . $cert['name']);
	}

	/**
	 * Start the training over: clear the member's attempt and completion history.
	 */
	public function resetTask()
	{
		$training = $this->training();
		$module   = $training['name'];

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		Models\Training::reset($this->member_id, (int) $training['id']);

		App::redirect($this->base($module));
	}
}
