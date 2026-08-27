<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';
include_once dirname(__DIR__) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(__DIR__) . DS . 'models' . DS . 'Plots.php';

class Search
{
	public $member_id;
	public $survey_ids;
	public $plot_id;
	public $low_mjd;
	public $upp_mjd;
	public $low_period;
	public $upp_period;
	public $low_dm;
	public $upp_dm;
	public $low_chi;
	public $upp_chi;
	public $start_date;
	public $end_date;
	public $exclude_singlepulse;
	public $exclude_prepfold;
	public $ra_hr;
	public $ra_min;
	public $ra_range;
	public $dec_deg ;
	public $dec_min;
	public $dec_range;
	public $low_score;
	public $upp_score;
	public $low_profile;
	public $upp_profile;
	public $low_subints;
	public $upp_subints;
	public $low_subbands;
	public $upp_subbands;
	public $low_dmcurve;
	public $upp_dmcurve;
	public $low_snrhisto;
	public $upp_snrhisto;
	public $low_dmhisto;
	public $upp_dmhisto;
	public $low_sigmadm;
	public $upp_sigmadm;
	public $low_dmtime;
	public $upp_dmtime;
	public $exclude_noise;
	public $exclude_rfi;
	public $exclude_maybe;
	public $exclude_known;
	public $exclude_new;
	public $low_ubc_ai;
	public $upp_ubc_ai;
	public $low_ubc_ai_v2;
	public $upp_ubc_ai_v2;
	public $low_peace;
	public $upp_peace;
	public $low_phase_wiggle_freq;
	public $upp_phase_wiggle_freq;
	public $low_phase_wiggle_time;
	public $upp_phase_wiggle_time;
	public $low_dm0_chisqr_comparison;
	public $upp_dm0_chisqr_comparison;
	public $low_known_rfi_freq_diff;
	public $upp_known_rfi_freq_diff;
	public $search_aggregate_scores;
	public $search_individual_scores;
	public $include_finished;
	public $include_unfinished;
	public $include_ungraded;
	public $ordering;
	public $submit;
	public $member;
	public $team;
	public $expert_grader;
	public $known;
	public $filename;
	public $include_unfinished_graded_plots;
	public $include_finished_graded_plots;
	public $include_ungraded_plots;
	public $id;
	public $ungraded;
	public $unfinished;
	public $finished;
	public $user_id;

	private function _setter($high, $low)
	{
		$high_sign = 0;
		$low_sign = 0;

		if ($high < 0)
		{
			$high_sign = 1;
		}

		if ($low <0 )
		{
			$low_sign =1;
		}

		$temp = intval($low/60);

		if ($low_sign && $high_sign)
		{
			$high = $high - ($temp - 1);
		}
		elseif ($low_sign && !$high_sign)
		{
			$high = $high + ($temp - 1);
		}
		elseif (!$low_sign && $high_sign)
		{
			$high = $high - $temp;
		}
		else //if (!$low_sign && !$high_sign)
		{
			$high = $high + $temp;
		}

		$temp = 60 * (abs($temp) + 1);

		$low = ($low + $temp) % 60;

		$result = [$high, $low];

		return $result;
	}

