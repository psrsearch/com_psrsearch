<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

/*
https://dev.psc.aws.hubzero.org/api/psrsearch/datatable/plots?member_id=4703&draw=1
	&columns[0][data]=0
	&columns[0][name]=
	&columns[0][searchable]=true
	&columns[0][orderable]=true
	&columns[0][search][value]=
	&columns[0][search][regex]=false
	
	&columns[1][data]=1
	&columns[1][name]=
	&columns[1][searchable]=true
	&columns[1][orderable]=true
	&columns[1][search][value]=
	&columns[1][search][regex]=false
	
	&order[0][column]=0
	&order[0][dir]=asc
	&start=0&length=10
	&search[value]=
	&search[regex]=false
	&_=1646695328464
*/
class DataTable
{
	/**
	 * Normalise a client-supplied ORDER BY direction to strictly 'ASC' or 'DESC'.
	 * Anything else — including injection payloads like "ASC, (SELECT SLEEP(5))"
	 * — collapses to 'ASC'.
	 */
	public static function normalize_dir($dir): string
	{
		if (is_string($dir) && strcasecmp(trim($dir), 'desc') === 0) {
			return 'DESC';
		}
		return 'ASC';
	}

	/**
	 * True when $name looks like a plain (optionally dotted) SQL identifier.
	 * quoteName() would happily wrap an attacker-supplied blob in backticks;
	 * we drop it entirely instead so a bogus column name cannot syntax-error
	 * the whole query.
	 */
	public static function is_safe_identifier($name): bool
	{
		return is_string($name) && preg_match('/^[A-Za-z_][A-Za-z0-9_.]*$/', $name) === 1;
	}

	public static function order($db, $order, $columns)
	{
		$parts = array();

		foreach($order as $def)
		{
			$col = $columns[ $def['column'] ]['data'] ?? '';

			if ($col === '' || !self::is_safe_identifier($col))
			{
				continue;   // silently drop unsafe / empty entries
			}

			$field = $db->quoteName($col);
			$dir   = self::normalize_dir($def['dir']);
			$parts[] = $field . " " . $dir;
		}

		$clause = implode(",",$parts);

		return $clause;
	}

