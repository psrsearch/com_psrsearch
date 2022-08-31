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

class Search
{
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
	public $exclude_rfi = '';
	public $exclude_pulsar = '';
	public $min_score = '';
	public $ra_hr = '';
	public $ra_min = '';
	public $ra_range = '';
	public $dec_deg = '';
	public $dec_min = '';
	public $dec_range = '';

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

		$result = [$low_ra[0], $low_ra[1], $upp_ra[0], $upp_ra[1], $low_dec[0], $low_dec[1], $upp_dec[0], $upp_dec[1]];

		return $result;
	}

	private function survey_cond($surveys, $member_id)
	{
		$survey_cond = "";
		$allowed_surveys = array();

		foreach($surveys as $survey_id)
		{
			if ( Models\Surveys::isAllowed($member_id, $survey_id, "read") )
			{
				$allowed_surveys[] = $survey_id;
			}
		}

		if (count($allowed_surveys) > 0)
		{
			$survey_cond = "AND survey_id IN (" . implode(',', $allowed_surveys) . ") ";
		}
		else
		{
			$survey_cond = "AND 1=0 ";
		}

		return $survey_cond;
	}

	public function search($limit = 500)
	{
		$sp = 1;
		$mjd_cond="";
		$dm_cond="";
		$period_cond="";
		$chi_cond="";
		$date_cond="";
		$exclude_rfi_cond="";
		$exclude_pulsar_cond="";
		$score_cond="";
		$db = Models\Database::getPsrsearchDBO();

		if ($this->submit == 'plotid')
		{
			$sql = 	"SELECT p.plot_id, p.period, p.dm, p.chi2, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints, fp.subbands, fp.dmcurve, fp.Known, fp.rfi " .
					"FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " . 
					"WHERE p.plot_id=?";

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
			$mjd_cond = "and p.mjd >= '$this->low_mjd'";
		}

		if (!empty($this->upp_mjd))
		{
			$mjd_cond = $mjd_cond." and p.mjd <= '$this->upp_mjd'";
		}

		if (!empty($this->low_dm))
		{
			$dm_cond = "and p.dm >= '$this->low_dm'";
		}

		if (!empty($this->upp_dm))
		{
			$dm_cond = $dm_cond." and p.dm <= '$this->upp_dm'";
		}

		if (!empty($this->low_period))
		{
			$period_cond = "and p.period >= '$this->low_period'";
		}

		if (!empty($this->upp_period))
		{
			$period_cond = $period_cond." and p.period <= '$this->upp_period'";
		}

		if (!empty($this->low_chi))
		{
			$chi_cond = "and p.chi2 >= '$this->low_chi'";
		}

		if (!empty($this->upp_chi))
		{
			$chi_cond = $chi_cond." and p.chi2 <= '$this->upp_chi'";
		}

		if (!empty($this->start_date))
		{
			$date_cond = "and sub_date >= '$this->start_date'";
		}

		if (!empty($this->end_date))
		{
			$date_cond = $date_cond." and sub_date <= '$this->end_date'";
		}

		if (!empty($this->exclude_rfi))
		{
			$exclude_rfi_cond = "and  rfi = 0";
		}

		if (!empty($this->exclude_pulsar))
		{
			$exclude_rfi_cond = "and  known = 0";
		}

		if (!empty($this->min_score))
		{
			$score_cond = "and score >= '$this->min_score'";
		}

		if ($this->ra_hr == "" && $this->dec_deg == "" && $this->low_mjd == "" && $this->upp_mjd == "" && $this->start_date == "" && $this->end_date == "" && $this->min_score == "")
		{
			$sp = 0;
		}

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

          	$sql = "SELECT p.plot_id FROM psrsearch_plots AS p WHERE survey_id=8 AND ((((RA_hr=$locationBounds[0] AND RA_min>=$locationBounds[1]) OR (RA_hr>$locationBounds[0])) AND ((RA_hr=$locationBounds[2] AND RA_min<=$locationBounds[3]) OR (RA_hr<$locationBounds[2]))) AND $dec_condition) LIMIT $limit";
           	$db->setQuery($sql);
			$plots = $db->loadRowList();

			$fftdata = array();
			foreach( $plots as $plot )
			{
				$sql = "SELECT p.plot_id, p.period, p.dm, p.chi2, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints, fp.subbands, fp.dmcurve, fp.Known, fp.rfi " . 
					" 	FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id " .
					"	WHERE p.plot_id=$plot[0] $survey_cond $mjd_cond $dm_cond $period_cond $chi_cond $date_cond $score_cond $exclude_rfi_cond $exclude_pulsar_cond ORDER BY score DESC LIMIT $limit";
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
						" FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_spplots AS fp on p.plot_id=fp.plot_id " . 
						" WHERE p.plot_id=$plot[0] $survey_cond $mjd_cond $date_cond $score_cond $exclude_rfi_cond $exclude_pulsar_cond ORDER BY score DESC LIMIT $limit";

					$db->setQuery($sql);
					$result = $db->loadAssocList();

					$spdata = array_merge($spdata, $result);
				}
			}
		}
		else
		{
			$sql = "SELECT p.plot_id, p.period, p.dm, p.chi2, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints,fp.subbands, fp.dmcurve, fp.Known, fp.rfi " . 
				" FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp on p.plot_id=fp.plot_id WHERE 1=1 $survey_cond $mjd_cond $dm_cond $period_cond $chi_cond $date_cond $score_cond $exclude_rfi_cond $exclude_pulsar_cond ORDER BY fp.score desc LIMIT 500";
				$db->setQuery($sql);

			$fftdata = $db->loadAssocList();

			$sql = "SELECT p.plot_id, p.mjd, p.ra_hr, p.ra_min, p.dec_deg, p.dec_min, fp.score, fp.profile, fp.subints, fp.subbands, fp.Known, fp.rfi " .
				" FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_spplots AS fp ON p.plot_id=fp.plot_id " . 
				" WHERE 1=1 $survey_cond $mjd_cond $date_cond $score_cond $exclude_rfi_cond $exclude_pulsar_cond ORDER BY score desc LIMIT 500";
                	$db->setQuery($sql);
			$spdata = $db->loadAssocList();
		}

		return( array($fftdata, $spdata) );
	}
}
