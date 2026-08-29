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

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Certifications.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once 'base.php';

/**
 * The training controller. Generic shell (see CERT_MIGRATION_PLAN.md): a
 * member works through training "modules"; today the only module is
 * `certification`, ported from the standalone Flask app. Future modules plug
 * in via the module dispatch below without disturbing this one.
 *
 * URLs (router.php):
 *   GET  /psrsearch/training[/certification]              overview / resume
 *   GET  /psrsearch/training/certification/<cert_name>    a level's current plot / result
 *   POST /psrsearch/training/certification/start          begin the next level
 *   POST /psrsearch/training/certification/grade          grade the current plot
 *   POST /psrsearch/training/certification/reset          start certification over
 *
 * All state changes are POST + CSRF token; reads are GET. All SQL is in
 * models/Certifications.php.
 */
class Training extends Base
{
	/**
	 * Guard: this controller is members-only (the whole point is to get
	 * certified), and today serves only the certification module. Returns the
	 * module name or aborts.
	 */
	private function module()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You must be a registered psrsearch member to train.');
		}

		$module = Request::getCmd('module', 'certification');

		if ($module !== 'certification')
		{
			App::abort(404, 'Unknown training module.');
		}

		return $module;
	}

	/** The member's highest attained ladder rung (0 if none). */
	private function level()
	{
		return (int) Models\Certifications::member_rung($this->member_id);
	}

	/**
	 * If the member has passed every required level, finalize certification and
	 * bounce to the dashboard. Returns true when it redirected (caller should
	 * stop). The ceiling is dynamic (the ladder's required levels), not a
	 * hard-coded count — see Certifications::is_fully_certified().
	 */
	private function completeIfFullyCertified()
	{
		if (Models\Certifications::is_fully_certified($this->member_id))
		{
			Models\Certifications::mark_certified($this->member_id);
			App::redirect('/psrsearch');
			return true;
		}
		return false;
	}

	/** Base path for this module's links (single source, so a rename is cheap). */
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
		$module = $this->module();

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		if ($this->completeIfFullyCertified())
		{
			return;
		}

		$level = $this->level();
		$next  = Models\Certifications::next_certification($this->member_id);
		$total = count(Models\Certifications::certifications_with_counts());

		Pathway::append('Certification', $this->base($module));

		$this->view
			->setLayout('overview')
			->set('module', $module)
			->set('base', $this->base($module))
			->set('level', $level)
			->set('total', $total)
			->set('next', $next)
			->set('member', $this->member)
			->set('page_content', Models\Certifications::page_content('overview'))
			->setError($this->getError())
			->display();
	}

	/**
	 * Begin the next level: seed a fresh 10-plot set (idempotent) and send the
	 * member to that level's page.
	 */
	public function startTask()
	{
		$module = $this->module();

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		if ($this->completeIfFullyCertified())
		{
			return;
		}

		$next = Models\Certifications::next_certification($this->member_id);

		if (!$next)
		{
			App::redirect('/psrsearch');
			return;
		}

		Models\Certifications::start_set($this->member_id, $next['id']);

		// Show the level's intro/instructions page before grading begins.
		App::redirect($this->base($module) . '/' . $next['cert_name'] . '/intro');
	}

	/**
	 * The per-level intro/instructions page shown after "Get started", before
	 * grading. Renders the level's editable page content (slug level-<id>) with
	 * a "Begin grading" action. Mirrors the Flask certification.html step.
	 */
	public function introTask()
	{
		$module = $this->module();

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		if ($this->completeIfFullyCertified())
		{
			return;
		}

		$level = $this->level();
		$cert  = Models\Certifications::next_certification($this->member_id);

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

		Pathway::append('Certification', $this->base($module));
		Pathway::append($cert['cert_title'], $this->base($module) . '/' . $cert['cert_name'] . '/intro');

		$this->view
			->setLayout('intro')
			->set('module', $module)
			->set('base', $this->base($module))
			->set('cert', $cert)
			->set('level', $level)
			->set('member', $this->member)
			->set('page_content', Models\Certifications::page_content('level-' . (int) $cert['id']))
			->setError($this->getError())
			->display();
	}

	/**
	 * Render one level: the current plot to grade, or — when the set is
	 * exhausted (a result was just flashed) — the pass/fail result. Redirects
	 * to the correct level if the member asks for one they're not on.
	 */
	public function levelTask()
	{
		$module = $this->module();

		if (Request::getMethod() != 'GET')
		{
			App::abort(405, 'Method Not Allowed');
		}

		if ($this->completeIfFullyCertified())
		{
			return;
		}

		$level = $this->level();
		$cert  = Models\Certifications::next_certification($this->member_id);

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

		Pathway::append('Certification', $this->base($module));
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

		$plot = Models\Certifications::current_plot($this->member_id);

		// No plot and no result means no attempt in progress — start one.
		if (!$plot)
		{
			App::redirect($this->base($module));
			return;
		}

		list($correct, $completed) = Models\Certifications::progress($this->member_id);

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
	 * Grade the current plot, then advance: back to the same level for the
	 * next plot, or — if that was the last — finish and show the result.
	 */
	public function gradeTask()
	{
		$module = $this->module();

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		if ($this->completeIfFullyCertified())
		{
			return;
		}

		$level = $this->level();
		$cert  = Models\Certifications::next_certification($this->member_id);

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

		$result = Models\Certifications::grade_plot($this->member_id, $cert['cert_name'], $answer);

		if ($result)
		{
			Session::set('psc.cert.feedback', $result);
		}

		// Was that the last plot? Finish the attempt and stash the outcome.
		if (Models\Certifications::current_plot($this->member_id) === null)
		{
			$fin = Models\Certifications::finish($this->member_id, $cert['id']);
			Session::set('psc.cert.result', $fin);
		}

		App::redirect($this->base($module) . '/' . $cert['cert_name']);
	}

	/**
	 * Start certification over: clear the member's set and completion history.
	 */
	public function resetTask()
	{
		$module = $this->module();

		if (Request::getMethod() != 'POST')
		{
			App::abort(405, 'Method Not Allowed');
		}
		Request::checkToken();

		Models\Certifications::reset($this->member_id);

		App::redirect($this->base($module));
	}
}
