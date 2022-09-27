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
		$plot_id = Request::getInt('plot_id', 0);

		$plot = Models\Plots::plot($plot_id);

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read'))
		{
			App::abort(401, 'Access denied');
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
		$plot_id = Request::getInt('plot_id', 0);

		$plot = Models\Plots::plot($plot_id);

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read'))
		{
			App::abort(401, 'Access denied');
		}

		$path_parts = pathinfo($plot->filename);

		$filename = $path_parts['filename'];

		$filename = $plot->directory . '/' . $filename . ".json";

		if (file_exists($filename))
		{
			$data = file_get_contents($filename);
		}

		
		header("Content-Type: application/json");
		header("Content-Length: " . strlen($data));
        header('Content-Disposition: inline;' . ' filename=' . basename($filename));

        $depth = ob_get_level();

		for ($i=0; $i < $depth; $i++)
        {
            ob_end_clean();
        }

		echo $data;
		

		exit;
	}

	public function gradePscTask()
	{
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
			//die(Route::url('index.php?option=com_psrsearch&controller=plots&task=grade&mode=psc&plot_id=' . $plot_id));
			App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=grade&mode=psc&plot_id=' . $plot_id) );
		}

		App::abort(404, "Not Found");
	}

	public function gradeSearchResultsTask()
	{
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
		if (Request::getMethod() == "POST")
		{
			$plot_id = Request::getInt('plot_id', null);
			$mode = Request::getCmd('mode', null);
			$task = Request::getCmd('task', null);
	
			$plot = Models\Plots::plot_data($plot_id);
	
			if (!$plot)
			{
				App::abort(404, 'Not Found');
			}
	
			$survey = Models\Surveys::survey($plot->survey_id);
	
			// Form has a number of action buttons. Perform action based on which button submitted the form.
	
			$action = Request::getCmd('action',null);
	
			if (($action == 'skip') || ($action == 'next'))
			{
				if ($mode == 'psc')
				{
					$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id,  $this->team_id);
					App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
				}
				else if ($mode == 'sr')
				{
					$plot_id = Models\Plots::next_sr_plot_id($this->member_id);
					App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
				}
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
				}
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
	
				if (Models\Plots::grade_plot($plot_id, $this->member_id, $grade))
				{
					if ($mode == 'psc')
					{
						$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id, $this->team_id);
						App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=grade-psc&survey=' . $survey['alias'] . '&plot_id=' . $plot_id) );
					}
					else if ($mode == 'sr')
					{
						$plot_id = Models\Plots::next_sr_plot_id($this->member_id);
						App::redirect( Route::url('index.php?option=com_psrsearch&controller=plots&task=' . $task . '&mode=' . $mode . '&plot_id=' . $plot_id) );
					}
				}
	
	
			}
	
			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() == "GET")
		{
			$plot_id = Request::getInt('plot_id', null);
			$survey_id = Request::getCmd('survey_id', null);
			$mode = Request::getCmd('mode', null);
			$task = Request::getCmd('task', null);

			if (!$plot_id)
			{
				var_dump($plot_id);die();
				App::abort(404, "ANot Found");
			}

			if (!$survey_id && !$plot_id)
			{
				App::abort(404, 'BNot Found');
			}

			if ($plot_id)
			{
				$plot = Models\Plots::plot_data($plot_id);

				if (!$plot)
				{
					App::abort(404, 'CNot Found');
				}

				$survey_id = $plot->survey_id;
			}

			$survey = Models\Surveys::survey($survey_id);

			if (!$survey)
			{
				App::abort(404, 'DNot Found');
			}

			// Check that member has access to survey

			if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'read'))
			{
				App::abort(403,'Not authorized');
			}

			// Check that member has been certified

			$certification_status = Models\Members::certification_status($this->member_id);

			if ($certification_status != 2)
			{
				//App::redirect( Route::url('index.php?option=com_psrsearch&view=dashboard') );
				//return;
			}

			// Update breadcrumbs

			if ($task == 'grade' && $mode == null)
			{
				Pathway::append('Grade: ' . $plot_id);
			}
			else if ($task == 'grade' && $mode == 'sr')
			{
				Pathway::append('Grade Search Result: ' . $plot_id);
			}
			else if ($task == 'grade' && $mode == 'psc')
			{
				Pathway::append('Grade PSC Selection: ' . $plot_id);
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


			$plot = Models\Plots::plot_data($plot_id);

			if (!$plot)
			{
				App::abort(404, "Not Found");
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
			$showPreviousBtn = true;
			$showGradeBtn = true;
			$showUngradeBtn = true;


			$this->view
				->setLayout($layout)
				->set('task', $task)
				->set('mode', $mode)
				->set('data', $plot)
				->set('plot_id', $plot_id)
				->set('prepfold', $prepfold)
				->set('json', $json)
				->set('showSkipBtn', $showSkipBtn)
				->set('showPreviousBtn', $showPreviousBtn)
				->set('showGradeBtn', $showGradeBtn)
				->set('showUngradeBtn', $showUngradeBtn)
				->set('plot1', $mygrade->plot1)
				->set('plot2', $mygrade->plot2)
				->set('plot3', $mygrade->plot3)
				->set('plot4', $mygrade->plot4)
				->set('plotType', $mygrade->plotType)
				->set('known', $mygrade->known)
				->set('comment', $mygrade->comment)
				->set('experience', $sm['experience'])
				->set('survey', $survey['alias'])
				->display();

			return;
		}

		App::redirect(404, "Not Found");
	}
	
	public function postTask()
	{
		$plot_id = Request::getInt('plot_id', null);
		$survey_id = Request::getCmd('survey_id', null);

		if (!$survey_id && !$plot_id)
		{
			App::abort(404, 'Not Found');
		}

		if ($plot_id)
		{
			$plot = Models\Plots::plot_data($plot_id);

			if (!$plot)
			{
				App::abort(404, 'Not Found');
			}

			if (!$survey_id)
			{
				$survey_id = $plot->survey_id;
			}
		}

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if ($survey['survey_id'] != $plot->survey_id)
		{
			App::abort(404, 'Not Found');
		}

		// Check that member has access to survey

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'read'))
		{
			App::abort(403,'Not authorized');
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
//die($plot->post);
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
		'<img src="/psrsearch/plots/prepfold/' . $plot->plot_id . '">';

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

	public function displayTask()
	{
		return self::gradeTask();

		$plot_id = Request::getInt('plot_id', null);
		$survey_id = Request::getCmd('survey_id', null);

		if (!$survey_id && !$plot_id)
		{
			App::abort(404, 'Not Found');
		}

		if ($plot_id)
		{
			$plot = Models\Plots::plot_data($plot_id);

			if (!$plot)
			{
				App::abort(404, 'Not Found');
			}

			if (!$survey_id)
			{
				$survey_id = $plot->survey_id;
			}
		}

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			App::abort(404, 'Not Found');
		}

		if ($survey['survey_id'] != $plot->survey_id)
		{
			App::abort(404, 'Not Found');
		}

		// Check that member has access to survey

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'read'))
		{
			//App::abort(403,'Not authorized');
		}

		// Check that member has been certified

		$certification_status = Models\Members::certification_status($this->member_id);

		if ($certification_status != 2)
		{
			//App::redirect( Route::url('index.php?option=com_psrsearch&view=dashboard') );
			//return;
		}

		// Update breadcrumbs

		Pathway::append($survey['alias'], "/psrsearch/surveys/" . $survey['alias']);
		Pathway::append('View');

		$plot = Models\Plots::plot_data($plot_id);

		if (!$plot)
		{
			App::abort(404, "Not Found");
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

		$this->view
			->setLayout($layout)
			->set('task', 'view')
			->set('data', $plot)
			->set('plot_id', $plot_id)
			->set('prepfold', $prepfold)
			->set('json', $json)
			->display();

		return;
        }
}
