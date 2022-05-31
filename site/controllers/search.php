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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'PsrSearch.php';
include "base.php";

class Search extends Base
{
	public function searchTask()
    {
		if (Request::getMethod() == 'POST')
		{
			$search = new Models\PsrSearch;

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

			$search->submit = Request::getCmd('submit', null);
			$search->id = Request::getInt('id', null);

			if ($search->upp_period)
			{
				$search->upp_period = $search->upp_period / 1000.0;
			}

			if ($search->low_period)
			{
				$search->low_period = $search->low_period / 1000.0;
			}

			list($fftdata, $spdata) = $search->search();

            $this->view
				->set('fftdata', $fftdata)
				->set('spdata', $spdata)
               	->setLayout('results')
    	       	->display();

			return;
		}

		$this->view
           	->setLayout('search')
            ->display();
	}
}
