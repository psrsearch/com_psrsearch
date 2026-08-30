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
			if (0 && !empty($query['mode'])) 
			{
				$segments[] = $query['task'] . '-' . $query['mode'];
				unset($query['mode']);
			}
			else
			{
				$segments[] = $query['task'];
			}
			unset($query['task']);
		}
		if (!empty($query['survey'])) 
		{
			$segments[] = $query['survey'];
			unset($query['survey']);
		}
		if (!empty($query['id'])) 
		{
			$segments[] = $query['id'];
			unset($query['id']);
		}
		if (!empty($query['plot_id'])) 
		{
			$segments[] = $query['plot_id'];
			unset($query['plot_id']);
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
		$vars = array();

		$nsegments = count($segments);

		// /psrsearch/certthumb/<plot_id> — on-demand cached thumbnail for a
		// certification plot image (public, like the /static originals).
		if (isset($segments[0]) && $segments[0] == 'certthumb')
		{
			$vars['controller'] = 'thumb';
			$vars['task'] = 'display';
			if (isset($segments[1]))
			{
				$vars['plot_id'] = $segments[1];
			}

			return $vars;
		}

		// /psrsearch/certmedia/<name> — serve an uploaded certification media
		// file (image or video, byte-range) via the content server. Public.
		if (isset($segments[0]) && $segments[0] == 'certmedia')
		{
			$vars['controller'] = 'thumb';
			$vars['task'] = 'media';
			if (isset($segments[1]))
			{
				$vars['name'] = $segments[1];
			}

			return $vars;
		}

		// /psrsearch/training[/<module>[/<name-or-action>]]
		// The certification (and future training) module, ported from the
		// standalone Flask app. Placed first so its routing is unambiguous.
		if (isset($segments[0]) && $segments[0] == 'training')
		{
			$vars['controller'] = 'training';
			$vars['module']     = isset($segments[1]) ? $segments[1] : 'certification';

			if (!isset($segments[2]))
			{
				$vars['task'] = 'overview';
			}
			else if (in_array($segments[2], array('start', 'grade', 'reset')))
			{
				$vars['task'] = $segments[2];
			}
			else
			{
				$vars['level_name'] = $segments[2];

				// /training/<module>/<cert_name>/intro -> the per-level intro page
				if (isset($segments[3]) && $segments[3] == 'intro')
				{
					$vars['task'] = 'intro';
				}
				else
				{
					$vars['task'] = 'level';
				}
			}

			return $vars;
		}

		if (isset($segments[0]) && $segments[0] == 'requests')
		{
			$vars['controller'] = 'requests';

			if (!isset($segments[1]))
			{
				$vars['task'] = 'default';
			}
			else if (isset($segments[1]))
			{
				$vars['task'] = 'display';
				$vars['request_id'] = $segments[1];
			}
			else if (!isset($segments[2]))
			{
				App::abort(404, 'Not Found');
			}

			return $vars;
		}
		else if (isset($segments[0]) && $segments[0] == 'about')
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
				$vars['task'] = 'default';
			}
			if (isset($segments[1]) && $segments[1] == 'browse')
			{
				$vars['task'] = 'browse';
			}
			else if (isset($segments[1]) && $segments[1] == 'mysurveys')
			{
				$vars['task'] = 'mysurveys';
			}
			else if (isset($segments[1]) && $segments[1] == 'join')
			{
				$vars['task'] = 'join';
			}
			else if (isset($segments[1]) && $segments[1] == 'join2')
			{
				$vars['task'] = 'join2';
			}
			else if (isset($segments[1]) && !isset($segments[2]))
			{
				$vars['task'] = 'survey';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && isset($segments[3]) && isset($segments[4]) && $segments[2] == 'manage' && $segments[3]=='member')
			{
				/* /psrsearch/survey/:survey_id/manage/member/:member_id */
				$vars['task'] = 'member';
				$vars['survey'] = $segments[1];
				$vars['member_id'] = $segments[4];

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
			else if (isset($segments[2]) && $segments[2] == 'plots')
			{
				if (!isset($segments[3]))
				{
					$vars['task'] = 'surveyPlots';
					$vars['survey'] = $segments[1];
				}
				else if (!isset($segments[4]))	
				{
					$vars['task'] = 'surveyPlots';
					$vars['survey'] = $segments[1];
					$vars['filter'] = $segments[3];
				}
				else if (!isset($segments[5]))	
				{
					$vars['task'] = 'surveyPlots';
					$vars['survey'] = $segments[1];
					$vars['filter'] = $segments[3];
					$vars['member_id'] = $segments[4];
				}
				else
				{
					App::abort(404, 'Not Found');
				}
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'rfi')
			{
				$vars['task'] = 'rfi';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'maybe')
			{
				$vars['task'] = 'maybe';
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
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'reload')
			{
				$vars['task'] = 'reload';
				$vars['survey'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && $segments[2] == 'grade')
			{
				$vars['task'] = 'grade';
				$vars['survey_id'] = $segments[1];
			}
			else if (isset($segments[1]) && isset($segments[2]) && isset($segments[3]) && isset($segments[4]) && !isset($segments[5]))	
			{ 
				$vars['survey_id'] = $segments[1];
				$vars['member_id'] = $segments[2];

				if ($segments[3] == 'plots')
				{
					$vars['task'] = 'memberplots';
					$vars['filter'] = $segments[4];
				}
				else
				{
					App::abort(404, "Not Found");
				}
			}
			else if (isset($segments[1]) && isset($segments[2]) && !isset($segments[3]))
			{
				$vars['survey'] = $segments[1];
				$vars['member_id'] = $segments[2];
				$vars['task'] = 'member';

			//    /psrsearch/surveys/:survey_id/:member_id
			//    /psrsearch/segment-0/segment-1/segment-2 no segment-3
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
					else if ($segments[1] == 'sections')
					{
						$vars['task'] = 'sections';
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
			// https://dev.psc.aws.hubzero.org/psrsearch/plots/grade-sr/33333
			// https://dev.psc.aws.hubzero.org/psrsearch/plots/grade-psc/gbt820/33333
			// https://dev.psc.aws.hubzero.org/psrsearch/plots/grade/33333

			$vars['controller'] = $segments[0];
			
			if ($segments[1] == 'grade' || $segments[1] == 'view')
			{
				if ($segments[2] == 'search')
				{
					$vars['task'] = $segments[1] . 'Search';

					if (isset($segments[3]))
					{
						if (is_numeric($segments[3]))
						{
							$vars['plot_id'] = $segments[3];
						}
						else
						{
							$vars['action'] = $segments[3];
						}
					}
				}
				else if ($segments[2] == 'psc-survey')
				{
					$vars['task'] = $segments[1] . 'PscSurvey';

					if (isset($segments[3]))
					{
						$vars['survey_id'] = $segments[3];
					}

					if (isset($segments[4]))
					{
						if (is_numeric($segments[4]))
						{
							$vars['plot_id'] = $segments[4];
						}
						else
						{
							$vars['action'] = $segments[4];
						}
					}
				}
				else if ($segments[2] == 'plot')
				{
					$vars['task'] = $segments[1] . 'Plot';

					if (isset($segments[3]))
					{
						$vars['plot_id'] = $segments[3];
					}
				}
				else
				{
					$vars['task'] = $segments[1] . 'Plot';

					if (isset($segments[2]))
					{
						$vars['plot_id'] = $segments[2];
					}
				}
			}
			else if ($segments[1] == 'post')
			{
				if (isset($segments[1]) && isset($segments[2]) && ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = 'post';
					$vars['plot_id'] = $segments[2];
				}

			}
			else if (isset($segments[1]) && $segments[1] == 'grade' && isset($segments[2]) && $segments[2]=='psc' && isset($segments[3]) && !isset($segments[4]))
			{
				$vars['task'] = 'gradePsc';
				$vars['survey_id'] = $segments[3];
			}
			else if ($segments[1] == 'grade-sr')
			{
				if (!isset($segments[2]))
				{
					$vars['task'] = 'grade';
					$vars['mode'] = 'sr';
				}
				else if (isset($segments[2]) && ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = 'grade';
					$vars['mode'] = 'sr';
					$vars['plot_id'] = $segments[2];
				}
				else
				{
					App::abort(404, "Not Found");
				}
			}
			else if ($segments[1] == 'view')
			{
				if (isset($segments[2]) && ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = 'viewPlot';
					$vars['plot_id'] = $segments[2];
				}
				else
				{
					App::abort(404, "Not Found");
				}
			}
			else if ($segments[1] == 'grade')
			{
				if (!isset($segments[2]))
				{
					$vars['task'] = 'grade';
					$vars['mode'] = 'plot';
				}
				else if (isset($segments[2]) && ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = 'grade';
					$vars['mode'] = 'plot';
					$vars['plot_id'] = $segments[2];
				}
				else
				{
					App::abort(404, "Not Found");
				}
			}
			else if (isset($segments[1]) && in_array($segments[1], array('presto','json','grade-psc')))
			{
				if (isset($segments[2]) && ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = $segments[1];
					$vars['plot_id'] = $segments[2];
				}
				else if (isset($segments[2]) && !ctype_digit($segments[2]) && !isset($segments[3]))
				{
					$vars['task'] = $segments[1];
					$vars['survey_id'] = $segments[2];
				}
				else if (isset($segments[2]) && !ctype_digit($segments[2]) && isset($segments[3]) && ctype_digit($segments[3]))
				{
					$vars['task'] = $segments[1];
					$vars['survey_id'] = $segments[2];
					$vars['plot_id'] = $segments[3];
				}
			}
			else if (isset($segments[1]) && ctype_digit($segments[1]) && !isset($segments[2]))
			{
				$vars['task'] = 'display';
				$vars['plot_id'] = $segments[1];
			}
			else
			{
				App::abort(404, "Not Found");
			}

			return $vars;
		}
		else if (isset($segments[0]) && $segments[0] == 'activity')
		{
			$vars['controller'] = $segments[0];

			if (!isset($segments[1]))
			{
				$vars['task'] = 'default';
			}
			else if (!isset($segments[2]))	
			{
				if (is_numeric($segments[1]))
				{
					$vars['task'] = 'default';
					$vars['member_id'] = $segments[1];
				}
				else
				{
					$vars['task'] = 'plots';
					$vars['filter'] = $segments[1];
				}
			}
			else if (!isset($segments[3])) 
			{
				$vars['task'] = 'plots';
				$vars['filter'] = $segments[2];
			}
			else if (!isset($segments[4])) 
			{
				$vars['task'] = 'plots';
				$vars['filter'] = $segments[2];
				$vars['member_id'] = $segments[3];
			}
			else
			{
				App::abort(404, "Not Found");
			}

			return $vars;
		}
		else if (isset($segments[0]) && $segments[0] == 'dashboard')
		{
			$vars['controller'] = $segments[0];

			if (!isset($segments[1]))
			{
				$vars['task'] = 'dashboard';
			}
			else
			{
				App::abort(404, "Not Found");
			}

			return $vars;
		}
		else if (isset($segments[0]) && $segments[0] == 'teams')
		{
			$vars['controller'] = $segments[0];

			if (!isset($segments[1]))
			{
				$vars['task'] = 'teams';
			}
			else if (isset($segments[1]) && !isset($segments[2]))	
			{
				if ($segments[1] == 'myteams')
				{
					$vars['task'] = 'myteams';
				}
				else if ($segments[1] == 'leaderboard')
				{
					$vars['task'] = 'leaderboard';
				}
				else if ($segments[1] == 'create')
				{
					$vars['task'] = 'create';
				}
				else if ($segments[1] == 'join')
				{
					$vars['task'] = 'join';
				}
				else
				{
					$vars['team_id'] = $segments[1];
					$vars['task'] = 'team';
				}
			}
			else if (isset($segments[1]) && isset($segments[2]) && !isset($segments[3]))	
			{	
				$vars['team_id'] = $segments[1];

				if ($segments[2] == 'manage')
				{
					$vars['task'] = 'manage';
				}
				else if ($segments[2] == 'surveys')
				{
					$vars['task'] = 'surveys';
				}
				else if ($segments[2] == 'leave')
				{
					$vars['task'] = 'leave';
				}
				else if ($segments[2] == 'join')
				{
					$vars['task'] = 'join';
				}
				else if ($segments[2] == 'edit')
				{
					$vars['task'] = 'edit';
				}
				else if ($segments[2] == 'plots')
				{
					$vars['task'] = 'teamplots';
				}
				else
				{
					$vars['member_id'] = $segments[2];
					$vars['task'] = 'member';
				}
			}
			else if (isset($segments[1]) && isset($segments[2]) && isset($segments[3]) && !isset($segments[4]))	
			{
				$vars['team_id'] = $segments[1];

				if ($segments[2] == 'plots')
				{
					$vars['task'] = 'teamplots';
					$vars['filter'] = $segments[3];
				}
				else
				{
					App::abort(404, "Not Found");
				}
			}
			else if (isset($segments[1]) && isset($segments[2]) && isset($segments[3]) && isset($segments[4]) && !isset($segments[5]))	
			{
				$vars['team_id'] = $segments[1];
				$vars['member_id'] = $segments[2];

				if ($segments[3] == 'plots')
				{
					$vars['task'] = 'memberplots';
					$vars['filter'] = $segments[4];
				}
				else
				{
					App::abort(404, "Not Found");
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
				$vars['task'] = 'default';
			}
			else if ($nsegments == 2)
			{
				if (is_numeric($segments[1]))
				{
					$vars['task'] = 'default';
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
		else if (isset($segments[0]) && $segments[0] == 'schools')
		{
			$vars['controller'] = $segments[0];

			if (!isset($segments[1]))
			{
				$vars['task'] = 'default';
			}
			else if ($segments[1] == 'myschools')
			{
				$vars['task'] = 'myschools';
			}
			else
			{
				$vars['school_id'] = $segments[1];
				$vars['task'] = 'school';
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


			if (!isset($segments[1]))
			{
				$vars['task'] = 'search';
			}
			else if (isset($segments[1]) && $segments[1] == 'results' && !isset($segments[2]))
			{
				$vars['task'] = 'results';
			}
			else if (isset($segments[1]) && $segments[1] == 'grade' && !isset($segments[2]))
			{
				$vars['task'] = 'grade';
			}
			else
			{
				App::abort(404, "Not Found");
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'faq')
		{
			$vars['controller'] = 'faq';

			if ($nsegments >= 1)
			{
				$vars['task'] = 'display';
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
			}
			else if ($nsegments == 2)
			{
				$vars['controller'] = 'register';

			    if ($segments[1] == 'link')	
				{
					$vars['task'] = 'link';
				}
			    elseif ($segments[1] == 'team_leader')	
				{
					$vars['role'] = 'team_leader';
				}
			    elseif ($segments[1] == 'team_member')	
				{
					$vars['role'] = 'team_member';
				}
			}
		}
		else if (isset($segments[0]) && $segments[0] == 'admin')
		{
			$vars['controller'] = 'admin';

			// Certification content editor sub-routes:
			//   admin/certifications                 content overview (levels)
			//   admin/certifications/progress        member pass/score report
			//   admin/certifications/level/:cert_id  the plots in a level
			//   admin/certifications/plot[/:plot_id] create / edit a plot
			//   admin/certifications/save            (POST) save a plot
			//   admin/certifications/delete          (POST) delete a plot
			//   admin/certifications/assign          (POST) assign/unassign a plot to a level
			//   admin/certifications/create          (POST) create a new level (appends)
			//   admin/certifications/meta            (POST) edit a level's granted-level/title/required
			//   admin/certifications/reorder         (POST, JSON) persist ladder order (gated)
			if (isset($segments[1]) && $segments[1] == 'certifications' && isset($segments[2]))
			{
				$action = $segments[2];

				if ($action == 'progress')
				{
					$vars['task'] = 'certifications_progress';
				}
				else if ($action == 'level')
				{
					$vars['task'] = 'cert_level';
					$vars['cert_id'] = isset($segments[3]) ? $segments[3] : 0;
				}
				else if ($action == 'plot')
				{
					$vars['task'] = 'cert_plot';
					if (isset($segments[3]))
					{
						$vars['plot_id'] = $segments[3];
					}
				}
				else if ($action == 'save')
				{
					$vars['task'] = 'cert_plot_save';
				}
				else if ($action == 'delete')
				{
					$vars['task'] = 'cert_plot_delete';
				}
				else if ($action == 'assign')
				{
					$vars['task'] = 'cert_assign';
				}
				else if ($action == 'page')
				{
					$vars['task'] = 'cert_page';
					$vars['slug'] = isset($segments[3]) ? $segments[3] : 'overview';
				}
				else if ($action == 'page-save')
				{
					$vars['task'] = 'cert_page_save';
				}
				else if ($action == 'upload-image')
				{
					$vars['task'] = 'cert_upload_image';
				}
				else if ($action == 'upload-video')
				{
					$vars['task'] = 'cert_upload_video';
				}
				else if ($action == 'create')
				{
					$vars['task'] = 'cert_create';
				}
				else if ($action == 'meta')
				{
					$vars['task'] = 'cert_meta';
				}
				else if ($action == 'reorder')
				{
					$vars['task'] = 'cert_reorder';
				}
				else
				{
					App::abort(404, 'Not Found');
				}

				return $vars;
			}

			// admin/trainings — the generic training admin (see PROJECT.md).
			//   admin/trainings                     list of trainings
			//   admin/trainings/create              (POST) create a training
			//   admin/trainings/:tid                a training's levels overview
			//   admin/trainings/:tid/<action>[/:id] per-training editor (same
			//     actions as the certifications editor: level/plot/save/delete/
			//     assign/page/page-save/create/meta/reorder/progress/upload-*)
			if (isset($segments[1]) && $segments[1] == 'trainings')
			{
				if (!isset($segments[2]))
				{
					$vars['task'] = 'trainings';
					return $vars;
				}
				if ($segments[2] == 'create')
				{
					$vars['task'] = 'training_create';
					return $vars;
				}

				$vars['training'] = $segments[2];

				if (!isset($segments[3]))
				{
					$vars['task'] = 'certifications'; // levels overview, training-scoped
					return $vars;
				}

				$action = $segments[3];
				$id     = isset($segments[4]) ? $segments[4] : null;

				if ($action == 'progress')          { $vars['task'] = 'certifications_progress'; }
				else if ($action == 'settings')     { $vars['task'] = 'training_edit'; }
				else if ($action == 'level')        { $vars['task'] = 'cert_level'; $vars['cert_id'] = $id ?: 0; }
				else if ($action == 'plot')         { $vars['task'] = 'cert_plot'; if ($id !== null) { $vars['plot_id'] = $id; } }
				else if ($action == 'save')         { $vars['task'] = 'cert_plot_save'; }
				else if ($action == 'delete')       { $vars['task'] = 'cert_plot_delete'; }
				else if ($action == 'assign')       { $vars['task'] = 'cert_assign'; }
				else if ($action == 'page')         { $vars['task'] = 'cert_page'; $vars['slug'] = $id ?: 'overview'; }
				else if ($action == 'page-save')    { $vars['task'] = 'cert_page_save'; }
				else if ($action == 'upload-image') { $vars['task'] = 'cert_upload_image'; }
				else if ($action == 'upload-video') { $vars['task'] = 'cert_upload_video'; }
				else if ($action == 'create')       { $vars['task'] = 'cert_create'; }
				else if ($action == 'meta')         { $vars['task'] = 'cert_meta'; }
				else if ($action == 'reorder')      { $vars['task'] = 'cert_reorder'; }
				else { App::abort(404, 'Not Found'); }

				return $vars;
			}

			// admin/schools — the schools admin (list + per-school detail).
			//   admin/schools                       list of schools
			//   admin/schools/create                (POST) create a school
			//   admin/schools/:sid                  a school's detail page
			//   admin/schools/:sid/<action>         edit/delete/add-member/
			//     remove-member/add-team/remove-team (POST); member-search/
			//     team-search (GET, JSON)
			if (isset($segments[1]) && $segments[1] == 'schools')
			{
				if (!isset($segments[2]))
				{
					$vars['task'] = 'schools';
					return $vars;
				}
				if ($segments[2] == 'create')
				{
					$vars['task'] = 'school_create';
					return $vars;
				}

				$vars['school_id'] = $segments[2];

				if (!isset($segments[3]))
				{
					$vars['task'] = 'school';
					return $vars;
				}

				$map = array(
					'edit'          => 'school_edit',
					'delete'        => 'school_delete',
					'add-member'    => 'school_add_member',
					'remove-member' => 'school_remove_member',
					'add-team'      => 'school_add_team',
					'remove-team'   => 'school_remove_team',
					'member-search' => 'school_member_search',
					'team-search'   => 'school_team_search',
				);
				if (isset($map[$segments[3]]))
				{
					$vars['task'] = $map[$segments[3]];
					return $vars;
				}

				App::abort(404, 'Not Found');
			}

			// admin/teams — the teams admin (list + per-team detail).
			//   admin/teams                list of teams
			//   admin/teams/:tid           a team's detail page
			//   admin/teams/:tid/<action>  edit/delete/add-member/remove-member
			//     (POST); member-search (GET, JSON)
			if (isset($segments[1]) && $segments[1] == 'teams')
			{
				if (!isset($segments[2]))
				{
					$vars['task'] = 'teams';
					return $vars;
				}

				$vars['team_id'] = $segments[2];

				if (!isset($segments[3]))
				{
					$vars['task'] = 'team';
					return $vars;
				}

				$tmap = array(
					'edit'          => 'team_edit',
					'delete'        => 'team_delete',
					'add-member'    => 'team_add_member',
					'remove-member' => 'team_remove_member',
					'member-search' => 'team_member_search',
				);
				if (isset($tmap[$segments[3]]))
				{
					$vars['task'] = $tmap[$segments[3]];
					return $vars;
				}

				App::abort(404, 'Not Found');
			}

			if ($nsegments == 1)
			{
				$vars['task'] = 'dashboard';
			}
			else if ($nsegments == 2)
			{
				if (in_array($segments[1], array('teams','certifications','requests','schools','members')))
				{
					$vars['task'] = $segments[1];
					$vars['view'] = $segments[1];
				}

			}
			else if ($nsegments == 3)
			{
				if ($segments[1] == 'requests')
				{
					if (isset($segments[2]))
					{
						$vars['task'] = 'requests';
						$vars['filter'] =  $segments[2];
					}
				}
				if ($segments[1] == 'members' && $segments[2] == 'create')
				{
					$vars['task'] = 'members_create';
				}
				else if ($segments[1] == 'members' && $segments[2] == 'unimpersonate')
				{
					$vars['task'] = 'unimpersonate';
				}
				else if ($segments[1] == 'members')
				{
					$vars['task'] = 'profile';
					$vars['id'] = $segments[2];
				}
			}
			else if ($nsegments == 4)
			{
				if ($segments[1] == 'members' && $segments[2] == 'impersonate')
				{
					$vars['task'] = 'impersonate';
					$vars['member_id'] = $segments[3];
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
