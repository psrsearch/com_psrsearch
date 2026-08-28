<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Search.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include "base.php";

class Search extends Base
{
	public function displayTask()
    {
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view psrsearch plots.');
		}

		$admin = Models\Roles::in_role($this->member_id, array('admin'));

		if (Request::getMethod() == 'POST')
		{
			Request::checkToken();

			$submit = Request::getCmd('submit', null);

			if ($submit == 'plotid')
			{
				$plotid = Request::getInt('plotid', null);

				$plot = Models\Plots::plot_data($plotid);

				if (!$plot)
				{
					Notify::error('Plot #' . $plotid . ' does not exist.');
					App::redirect('/psrsearch/search');
				}

				if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read') && !$admin)
				{
					Notify::error('Plot #' . $plotid . " belongs to survey you do not have permission to access.");
					App::redirect('/psrsearch/search');
				}

				// Load the plot's survey so cert_required is checked against a
				// real value ($survey was never defined here, so the check
				// silently evaluated false and never blocked non-certified users).
				$survey = Models\Surveys::survey($plot->survey_id);

				if (!Models\Roles::in_role($this->member_id, 'psc-certified') && $survey && $survey['cert_required'])
				{
					Notify::error('Plot #' . $plotid . " belongs to a survey that requires you to be PSC Certified in order to view.");
					App::redirect('/psrsearch/search');
				}

				App::redirect('/psrsearch/plots/grade/' . $plotid);

			}
			$search = new Models\Search;
			$surveys = array();

			$search->survey_ids = Request::getArray('survey_ids', null);

			if ($search->survey_ids == array())
			{
				$surveys = Models\Surveys::surveys($this->member_id);

				foreach($surveys as $survey)
				{
					$search->survey_ids[] = $survey['survey_id'];
				}
			}
			else
			{
				foreach($search->survey_ids as $survey_id)
				{
					$surveys[] = Models\Surveys::survey($survey_id);
				}
			}

			$search->ra_hr = Request::getCmd('ra_hr', '');
			$search->ra_min = Request::getCmd('ra_min', '');
			$search->ra_range = Request::getCmd('RArange', '60');
			$search->dec_deg = Request::getCmd('dec_deg', '');
			$search->dec_min = Request::getCmd('dec_min', '');
			$search->dec_range = Request::getCmd('Decrange', '60');
			$search->low_mjd = Request::getCmd('low_mjd', '');
			$search->upp_mjd = Request::getCmd('upp_mjd', '');
			$search->low_period = Request::getCmd('low_period', '');
			$search->upp_period = Request::getCmd('upp_period', '');
			$search->low_dm = Request::getCmd('low_dm', '');
			$search->upp_dm = Request::getCmd('upp_dm', '');
			$search->low_chi = Request::getCmd('low_chi', '');
			$search->upp_chi = Request::getCmd('upp_chi', '');
			$search->low_dm0_chisqr_comparison = Request::getCmd('low_dm0_chisqr_comparison', null);
			$search->upp_dm0_chisqr_comparison = Request::getCmd('upp_dm0_chisqr_comparison', null);
			$search->low_known_rfi_freq_diff = Request::getCmd('low_known_rfi_freq_diff', null);
			$search->upp_known_rfi_freq_diff = Request::getCmd('upp_known_rfi_freq_diff', null);
			$search->low_phase_wiggle_time = Request::getCmd('low_phase_wiggle_time', null);
			$search->upp_phase_wiggle_time = Request::getCmd('upp_phase_wiggle_time', null);
			$search->low_phase_wiggle_freq = Request::getCmd('low_phase_wiggle_freq', null);
			$search->upp_phase_wiggle_freq = Request::getCmd('upp_phase_wiggle_freq', null);
			$search->low_ubc_ai = Request::getCmd('low_ubc_ai', null);
			$search->upp_ubc_ai = Request::getCmd('upp_ubc_ai', null);
			$search->low_ubc_ai_v2 = Request::getCmd('low_ubc_ai_v2', null);
			$search->upp_ubc_ai_v2 = Request::getCmd('upp_ubc_ai_v2', null);
			$search->low_peace = Request::getCmd('low_peace', null);
			$search->upp_peace = Request::getCmd('upp_peace', null);
			$search->start_date = Request::getCmd('start_date', '');
			$search->end_date = Request::getCmd('end_date', '');
			$search->exclude_prepfold = Request::getCmd('exclude_prepfold', '');
			$search->exclude_singlepulse = Request::getCmd('exclude_singlepulse', '');
			$search->submit = Request::getCmd('submit', null);
			$search->include_finished = Request::getInt('include_finished', 0);
			$search->include_unfinished = Request::getInt('include_unfinished', 0);
			$search->include_ungraded = Request::getInt('include_ungraded', 0);
			$search->low_score = Request::getCmd('low_score', null);
			$search->upp_score = Request::getCmd('upp_score', null);
			$search->low_profile = Request::getCmd('low_profile', null);
			$search->upp_profile = Request::getCmd('upp_profile', null);
			$search->low_subints = Request::getCmd('low_subints', null);
			$search->upp_subints = Request::getCmd('upp_subints', null);
			$search->low_subbands = Request::getCmd('low_subbands', null);
			$search->upp_subbands = Request::getCmd('upp_subbands', null);
			$search->low_dmcurve = Request::getCmd('low_dmcurve', null);
			$search->upp_dmcurve = Request::getCmd('upp_dmcurve', null);
			$search->low_snrhisto = Request::getCmd('low_snrhisto', null);
			$search->upp_snrhisto = Request::getCmd('upp_snrhisto', null);
			$search->low_dmhisto = Request::getCmd('low_dmhisto', null);
			$search->upp_dmhisto = Request::getCmd('upp_dmhisto', null);
			$search->low_sigmadm = Request::getCmd('low_sigmadm', null);
			$search->upp_sigmadm = Request::getCmd('upp_sigmadm', null);
			$search->low_dmtime = Request::getCmd('low_dmtime', null);
			$search->upp_dmtime = Request::getCmd('upp_dmtime', null);
			$search->exclude_noise = Request::getCmd('exclude_noise', null);
			$search->exclude_rfi = Request::getCmd('exclude_rfi', null);
			$search->exclude_maybe = Request::getCmd('exclude_maybe', null);
			$search->exclude_known = Request::getCmd('exclude_known', null);
			$search->exclude_new = Request::getCmd('exclude_new', null);
			$search->known = Request::getCmd('known', null);
			$search->team = Request::getCmd('team', null);
			$search->member = Request::getCmd('member', null);

			$search_scores = Request::getCmd('search_scores', null);

			if ($search_scores == 'aggregate')
			{
				$search->search_aggregate_scores = 1;
			}
			else if ($search_scores == 'individual' || $search->member || $search->team)
				$search->search_individual_scores = 1;

			$me = Request::getCmd('me', null);

     		if ($me == 'on')
			{
				$search->member = $this->member_id;
			}

			$myteam = Request::getCmd('myteam', null);

			if ($myteam == 'on')
			{
				$search->team = $this->team_id;
			}

			/*
				We don't actually do an initial search heere any more.
				We pass the data to the view which use datatables to load
				the data via a server side api
			*/
			
			/*
			list($fftdata, $spdata) = $search->search();

			$tranche = Models\Plots::plots_tranche_new();

            foreach($fftdata as $f)
			{
				$tranche->data[] = $f["plot_id"];
			}

			if ($tranche->data != array())
			{
				$tranche->current = 0;
			}

			Models\Plots::plots_tranche_save($tranche, $this->member_id, 0);
			*/

			Pathway::append('Candidate Search', "/psrsearch/search/");
			Pathway::append('Results', "/psrsearch/search/");

			$this->view
				->set('search', $search)
				->set('surveys', $surveys)
               	->setLayout('results-dt')
    	       	->display();

			return;
		}
		else if (Request::getMethod() == 'GET')
		{
			Pathway::append('Candidate Search', "/psrsearch/search/");

			$surveys = Models\Surveys::surveys($this->member_id);

			$this->view
	     		->setLayout('display')
				->set('surveys', $surveys)
				->display();

			return;
		}

		App::abort(404, 'Not Found');
	}


	public function gradeTask()
	{
		if (!$this->member_id || !$this->team_id)
		{
			App::abort(403, 'You do not have permission to grade psrsearch plots.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$plot_id = Models\Plots::current_sr_plot_id($this->member_id, $this->team_id);

		if (!$plot_id)
		{
			$plot_id = Models\Plots::next_sr_plot_id($this->member_id, $this->team_id);
		}
	
		if ($plot_id)
		{
			App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=grade&mode=sr&plot_id=' . $plot_id) );
		}
	
		App::abort(404, "Not Found");
	}

}