	public static function plots($params = array(), $filters = array())
	{
		$search = 'blah';
		$plot_field_lookup = array(
			"plot_id" => "p.plot_id AS 'plot_id'", 
			'survey_id' => "p.survey_id AS 'survey_id'",
			'ra' => "p.ra AS 'ra'",
			'ra_hr' => "p.RA_hr AS `ra_hr`",
			'ra_min' => "p.RA_min AS `ra_min`",
			'ra_sec' => "p.RA_sec AS `ra_sec`",
			'dec' => "p.dec AS `dec`",
			'dec_deg' => "p.Dec_deg AS `dec_deg`",
			'dec_min' => "p.Dec_min AS `dec_min`",
			'dec_sec' => "p.Dec_sec AS `dec_sec`",
			'mjd' => 'p.mjd AS mjd',
			'period' => 'p.period AS period',
			'DM' => 'p.DM AS DM',
			'chi2' => 'p.chi2 AS chi2'
		);

		$viewedplot_field_lookup = array(
			'member_id' => "vp.member_id AS member_id",
			'created' => "vp.created AS 'created'",
			'profile' => 'vp.profile AS profile',
			'subints' => 'vp.subints AS subints',
			'subbands' => 'vp.subbands AS subbands',
			'DMcurve' => 'vp.DM AS DMcurve',
			'rfi' => 'vp.rfi AS rfi',
			'noise' => 'vp.noise AS noise',
			'maybe' => 'vp.maybe AS maybe',
			'new_pulsar' => 'vp.new_pulsar AS new_pulsar',
			'known' => 'vp.known AS known',
			'comment' => 'vp.comment AS comment',
			'score' => 'vp.profile+vp.subints+vp.subbands+vp.DM as score'
		);

		$finishedplot_field_lookup = array(
			'profileavg' => 'fp.profile AS profileavg',
			'subintsavg' => 'fp.subints AS subintsavg',
			'subbandsavg' => 'fp.subbands AS subbandsavg',
			'DMcurveavg' => 'fp.dmcurve AS DMcurveavg',
			'scoreavg' => 'fp.score AS scoreavg',
			'maybe_grade' => 'fp.maybe AS maybe_grade',
			'new_grade' => 'fp.new_pulsar AS new_grade',
			'noise_grade' => 'fp.noise AS noise_grade',
			'rfi_grade' => 'fp.rfi AS rfi_grade',
			'known_grade' => 'fp.known AS known_grade',
			'count' => 'fp.count AS count'
		);
		/*
			SELECT <> FROM psrsearch_plots AS p
			SELECT <> FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id
			SELECT <> FROM psrsearch_plots AS p JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id

				p.plot_id AS `plot_id`
				p.ra AS `ra`
				p.dec AS `dec`
				p.mjd AS `mjd`
				p.period AS `period`
				p.DM AS `DM`
				p.chi2 AS `chi2`

				vp.created AS `created`
				vp.profile AS `profile`
				vp.subints AS `subints`
				vp.subbands AS `subbands`
				vp.DM AS `DMcurve`
				vp.rfi AS `rfi`
				vp.known AS `known`
				vp.comment AS `comment`

			$filters[member_id]  viewed_plot join
		*/

		$result = array();
		$start = $params['start'];
		$length = $params['length'];
		$columns = $params['columns'];
		$order = $params['order'];

		$view_clause = '1';
		$order_clause_default = 'plot_id ASC';

		if (isset($params['draw']))
		{
			$result['draw'] = $params['draw'];
		}

		$db = Models\Database::getPsrsearchDBO();

		$fields = array();

		foreach($plot_field_lookup as $k => $v)
		{
			$fields[] = $v;
		}
		/*
		   If we are requesting a field in finished_plots
		   we only return results in plots JOIN finished_plots
		*/

		foreach($columns as $c)
		{
			if (isset($finishedplot_field_lookup[$c['data']]))
			{
				$filters['finished_plots'] = 1;
			}
		}

		if (isset($filters['finished_plots']))
		{
			$view_clause = '';

			if (isset($filters['view']))
			{
				if ($filters['view'] == 'all')
				{
					$view_clause = ' 1 ';
				}
				else if ($filters['view'] == 'best')
				{
					$view_clause = ' 1 ';
					$order_clause_default = "fp.score DESC";
				}
				else if ($filters['view'] == 'known' || $filters['view'] == 'knownpulsars' )
				{
					$view_clause = " fp.known=1";
				}
				else if ($filters['view'] == 'new' || $filters['view'] == 'newpulsars')
				{
					$view_clause = " fp.new_pulsar=1";
		
				}
				else if ($filters['view'] == 'rfi')
				{
					$view_clause = " fp.rfi=1";
				}
				else if ($filters['view'] == 'noise')
				{
					$view_clause = " fp.noise=1";
				}
				else if ($filters['view'] == 'maybe')
				{
					$view_clause = " fp.maybe=1";
				}
				else if ($filters['view'] == 'ungraded')
				{
					$view_clause = " (fp.count=0 OR fp.count IS NULL)";
				}
				else
				{
					return false;
				}
			}

			foreach($finishedplot_field_lookup as $k => $v)
			{
				$fields[] = $v;
			}
		}
		else if (isset($filters['member_id']) || isset($filters['team_id']) || isset($filters['viewed_plots']))
		{
			$view_clause = '';

			if (isset($filters['view']))
			{
				if ($filters['view'] == 'all')
				{
					$view_clause = ' 1 ';
				}
				else if ($filters['view'] == 'best')
				{
					$view_clause = " 1 ";
					$order_clause_default = "(profile+subints+subbands+DMcurve) DESC";
				}
				else if ($filters['view'] == 'known' || $filters['view'] == 'knownpulsars')
				{
					$view_clause = " (known REGEXP '[bBjJ][0-9]' OR known REGEXP '[a-zA-Z][a-zA-Z][a-zA-Z]\\\+[0-9][0-9]')";
		
				}
				else if ($filters['view'] == 'new' || $filters['view'] == 'newpulsars')
				{
					$view_clause = " new_pulsar=1";
		
				}
				else if ($filters['view'] == 'rfi')
				{
					$view_clause = " rfi=1";
				}
				else if ($filters['view'] == 'maybe')
				{
					$view_clause = " maybe=1";
				}
				else if ($filters['view'] == 'noise')
				{
					$view_clause = " noise=1";
				}
				else
				{
					return false;
				}
			}

			foreach($viewedplot_field_lookup as $k => $v)
			{
				$fields[] = $v;
			}
		}

		$search_fields = array();

		$filter_clause = '';
		$select_clause = implode(', ',$fields);
		$search_clause = implode(' OR ', $search_fields);
		$order_clause = self::order($db, $order,$columns);
		if (isset($filters['member_id']))
		{
			$select_clause = ' CONCAT(m.firstname," ",m.lastname) AS member, vp.member_id AS member_id, ' . $select_clause;

			$sql = "SELECT " . $select_clause . " FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.member_id=? JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['team_id'])) {

			$select_clause = ' CONCAT(m.firstname," ",m.lastname) AS member, vp.member_id AS member_id, ' . $select_clause;

			$sql = "SELECT " . $select_clause . " FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.team_id=? JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['viewed_plots']))
		{
			$select_clause = ' CONCAT(m.firstname," ",m.lastname) AS member, vp.member_id AS member_id, vp.profile+vp.subbands+vp.subints+vp.dmcurve AS score ' . $select_clause;
			$sql = "SELECT " . $select_clause . " FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['finished_plots']))
		{
			$sql = "SELECT " .  $select_clause . " FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id ";
		}
		else
		{
			$sql = "SELECT " .  $select_clause . " FROM psrsearch_plots AS p";
		}

		$sql .= " WHERE data_type IN (1,3,10,30) ";

		if (isset($filters['survey_id']))
		{
			if (!is_array($filters['survey_id']))
			{
				$filters['survey_id'] = array($filters['survey_id']);
			}

			$surveys = array();

			foreach($filters['survey_id'] as $s)
			{
				if (is_int($s) || ctype_digit($s))
				{
					$surveys[] = intval($s);
				}
			}

			if ($surveys)
			{
				$surveys = implode(',', $surveys);
				$filter_clause .= ' AND p.survey_id IN (' . $surveys . ') ';
			}
		}

		if ($view_clause)
		{
			$sql .= ' AND ' . $view_clause;
		}

		if ($filter_clause)
		{
			$sql .=  $filter_clause;
		}

		if ($search_clause)
		{
			$sql .= ' AND ' . $search_clause;
		}
		$sql .= ' ORDER BY ' . (($order_clause) ? $order_clause : $order_clause_default);
		$sql .= ' LIMIT ' . intval($start) . ',' . intval($length);

		if (isset($filters['member_id']))
		{
			$db->prepare($sql)->bind( array($filters['member_id']));
		}
		else if (isset($filters['team_id']))
		{
			$db->prepare($sql)->bind( array($filters['team_id']));
		}
		else
		{
			$db->prepare($sql);
		}
\Log::debug("DATATABLE SEARCH $sql");
		$result['data'] = $db->loadAssocList();

		if (isset($filters['member_id']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.member_id=?";
		}
		else if (isset($filters['team_id']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.team_id=? JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['viewed_plots']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id";
		}
		else if (isset($filters['finished_plots']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p LEFT JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id ";
		}
		else
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p ";
		}
		$sql .= " WHERE data_type IN (1,3,10,30) ";

		if ($view_clause)
		{
			$sql .= ' AND ' . $view_clause;
		}

		if ($filter_clause)
		{
			$sql .= $filter_clause;
		}

		if (isset($filters['member_id']))
		{
			$db->prepare($sql)->bind( array($filters['member_id']));
		}
		else if (isset($filters['team_id']))
		{
			$db->prepare($sql)->bind( array($filters['team_id']));
		}
		else
		{
			$db->prepare($sql);
		}
		$result['recordsTotal'] = $db->loadResult();
		$result['recordsFiltered'] = $result['recordsTotal'];

		return $result;

	}

	/*
		This is a replacement for the above plots function. I am seperating the two
		for development purposes (I don't want to break anything while I work on it).
		In the end we should consolidate on a single function
	*/

	public static function search($params = array(), $filters = array())
	{
		$search = 'blah';
		$plot_field_lookup = array(
			"plot_id" => "p.plot_id AS 'plot_id'", 
			'survey_id' => "p.survey_id AS 'survey_id'",
			'ra' => "p.ra AS 'ra'",
			'ra_hr' => "p.RA_hr AS `ra_hr`",
			'ra_min' => "p.RA_min AS `ra_min`",
			'ra_sec' => "p.RA_sec AS `ra_sec`",
			'dec' => "p.dec AS `dec`",
			'dec_deg' => "p.Dec_deg AS `dec_deg`",
			'dec_min' => "p.Dec_min AS `dec_min`",
			'dec_sec' => "p.Dec_sec AS `dec_sec`",
			'mjd' => 'p.mjd AS mjd',
			'period' => 'p.period AS period',
			'DM' => 'p.DM AS DM',
			'chi2' => 'p.chi2 AS chi2'
		);

		$viewedplot_field_lookup = array(
			'member_id' => "vp.member_id AS member_id",
			'created' => "vp.created AS 'created'",
			'profile' => 'vp.profile AS profile',
			'subints' => 'vp.subints AS subints',
			'subbands' => 'vp.subbands AS subbands',
			'DMcurve' => 'vp.DM AS DMcurve',
			'rfi' => 'vp.rfi AS rfi',
			'known' => 'vp.known AS known',
			'comment' => 'vp.comment AS comment'
		);

		$finishedplot_field_lookup = array(
			'profileavg' => 'fp.profile AS profileavg',
			'subintsavg' => 'fp.subints AS subintsavg',
			'subbandsavg' => 'fp.subbands AS subbandsavg',
			'DMcurveavg' => 'fp.dmcurve AS DMcurveavg',
			'scoreavg' => 'fp.score AS scoreavg',
			'maybe_grade' => 'fp.maybe AS maybe_grade',
			'new_grade' => 'fp.new_pulsar AS new_grade',
			'noise_grade' => 'fp.noise AS noise_grade',
			'rfi_grade' => 'fp.rfi AS rfi_grade',
			'known_grade' => 'fp.known AS known_grade',
		);

		/*
			SELECT <> FROM psrsearch_plots AS p
			SELECT <> FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id
			SELECT <> FROM psrsearch_plots AS p JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id

				p.plot_id AS `plot_id`
				p.ra AS `ra`
				p.dec AS `dec`
				p.mjd AS `mjd`
				p.period AS `period`
				p.DM AS `DM`
				p.chi2 AS `chi2`

				vp.created AS `created`
				vp.profile AS `profile`
				vp.subints AS `subints`
				vp.subbands AS `subbands`
				vp.DM AS `DMcurve`
				vp.rfi AS `rfi`
				vp.known AS `known`
				vp.comment AS `comment`

			$filters[member_id]  viewed_plot join
		*/

		$result = array();
		$start = $params['start'];
		$length = $params['length'];
		$columns = $params['columns'];
		$order = $params['order'];

		$view_clause = '1';
		$order_clause_default = 'plot_id ASC';

		if (isset($params['draw']))
		{
			$result['draw'] = $params['draw'];
		}

		$db = Models\Database::getPsrsearchDBO();

		$fields = array();

		foreach($plot_field_lookup as $k => $v)
		{
			$fields[] = $v;
		}
		/*
		   If we are requesting a field in finished_plots
		   we only return results in plots JOIN finished_plots
		*/

		foreach($filters as $k => $v)
		{
			if (isset($finishedplot_field_lookup[$k]))
			{
				$filters['finished_plots'] = 1;
			}
		}

		if (isset($filters['finished_plots']))
		{
			$view_clause = '';

			if (isset($filters['view']))
			{
				if ($filters['view'] == 'all')
				{
					$view_clause = ' 1 ';
				}
				else if ($filters['view'] == 'best')
				{
					$view_clause = " 1 ";
					$order_clause_default = "fp.score DESC";
				}
				else if ($filters['view'] == 'known' || $filters['view'] == 'knownpulsars' )
				{
					$view_clause = " fp.known=1";
				}
				else if ($filters['view'] == 'new' || $filters['view'] == 'newpulsars')
				{
					$view_clause = " fp.new_pulsar=1";
		
				}
				else if ($filters['view'] == 'rfi')
				{
					$view_clause = " fp.rfi=1";
				}
				else if ($filters['view'] == 'noise')
				{
					$view_clause = " fp.noise=1";
				}
				else if ($filters['view'] == 'maybe')
				{
					$view_clause = " fp.maybe=1";
				}
				else
				{
					return false;
				}
			}

			foreach($finishedplot_field_lookup as $k => $v)
			{
				$fields[] = $v;
			}
		}
		else if (isset($filters['member_id']) || isset($filters['team_id']) || isset($filters['viewed_plots']))
		{
			$view_clause = '';

			if (isset($filters['view']))
			{
				if ($filters['view'] == 'all')
				{
					$view_clause = ' 1 ';
				}
				else if ($filters['view'] == 'best')
				{
					$view_clause = " 1 ";
					$order_clause_default = "(profile+subints+subbands+DMcurve) DESC";
				}
				else if ($filters['view'] == 'known' || $filters['view'] == 'knownpulsars')
				{
					$view_clause = " (known REGEXP '[bBjJ][0-9]' OR known REGEXP '[a-zA-Z][a-zA-Z][a-zA-Z]\\\+[0-9][0-9]')";
				}
				else if ($filters['view'] == 'new' || $filters['view'] == 'newpulsars')
				{
					$view_clause = " new_pulsar=1";
		
				}
				else if ($filters['view'] == 'rfi')
				{
					$view_clause = " rfi=1";
				}
				else if ($filters['view'] == 'maybe')
				{
					$view_clause = " maybe=1";
				}
				else if ($filters['view'] == 'noise')
				{
					$view_clause = " noise=1";
				}
				else
				{
					return false;
				}
			}

			foreach($viewedplot_field_lookup as $k => $v)
			{
				$fields[] = $v;
			}
		}

		$search_fields = array();
			
		$filter_clause = '';
		$select_clause = implode(', ',$fields);
		$search_clause = implode(' OR ', $search_fields);
		$order_clause = self::order($db, $order,$columns);

		if (isset($filters['member_id']))
		{
			$select_clause = ' CONCAT(m.firstname," ",m.lastname) AS member, vp.member_id AS member_id, ' . $select_clause;

			$sql = "SELECT " . $select_clause . " FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.member_id=? JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['team_id'])) {

			$select_clause = ' CONCAT(m.firstname," ",m.lastname) AS member, vp.member_id AS member_id, ' . $select_clause;

			$sql = "SELECT " . $select_clause . " FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.team_id=? JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['viewed_plots']))
		{
			$select_clause = ' CONCAT(m.firstname," ",m.lastname) AS member, vp.member_id AS member_id, ' . $select_clause;
			$sql = "SELECT " . $select_clause . " FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['finished_plots']))
		{
			$sql = "SELECT " .  $select_clause . " FROM psrsearch_plots AS p JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id ";
		}
		else
		{
			$sql = "SELECT " .  $select_clause . " FROM psrsearch_plots AS p";
		}

		$sql .= " WHERE 1 ";

		if (isset($filters['survey_id']))
		{
			if (!is_array($filters['survey_id']))
			{
				$filters['survey_id'] = array($filters['survey_id']);
			}

			$surveys = array();

			foreach($filters['survey_id'] as $s)
			{
				if (is_int($s) || ctype_digit($s))
				{
					$surveys[] = intval($s);
				}
			}

			if ($surveys)
			{
				$surveys = implode(',', $surveys);
				$filter_clause .= ' AND p.survey_id IN (' . $surveys . ') ';
			}
		}

		if ($view_clause)
		{
			$sql .= ' AND ' . $view_clause;
		}

		if ($filter_clause)
		{
			$sql .=  $filter_clause;
		}

		if ($search_clause)
		{
			$sql .= ' AND ' . $search_clause;
		}

		$sql .= ' ORDER BY ' . (($order_clause) ? $order_clause : $order_clause_default);
		$sql .= ' LIMIT ' . intval($start) . ',' . intval($length);

		if (isset($filters['member_id']))
		{
			$db->prepare($sql)->bind( array($filters['member_id']));
		}
		else if (isset($filters['team_id']))
		{
			$db->prepare($sql)->bind( array($filters['team_id']));
		}
		else
		{
			$db->prepare($sql);
		}

		$result['data'] = $db->loadAssocList();

		if (isset($filters['member_id']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.member_id=?";
		}
		else if (isset($filters['team_id']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id AND vp.team_id=? JOIN psrsearch_members AS m ON vp.member_id=m.member_id";
		}
		else if (isset($filters['viewed_plots']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p JOIN psrsearch_viewed_plots AS vp ON p.plot_id=vp.plot_id";
		}
		else if (isset($filters['finished_plots']))
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots AS fp ON p.plot_id=fp.plot_id ";
		}
		else
		{
			$sql = "SELECT COUNT(*) FROM psrsearch_plots AS p ";
		}
		$sql .= " WHERE 1 ";

		if ($view_clause)
		{
			$sql .= ' AND ' . $view_clause;
		}

		if ($filter_clause)
		{
			$sql .= $filter_clause;
		}

		if (isset($filters['member_id']))
		{
			$db->prepare($sql)->bind( array($filters['member_id']));
		}
		else if (isset($filters['team_id']))
		{
			$db->prepare($sql)->bind( array($filters['team_id']));
		}
		$result['recordsTotal'] = $db->loadResult();
		$result['recordsFiltered'] = $result['recordsTotal'];

		return $result;

	}
}
