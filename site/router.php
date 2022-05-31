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

		if (!empty($segments) && $segments[0] == 'surveys')
		{
			if (!empty($query['survey']))
			{
				$segments[] = $query['survey'];
				unset($query['survey']);

				if (!empty($query['task']))
				{
					$segments[] = $query['task'];
					unset($query['task']);
				}
			}

		}

		if (!empty($segments) && $segments[0] == 'forum')
		{
			if (!empty($query['section']))
			{
				$segments[] = $query['section'];
				unset($query['section']);

				if (!empty($query['category']))
				{
					$segments[] = $query['category'];
					unset($query['category']);

				}

				if (!empty($query['thread']))
				{
					$segments[] = $query['thread'];
					unset($query['thread']);

				}

				//if (!empty($query['task']))
				//{
				//	$segments[] = $query['task'];
				//	unset($query['task']);
				//}
			}

			return $segments;
		}

		if (!empty($query['view'])) 
		{
			$segments[] = $query['view'];
			unset($query['view']);
		}
		if (!empty($query['task'])) 
		{
			$segments[] = $query['task'];
			unset($query['task']);
		}
		if (!empty($query['id'])) 
		{
			$segments[] = $query['id'];
			unset($query['id']);
		}

		Log::debug("Router::build " . var_export($segments,true));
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
		//  DRouter::add('GET', '{option=psrseach}', '{task=grade}') 
		//  DRouter::add('GET', '{option=psrseach}', '{controller:dashboard}', '(task=dashboard)') 
		//  DRouter::add('GET', '{option=psrseach}', '{controller:activity}', '(task=summary)')

		$vars = array();

		$nsegments = count($segments);

		if (isset($segments[0]) && $segments[0] == 'about')
		{
			$vars['controller'] = 'psrsearch';
			$vars['task'] = 'about';

			return $vars;
		}
		else if (isset($segments[0]) && $segments[0] == 'surveys')
		{
			$vars['controller'] = $segments[0];

			if (!isset($segments[1]))
			{
				$vars['task'] = 'surveys';
			}
			else if (isset($segments[1]) && !isset($segments[2]))
			{
				$vars['task'] = 'dashboard';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'manage')
			{
				$vars['task'] = 'manage';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'edit')
			{
				$vars['task'] = 'edit';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'request')
			{
				$vars['task'] = 'request';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'cancel')
			{
				$vars['task'] = 'cancel';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'leave')
			{
				$vars['task'] = 'leave';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'plots')
			{
				$vars['task'] = 'plots';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'rfi')
			{
				$vars['task'] = 'rfi';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'noise')
			{
				$vars['task'] = 'noise';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'knownpulsars')
			{
				$vars['task'] = 'knownpulsars';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'newpulsars')
			{
				$vars['task'] = 'newpulsars';
				$vars['survey'] = $segments[1];
			}

			return($vars);
		}
		else if (isset($segments[0]) && $segments[0] == 'forum')
		{
				$vars['controller'] = $segments[0];

				if (!isset($segments[1]))
				{
					$vars['task'] = 'sections';
				}
				else if (isset($segments[1]) && !isset($segments[2]))
				{
					if ($segments[1] == 'new')
					{
						$vars['task'] = 'newSection';
					}
					else
					{
						$vars['section'] = $segments[1];
						$vars['task'] = 'sections';
					}
				}
				else if (isset($segments[1]) && isset($segments[2]) && !isset($segments[3]))
				{
					$vars['section'] = $segments[1];

					if ($segments[2] == 'new')
					{
						$vars['task'] = 'newCategory';
					}
					else if ($segments[2] == 'delete')
					{
						$vars['task'] = 'deleteSection';
					}
					else if ($segments[2] == 'edit')
					{
						$vars['task'] = 'editSection';
					}
					else
					{
						$vars['category'] = $segments[2];
						$vars['task'] = 'categories';
					}
				}
				else if (isset($segments[1]) && isset($segments[2]) && isset($segments[3]))
				{
					$vars['section'] = $segments[1];
					$vars['category'] = $segments[2];

					if ($segments[3] == 'new')
					{
						$vars['task'] = 'newThread';
					}
					else if ($segments[3] == 'edit')
					{
						$vars['task'] = 'editCategory';
					}
					else if ($segments[3] == 'delete')
					{
						$vars['task'] = 'deleteCategory';
					}
					else
					{
						$vars['task'] = 'threads';
						$vars['thread'] = $segments[3];
					}
				}

				return $vars;
		}
		else if (isset($segments[0]) && $segments[0] == 'plots')
		{
			// /psrsearch/plots 
			// /psrsearch/plots/grade/survey_alias/id
			// /psrsearch/plots/view/survey_alias/id
			// /psrsearch/plots/grade/survey_alias

			// /psrsearch/plots/grade/id
			// /psrsearch/plots/view/id

			$vars['controller'] = $segments[0];

			if (isset($segments[1]) && in_array($segments[1], array('grade','view')))
			{
				if (isset($segments[2]) && ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = $segments[1];
					$vars['id'] == $segments[2];
				}
				else if (isset($segments[2]) && !ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = $segments[1];
					$vars['survey'] = $segments[2];
				}
				else if (isset($segments[2]) && !ctype_digit($segments[2]) && isset($segments[3]) && ctype_digit($segments[3]))
				{
					$vars['task'] = $segments[1];
					$vars['survey'] = $segments[2];
					$vars['id'] = $segments[3];
				}
			}
			else
			{
				App::abort(404, "Not Found");
			}

			return $vars;
		}

		if ($nsegments == 0)
		{
			//$vars['controller'] = 'plots';
			return;
		}
		else if ($segments[0] == 'dashboard')
		{
			$vars['controller'] = 'dashboard';
			$vars['task'] = 'dashboard';
		}
		else if ($segments[0] == 'activity')
		{
			$vars['controller'] = 'activity';

			if ($nsegments == 1)
			{
				$vars['task'] = 'summary';
			}
			else if ($nsegments == 2)
			{
				if (is_numeric($segments[1]))
				{
					$vars['task'] = 'summary';
					$vars['member_id'] = $segments[1];
				}
				else
				{
					$vars['task'] = $segments[1];
				}
			}
			else if ($nsegments == 3)
			{
				$vars['task'] = $segments[1];
				$vars['member_id'] = $segments[2];
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'teams')
		{
			$vars['controller'] = $segments[0];

			if ($nsegments == 1)
			{
				$vars['task'] = 'teams';
			}
			else if ($nsegments == 2) 
			{
				if ($segments[1] == 'summary')
				{
					$vars['task'] = 'summary';
				}
				else if ($segments[1] == 'manage')
				{
					$vars['task'] = 'manage';
				}
				else if ($segments[1] == 'view')
				{
					$vars['task'] = 'view';
				}
				else if ($segments[1] == 'join')
				{
					$vars['task'] = 'join';
				}
				else
				{
					$vars['team_id'] = $segments[1];
					$vars['task'] = 'view';
				}
			}
			else if ($nsegments == 3)
			{
				if (in_array($segments[2], array('manage','view','plots')))
				{
					$vars['team_id'] = $segments[1];
					$vars['task'] = $segments[2];
				}
				else if ($segments[1] == 'join' && $segments[2] == 'cancel')
				{
					$vars['task'] = 'cancel';
				}
				else
				{
					App::abort(404, "Not Found");
				}
			}
			else if ($nsegments == 4)
			{
				if (in_array($segments[2], array('manage','view','plots')))
				{
					$vars['team_id'] = $segments[1];
					$vars['task'] = $segments[2];

					if ($vars['task'] == 'plots')
					{
						$vars['task'] = $segments[3];
					}
				}
				else {
					App::abort(404, "Not Found");
				}
			}
			else
			{
				App::abort(404, "Not Found");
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
		else if (isset($segments[0]) && $segments[0] == 'profile')
		{
			$vars['controller'] = 'profile';

			if ($nsegments >= 1)
			{
				$vars['task'] = 'profile';
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'teacher')
		{
			$vars['controller'] = 'teacher';

			if ($nsegments >= 1)
			{
				$vars['task'] = 'teacher';
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'register')
		{
			if ($nsegments == 1)
			{
				$vars['controller'] = 'register';
				$vars['task'] = 'registration';
			}
			else if ($nsegments == 2)
			{
			    if ($segments[1] == 'link')	
				{
					$vars['controller'] = 'register';
					$vars['task'] = 'link';
				}
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'admin')
		{
			$vars['controller'] = 'admin';

			if ($nsegments == 1)
			{
				$vars['task'] = 'dashboard';
			}
			else if ($nsegments == 2)
			{
				if (in_array($segments[1], array('dashboard','teams','certifications','teachers','mentors','astronomers','schools','members')))
				{
					$vars['task'] = $segments[1];
					$vars['view'] = $segments[1];
				}
			}
			else if ($nsegments == 3)
			{
				if ($segments[1] == 'members' && $segments[2] == 'create')
				{
					$vars['task'] = 'members_create';
				}
				else if ($segments[1] == 'members')
				{
					$vars['task'] = 'members_details';
					$vars['id'] = $segments[2];
				}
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

		if ($vars == array())
		{
			App::abort(404, 'Not Found');
		}

		return $vars;
	}
}
