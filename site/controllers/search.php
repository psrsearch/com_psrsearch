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
		if (Request::getMethod() == 'POST')
		{
			$search = new Models\Search;

			$search->searchKind = Request::getCmd('searchKind', '');
			$search->low_mjd = Request::getCmd('low_mjd', '');
			$search->upp_mjd = Request::getCmd('upp_mjd', '');
			$search->low_period = Request::getCmd('low_period', '');
			$search->upp_period = Request::getCmd('upp_period', '');
			$search->low_dm = Request::getCmd('low_dm', '');
			$search->upp_dm = Request::getCmd('upp_dm', '');
			$search->low_chi = Request::getCmd('low_chi', '');
			$search->upp_chi = Request::getCmd('upp_chi', '');
			$search->start_date = Request::getCmd('start_date', '');
			$search->end_date = Request::getCmd('end_date', '');
			$search->exclude_rfi = Request::getCmd('exclude_rfi', '');
			$search->exclude_pulsar = Request::getCmd('exclude_pulsar', '');
			$search->min_score = Request::getCmd('min_score', '');
			$search->ra_hr = Request::getCmd('ra_hr', '');
			$search->ra_min = Request::getCmd('ra_min', '');
			$search->ra_range = Request::getCmd('RArange', '');
			$search->dec_deg = Request::getCmd('dec_deg', '');
			$search->dec_min = Request::getCmd('dec_min', '');
			$search->dec_range = Request::getCmd('Decrange', '');
			$search->surveys = array(8);
			$search->member_id = $this->member_id;
			$search->submit = Request::getCmd('submit', null);
			$search->id = Request::getInt('id', null);
			$search->low_ubc_ai = Request::getCmd('ubc_ai_min', null);
			$search->upp_ubc_ai = Request::getCmd('ubc_ai_max', null);
			$search->low_ubc_ai_v2 = Request::getCmd('ubc_ai_v2_min', null);
			$search->upp_ubc_ai_v2 = Request::getCmd('ubc_ai_v2_max', null);
			$search->low_phase_wiggle_time = Request::getCmd('phase_wiggle_time_min', null);
			$search->upp_phase_wiggle_time = Request::getCmd('phase_wiggle_time_max', null);
			$search->low_phase_wiggle_freq = Request::getCmd('phase_wiggle_freq_min', null);
			$search->upp_phase_wiggle_freq = Request::getCmd('phase_wiggle_freq_max', null);
			$search->low_dm0_chisqr_comparison = Request::getCmd('dm0_chisqr_comparison_min', null);
			$search->upp_dm0_chisqr_comparison = Request::getCmd('dm0_chisqr_comparison_max', null);
			$search->low_known_rfi_freq_diff = Request::getCmd('known_rfi_freq_diff_min', null);
			$search->upp_known_rfi_freq_diff = Request::getCmd('known_rfi_freq_diff_max', null);
			
			if ($search->upp_period)
			{
				$search->upp_period = $search->upp_period / 1000.0;
			}

			if ($search->low_period)
			{
				$search->low_period = $search->low_period / 1000.0;
			}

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

			Pathway::append('Candidate Search', "/psrsearch/search/");
			Pathway::append('Results', "/psrsearch/search/");

            $this->view
				->set('fftdata', $fftdata)
				->set('spdata', $spdata)
               	->setLayout('results')
    	       	->display();

			return;
		}

		Pathway::append('Candidate Search', "/psrsearch/search/");

		$this->view
           	->setLayout('display')
            ->display();
	}
}
