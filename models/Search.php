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
	public $member_id = '';
	public $survey_ids = array();
	public $plot_id = '';
	public $searchKind = '';
	public $low_mjd = '';
	public $upp_mjd = '';
	public $low_period = '';
	public $upp_period = '';
	public $low_dm = '';
	public $upp_dm = '';
	public $low_chi = '';
	public $upp_chi = '';
	public $start_date = '';
	public $end_date = '';
	public $exclude_singlepulse = '';
	public $exclude_prepfold = '';
	public $ra_hr = '';
	public $ra_min = '';
	public $ra_range = '';
	public $dec_deg = '';
	public $dec_min = '';
	public $dec_range = '';


	public $low_score = '';
	public $upp_score = '';
	public $low_profile = '';
	public $upp_profile = '';
	public $low_subints = '';
	public $upp_subints = '';
	public $low_subbands = '';
	public $upp_subbands = '';
	public $low_dmcurve = '';
	public $upp_dmcurve = '';
	public $low_snrhisto = '';
	public $upp_snrhisto = '';
	public $low_dmhisto = '';
	public $upp_dmhisto = '';
	public $low_sigmadm = '';
	public $upp_sigmadm = '';
	public $low_dmtime = '';
	public $upp_dmtime = '';
	public $exclude_noise = '';
	public $exclude_rfi = '';
	public $exclude_maybe = '';
	public $exclude_known = '';
	public $exclude_new = '';

	public $low_ubc_ai = '';
	public $upp_ubc_ai = '';
	public $low_ubc_ai_v2 = '';
	public $upp_ubc_ai_v2 = '';
	public $low_phase_wiggle_freq = '';
	public $upp_phase_wiggle_freq = '';
	public $low_phase_wiggle_time = '';
	public $upp_phase_wiggle_time = '';
	public $low_dm0_chisqr_comparison = '';
	public $upp_dm0_chisqr_comparison = '';
	public $low_known_rfi_freq_diff = '';
	public $upp_known_rfi_freq_diff = '';

	public $search_aggregate_scores = 0;
	public $search_individual_scores = 0;

	public $gfilter_finished = 0;
	public $gfilter_unfinished = 0;
	public $gfilter_ungraded = 0;
	
	private function setter($high, $low)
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

	private function get_locationBounds($ra_hr, $ra_min, $ra_range, $dec_deg, $dec_min, $dec_range)
	{
		$db = Models\Database::getPsrsearchDBO();

		$negative = 0;

		if (substr($dec_deg, 0, 1) == '-')
		{
			$negative = 1;
    		}

		if ($dec_range == "")
		{
			$dec_range = 1;
		}

		if ($ra_range == "")
		{
			$ra_range = 1;
		}

		$dec_range = $dec_range / 2;
		$ra_range = $ra_range / 2;
		$ra = $this->setter($ra_hr, $ra_min);		
		$low_ra = $this->setter($ra[0], $ra[1]-$ra_range);
		$upp_ra = $this->setter($ra[0], $ra[1]+$ra_range);
		$dec = $this->setter($dec_deg, $dec_min);

		if($negative)
		{
			$low_dec = $this->setter($dec[0], $dec[1]+$dec_range);
			$upp_dec = $this->setter($dec[0], $dec[1]-$dec_range);
		}
		else
		{
			$low_dec = $this->setter($dec[0], $dec[1]-$dec_range);
			$upp_dec = $this->setter($dec[0], $dec[1]+$dec_range);
		}

		//$result = [$db->Quote($low_ra[0]), $db->Quote($low_ra[1]), $db->Quote($upp_ra[0]), $db->Quote($upp_ra[1]), $db->Quote($low_dec[0]), $db->Quote($low_dec[1]), $db->Quote($upp_dec[0]), $db->Quote($upp_dec[1])];
		$result = [$low_ra[0], $low_ra[1], $upp_ra[0], $upp_ra[1], $low_dec[0], $low_dec[1], $upp_dec[0], $upp_dec[1]];

		return $result;
	}

	private function get_Dec_Bounds($dec_deg, $dec_min, $dec_range)
	{
		if ($dec_deg == "" && $dec_min == "")
			return array(-90.0,0.0,90.0,0.0);

		$negative = 0;

		if (substr($dec_deg, 0, 1) == '-')
		{
			$negative = 1;
    	}

		if ($dec_min == "")
		{
			$dec_min = 0;
		}
		if ($dec_range == "")
		{
			$dec_range = 1;
		}
		if ($dec_deg == "")
		{
			$dec_deg = 0;
		}

		$dec_range = $dec_range / 2;
		$dec = $this->setter($dec_deg, $dec_min);

		if($negative)
		{
			$low_dec = $this->setter($dec[0], $dec[1]+$dec_range);
			$upp_dec = $this->setter($dec[0], $dec[1]-$dec_range);
		}
		else
		{
			$low_dec = $this->setter($dec[0], $dec[1]-$dec_range);
			$upp_dec = $this->setter($dec[0], $dec[1]+$dec_range);
		}

		$result = [$low_dec[0], $low_dec[1], $upp_dec[0], $upp_dec[1]];

		return $result;
	}
	
	private function get_RA_bounds($ra_hr, $ra_min, $ra_range)
	{
		if ($ra_hr == "" && $ra_min == "")
			return array(0.0,0.0,23.0,59.0);

		if ($ra_min == "")
		{
			$ra_min = 0;
		}
		if ($ra_range == "")
		{
			$ra_range = 1;
		}
		if ($ra_hr == "")
		{
			$ra_hr = 0;
		}

		$ra_range = intval($ra_range / 2);

		$ra = $this->setter($ra_hr, $ra_min);		

		$low_ra = $this->setter($ra[0], $ra[1]-$ra_range);
		$upp_ra = $this->setter($ra[0], $ra[1]+$ra_range);

		$result = [$low_ra[0], $low_ra[1], $upp_ra[0], $upp_ra[1]];

		return $result;
	}

	private function survey_cond($surveys, $member_id)
	{
		$survey_cond = "";
		$allowed_surveys = array();

		foreach($surveys as $survey)
		{
			$survey_id = intval($survey['survey_id']);

			if ( Models\Surveys::isAllowed($member_id, $survey_id, "read") )
			{
				$allowed_surveys[] = $survey_id;
			}
		}
		if (count($allowed_surveys) > 0)
		{
			$survey_cond = "AND p.survey_id IN (" . implode(',', $allowed_surveys) . ") ";
		}
		else
		{
			$survey_cond = "AND 1=0 ";
		}

		return $survey_cond;
	}

	private function survey_ids_cond($survey_ids)
	{
		if (count($survey_ids) > 0)
		{
			$survey_cond = "AND p.survey_id IN (" . implode(',', $survey_ids) . ") ";
		}
		else
		{
			$survey_cond = "AND 1=0 ";
		}

		return $survey_cond;
	}

	public function search($limit = 500, $count = false)
	{
		$sp = 1;
		$mjd_cond="";
		$dm_cond="";
		$period_cond="";
		$chi_cond="";
		$date_cond="";
		$exclude_rfi_cond="";
		$exclude_known_cond="";
		$score_cond="";
		$ubc_ai_cond="";
		$ubc_ai_v2_cond="";
		$phase_wiggle_time_cond="";
		$phase_wiggle_freq_cond="";
		$dm0_chisqr_comparison_cond="";
		$known_rfi_freq_diff_cond="";

		$db = Models\Database::getPsrsearchDBO();

		if ($this->submit == 'plotid')
		{
			$sql = 	"SELECT p.*, fp.profile, fp.subints, fp.subbands, fp.dmcurve, fp.score, fp.known, fp.rfi, fp.new_pulsar, fp.sub_date " .
					"FROM psrsearch_plots AS p " . 
					"	LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " . 
					"WHERE p.plot_id=? " . 
					self::survey_cond($this->surveys, $this->member_id) .
					"LIMIT 1";

			$db->prepare($sql)->bind( array($this->id));

			$fftdata = $db->loadAssocList();

			return array( $fftdata, array() );
		}

		if (!empty($this->surveys))
		{
			$survey_cond = self::survey_cond($this->surveys, $this->member_id);
		}

		if (!empty($this->ra_hr) || !empty($this->ra_min) || !empty($this->dec_deg) || !empty($this->deg_min))
		{
			$this->searchKind = 'complex';
		}

		if (!empty($this->low_mjd))
		{
			$mjd_cond = 'AND p.mjd >= ' . $db->Quote($this->low_mjd);
		}

		if (!empty($this->upp_mjd))
		{
			$mjd_cond = $mjd_cond . ' AND p.mjd <= ' . $db->Quote($this->upp_mjd);
		}

		if (!empty($this->low_dm))
		{
			$dm_cond = 'AND p.dm >= ' . $db->Quote($this->low_dm);
		}

		if (!empty($this->upp_dm))
		{
			$dm_cond = $dm_cond . ' AND p.dm <= ' . $db->Quote($this->upp_dm);
		}

		if (!empty($this->low_period))
		{
			$period_cond = 'AND p.period >= ' . $db->Quote($this->low_period);
		}

		if (!empty($this->upp_period))
		{
			$period_cond = $period_cond . ' AND p.period <= ' . $db->Quote($this->upp_period);
		}

		if (!empty($this->low_chi))
		{
			$chi_cond = 'AND p.chi2 >= ' . $db->Quote($this->low_chi);
		}

		if (!empty($this->upp_chi))
		{
			$chi_cond = $chi_cond . ' AND p.chi2 <= ' . $db->Quote($this->upp_chi);
		}

		if (!empty($this->low_ubc_ai))
		{
			$ubc_ai_cond = "AND p.ubc_ai >= '$this->low_ubc_ai'";
		}

		if (!empty($this->upp_ubc_ai))
		{
			$ubc_ai_cond = $ubc_ai_cond . ' AND p.ubc_ai <= ' . $db->Quote($this->upp_ubc_ai);
		}

		if (!empty($this->low_ubc_ai_v2))
		{
			$ubc_ai_v2_cond = ' AND p.ubc_ai_v2 >= ' . $db->Quote($this->low_ubc_ai_v2);
		}

		if (!empty($this->upp_ubc_ai_v2))
		{
			$ubc_ai_v2_cond = $ubc_ai_v2_cond . ' AND p.ubc_ai_v2 <= ' . $db->Quote($this->upp_ubc_ai_v2);
		}

		if (!empty($this->low_phase_wiggle_time))
		{
			$phase_wiggle_time_cond = 'AND p.phase_wiggle_time >= ' . $db->Quote($this->low_phase_wiggle_time);
		}

		if (!empty($this->upp_phase_wiggle_time))
		{
			$phase_wiggle_time_cond = $phase_wiggle_time_cond . ' AND p.phase_wiggle_time <= ' . $db->Quote($this->upp_phase_wiggle_time);
		}

		if (!empty($this->low_phase_wiggle_freq))
		{
			$phase_wiggle_freq_cond = 'AND p.phase_wiggle_freq >= ' . $db->Quote($this->low_phase_wiggle_freq);
		}

		if (!empty($this->upp_phase_wiggle_freq))
		{
			$phase_wiggle_freq_cond = $phase_wiggle_freq_cond . ' AND p.phase_wiggle_freq <= ' . $db->Quote($this->upp_phase_wiggle_freq);
		}

		if (!empty($this->low_dm0_chisqr_comparison))
		{
			$dm0_chisqr_comparison_cond = 'AND p.dm0_chisqr_comparison >= ' . $db->Quote($this->low_dm0_chisqr_comparison);
		}

		if (!empty($this->upp_dm0_chisqr_comparison))
		{
			$dm0_chisqr_comparison_cond = $dm0_chisqr_comparison_cond . ' AND p.dm0_chisqr_comparison <= ' . $db->Quote($this->upp_dm0_chisqr_comparison);
		}

		if (!empty($this->low_known_rfi_freq_diff))
		{
			$known_rfi_freq_diff_cond = 'AND p.known_rfi_freq_diff >= ' . $db->Quote($this->low_known_rfi_freq_diff);
		}

		if (!empty($this->upp_known_rfi_freq_diff))
		{
			$known_rfi_freq_diff_cond = $known_rfi_freq_diff_cond . ' AND p.known_rfi_freq_diff <= ' . $db->Quote($this->upp_known_rfi_freq_diff);
		}

		if (!empty($this->start_date))
		{
			$date_cond = 'AND sub_date >= ' . $db->Quote($this->start_date);
		}

		if (!empty($this->end_date))
		{
			$date_cond = $date_cond . ' AND sub_date <= ' . $db->Quote($this->end_date);
		}

		$grades_cond = '';

		if (!empty($this->exclude_noise))
		{
			$grades_cond .= ' AND noise = 0 ';
		}

		if (!empty($this->exclude_rfi))
		{
			$grades_cond .= ' AND rfi = 0 ';
		}

		if (!empty($this->exclude_maybe))
		{
			$grades_cond .= ' AND maybe = 0 ';
		}

		if (!empty($this->exclude_known))
		{
			$grades_cond .= ' AND known = 0 ';
		}

		if (!empty($this->exclude_new))
		{
			$grades_cond .= ' AND new_pulsar = 0 ';
		}

		if (!empty($this->low_score))
		{
			$grades_cond .= ' AND score >= ' . $db->Quote($this->low_score);
		}

		if (!empty($this->upp_score))
		{
			$grades_cond .= ' AND score <= ' . $db->Quote($this->upp_score);
		}

		if (!empty($this->low_profile))
		{
			$grades_cond .= ' AND profile >= ' . $db->Quote($this->low_profile);
		}

		if (!empty($this->upp_profile))
		{
			$grades_cond .= ' AND profile <= ' . $db->Quote($this->upp_profile);
		}

		if (!empty($this->low_subints))
		{
			$grades_cond .= ' AND subints >= ' . $db->Quote($this->low_subints);
		}

		if (!empty($this->upp_subints))
		{
			$grades_cond .= ' AND subints <= ' . $db->Quote($this->upp_subints);
		}

		if (!empty($this->low_subbands))
		{
			$grades_cond .= ' AND subbands >= ' . $db->Quote($this->low_subbands);
		}

		if (!empty($this->upp_subbands))
		{
			$grades_cond .= ' AND subbands <= ' . $db->Quote($this->upp_subbands);
		}

		if (!empty($this->low_dmcurve))
		{
			$grades_cond .= ' AND dmcurve >= ' . $db->Quote($this->low_dmcurve);
		}

		if (!empty($this->upp_dmcurve))
		{
			$grades_cond .= ' AND dmcurve <= ' . $db->Quote($this->upp_dmcurve);
		}

		if (!empty($this->low_snrhisto))
		{
			$grades_cond .= ' AND profile >= ' . $db->Quote($this->low_snrhisto);
		}

		if (!empty($this->upp_snrhisto))
		{
			$grades_cond .= ' AND profile <= ' . $db->Quote($this->upp_snrhisto);
		}

		if (!empty($this->low_dmhisto))
		{
			$grades_cond .= ' AND subints >= ' . $db->Quote($this->low_dmhisto);
		}

		if (!empty($this->upp_dmhisto))
		{
			$grades_cond .= ' AND subints <= ' . $db->Quote($this->upp_dmhisto);
		}

		if (!empty($this->low_sigmadm))
		{
			$grades_cond .= ' AND subbands >= ' . $db->Quote($this->low_sigmadm);
		}

		if (!empty($this->upp_sigmadm))
		{
			$grades_cond .= ' AND subbands <= ' . $db->Quote($this->upp_sigmadm);
		}

		if (!empty($this->low_dmtime))
		{
			$grades_cond .= ' AND dmcurve >= ' . $db->Quote($this->low_dmtime);
		}

		if (!empty($this->upp_dmtime))
		{
			$grades_cond .= ' AND dmcurve <= ' . $db->Quote($this->upp_dmtime);
		}


		if ($this->ra_hr == "" && $this->dec_deg == "" && $this->low_mjd == "" && $this->upp_mjd == "" && $this->start_date == "" && $this->end_date == "")
		{
			$sp = 0;
		}

		$min_max_conds = " $dm0_chisqr_comparison_cond $known_rfi_freq_diff_cond $phase_wiggle_time_cond $phase_wiggle_freq_cond $ubc_ai_cond $ubc_ai_v2_cond $grades_cond ";

		if ($this->searchKind == "complex")
		{
			$locationBounds = $this->get_locationBounds($this->ra_hr,$this->ra_min,$this->ra_range,$this->dec_deg,$this->dec_min,$this->dec_range);

			if ($locationBounds[4]<0 and $locationBounds[6]<0)
			{
				$dec_condition =  "(" .
					"    (( ABS(Dec_deg)=ABS($locationBounds[6]) AND Dec_min>=$locationBounds[7] ) OR ( ABS(Dec_deg)>ABS($locationBounds[6]))) " .
					"AND (( ABS(Dec_deg)=ABS($locationBounds[4]) AND Dec_min<=$locationBounds[5] ) OR ( ABS(Dec_deg)<ABS($locationBounds[4]))) " .
				")";
			}
			else if ($locationBounds[4]>0 and $locationBounds[6]>0)
			{
				$dec_condition = "(" .
					"    (( Dec_deg=$locationBounds[4] AND Dec_min>=$locationBounds[5]) OR (Dec_deg>$locationBounds[4])) " .
					"AND (( Dec_deg=$locationBounds[6] AND Dec_min<=$locationBounds[7]) OR (Dec_deg<$locationBounds[6])) " .
				")";
			}
			else
			{
				$dec_condition = "(" .
					" (Dec_deg > $locationBounds[4]) " .
					" AND ((Dec_deg=$locationBounds[6] AND Dec_min<=$locationBounds[7]) OR (Dec_deg<$locationBounds[6])) " .
				")";
			}
          	$sql = "SELECT p.plot_id FROM psrsearch_plots AS p WHERE 1=1 $survey_cond AND ((((RA_hr=$locationBounds[0] AND RA_min>=$locationBounds[1]) OR (RA_hr>$locationBounds[0])) AND ((RA_hr=$locationBounds[2] AND RA_min<=$locationBounds[3]) OR (RA_hr<$locationBounds[2]))) AND $dec_condition) LIMIT $limit";
           	$db->setQuery($sql);
			$plots = $db->loadRowList();

			$fftdata = array();
			foreach( $plots as $plot )
			{
				$sql = "SELECT p.plot_id, p.period, p.dm, p.chi2, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints, fp.subbands, fp.dmcurve, fp.Known, fp.rfi " . 
					" 	FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " .
					"	WHERE p.plot_id=" . $db->Quote($plot[0]) . " $survey_cond $mjd_cond $dm_cond $period_cond $chi_cond $min_max_conds $date_cond $score_cond $exclude_rfi_cond $exclude_known_cond ORDER BY score DESC LIMIT $limit";
				$db->setQuery($sql);
				$result = $db->loadAssocList();
				$fftdata = array_merge($fftdata, $result);
			}

			if ($sp)
			{
				$sql = "SELECT p.plot_id FROM psrsearch_plots AS p WHERE 1=1 $survey_cond AND ((((RA_hr=$locationBounds[0] AND RA_min>=$locationBounds[1]) OR (RA_hr>$locationBounds[0])) AND ((RA_hr=$locationBounds[2] AND RA_min<=$locationBounds[3]) OR (RA_hr<$locationBounds[2]))) AND $dec_condition)";
				$db->setQuery($sql);
				$plots = $db->loadRowList();
				$spdata = array();
				foreach( $plots as $plot )
				{
					$sql = "SELECT p.plot_id, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints, fp.subbands, fp.Known, fp.rfi " . 
						" FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp on p.plot_id=fp.plot_id " . 
						" WHERE p.plot_type=2 AND p.plot_id=" . $db->Quote($plot[0]) . "$survey_cond $mjd_cond $date_cond $min_max_conds $score_cond $exclude_rfi_cond $exclude_known_cond ORDER BY score DESC LIMIT $limit";

					$db->setQuery($sql);
					$result = $db->loadAssocList();

					$spdata = array_merge($spdata, $result);
				}
			}
		}
		else
		{
			$sql = "SELECT p.plot_id, p.period, p.dm, p.chi2, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints,fp.subbands, fp.dmcurve, fp.Known, fp.rfi " . 
				" FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp on p.plot_id=fp.plot_id WHERE 1=1 $survey_cond $mjd_cond $dm_cond $period_cond $chi_cond $min_max_conds $date_cond $score_cond $exclude_rfi_cond $exclude_known_cond ORDER BY fp.score desc LIMIT 1000";
			$db->setQuery($sql);
			$fftdata = $db->loadAssocList();

			$sql = "SELECT p.plot_id, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints, fp.subbands, fp.Known, fp.rfi " .
				" FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " . 
				" WHERE p.plot_type=2 $survey_cond $mjd_cond $date_cond $score_cond $min_max_conds $exclude_rfi_cond $exclude_known_cond ORDER BY score desc LIMIT 1000";
           	$db->setQuery($sql);
			$spdata = $db->loadAssocList();
		}

		return( array($fftdata, $spdata) );
	}


	public function search2($start = '', $length = 500, $count = false)
	{
		$mjd_cond="";
		$dm_cond="";
		$period_cond="";
		$chi_cond="";
		$date_cond="";
		$exclude_rfi_cond="";
		$exclude_known_cond="";
		$score_cond="";
		$ubc_ai_cond="";
		$ubc_ai_v2_cond="";
		$phase_wiggle_time_cond="";
		$phase_wiggle_freq_cond="";
		$dm0_chisqr_comparison_cond="";
		$known_rfi_freq_diff_cond="";
		$survey_cond="";
		$exclude_prepfold_cond="";
		$exclude_singlepulse_cond="";
		$filter_cond="";
		$filename_cond="";

		\Log::debug("SEARCH: " . var_export($this,true));

		$db = Models\Database::getPsrsearchDBO();

		if (is_array($this->survey_ids) && count($this->survey_ids) > 0)
		{
			$survey_cond = "AND p.survey_id IN (" . implode(',', $this->survey_ids) . ") ";
		}
		else
		{
			$survey_cond = "AND 1=0 ";
		}

		if ($this->plot_id != '')
		{
			if ($this->search_no_scores)
			{
				$sql = 	"SELECT p.* " . 
					"FROM psrsearch_plots AS p " . 
					"WHERE p.plot_id=? " . 
					$survey_cond;
			}
			else if ($this->search_aggregate_scores)
			{
				$sql = 	"SELECT p.*, fp.* " .
					"FROM psrsearch_plots AS p " . 
					"LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " . 
					"WHERE p.plot_id=? " . 	
					$survey_cond;
			}
			else if ($this->search_individual_scores)
			{
				$sql = 	"SELECT p.*, vp.* " .
					"FROM psrsearch_plots AS p " . 
					"LEFT JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id " . 
					"WHERE p.plot_id=? " . 	
					$survey_cond;
			}

			$db->prepare($sql)->bind( array($this->id));

			$data = $db->loadAssocList();

			return array( $data, count($data) );
		}

		$order_cond = '';

		if (isset($this->orders) && is_array($this->orders))
		{
			foreach($this->orders as $order)
			{
				if ($order[0] == 'period')
				{
					$this->exclude_singlepulse = true;
				}
				if ($order[0] == 'DM')
				{
					$this->exclude_singlepulse = true;
				}
				if ($order[0] == 'chi2')
				{
					$this->exclude_singlepulse = true;
				}
				if ($order[0] == 'profile')
				{
					$this->exclude_singlepulse = true;
				}
				if ($order[0] == 'subints')
				{
					$this->exclude_singlepulse = true;
				}
				if ($order[0] == 'subbands')
				{
					$this->exclude_singlepulse = true;
				}
				if ($order[0] == 'dmcurve')
				{
					$this->exclude_singlepulse = true;
				}
				if ($order[0] == 'survey_alias')
				{
					$order[0] = 's.alias';
				}
				if ($order[0] == 'plot_id')
				{
					$order[0] = 'p.plot_id';
				}

				if ($order[0] == 'grades')
				{
					$order[0] = 'count';
				}
				if ($order[0] == 'ra')
				{
					$orderstr = " RA_hr " . $order[1] . ",RA_min " . $order[1] . ",RA_sec " . $order[1];
				}
				else
				{
					$orderstr =  $order[0] . " " . $order[1];
				}

				if ($order[0] == 'dec')
				{
					$orderstr = " DEC_deg " . $order[1] . ",DEC_min " . $order[1] . ",DEC_sec " . $order[1];
				}
				else
				{
					$orderstr =  $order[0] . " " . $order[1];
				}

				if (empty($order_cond))
				{
					$order_cond = " ORDER BY " . $orderstr . " ";
				}
				else
				{
					$order_cond .= ", " . $orderstr . " ";
				}
			}

		}

    	if (!empty($this->ra_hr) || !empty($this->ra_min) || !empty($this->dec_deg) || !empty($this->deg_min))
		{
			$this->searchKind = 'complex';
		}

		if (!empty($this->low_mjd))
		{
			$mjd_cond = 'AND p.mjd >= ' . $db->Quote($this->low_mjd);
		}

		if (!empty($this->upp_mjd))
		{
			$mjd_cond = $mjd_cond . ' AND p.mjd <= ' . $db->Quote($this->upp_mjd);
		}

		if (!empty($this->low_dm))
		{
			$dm_cond = 'AND p.dm >= ' . $db->Quote($this->low_dm);
		}

		if (!empty($this->upp_dm))
		{
			$dm_cond = $dm_cond . ' AND p.dm <= ' . $db->Quote($this->upp_dm);
		}

		if (!empty($this->low_period))
		{
			$period_cond = 'AND p.period >= ' . $db->Quote($this->low_period);
		}

		if (!empty($this->upp_period))
		{
			$period_cond = $period_cond . ' AND p.period <= ' . $db->Quote($this->upp_period);
		}

		if (!empty($this->low_chi))
		{
			$chi_cond = 'AND p.chi2 >= ' . $db->Quote($this->low_chi);
		}

		if (!empty($this->upp_chi))
		{
			$chi_cond = $chi_cond . ' AND p.chi2 <= ' . $db->Quote($this->upp_chi);
		}

		if (!empty($this->low_ubc_ai))
		{
			$ubc_ai_cond = "AND p.ubc_ai >= '$this->low_ubc_ai'";
		}

		if (!empty($this->upp_ubc_ai))
		{
			$ubc_ai_cond = $ubc_ai_cond . ' AND p.ubc_ai <= ' . $db->Quote($this->upp_ubc_ai);
		}

		if (!empty($this->low_ubc_ai_v2))
		{
			$ubc_ai_v2_cond = ' AND p.ubc_ai_v2 >= ' . $db->Quote($this->low_ubc_ai_v2);
		}

		if (!empty($this->upp_ubc_ai_v2))
		{
			$ubc_ai_v2_cond = $ubc_ai_v2_cond . ' AND p.ubc_ai_v2 <= ' . $db->Quote($this->upp_ubc_ai_v2);
		}

		if (!empty($this->low_phase_wiggle_time))
		{
			$phase_wiggle_time_cond = 'AND p.phase_wiggle_time >= ' . $db->Quote($this->low_phase_wiggle_time);
		}

		if (!empty($this->upp_phase_wiggle_time))
		{
			$phase_wiggle_time_cond = $phase_wiggle_time_cond . ' AND p.phase_wiggle_time <= ' . $db->Quote($this->upp_phase_wiggle_time);
		}

		if (!empty($this->low_phase_wiggle_freq))
		{
			$phase_wiggle_freq_cond = 'AND p.phase_wiggle_freq >= ' . $db->Quote($this->low_phase_wiggle_freq);
		}

		if (!empty($this->upp_phase_wiggle_freq))
		{
			$phase_wiggle_freq_cond = $phase_wiggle_freq_cond . ' AND p.phase_wiggle_freq <= ' . $db->Quote($this->upp_phase_wiggle_freq);
		}

		if (!empty($this->low_dm0_chisqr_comparison))
		{
			$dm0_chisqr_comparison_cond = 'AND p.dm0_chisqr_comparison >= ' . $db->Quote($this->low_dm0_chisqr_comparison);
		}

		if (!empty($this->upp_dm0_chisqr_comparison))
		{
			$dm0_chisqr_comparison_cond = $dm0_chisqr_comparison_cond . ' AND p.dm0_chisqr_comparison <= ' . $db->Quote($this->upp_dm0_chisqr_comparison);
		}

		if (!empty($this->low_known_rfi_freq_diff))
		{
			$known_rfi_freq_diff_cond = 'AND p.known_rfi_freq_diff >= ' . $db->Quote($this->low_known_rfi_freq_diff);
		}

		if (!empty($this->upp_known_rfi_freq_diff))
		{
			$known_rfi_freq_diff_cond = $known_rfi_freq_diff_cond . ' AND p.known_rfi_freq_diff <= ' . $db->Quote($this->upp_known_rfi_freq_diff);
		}

		if (!empty($this->filename))
		{
			$filename_cond .= " AND filename LIKE '%" . $db->Escape($this->filename) . "%'";
		}


		if (!empty($this->start_date))
		{
			$date_cond = 'AND sub_date >= ' . $db->Quote($this->start_date);
		}

		if (!empty($this->end_date))
		{
			$date_cond = $date_cond . ' AND sub_date <= ' . $db->Quote($this->end_date);
		}


		if ($this->search_individual_scores)
		{
			$gt = 'vp';
		}
		else
		{
			$gt = 'fp';
		}


		$grades_cond = '';

		if (!empty($this->exclude_noise))
		{
			$grades_cond .= " AND ${gt}.noise = 0 ";
		}

		if (!empty($this->exclude_rfi))
		{
			$grades_cond .= " AND ${gt}.rfi = 0 ";
		}

		if (!empty($this->exclude_maybe))
		{
			$grades_cond .= " AND ${gt}.maybe = 0 ";
		}

		if (!empty($this->exclude_known))
		{
			$grades_cond .= " AND (${gt}.known = 0  OR ${gt}.known IS NULL OR ${gt}.known='')";
		}

		if (!empty($this->exclude_new))
		{
			$grades_cond .= " AND ${gt}.new_pulsar = 0 ";
		}

		if (!empty($this->low_score))
		{
			$grades_cond .= ' AND score >= ' . $db->Quote($this->low_score);
		}

		if (!empty($this->upp_score))
		{
			$grades_cond .= ' AND score <= ' . $db->Quote($this->upp_score);
		}

		if (!empty($this->low_profile))
		{
			$grades_cond .= ' AND profile >= ' . $db->Quote($this->low_profile);
		}

		if (!empty($this->upp_profile))
		{
			$grades_cond .= ' AND profile <= ' . $db->Quote($this->upp_profile);
		}

		if (!empty($this->low_subints))
		{
			$grades_cond .= ' AND subints >= ' . $db->Quote($this->low_subints);
		}

		if (!empty($this->upp_subints))
		{
			$grades_cond .= ' AND subints <= ' . $db->Quote($this->upp_subints);
		}

		if (!empty($this->low_subbands))
		{
			$grades_cond .= ' AND subbands >= ' . $db->Quote($this->low_subbands);
		}

		if (!empty($this->upp_subbands))
		{
			$grades_cond .= ' AND subbands <= ' . $db->Quote($this->upp_subbands);
		}

		if (!empty($this->low_dmcurve))
		{
			$grades_cond .= ' AND dmcurve >= ' . $db->Quote($this->low_dmcurve);
		}

		if (!empty($this->upp_dmcurve))
		{
			$grades_cond .= ' AND dmcurve <= ' . $db->Quote($this->upp_dmcurve);
		}

		if (!empty($this->low_snrhisto))
		{
			$grades_cond .= ' AND profile >= ' . $db->Quote($this->low_snrhisto);
		}

		if (!empty($this->upp_snrhisto))
		{
			$grades_cond .= ' AND profile <= ' . $db->Quote($this->upp_snrhisto);
		}

		if (!empty($this->low_dmhisto))
		{
			$grades_cond .= ' AND subints >= ' . $db->Quote($this->low_dmhisto);
		}

		if (!empty($this->upp_dmhisto))
		{
			$grades_cond .= ' AND subints <= ' . $db->Quote($this->upp_dmhisto);
		}

		if (!empty($this->low_sigmadm))
		{
			$grades_cond .= ' AND subbands >= ' . $db->Quote($this->low_sigmadm);
		}

		if (!empty($this->upp_sigmadm))
		{
			$grades_cond .= ' AND subbands <= ' . $db->Quote($this->upp_sigmadm);
		}

		if (!empty($this->low_dmtime))
		{
			$grades_cond .= ' AND dmcurve >= ' . $db->Quote($this->low_dmtime);
		}

		if (!empty($this->upp_dmtime))
		{
			$grades_cond .= ' AND dmcurve <= ' . $db->Quote($this->upp_dmtime);
		}

		if (!empty($this->known))
		{
			$grades_cond .= " AND known LIKE '%" . $db->Escape($this->known) . "%'";
		}

		if (!empty($this->team))
		{
			if (is_numeric($this->team))
			{
				$grades_cond .= " AND vp.team_id = " . $db->Quote($this->team);
			}
			else if (is_string($this->team))
			{
				$grades_cond .= " AND team LIKE '%" . $db->Escape($this->team) . "%'";
			}
		}

		if (!empty($this->member))
		{
			if (is_numeric($this->member))
			{
				$grades_cond .= " AND vp.member_id = " . $db->Quote($this->member);
			}
			else if (is_string($this->member))
			{
				$grades_cond .= " AND lastname LIKE '%" . $db->Escape($this->member) . "%'";
			}
		}

		if (!empty($this->exclude_prepfold))
		{
			$exclude_prepfold_cond = ' AND plot_type != 1 ';
		}

		if (!empty($this->exclude_singlepulse))
		{
			$exclude_singlepulse_cond = ' AND plot_type != 2 ';
		}

		if (!$this->gfilter_finished && !$this->gfilter_unfinished && !$this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND (data_type=3 OR data_type=1) ';
		} 
		else if (!$this->gfilter_finished && !$this->gfilter_unfinished && $this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND (data_type=1 AND (count IS NULL or count=0)) ';
		}
		else if (!$this->gfilter_finished && $this->gfilter_unfinished && !$this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND (data_type=1 AND (count IS NOT NULL AND count>0)) ';
		}
		else if (!$this->gfilter_finished && $this->gfilter_unfinished && $this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND (data_type=1) ';
		}
		else if ($this->gfilter_finished && !$this->gfilter_unfinished && !$this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND (data_type=3) ';
		}
		else if ($this->gfilter_finished && !$this->gfilter_unfinished && $this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND ((data_type=3) OR (data_type=1 AND (count IS NULL or count=0))) ';
		}
		else if ($this->gfilter_finished && $this->gfilter_unfinished && !$this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND ((data_type=3) OR (data_type=1 AND (count IS NOT NULL AND count>0))) ';
		} 
		else if ($this->gfilter_finished && $this->gfilter_unfinished && $this->gfilter_ungraded)
		{
			$gfilter_cond = ' AND (data_type=3 OR data_type=1) ';
		} 

		$min_max_conds = " $dm0_chisqr_comparison_cond $known_rfi_freq_diff_cond $phase_wiggle_time_cond $phase_wiggle_freq_cond $ubc_ai_cond $ubc_ai_v2_cond $grades_cond ";

		$dec_condition = '';
		$ra_condition = '';


		if ($this->ra_hr || $this->ra_min)
		{
			\Log::debug("SEARCH ra_hr ra_min ra_range ($this->ra_hr) ($this->ra_min) ($this->ra_range)");
			$ra_bounds = $this->get_RA_bounds($this->ra_hr, $this->ra_min, $this->ra_range);

			$ra_condition = "AND (" .
				"    ((RA_hr=$ra_bounds[0] AND RA_min>=$ra_bounds[1]) OR (RA_hr>$ra_bounds[0])) " .
				"AND ((RA_hr=$ra_bounds[2] AND RA_min<=$ra_bounds[3]) OR (RA_hr<$ra_bounds[2])) " .
				")";
		}

		if ($this->dec_deg || $this->dec_min)
		{
			$dec_bounds = $this->get_Dec_Bounds($this->dec_deg,$this->dec_min,$this->dec_range);

			if ($dec_bounds[0]<0 and $dec_bounds[2]<0)
			{
				$dec_condition =  "AND (" .
					"(( ABS(Dec_deg)=ABS($dec_bounds[2]) AND Dec_min>=$dec_bounds[3] ) OR ( ABS(Dec_deg)>ABS($dec_bounds[2]))) " .
					"AND (( ABS(Dec_deg)=ABS($dec_bounds[0]) AND Dec_min<=$dec_bounds[1] ) OR ( ABS(Dec_deg)<ABS($dec_bounds[0]))) " .
				")";
			}
			else if ($dec_bounds[0]>0 and $dec_bounds[2]>0)
			{
				$dec_condition = "AND (" .
					"    (( Dec_deg=$dec_bounds[0] AND Dec_min>=$dec_bounds[1]) OR (Dec_deg>$dec_bounds[0])) " .
					"AND (( Dec_deg=$dec_bounds[2] AND Dec_min<=$dec_bounds[3]) OR (Dec_deg<$dec_bounds[2])) " .
				")";
			}
			else
			{
				$dec_condition = "AND (" .
					" (Dec_deg > $dec_bounds[0]) " .
					" AND ((Dec_deg=$dec_bounds[2] AND Dec_min<=$dec_bounds[3]) OR (Dec_deg<$dec_bounds[2])) " .
				")";
			}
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

		$tranche_length = 1000;
				
		if ($this->search_aggregate_scores)
		{
			$select = " SELECT fp.*, p.*, s.alias AS survey_alias, '' AS firstname, '' AS lastname, '' AS team_name";
			$from = " FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id JOIN psrsearch_surveys AS s ON s.survey_id=p.survey_id ";
			$where = " WHERE 1=1 $ra_condition $dec_condition $survey_cond $mjd_cond $dm_cond $period_cond $chi_cond $min_max_conds $gfilter_cond $date_cond $filename_cond $score_cond $exclude_prepfold_cond $exclude_singlepulse_cond $exclude_rfi_cond $exclude_known_cond ";
			$order = $order_cond;
			$limit = ' LIMIT ' . intval($start) . ',' . intval($tranche_length);
		}
		else if ($this->search_individual_scores)
		{
			$select = " SELECT p.*, vp.*, vp.DM AS dmcurve, s.alias AS survey_alias, 0 as score, m.*, t.*, fp.count, fp.wcount";
			$from = " FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON fp.plot_id=p.plot_id JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id JOIN psrsearch_surveys AS s ON s.survey_id=p.survey_id JOIN psrsearch_teams AS t ON vp.team_id=t.team_id JOIN psrsearch_members AS m ON m.member_id=vp.member_id ";
			$where = " WHERE 1=1 $ra_condition $dec_condition $survey_cond $mjd_cond $dm_cond $period_cond $chi_cond $min_max_conds $gfilter_cond $date_cond $filename_cond $score_cond $exclude_prepfold_cond $exclude_singlepulse_cond $exclude_rfi_cond $exclude_known_cond ";
			$order = $order_cond;
			$limit = ' LIMIT ' . intval($start) . ',' . intval($tranche_length);
		}
		
		//var_dump($select . $from . $where . $order . $limit); die();
		$db->setQuery($select . $from . $where . $order . $limit);
		\Log::debug("SEARCH: " . $select . $from . $where . $order . $limit);
		$result = $db->loadAssocList();
		//var_dump($result);die();

		$select = " SELECT COUNT(*) ";
		$limit = "";
		$db->setQuery($select . $from . $where . $order . $limit);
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

		Models\Plots::plots_tranche_save($tranche, $this->member_id, 0);

		$result = array_slice($result, 0, $length);

		return( array($result, $count) );
	}


}
