<?php
// Declare the namespace.
namespace Components\Psrsearch\Site;

use Hubzero\Component\Router\Base;

class Router extends Base
{
	/**
	 * Build SEF route
	 * 
	 * Incoming data is an associative array of querystring
	 * values to build a SEF URL from.
	 *
	 * Example:
	 *    controller=characters&task=view&id=123
	 *
	 * Gets truned into:
	 *    $segments = array(
	 *       'controller' => 'characters',
	 *       'task'=> 'view',
	 *       'id' => 123
	 *    );
	 *
	 * To generate:
	 *    url: /characters/view/123
	 * 
	 * @param   array  &$query
	 * @return  array 
	 */
	public function build(&$query)
	{
		$segments = array();

		if (!empty($query['controller'])) 
		{
			$segments[] = $query['controller'];
			unset($query['controller']);
		}
		if (!empty($query['task'])) 
		{
			$segments[] = $query['task'];
			unset($query['task']);
		}
		if (!empty($query['view'])) 
		{
			$segments[] = $query['view'];
			unset($query['view']);
		}
		if (!empty($query['id'])) 
		{
			$segments[] = $query['id'];
			unset($query['id']);
		}

		return $segments;
	}

	/**
	 * Parse SEF route
	 *
	 * Incoming data is an array of URL segments.
	 *
	 * Example:
	 *    url: /characters/view/123
	 *    $segments = array('characters', 'view', '123')
	 * 
	 * @param   array  $segments
	 * @return  array
	 */
	public function parse(&$segments)
	{
		$nsegments = count($segments);

		if ($nsegments == 0)
		{
			$vars['controller'] = 'plots';
		}
		else if ($segments[0] == 'dashboard')
		{
			$vars['controller'] = 'dashboard';
			$vars['task'] = 'display';
		}
		else if ($segments[0] == 'activity')
		{
			$vars['controller'] = 'activity';

			if ($nsegments == 1)
			{
				$vars['task'] = 'summary';
			}
			else if ($segments[1] == 'summary')
			{
				$vars['task'] = 'summary';

				if ($nsegments == 2)
				{
				}
				elseif ($nsegments <= 4)
				{
					if (in_array($segments[2], array('student','astronomer','member','mentor','teacher')))
					{
						if ($nsegments != 4)
						{
							App::abort(400, 'Missing id');
						}

						$vars[ $segments[2] . "_id"] = $segments[3];
					}
					else
					{
						App::abort(400, 'Invalid summary type');
					}
				}
				else
				{
					App::abort(400, 'Too many routing segments');
				}
			}
			else if ($segments[1] == 'plots')
			{
				$vars['task'] = 'plots';

				if ($nsegments == 2)
				{
				}
				else if ($nsegments <= 4)
				{
					if (in_array($segments[2], array('student','astronomer','member','mentor','teacher')))
					{
						if ($nsegments != 4)
						{
							App::abort(400, 'Missing id');
						}

						$vars[ $segments[2] . "_id"] = $segments[3];
					}
					else
					{
						App::abort(400, 'Invalid summary type');
					}
				}
				else
				{
					App::abort(400, 'Too many routing segments');
				}
			}
			else if ($segments[1] == 'bestplots')
			{
				$vars['task'] = 'bestplots';

				if ($nsegments == 2)
				{
				}
				else if ($nsegments <= 4)
				{
					if (in_array($segments[2], array('student','astronomer','member','mentor','teacher')))
					{
						if ($nsegments != 4)
						{
							App::abort(400, 'Missing id');
						}

						$vars[ $segments[2] . "_id"] = $segments[3];
					}
					else
					{
						App::abort(400, 'Invalid summary type');
					}
				}
				else
				{
					App::abort(400, 'Too many routing segments');
				}
			}
			else if ($segments[1] == 'knownpulsars')
			{
				$vars['task'] = 'knownpulsars';

				if ($nsegments == 2)
				{
				}
				else if ($nsegments <= 4)
				{
					if (in_array($segments[2], array('student','astronomer','member','mentor','teacher')))
					{
						if ($nsegments != 4)
						{
							App::abort(400, 'Missing id');
						}

						$vars[ $segments[2] . "_id"] = $segments[3];
					}
					else
					{
						App::abort(400, 'Invalid summary type');
					}
				}
				else
				{
					App::abort(400, 'Too many routing segments');
				}
			}
			else if ($segments[1] == 'rfi')
			{
				$vars['task'] = 'rfi';

				if ($nsegments == 2)
				{
				}
				else if ($nsegments <= 4)
				{
					if (in_array($segments[2], array('student','astronomer','member','mentor','teacher')))
					{
						if ($nsegments != 4)
						{
							App::abort(400, 'Missing id');
						}

						$vars[ $segments[2] . "_id"] = $segments[3];
					}
					else
					{
						App::abort(400, 'Invalid summary type');
					}
				}
				else
				{
					App::abort(400, 'Too many routing segments');
				}
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'teams')
		{
			/*
			   /teams
			   /teams/summary
			   /teams/:team_id (task = view)
			   /teams/:team_id/manage
			*/

			$vars['controller'] = $segments[0];

			if ($nsegments == 1)
			{
				$vars['task'] = 'view';
			}
			else if (isset($segments[1])) 
			{
				if ($segments[1] == 'summary')
				{
					$vars['task'] = 'summary';
				}
				else
				{
					$vars['team_id'] = $segments[1];
			
					if (isset($segments[2])) 
					{
						if (in_array($segments[2], array('manage')))
						{
							$vars['task'] = $segments[2];
						}
						else
						{
							App::abort(404, "Not Found");
						}
					}
					else
					{
						$vars['task'] = 'view';
					}
				}
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'plots')
		{
			// /psrsearch/plots 
			// /psrsearch/plots/grade
			// /psrsearch/plots/view/id
			// /psrsearch/plots/grade/id

			$vars['controller'] = 'plots';

			if ($nsegments >= 1)
			{
				$vars['task'] = 'grade';
			}

			if ($nsegments >= 2)
			{
				$vars['task'] = $segments[1];
			}

			if ($nsegments >= 3)
			{
				$vars['id'] = $segments[2];
			}

			if ($nsegments > 4)
			{
				App::abort(404);
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'search')
		{
			$vars['controller'] = 'search';

			if ($nsegments >= 1)
			{
				$vars['task'] = 'search';
			}
			if ($nsegments >= 2)
			{
				$vars['task'] = 'results';
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'faq')
		{
			$vars['controller'] = 'faq';

			if ($nsegments >= 1)
			{
				$vars['task'] = 'faq';
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'register')
		{
			$vars['controller'] = 'register';

			if ($nsegments >= 1)
			{
				$vars['task'] = 'registration';
			}
		}
		else
		{
			if (isset($segments[0])) 
			{
				$vars['controller'] = $segments[0];
			}
			if (isset($segments[1])) 
			{
				$vars['task'] = $segments[1];
			}
			if (isset($segments[2])) 
			{
				$vars['id'] = $segments[2];
			}
		}

		return $vars;
	}
}
