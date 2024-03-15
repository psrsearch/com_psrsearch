<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Surveys.php';
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'ViewedPlots.php';
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include 'base.php';

include_once Component::path('com_forum') . DS . 'models' . DS . 'manager.php';

use Components\Forum\Models\Manager;
use Components\Forum\Models\Section;
use Components\Forum\Models\Category;
use Components\Forum\Models\Post;
use Components\Forum\Models\Attachment;

class Plots extends Base
{
	public function prestoTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view this presto plot.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$plot_id = Request::getInt('plot_id', 0);

		$plot = Models\Plots::plot($plot_id);

		if (!$plot)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read'))
		{
			App::abort(403, 'You do not have permission to view this presto plot.');
		}

		$path_parts = pathinfo($plot->filename);

		$filename = $path_parts['filename'];

		$gzimgfilename = $plot->directory . '/' . $filename . ".ps.gz";
		$psimgfilename = $plot->directory . '/' . $filename . ".ps";

		if (file_exists($gzimgfilename))
		{
			$fp = @gzopen($gzimgfilename, 'rb');

			if ($fp) 
			{
				$data = '';

				while (!gzeof($fp)) 
				{
					$data .= gzread($fp, 1024*1024);
				}

				gzclose($fp);
			}
		}
		else if (file_exists($psimgfilename))
		{
			$data = file_get_contents($psimgfilename);
		}
		else
		{
			App::abort(404, 'Not Found');
		}

		$imagick = new \Imagick();
		$imagick->readImageBlob($data);

		if ($plot->plot_type == 1)
		{
			$imagick->rotateimage('white', 90);
		}

		$imagick->setImageFormat( "png" );
		$imagick = $imagick->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
		$png = $imagick->getImageBlob();
		header("Content-Type: image/png");
		header("Content-Length: " . strlen($png));
        header('Content-Disposition: inline;' . ' filename=' . $filename . ".png");

        $depth = ob_get_level();

		for ($i=0; $i < $depth; $i++)
        {
            ob_end_clean();
        }

		echo $png;

