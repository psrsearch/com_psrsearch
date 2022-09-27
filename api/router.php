<?php
namespace Components\Psrsearch\Api;

use Hubzero\Component\Router\Base;

/**
 * Routing class for the component
 */
class Router extends Base
{
	/**
	 * Build the route for the component.
	 *
	 * @param   array  &$query  An array of URL arguments
	 * @return  array  The URL arguments to use to assemble the subsequent URL.
	 */
	public function build(&$query)
	{
		$segments = array();

		if (!empty($query['controller']))
		{
			$segments[] = $query['controller'];
			unset($query['controller']);

			if (!empty($query['survey']))
			{
				$segments[] = $query['survey'];
				unset($query['survey']);

				if (!empty($query['mjd']))
				{
					$segments[] = $query['mjd'];
					unset($query['mjd']);

					if (!empty($query['coords']))
					{
						$segments[] = $query['coords'];
						unset($query['coords']);

						if (!empty($query['candidate']))
						{
							$segments[] = $query['candidate'];
							unset($query['candidate']);

							if (!empty($query['key']))
							{
								$segments[] = $query['key'];
								unset($query['key']);
							}
						}
					}
				}
			}
		}
	
		return $segments;
	}

	/**
	 * Parse the segments of a URL.
	 *
	 * @param   array  &$segments  The segments of the URL to parse.
	 * @return  array  The URL attributes to be used by the application.
	 */
	public function parse(&$segments)
	{
		$method = Request::method();
		$nsegments = count($segments);
		$vars = array();
		$vars['task'] = 'methodNotAllowed';
		$vars['controller'] = isset($segments[0]) ? $segments[0] : null;

		if ($vars['controller'] == 'datatable')
		{
			$vars['task'] = isset($segments[1]) ? $segments[1] : null;
		}
		else if ($vars['controller'] == 'teams')
		{
			$vars['task'] = isset($segments[1]) ? $segments[1] : null;
			$vars['school_id'] = isset($segments[2]) ? $segments[2] : 0;
		}
		else if ($vars['controller'] == 'schools')
		{
			$vars['task'] = isset($segments[1]) ? $segments[1] : null;
		}
		else if ($vars['controller'] == 'pss')
		{
			$vars['task'] = isset($segments[1]) ? $segments[1] : null;
		}
		else if ($vars['controller'] == 'viewedplots')
		{
			$vars['task'] = isset($segments[1]) ? $segments[1] : null;
		}
		else if ($vars['controller'] == 'gdm')
		{
			$vars['task'] = isset($segments[1]) ? $segments[1] : null;
		}
		else if ($vars['controller'] == 'plots')
		{
			// /psrsearch/api/plots/next/id
			// /psrsearch/api/plots/next/data
			// /psrsearch/api/plots/:id/data
			// /psrsearch/api/plots/:id/grade
			// /psrsearch/api/plots/:id/skip
			if ($nsegments == 3)
			{
				if ($segments[1] == 'next')
				{
					if ($segments[2] == 'data')
					{
						$vars['task'] = 'plotsNextData';
					}
					else if ($segments[2] == 'id')
					{
						$vars['task'] = 'plotsNextId';
					}
					else
					{
						App::abort(404, 'Not Found');
					}
				}
				else if ($segments[1] == 'previous')
				{
					if ($segments[2] == 'data')
					{
						$vars['task'] = 'plotsPreviousData';
					}
					else if ($segments[2] == 'id')
					{
						$vars['task'] = 'plotsPreviousId';
					}
					else
					{
						App::abort(404, 'Not Found');
					}
				}
				else if ($segments[1] > 0)
				{
					$vars['id'] = $segments[1];

					if ($segments[2] == 'data')
					{
						$vars['task'] = 'plotsData';
					}
					else if ($segments[2] == 'grade')
					{
						$vars['task'] = 'plotsGrade';
					}
					else if ($segments[2] == 'skip')
					{
						$vars['task'] = 'plotsSkip';
					}
					else
					{
						App::abort(404, 'Not Found');
					}
				}
				else
				{
					App::abort(404, 'Not Found');
				}
			}
			else
			{
				App::abort(404, 'Not Found');
			}
		}
		else if ($vars['controller'] == 'plotdata')
		{
			$vars['id'] = isset($segments[1]) ? $segments[1] : null;
			$vars['task'] = 'plotdata';
		}
		else if ($vars['controller'] == 'survey')
		{
			$vars['survey'] = isset($segments[1]) ? $segments[1] : null;
			$vars['mjd'] = isset($segments[2]) ? $segments[2] : null;
			$vars['coord'] = isset($segments[3]) ? $segments[3] : null;
			$vars['candidate'] = isset($segments[4]) ? $segments[4] : null;
			$vars['key'] = isset($segments[5]) ? $segments[5] : null;

			if ($method == 'GET')
			{
				if ($vars['survey'] == null)
				{
					$vars['task'] = 'listSurveys';
				}
				else if ($vars['mjd'] == null)
				{
					$vars['task'] = 'listMJDs';
				}
				else if ($vars['coord'] == null)
				{
					$vars['task'] = 'listCoords';
				}
				else if ($vars['candidate'] == null)
				{
					$vars['task'] = 'listCandidates';
				} 
				else if ($vars['key'] == null)
				{
					$vars['task'] = 'listKeys';
				}
				else
				{
					$vars['task'] = 'readKeyValue';
				}
			}
			else if ($method == 'POST')
			{
				if ($vars['key'] != null)
				{
					$vars['task'] = 'createKeyValue';
				}
			}
			else if ($method == 'DELETE')
			{
				if ($vars['key'] != null)
				{
					$vars['task'] = 'deleteKeyValue';
				}
			}
			else if ($method == 'PUT')
			{
				if ($vars['key'] != null)
				{
					$vars['task'] = 'updateKeyValue';
				}
			}
		}
		else
		{
			$vars['task'] = 'badRequest';
		}

		return $vars;
	}
}
