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
		else if ($vars['controller'] == 'surveys')
		{
			$vars['task'] = isset($segments[2]) ? $segments[2] : null;
			$vars['survey_id'] = isset($segments[1]) ? $segments[1] : 0;
		}
		else if ($vars['controller'] == 'members')
		{
			$vars['task'] = isset($segments[1]) ? $segments[1] : null;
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
			// /psrsearch/api/plots/:id/skip     (POST + CSRF token)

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

					if ($segments[2] == 'json')
					{
						$vars['task'] = 'json';
					}
					else if ($segments[2] == 'data')
					{
						$vars['task'] = 'plotsData';
					}
					// /plots/:id/grade retired: grading is done through the
					// site controller, never through the API. See BUGS.md F11.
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
		else
		{
			$vars['task'] = 'badRequest';
		}

		return $vars;
	}
}
