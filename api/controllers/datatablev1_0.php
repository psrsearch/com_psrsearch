<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Search.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'DataTable.php';
include_once 'base.php';

class Datatablev1_0 extends Base
{
	public function plotsTask()
	{
		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		$filters = array();
		$params = array();

		/*
			@SECURITY @TODO

			It's not clear how much security should be placed here and what kind.

			As it stands any logged in user can fetch a list of plots which
				A) Include filters on teams and surveys and members
				B) Return team, survey and member ids

			Its unclear if this is something we want to restrict more or not.
			It gets a little complicated for cases such as a survey owner or
			manager needing to see all plots graded against their survey regardless 
			of team.

			I don't believe this is an over exposure of data so am not going
			to try to tighten the controls at this time. *njk* 10/2/2022
		*/

		$team_id = Request::getInt('team_id', null);
		$member_id = Request::getInt('member_id', null);
		$survey_id = Request::getInt('survey_id', null);

		$draw = Request::getInt('draw', null);
		$params['start'] = Request::getInt('start', null);
		$params['length'] = Request::getInt('length', null);
		$params['columns'] = Request::getVar('columns', array());
		$params['order'] = Request::getVar('order', array());
		$params['search'] = Request::getVar('search', array());
		$filters['view'] = Request::getCmd('view', null);
		$finished_plots = Request::getCmd('finished_plots', 0);
		$viewed_plots = Request::getCmd('viewed_plots', 0);
		$survey_id = Request::getInt('survey_id', 0);

		// F12: authorize the client-supplied filters. Without this, any logged-in
		// user could enumerate another survey/team/member's plots simply by
		// changing these query parameters. The rules mirror what the site
		// controllers already enforce (see com_psrsearch activity/survey/team):
		//   - survey_id: caller must be allowed to read that survey.
		//   - member_id: caller must be that member, an admin, or a team
		//     mentor/leader or survey manager who may view them.
		//   - team_id:   caller must belong to that team.
		// Admins bypass all three.
		if ($survey_id && !$this->admin
			&& !Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new Exception('Forbidden', 403);
		}

		if ($member_id && !$this->admin
			&& $this->member_id != $member_id
			&& !Models\Teams::canViewMember($this->member_id, $member_id)
			&& !Models\Surveys::canViewMember($this->member_id, $member_id))
		{
			throw new Exception('Forbidden', 403);
		}

		if ($team_id && !$this->admin
			&& !array_key_exists($team_id, Models\Teams::teams_acl($this->member_id)))
		{
			throw new Exception('Forbidden', 403);
		}

		if ($finished_plots)
		{
			$filters['finished_plots'] = $finished_plots;
		}

		if ($viewed_plots)
		{
			$filters['viewed_plots'] = $viewed_plots;
		}

		if ($member_id)
		{
			$filters['member_id'] = $member_id;
		}

		if ($team_id)
		{
			$filters['team_id'] = $team_id;
		}

		if ($survey_id)
		{
			$filters['survey_id'] = $survey_id;
		}

		if ($draw)
		{
			$params['draw'] = $draw;
		}

		$result = Models\DataTable::plots($params, $filters);
		$this->send($result);
	}

	public function searchTask()
	{
		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		$filters = array();
		$params = array();

		$params['draw'] = Request::getInt('draw', null);
		$params['start'] = Request::getInt('start', 0);
		$params['length'] = Request::getInt('length', 100);
		$params['columns'] = Request::getVar('columns', array());
		$params['order'] = Request::getVar('order', array());
		$params['search'] = Request::getVar('search', array());
		$search = new Models\Search;

		$requested_survey_ids = Request::getArray('survey_ids', null);

		if ($requested_survey_ids == array())
		{
			$surveys = Models\Surveys::surveys($this->member_id);

			foreach($surveys as $survey)
			{
				$requested_survey_ids[] = $survey->survey_id;
			}
		}

		$survey_ids = array();

		foreach($requested_survey_ids as $survey_id)
		{
			if ( Models\Surveys::isAllowed($this->member_id, $survey_id, "read") )
			{
				$survey_ids[] = $survey_id;
			}
		}
		
		if ($survey_ids != array())
		{
			$search->survey_ids = $survey_ids;
		}

		$search->id = Request::getInt('id', null);
		$search->filename = Request::getCmd('filename', null);
		$search->ra_hr = Request::getInt('ra_hr', null);
		$search->ra_min = Request::getInt('ra_min', null);
		$search->ra_range = Request::getInt('ra_range', 60);
		$search->dec_deg = Request::getInt('dec_deg', null);
		$search->dec_min = Request::getInt('dec_min', null);
		$search->dec_range = Request::getInt('dec_range', 60);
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
		$search->low_ubc_ai = Request::getCmd('low_ubc_ai', null);
		$search->upp_ubc_ai = Request::getCmd('upp_ubc_ai', null);
		$search->low_ubc_ai_v2 = Request::getCmd('low_ubc_ai_v2', null);
		$search->upp_ubc_ai_v2 = Request::getCmd('upp_ubc_ai_v2', null);
		$search->low_peace = Request::getCmd('low_peace', null);
		$search->upp_peace = Request::getCmd('upp_peace', null);
		$search->low_phase_wiggle_time = Request::getCmd('low_phase_wiggle_time', null);
		$search->upp_phase_wiggle_time = Request::getCmd('upp_phase_wiggle_time', null);
		$search->low_phase_wiggle_freq = Request::getCmd('low_phase_wiggle_freq', null);
		$search->upp_phase_wiggle_freq = Request::getCmd('upp_phase_wiggle_freq', null);
		$search->low_dm0_chisqr_comparison = Request::getCmd('low_dm0_chisqr_comparison', null);
		$search->upp_dm0_chisqr_comparison = Request::getCmd('upp_dm0_chisqr_comparison', null);
		$search->low_known_rfi_freq_diff = Request::getCmd('low_known_rfi_freq_diff', null);
		$search->upp_known_rfi_freq_diff = Request::getCmd('upp_known_rfi_freq_diff', null);
		$search->exclude_singlepulse = Request::getCmd('exclude_singlepulse', '');
		$search->exclude_prepfold = Request::getCmd('exclude_prepfold', '');
	
		$search->include_finished = Request::getCmd('include_finished', 0);
		$search->include_unfinished = Request::getCmd('include_unfinished', 0);
		$search->include_ungraded = Request::getCmd('include_ungraded', 0);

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
		$search->expert_grader = Request::getCmd('expert_grader', null);
		$search->team = Request::getCmd('team', null);
		$search->member = Request::getCmd('member', null);
		$search->search_aggregate_scores = Request::getCmd('search_aggregate_scores', null);
		$search->search_individual_scores = Request::getCmd('search_individual_scores', null);

		foreach($params['order'] as $order)
		{
			$search->ordering[] = array( $params['columns'][$order['column']]['data'], $order['dir']);
		}

		//$search->score_filter; // aggregate scores, individual scores, no scores

		$search->submit = Request::getCmd('submit', null);

		list($data, $count) = $search->search($params['start'], $params['length']);
/*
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


		$result = array();

		if (isset($params['draw']))
		{
			$result['draw'] = $params['draw'];
		}

		$result['data'] = $data;
		$result['recordsTotal'] = $count;
		$result['recordsFiltered'] = $result['recordsTotal'];

		$this->send($result);
	}

}