		exit;
	}

	public function jsonTask()
	{
		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view this json plot plot data.');
		}

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$plot_id = Request::getInt('plot_id', 0);

		$plot = Models\Plots::plot($plot_id);

		if (!$plot)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read'))
		{
			App::abort(403, 'You do not have permission to view this json plot plot data.');
		}

		$path_parts = pathinfo($plot->filename);

		$filename = $path_parts['filename'];

		$filename = $plot->directory . '/' . $filename . ".json";

		if (!file_exists($filename))
		{
			App::abort(404, 'Not Found');
		}

		// Initiate a new content server and serve up the file
		
		$xserver = new \Hubzero\Content\Server();
		$xserver->filename($filename);
		$xserver->disposition('inline');
		$xserver->acceptranges(true);
		$xserver->setContentType('application/json');

		if (!$xserver->serve())
		{
			// Should only get here on error
			App::abort(500, 'Server Error');
		}
	}

	public function gradePscTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id || !$this->team_id)
		{
			App::abort(403, 'You do not have permission to grade this PSC plot.');
		}

		$survey_id = Request::getCmd('survey_id', null);

		if (!$survey_id)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		$plot_id = Models\Plots::current_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);

		if (!$plot_id)
		{
			$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);
		}

		if ($plot_id)
		{
			App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=grade&mode=psc&plot_id=' . $plot_id) );
		}

		App::abort(404, "Not Found");
	}

	public function gradeSearchResultsTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id || !$this->team_id)
		{
			App::abort(403, 'You do not have permission to grade this plot search result.');
		}

		$plot_id = Models\Plots::current_sr_plot_id($this->member_id);

		if (!$plot_id)
		{
			$plot_id = Models\Plots::next_sr_plot_id($this->member_id);
		}

		if ($plot_id)
		{
			App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=grade&mode=sr&plot_id=' . $plot_id) );
		}

		App::abort(404, "Not Found");
	}

	public function gradeTask()
	{
		if (!$this->member_id || !$this->team_id)
		{
			App::abort(403, 'You do not have permission to grade this plot.');
		}

		$plot_id = Request::getInt('plot_id', null);

		//$plot = Models\Plots::plot_data($plot_id);
		$plot = Models\Plots::plot($plot_id);

		if (!$plot)
		{
			App::abort(404, 'Not Found');
		}

		$plot->data = array(1);

		$survey = Models\Surveys::survey($plot->survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

/*
		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'grade') && !$this->admin)
		{
			Notify::error('You do not have permission to grade plots in this survey (not a member, manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_id']);
		}
*/
		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'grade'))
		{
			App::abort(403, 'You do not have permission to grade this plot.');
		}

		if (!Models\Roles::in_role($this->member_id, 'psc-certified') && $survey['cert_required'])
		{
			App::abort(403, 'You do not have permission to grade this plot.');
		}

		if (Request::getMethod() == "POST")
		{
			Request::checkToken();

			$mode = Request::getCmd('mode', null);
			$task = Request::getCmd('task', null);
			$action = Request::getCmd('action',null);
			$switch = Request::getInt('switch', 0);
			$return = Request::getCmd('return', null);
	
			$sm = Models\Surveys::survey_member($survey['survey_id'], $this->member_id);

			if ($sm['experience'] < $survey['exp_expertview'] && $switch)
			{
				Notify::error('Experience level too low to submit an expert-mode grade');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}

			if ($sm['expertmode'] != $switch)
			{
				Models\Surveys::set_surveymember_expertmode($survey['survey_id'], $this->member_id, $switch);
			}

			if ($action == 'cancel')
			{
				$return = $return ? base64_decode($return) : '/psrsearch/dashboard';
				App::redirect($return);
			}
			
			if (($action == 'skip') || ($action == 'next'))
			{
				if ($mode == 'psc')
				{
					$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id,  $this->team_id);

					if (!$plot_id)
					{
						Notify::error('The plot autoselector for survey [' . $survey['title'] . '] was unable to find a suitable plot for you to grade');
						App::redirect('/psrsearch/dashboard');

					}
					App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
				}
				else if ($mode == 'sr')
				{
					$plot_id = Models\Plots::next_sr_plot_id($this->member_id);
					App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
				}

				App::abort(404, 'Not Found');
			}
			else if ($action == 'previous')
			{
				if ($mode == 'psc')
				{
					$plot_id = Models\Plots::previous_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);
					App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
				}
				else if ($mode == 'sr')
				{
					$plot_id = Models\Plots::previous_sr_plot_id($this->member_id);
					App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
				}

				App::abort(404, 'Not Found');
			}
			else if ($action == 'ungrade')
			{
				if (Models\Plots::grade_plot($plot_id, $this->member_id, null))
				{
					if ($mode == 'psc')
					{
						//$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);
						Notify::success('Your grade of this plot has been removed');
						App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
					}
					else if ($mode == 'sr')
					{
						$plot_id = Models\Plots::next_sr_plot_id($this->member_id);
						App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
					}
					else if ($mode == 'plot')
					{
						App::redirect(Request::getString("REQUEST_URI", "", "server"));
					}

					App::abort(404, 'Not Found');
				}

				Notify::error('Unable to save grade');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
			else if ($action == 'grade')
			{
				$grade = new \stdClass();
	
				$grade->plot1 = Request::getInt('plot1',null);
				$grade->plot2 = Request::getInt('plot2',null);
				$grade->plot3 = Request::getInt('plot3',null);
				$grade->plot4 = Request::getInt('plot4',null);
				$grade->plotType = Request::getInt('plotType',null);
				$grade->known = Request::getString('known',null);
				$grade->comment = Request::getString('comment',null);
				$grade->expert = Request::getInt('switch', null);

				if (Models\Plots::grade_plot($plot_id, $this->member_id, $grade))
				{
					if ($mode == 'psc')
					{
						$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);
						App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
					}
					else if ($mode == 'sr')
					{
						$plot_id = Models\Plots::next_sr_plot_id($this->member_id);
						App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
					}
					else if ($mode == 'plot')
					{
						$return = $return ? base64_decode($return) : '/psrsearch/dashboard';
						App::redirect($return);		
					}
					else
					{
						App::abort(404, 'Not Found');
					}
				}

				Notify::error('Unable to save grade');
				App::redirect(Request::getString("REQUEST_URI", "", "server"));
			}
	
			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() == "GET")
		{
			$mode = Request::getCmd('mode', null);
			$task = Request::getCmd('task', null);
			$return = Request::getString('return',  null);
			
			if ($return == 'null')
			{
				$return = base64_encode('/psrsearch/dashboard');
			}

			if ($mode == 'sr')
			{
				$index = Models\Plots::plots_tranche_set_plot_id($this->member_id, 0, $plot_id);

			}
			// Update breadcrumbs

			if ($task == 'grade' && $mode == null)
			{
				Pathway::append('Grade: ' . $plot_id);
			}
			else if ($task == 'grade' && $mode == 'sr')
			{
				Pathway::append('Analyze Search Result: ' . $plot_id);
			}
			else if ($task == 'grade' && $mode == 'psc')
			{
				Pathway::append('Analyze PSC Selection: ' . $plot_id);
			}
			else if ($task == 'view' && $mode == null)
			{
				Pathway::append('View: ' . $plot_id);
			}
			else if ($task == 'view' && $mode == 'sr')
			{
				Pathway::append('View Search Results: ' . $plot_id);
			}
			else if ($task == 'view' && $mode == 'psc')
			{
				Pathway::append('View PSC Selection: ' . $plot_id);
			}

			if ($plot->plot_type == 1)
			{
				$layout = 'prepfold';
			}
			else if ($plot->plot_type == 2)
			{
				$layout = 'singlepulse';
			}

			$prepfold = Models\Plots::plot_prepfold_exists($plot->plot_id);
			$json = Models\Plots::plot_json_exists($plot->plot_id);
			$mygrade = Models\ViewedPlots::viewed_plot_get_grade($plot->plot_id, $this->member_id);
			$sm = Models\Surveys::survey_member($survey['survey_id'], $this->member_id);

			$showSkipBtn = true;
			$showCancelBtn = false;
			$showPreviousBtn = true;
			$showGradeBtn = true;
			$showUngradeBtn = true;

			if ($mode == 'plot')
			{
				$showCancelBtn = true;
				$showSkipBtn = false;
				$showPreviousBtn = false;
			}

			if ($sm['experience'] >= $survey['exp_expertview'])
			{
					$expert = true;
			}
			else
			{
					$expert = false;
			}


			$this->view
				->setLayout($layout)
				->set('task', $task)
				->set('mode', $mode)
				->set('data', $plot)
				->set('plot_id', $plot_id)
				->set('prepfold', $prepfold)
				->set('json', $json)
				->set('showSkipBtn', $showSkipBtn)
				->set('showCancelBtn', $showCancelBtn)
				->set('showPreviousBtn', $showPreviousBtn)
				->set('showGradeBtn', $showGradeBtn)
				->set('showUngradeBtn', $showUngradeBtn)
				->set('plot1', $mygrade ? $mygrade->plot1 : null)
				->set('plot2', $mygrade ? $mygrade->plot2 : null)
				->set('plot3', $mygrade ? $mygrade->plot3 : null)
				->set('plot4', $mygrade ? $mygrade->plot4 : null)
				->set('plotType', $mygrade ? $mygrade->plotType : null)
				->set('known', $mygrade ? $mygrade->known : null)
				->set('comment', $mygrade ? $mygrade->comment : null)
				->set('isexpert', $expert)
				->set('expertmode', $sm['expertmode'])
				->set('survey', $survey)
				->set('return', $return)
				->display();

			return;
		}

		App::redirect(404, "Not Found");
	}
	
	public function postTask()
	{
		/* 
			@TODO @SECURITY

	    	This task has a side effect so should be triggered by a POST rather than GET.
			Simply making the link a button/form post would take care of this.

	    	This is already behind being logged in so isn't particularly critical, the usual
			risk would be bots triggering the action.  *njk* 10/3/2022
		*/

		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id || !$this->team_id)
		{
			App::abort(403, 'You do not have permission to make a forum post about this plot.');
		}

		$plot_id = Request::getInt('plot_id', null);

		$plot = Models\Plots::plot_data($plot_id);

		if (!$plot)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($plot->survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'grade'))
		{
			App::abort(403, 'You do not have permission to make a forum post about this plot.');
		}

		$forum = new Manager('psrsearch', 0);

		$section_alias = 'survey-' . trim(strtolower($survey['alias']));

		// Load the section
		$section = Section::all()
			->whereEquals('alias', $section_alias)
			->whereEquals('scope', $forum->get('scope'))
			->whereEquals('scope_id', $forum->get('scope_id'))
			->where('state', '!=', Section::STATE_DELETED)
			->row();

		if (!$section->get('id'))
		{
			App::abort(404, 'Not Found');
		}

		// Get the category
		$category = Category::all()
			->whereEquals('alias', 'plots')
			->whereEquals('scope', $forum->get('scope'))
			->whereEquals('scope_id', $forum->get('scope_id'))
			->whereEquals('section_id', $section->get('id'))
			->where('state', '!=', Category::STATE_DELETED)
			->row();

		if (!$category->get('id'))
		{
			App::abort(404, 'Not Found');
		}

		$post = $plot->post;

		// Incoming
		$section = Request::getString('section', '');
		$fields  = array();
		$fields['id'] = $plot->post ? $plot->post : '';
		$fields['sticky'] = 0;
		$fields['closed'] = 0;
		$fields['access'] = 2;
		$fields['category_id'] 	= $category->get('id');
		$fields['title'] = 'Plot: ' . $plot->plot_id . ', File: ' . $plot->filename;
		$fields['comment'] = 'Plot: ' . $plot->plot_id . ', File: ' . $plot->filename . 
		"<p>" .
		'<img src="/psrsearch/plots/presto/' . $plot->plot_id . '">';

		$fields['anonymous'] = 0;
		$fields['parent'] = '';
		$fields['thread'] = '';
		$fields['state'] = '1';
		$fields['scope'] = 'psrsearch';
		$fields['scope_id'] = 0;
		$fields['scope_sub_id'] = '';
		$fields['object_id'] = '';
		$fields['modified'] = \Date::toSql();
		$fields['modified_by'] = User::get('id');
		$fields['created'] = \Date::toSql();
		$fields['created_by'] = User::get('id');
		$fields  = array_map('trim', $fields);

		$post = Post::oneOrNew($fields['id']);

		if (!$post->get('id'))
		{	
			$post->set($fields);

			// Make sure the category exists and is accepting new posts
			$category = Category::oneOrFail($post->get('category_id'));

			if ($category->get('closed'))
			{
				Notify::error(Lang::txt('COM_FORUM_ERROR_CATEGORY_CLOSED'));
			}
			else
			{
				// Store new content
				if (!$post->save())
				{
					Notify::error($post->getError());
				}

				Models\Plots::set_post($plot_id, $post->get('id'));
			}

			$message = Lang::txt('COM_FORUM_THREAD_STARTED');

			$url = 'index.php?option=com_forum&controller=forum&section=' . $section . '&category=' . $category->get('alias') . '&thread=' . $post->get('thread') . '#c' . $post->get('id');

			// Record the activity
			$recipients = array(
				['forum.site', 1],
				['forum.section', $category->get('section_id')],
				['user', $post->get('created_by')]
			);
			$type = 'thread';
			$desc = Lang::txt(
				'COM_FORUM_ACTIVITY_' . strtoupper($type) . '_' . ($fields['id'] ? 'UPDATED' : 'CREATED'),
				'<a href="' . Route::url($url) . '">' . $post->get('title') . '</a>'
			);

			Event::trigger('system.logActivity', [
				'activity' => [
					'action'      => ($fields['id'] ? 'updated' : 'created'),
					'scope'       => 'forum.' . $type,
					'scope_id'    => $post->get('id'),
					'anonymous'   => $post->get('anonymous', 0),
					'description' => $desc,
					'details'     => array(
						'thread' => $post->get('thread'),
						'url'    => Route::url($url)
					)
				],
				'recipients' => $recipients
			]);
		}
		else
		{
			$message = null;
		}

		App::redirect('/psrsearch/forum/survey-' . $survey['alias'] . '/plots/' . $post->get('id'), $message, 'message');
	}

	public function viewTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		if (!$this->member_id || !$this->team_id)
		{
			App::abort(403, 'You do not have permission to view this plot.');
		}

		$plot_id = Request::getInt('plot_id', null);
		$return = Request::getCmd('return', null);

		$plot = Models\Plots::plot_data($plot_id);

		if (!$plot)
		{
			App::abort(404, 'Not Found');
		}

		$survey = Models\Surveys::survey($plot->survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read'))
		{
			App::abort(403, 'You do not have permission to view this plot.');
		}

		if (!Models\Roles::in_role($this->member_id, 'psc-certified') && $survey['cert_required'])
		{
			App::abort(403, 'You do not have permission to view this plot.');
		}

		// Update breadcrumbs

		//Pathway::append('Surveys', "/psrsearch/surveys/");
		//Pathway::append($survey['alias'], "/psrsearch/surveys/" . $survey['alias']);
		//Pathway::append('Plot');
		//Pathway::append('View');
		Pathway::append('View Plot ' . $plot_id, "/psrsearch/plots/view" . $plot_id );

		if ($plot->plot_type == 1)
		{
			$layout = 'prepfold';
		}
		else if ($plot->plot_type == 2)
		{
			$layout = 'singlepulse';
		}

		$prepfold = Models\Plots::plot_prepfold_exists($plot->plot_id);
		$json = Models\Plots::plot_json_exists($plot->plot_id);
		$views = Models\ViewedPlots::viewed_plots_get($plot_id);
		$aggregate = Models\FinishedPlots::finished_plots_get($plot_id);

		if (Models\Roles::in_role($this->member_id, array('admin')))
		{
			$showViews =  true;
			$showAggregate = true;
		}
		else if (Models\Teams::is_a($this->member_id, array('owner','leader')))
		{
			$showViews = true;
			$showAggregate = true;
		}
		else if (Models\Surveys::is_a($this->member_id, array('owner','manager')))
		{
			$showViews = true;
			$showAggregate = true;
		}
		else
		{
			$showViews = false;
			$showAggregate = false;
		}

		$this->view
			->setLayout($layout)
			->set('task', 'view')
			->set('data', $plot)
			->set('plot_id', $plot_id)
			->set('prepfold', $prepfold)
			->set('json', $json)
			->set('survey', $survey)
			->set('views', $views)
			->set('aggregate', $aggregate)
			->set('showViews', $showViews)
			->set('showAggregate', $showAggregate)
			->set('return', $return)
			->display();

		return;
    }
}