	public function search($start = 0, $length = 500, $count = false)
	{
		$where_clause = "";
		$order_clause = "";
		$limit_clause = "";

		$tranche_length = 1000;

		$db = Models\Database::getPsrsearchDBO();

		$limit_clause = "LIMIT " . intval($start) . ',' . intval($tranche_length);

		if (!empty($this->ordering))
		{ 
			if (!is_array($this->ordering))
			{
				$this->ordering = array($this->ordering);
			}

			foreach($this->ordering as $order)
			{
				if ($order[0] == 'period')
				{
					$this->exclude_singlepulse = true;
				}
				else if ($order[0] == 'DM')
				{
					$this->exclude_singlepulse = true;
				}
				else if ($order[0] == 'chi2')
				{
					$this->exclude_singlepulse = true;
				}
				else if ($order[0] == 'profile')
				{
					$this->exclude_singlepulse = true;
				}
				else if ($order[0] == 'subints')
				{
					$this->exclude_singlepulse = true;
				}
				else if ($order[0] == 'subbands')
				{
					$this->exclude_singlepulse = true;
				}
				else if ($order[0] == 'dmcurve')
				{
					$this->exclude_singlepulse = true;
				}
				else if ($order[0] == 'snrhisto')
				{
					$order[0] = "profile";
					$this->exclude_prepfold = true;
				}
				else if ($order[0] == 'dmhisto')
				{
					$order[0] = "subints";
					$this->exclude_prepfold = true;
				}
				else if ($order[0] == 'sigmadm')
				{
					$order[0] = "subbands";
					$this->exclude_prepfold = true;
				}
				else if ($order[0] == 'dmtime')
				{
					$order[0] = "dmcurve";
					$this->exclude_prepfold = true;
				}
				else if ($order[0] == 'survey_alias')
				{
					$order[0] = 's.alias';
				}
				else if ($order[0] == 'plot_id')
				{
					$order[0] = 'p.plot_id';
				}
				else if ($order[0] == 'grades')
				{
					$order[0] = 'count';
				}

				// F4 — direction and column are attacker-controlled DataTables
				// input. Normalise the direction to ASC/DESC and reject any
				// column name that is not a plain SQL identifier.
				$dir = DataTable::normalize_dir($order[1]);

				if ($order[0] == 'ra')
				{
					$orderstr = " RA_hr " . $dir . ",RA_min " . $dir . ",RA_sec " . $dir;
				}
				else if ($order[0] == 'dec')
				{
					$orderstr = " DEC_deg " . $dir . ",DEC_min " . $dir . ",DEC_sec " . $dir;
				}
				else if ($order[0] == 'grade')
				{
					if ($this->search_individual_scores)
					{
						$orderstr = "(vp.noise + vp.rfi*2 + vp.maybe*4 + ((vp.known IS NOT NULL) AND (vp.known != ''))*8 + vp.new_pulsar*16) " . $dir;
					}
					else
					{
						$orderstr = "(fp.noise + fp.rfi*2 + fp.maybe*4 + fp.known*8 + fp.new_pulsar*16) " . $dir;
					}
				}
				else if ($order[0] == 'score')
				{
					$orderstr = "(profile + subints + subbands + dmcurve) " . $dir;
				}
				else if (DataTable::is_safe_identifier($order[0]))
				{
					$orderstr = $db->quoteName($order[0]) . " " . $dir;
				}
				else
				{
					// Unknown/unsafe column — silently drop this ordering
					// entry rather than let it inject SQL.
					continue;
				}

				$order_clause .= ", " . $orderstr;
			}

			if ($order_clause)
			{
				$order_clause = "ORDER BY " . substr($order_clause,2) . " ";
			}
		}


		if (!empty($this->survey_ids))
		{
			if (!is_array($this->survey_ids))
			{
				$this->survey_ids = array($this->survey_ids);
			}

			if (count($this->survey_ids) > 0)
			{
				$this->survey_ids = array_map('intval', $this->survey_ids);
			
				$where_clause .= " AND p.survey_id IN (" . implode(',', $this->survey_ids ) . ")";
			}
		}

		if (!empty($this->plot_id))
		{
			$where_clause .= " AND p.plot_id=" . $db->Quote($this->plot_id);
		}

		if (!empty($this->low_mjd))
		{
			$where_clause .= ' AND p.mjd >= ' . $db->Quote($this->low_mjd);
		}

		if (!empty($this->upp_mjd))
		{
			if (strpos($this->upp_mjd,".") !== false)
			{
				$where_clause .= ' AND p.mjd <= ' . $db->Quote($this->upp_mjd);
			}
			else
			{
				$where_clause .= ' AND p.mjd < ' . $db->Quote($this->upp_mjd + 1);
			}
		}

		if (!empty($this->low_dm))
		{
			$where_clause .= ' AND p.dm >= ' . $db->Quote($this->low_dm);
		}

		if (!empty($this->upp_dm))
		{
			$where_clause .= ' AND p.dm <= ' . $db->Quote($this->upp_dm);
		}

		if (!empty($this->low_period))
		{
			$where_clause .= ' AND p.period >= ' . $db->Quote($this->low_period);
		}

		if (!empty($this->upp_period))
		{
			$where_clause .= ' AND p.period <= ' . $db->Quote($this->upp_period);
		}

		if (!empty($this->low_chi))
		{
			$where_clause .= ' AND p.chi2 >= ' . $db->Quote($this->low_chi);
		}

		if (!empty($this->upp_chi))
		{
			$where_clause .= ' AND p.chi2 <= ' . $db->Quote($this->upp_chi);
		}

		if (!empty($this->low_ubc_ai))
		{
			$where_clause .= ' AND p.ubc_ai >= ' . $db->Quote($this->low_ubc_ai);
		}

		if (!empty($this->upp_ubc_ai))
		{
			$where_clause .= ' AND p.ubc_ai <= ' . $db->Quote($this->upp_ubc_ai);
		}

		if (!empty($this->low_ubc_ai_v2))
		{
			$where_clause .= ' AND p.ubc_ai_v2 >= ' . $db->Quote($this->low_ubc_ai_v2);
		}

		if (!empty($this->upp_ubc_ai_v2))
		{
			$where_clause .= ' AND p.ubc_ai_v2 <= ' . $db->Quote($this->upp_ubc_ai_v2);
		}

		if (!empty($this->upp_peace))
		{
			$where_clause .= ' AND p.peace_score <= ' . $db->Quote($this->upp_peace);
		}

		if (!empty($this->low_peace))
		{
			$where_clause .= ' AND p.peace_score >= ' . $db->Quote($this->low_peace);
		}

		if (!empty($this->low_phase_wiggle_time))
		{
			$where_clause .= ' AND p.phase_wiggle_time >= ' . $db->Quote($this->low_phase_wiggle_time);
		}

		if (!empty($this->upp_phase_wiggle_time))
		{
			$where_clause .= ' AND p.phase_wiggle_time <= ' . $db->Quote($this->upp_phase_wiggle_time);
		}

		if (!empty($this->low_phase_wiggle_freq))
		{
			$where_clause .= ' AND p.phase_wiggle_freq >= ' . $db->Quote($this->low_phase_wiggle_freq);
		}

		if (!empty($this->upp_phase_wiggle_freq))
		{
			$where_clause .= ' AND p.phase_wiggle_freq <= ' . $db->Quote($this->upp_phase_wiggle_freq);
		}

		if (!empty($this->low_dm0_chisqr_comparison))
		{
			$where_clause .= ' AND p.dm0_chisqr_comparison >= ' . $db->Quote($this->low_dm0_chisqr_comparison);
		}

		if (!empty($this->upp_dm0_chisqr_comparison))
		{
			$where_clause .= ' AND p.dm0_chisqr_comparison <= ' . $db->Quote($this->upp_dm0_chisqr_comparison);
		}

		if (!empty($this->low_known_rfi_freq_diff))
		{
			$where_clause .= ' AND p.known_rfi_freq_diff >= ' . $db->Quote($this->low_known_rfi_freq_diff);
		}

		if (!empty($this->upp_known_rfi_freq_diff))
		{
			$where_clause .= ' AND p.known_rfi_freq_diff <= ' . $db->Quote($this->upp_known_rfi_freq_diff);
		}

		if (!empty($this->filename))
		{
			$where_clause .= " AND filename LIKE '%" . $db->Escape($this->filename) . "%'";
		}

		if (!empty($this->start_date))
		{
			$where_clause .= ' AND sub_date >= ' . $db->Quote($this->start_date);
		}

		if (!empty($this->end_date))
		{
			$where_clause .= ' AND sub_date <= ' . $db->Quote($this->end_date);
		}

		if ($this->search_individual_scores)
		{
			$gt = 'vp';
		}
		else
		{
			$gt = 'fp';
		}

		if (!empty($this->exclude_noise))
		{
			$where_clause .= " AND ${gt}.noise = 0 ";
		}

		if (!empty($this->exclude_rfi))
		{
			$where_clause .= " AND ${gt}.rfi = 0 ";
		}

		if (!empty($this->exclude_maybe))
		{
			$where_clause .= " AND ${gt}.maybe = 0 ";
		}

		if (!empty($this->exclude_known))
		{
			if ($gt == 'fp')
			{
				$where_clause .= " AND (${gt}.known = 0) ";
			}
			else
			{
				$where_clause .= " AND (${gt}.known IS NULL OR ${gt}.known='') ";
			}
		}

		if (!empty($this->exclude_new))
		{
			$where_clause .= " AND ${gt}.new_pulsar = 0 ";
		}

		if (!empty($this->low_score))
		{
			$where_clause .= ' AND score >= ' . $db->Quote($this->low_score);
		}

		if (!empty($this->upp_score))
		{
			$where_clause .= ' AND score <= ' . $db->Quote($this->upp_score);
		}

		if (!empty($this->low_profile))
		{
			$where_clause .= ' AND profile >= ' . $db->Quote($this->low_profile);
		}

		if (!empty($this->upp_profile))
		{
			$where_clause .= ' AND profile <= ' . $db->Quote($this->upp_profile);
		}

		if (!empty($this->low_subints))
		{
			$where_clause .= ' AND subints >= ' . $db->Quote($this->low_subints);
		}

		if (!empty($this->upp_subints))
		{
			$where_clause .= ' AND subints <= ' . $db->Quote($this->upp_subints);
		}

		if (!empty($this->low_subbands))
		{
			$where_clause .= ' AND subbands >= ' . $db->Quote($this->low_subbands);
		}

		if (!empty($this->upp_subbands))
		{
			$where_clause .= ' AND subbands <= ' . $db->Quote($this->upp_subbands);
		}

		if (!empty($this->low_dmcurve))
		{
			$where_clause .= ' AND dmcurve >= ' . $db->Quote($this->low_dmcurve);
		}

		if (!empty($this->upp_dmcurve))
		{
			$where_clause .= ' AND dmcurve <= ' . $db->Quote($this->upp_dmcurve);
		}

		if (!empty($this->low_snrhisto))
		{
			$where_clause .= ' AND profile >= ' . $db->Quote($this->low_snrhisto);
		}

		if (!empty($this->upp_snrhisto))
		{
			$where_clause .= ' AND profile <= ' . $db->Quote($this->upp_snrhisto);
		}

		if (!empty($this->low_dmhisto))
		{
			$where_clause .= ' AND subints >= ' . $db->Quote($this->low_dmhisto);
		}

		if (!empty($this->upp_dmhisto))
		{
			$where_clause .= ' AND subints <= ' . $db->Quote($this->upp_dmhisto);
		}

		if (!empty($this->low_sigmadm))
		{
			$where_clause .= ' AND subbands >= ' . $db->Quote($this->low_sigmadm);
		}

		if (!empty($this->upp_sigmadm))
		{
			$where_clause .= ' AND subbands <= ' . $db->Quote($this->upp_sigmadm);
		}

		if (!empty($this->low_dmtime))
		{
			$where_clause .= ' AND dmcurve >= ' . $db->Quote($this->low_dmtime);
		}

		if (!empty($this->upp_dmtime))
		{
			$where_clause .= ' AND dmcurve <= ' . $db->Quote($this->upp_dmtime);
		}

		if (!empty($this->known))
		{
			$where_clause .= " AND known LIKE '%" . $db->Escape($this->known) . "%'";
		}

		if (!empty($this->team))
		{
			if (is_numeric($this->team))
			{
				$where_clause .= " AND vp.team_id = " . $db->Quote($this->team);
			}
			else if (is_string($this->team))
			{
				$where_clause .= " AND team LIKE '%" . $db->Escape($this->team) . "%'";
			}
		}

		if (!empty($this->member))
		{
			if (is_numeric($this->member))
			{
				$where_clause .= " AND vp.member_id = " . $db->Quote($this->member);
			}
			else if (is_string($this->member))
			{
				$where_clause .= " AND lastname LIKE '%" . $db->Escape($this->member) . "%'";
			}
		}

		if (!empty($this->exclude_prepfold))
		{
			$where_clause .= ' AND plot_type != 1';
		}

		if (!empty($this->exclude_singlepulse))
		{
			$where_clause .= ' AND plot_type != 2';
		}

		if (!$this->include_finished && !$this->include_unfinished && !$this->include_ungraded)
		{
			$where_clause .= ' AND (data_type=3 OR data_type=1 OR data_type=30 OR data_type=10) ';
		} 
		else if (!$this->include_finished && !$this->include_unfinished && $this->include_ungraded)
		{
			$where_clause .= ' AND ((data_type=1 OR data_type=10) AND (count IS NULL or count=0)) ';
		}
		else if (!$this->include_finished && $this->include_unfinished && !$this->include_ungraded)
		{
			$where_clause .= ' AND ((data_type=1 OR data_type=10) AND (count IS NOT NULL AND count>0)) ';
		}
		else if (!$this->include_finished && $this->include_unfinished && $this->include_ungraded)
		{
			$where_clause .= ' AND (data_type=1 OR data_type=10) ';
		}
		else if ($this->include_finished && !$this->include_unfinished && !$this->include_ungraded)
		{
			$where_clause .= ' AND (data_type=3 OR data_type=30) ';
		}
		else if ($this->include_finished && !$this->include_unfinished && $this->include_ungraded)
		{
			$where_clause .= ' AND ((data_type=3 OR data_type=30) OR ((data_type=1 OR data_type=10) AND (count IS NULL or count=0))) ';
		}
		else if ($this->include_finished && $this->include_unfinished && !$this->include_ungraded)
		{
			$where_clause .= ' AND ((data_type=3 OR data_type=30) OR ((data_type=1 OR data_type=10) AND (count IS NOT NULL AND count>0))) ';
		} 
		else if ($this->include_finished && $this->include_unfinished && $this->include_ungraded)
		{
			$where_clause .= ' AND (data_type=3 OR data_type=1 OR data_type=10 OR data_type=30) ';
		} 

		if ($this->ra_hr || $this->ra_min)
		{
			$ra_bounds =  array(0.0,0.0,23.0,59.0);

			if ($this->ra_hr != "" || $this->ra_min != "")
			{
				if ($this->ra_min == "")
				{
					$this->ra_min = 0;
				}
				if ($this->ra_range == "")
				{
					$this->ra_range = 1;
				}
				if ($this->ra_hr == "")
				{
					$this->ra_hr = 0;
				}
		
				$this->ra_range = intval($this->ra_range / 2);
		
				$ra = $this->_setter($this->ra_hr, $this->ra_min);		
		
				$low_ra = $this->_setter($ra[0], $ra[1]-$this->ra_range);
				$upp_ra = $this->_setter($ra[0], $ra[1]+$this->ra_range);
		
				$ra_bounds = [$low_ra[0], $low_ra[1], $upp_ra[0], $upp_ra[1]];
			}
		
			$where_clause .= " AND (" .
				"    ((RA_hr=$ra_bounds[0] AND RA_min>=$ra_bounds[1]) OR (RA_hr>$ra_bounds[0])) " .
				"AND ((RA_hr=$ra_bounds[2] AND RA_min<=$ra_bounds[3]) OR (RA_hr<$ra_bounds[2])) " .
				")";
		}

		if ($this->dec_deg || $this->dec_min)
		{
			$dec_bounds = array(-90.0,0.0,90.0,0.0);

			if ($this->dec_deg != "" || $this->dec_min != "")
			{
				$negative = 0;
		
				if (substr($this->dec_deg, 0, 1) == '-')
				{
					$negative = 1;
				}
		
				if ($this->dec_min == "")
				{
					$this->dec_min = 0;
				}
				if ($this->dec_range == "")
				{
					$this->dec_range = 1;
				}
				if ($this->dec_deg == "")
				{
					$this->dec_deg = 0;
				}
		
				$this->dec_range = $this->dec_range / 2;

				$dec = $this->_setter($this->dec_deg, $this->dec_min);
		
				if($negative)
				{
					$low_dec = $this->_setter($dec[0], $dec[1]+$this->dec_range);
					$upp_dec = $this->_setter($dec[0], $dec[1]-$this->dec_range);
				}
				else
				{
					$low_dec = $this->_setter($dec[0], $dec[1]-$this->dec_range);
					$upp_dec = $this->_setter($dec[0], $dec[1]+$this->dec_range);
				}
		
				$dec_bounds = [$low_dec[0], $low_dec[1], $upp_dec[0], $upp_dec[1]];
			}
		
			if ($dec_bounds[0]<0 and $dec_bounds[2]<0)
			{
				$where_clause .= " AND (" .
					"(( ABS(Dec_deg)=ABS($dec_bounds[2]) AND Dec_min>=$dec_bounds[3] ) OR ( ABS(Dec_deg)>ABS($dec_bounds[2]))) " .
					"AND (( ABS(Dec_deg)=ABS($dec_bounds[0]) AND Dec_min<=$dec_bounds[1] ) OR ( ABS(Dec_deg)<ABS($dec_bounds[0]))) " .
				")";
			}
			else if ($dec_bounds[0]>0 and $dec_bounds[2]>0)
			{
				$where_clause .= " AND (" .
					"    (( Dec_deg=$dec_bounds[0] AND Dec_min>=$dec_bounds[1]) OR (Dec_deg>$dec_bounds[0])) " .
					"AND (( Dec_deg=$dec_bounds[2] AND Dec_min<=$dec_bounds[3]) OR (Dec_deg<$dec_bounds[2])) " .
				")";
			}
			else
			{
				$where_clause .= " AND (" .
					" (Dec_deg > $dec_bounds[0]) " .
					" AND ((Dec_deg=$dec_bounds[2] AND Dec_min<=$dec_bounds[3]) OR (Dec_deg<$dec_bounds[2])) " .
				")";
			}
		}

		if ($where_clause)
		{
			$where_clause = "WHERE " . substr($where_clause, 5);
		}

		if ($this->known || $this->team || $this->member)
		{
			if ($this->search_aggregate_scores)
			{
				$this->search_aggregate_scores = false;
			}

			$this->search_individual_scores = true;
		}

		if (!$this->search_individual_scores)
		{
			$this->search_aggregate_scores = true;
		}

		if ($this->search_aggregate_scores)
		{
			$select = " SELECT fp.*, p.*, s.alias AS survey_alias, '' AS firstname, '' AS lastname, '' AS team_name";
			$from = " FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id JOIN psrsearch_surveys AS s ON s.survey_id=p.survey_id ";
		}
		else if ($this->search_individual_scores)
		{
			$select = " SELECT p.*, vp.*, vp.DM AS dmcurve, s.alias AS survey_alias, 0 as score, m.*, t.*, fp.count, fp.wcount, p.DM as DM";
			$from = " FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON fp.plot_id=p.plot_id JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id JOIN psrsearch_surveys AS s ON s.survey_id=p.survey_id JOIN psrsearch_teams AS t ON vp.team_id=t.team_id JOIN psrsearch_members AS m ON m.member_id=vp.member_id ";
		}
		
		\Log::debug("SEARCH-IT: " . $select . $from . $where_clause . $order_clause . $limit_clause);

		$db->setQuery($select . $from . $where_clause . $order_clause . $limit_clause);
		$result = $db->loadAssocList();

		$db->setQuery("SELECT COUNT(*) " . $from . $where_clause);
		$count = $db->loadResult();

		$tranche = Models\Plots::plots_tranche_new();

		foreach($result as $f)
		{
			$tranche->data[] = $f["plot_id"];
		}

		if ($tranche->data != array())
		{
			$tranche->current = 0;
		}

		$this->user_id = User::get('id');

		if ($this->user_id != 0)
		{
				$mapped_member_id = Models\Usermap::member_id($this->user_id);

				if ($mapped_member_id != null)
				{
						$this->member = Models\Members::member($mapped_member_id);

						if ($this->member)
						{
								$this->member_id = $this->member['member_id'];
						}
				}
		}

		if (!empty($this->member))
		{
			Models\Plots::plots_tranche_delete($this->member_id, 0);
			Models\Plots::plots_tranche_save($tranche, $this->member_id, 0);
		}

		$result = array_slice($result, 0, $length);

		return( array($result, $count) );
	}


}
