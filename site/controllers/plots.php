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
include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'PlotsTranche.php';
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
			App::abort(405, 'Method Not Allowed');
		}

		$plot_id = Request::getInt('plot_id', -1);

		if ($plot_id == -1)
		{
			App::abort(404, 'Not Found');
		}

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

		while(ob_get_level())
			ob_end_clean();

		header_remove(null);

		header("Content-Type: image/png");
		header("Content-Length: " . strlen($png));
        header('Content-Disposition: inline;' . ' filename=' . $filename . ".png");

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

	public function viewSearchTask()
	{
		$this->_displaySearchResult('view');
	}

	public function gradeSearchTask()
	{
		$this->_displaySearchResult('grade');
	}

	private function _displaySearchResult($mode = 'view')
	{
		if (!in_array(Request::getMethod(), array('GET','POST')))
		{
			App::abort(405, 'Method Not Allowed');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You are not a member of the PSRsearch project and therefore do not have permission to grade this plot search result.');
		}

		if (!$this->team_id)
		{
			App::abort(403, 'You are not a member of a PSRsearch team and therefore do not have permission to grade this plot search result.');
		}

		$tranche = Models\PlotsTranche::getInstance($this->member_id, 0);

		if (!$tranche)
		{
			$tranche = new Models\PlotsTranche($this->member_id, 0);
		}

		$plot_id = Request::getCmd('plot_id', '');
		$action  = Request::getCmd('action', '');
		$return  = Request::getCmd('return', '');

		if ($tranche->current() != $plot_id)
		{
			$index = $tranche->find($plot_id);

			if ($index !== null)
			{
				$tranche->offset($index);
			}
			else
			{
				Request::setVar('message', "This plot is not part of the current search result set.");					
			}
		}

		if (Request::getMethod() == 'POST')
		{
			if ($action == 'skip')
			{
				$tranche->next();
				$plot_id = $tranche->current();
				$tranche->save();

				App::redirect("/psrsearch/plots/$mode/search/$plot_id");
			}
			else if ($action == 'previous')
			{
				$tranche->prev();
				$plot_id = $tranche->current();
				$tranche->save();

				App::redirect("/psrsearch/plots/$mode/search/$plot_id");
			}
			else if ($action == 'cancel')
			{
				$return = $return ? base64_decode($return) : '/psrsearch/plots/$mode/search';

				App::redirect($return);
			}
			else if ($action == 'grade')
			{
				if ($this->_grade($mode))
				{
					$tranche->next();
					$plot_id = $tranche->current();
					$tranche->save();
				}

				App::redirect("/psrsearch/plots/$mode/search/$plot_id");
			}
			else if ($action == 'ungrade')
			{
				if ($this->_grade($mode))
				{
					Notify::success('Your grade of this plot has been removed');
				}

				App::redirect("/psrsearch/plots/$mode/search/$plot_id");
			}
			else
			{
				App::abort(404, 'Not Found.');
			}
		}
		else if (Request::getMethod() == 'GET')
		{
			if ($action == "current")
			{
				$plot_id = $tranche->current();
				App::redirect("/psrsearch/plots/$mode/search/$plot_id");
			}
			else if ($action == "first")
			{
				$tranche->rewind();
				$plot_id = $tranche->current();
				$tranche->save();

				App::redirect("/psrsearch/plots/$mode/search/$plot_id");
			}
			else if ($action == "last")
			{
				$tranche->end();
				$plot_id = $tranche->current();
				$tranche->save();

				App::redirect("/psrsearch/plots/$mode/search/$plot_id");
			}
			else if ($plot_id == "" && $action == "")
			{
				$plot_id = $tranche->current();

				if ($plot_id)
				{
					App::redirect("/psrsearch/plots/$mode/search/$plot_id");
				}

				$this->view
					->setLayout('searchresults')
					->set('tranche', $tranche)
					->set('mode', $mode)
					->set('member_id', $this->member_id)
					->set('team_id', $this->team_id)
					->display();

				return;
			}
			else if ($plot_id != "")
			{
				Pathway::append('Analyze Search Result: ' . $plot_id);
				
				$this->_grade($mode);

				return;
			}
			else
			{
				App::abort(404, "Not Found");
			}
		}

		App::abort(400, 'Bad Request');
	}

	public function viewPscSurveyTask()
	{
		$this->_displayPscSurveyResult('view');
	}

	public function gradePscSurveyTask()
	{
		$this->_displayPscSurveyResult('grade');
	}

	private function _displayPscSurveyResult($mode = 'view')
	{
		if (!in_array(Request::getMethod(), array('GET','POST')))
		{
			App::abort(405, 'Method Not Allowed');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You are not a member of the PSRsearch project and therefore do not have permission to grade this plot search result.');
		}

		if (!$this->team_id)
		{
			App::abort(403, 'You are not a member of a PSRsearch team and therefore do not have permission to grade this plot search result.');
		}

		$survey_id = Request::getCmd('survey_id');

		if (!$survey_id)
		{
			App::abort(403, "No survey was specified");
		}

		$survey = Models\Surveys::survey($survey_id);

		if (!$survey)
		{
			App::abort(404, 'This survey does not exist.');
		}

		$tranche = Models\PlotsTranche::getInstance($this->member_id, $survey['survey_id']);

		if (!$tranche)
		{
			$tranche = new Models\PlotsTranche($this->member_id, $survey_id);
		}

		$plot_id   = Request::getCmd('plot_id', '');
		$action    = Request::getCmd('action', '');
		$return    = Request::getCmd('return', '');

		if ($tranche->current() != $plot_id)
		{
			$index = $tranche->find($plot_id);

			if ($index !== null)
			{
				$tranche->offset($index);
			}
			else
			{
				Request::setVar('message', "This plot is not part of your current PSC survey result set.");					
			}
		}
		
		if (Request::getMethod() == 'POST')
		{
			if ($action == 'skip')
			{
				$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id,  $this->team_id);

				App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
			}
			else if ($action == 'previous')
			{
				$tranche->prev();
				$plot_id = $tranche->current();
				$tranche->save();

				App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
			}
			else if ($action == 'cancel')
			{
				$return = $return ? base64_decode($return) : "/psrsearch/plots/$mode/psc-survey/$survey_id";

				App::redirect($return);
			}
			else if ($action == 'grade')
			{
				if ($this->_grade($mode))
				{
					$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id,  $this->team_id);
				}

				App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
			}
			else if ($action == 'ungrade')
			{
				if ($this->_grade($mode))
				{
					Notify::success('Your grade of this plot has been removed');
				}

				App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
			}
			else
			{
				App::abort(404, 'Not Found.');
			}
		}
		else if (Request::getMethod() == 'GET')
		{
			if ($action == "current")
			{
				$plot_id = $tranche->current();
				App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
			}
			else if ($action == "first")
			{
				$tranche->rewind();
				$plot_id = $tranche->current();
				$tranche->save();

				App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
			}
			else if ($action == "last")
			{
				$tranche->end();
				$plot_id = $tranche->current();
				$tranche->save();

				App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
			}
			else if ($plot_id == '' && $action == '')
			{
				if ($tranche->eot() || $tranche->count() == 0)
				{
					$plot_id = Models\Plots::next_psc_plot_id($survey['survey_id'], $this->member_id,  $this->team_id);
				}
				else
				{
					$plot_id = $tranche->current();
				}

				if ($plot_id)
				{
					App::redirect("/psrsearch/plots/$mode/psc-survey/$survey_id/$plot_id");
				}

				$this->view
					->setLayout('psc-survey')
					->set('mode', $mode)
					->set('survey_id', $survey_id)
					->set('survey_alias', $survey['alias'])
					->set('tranche', $tranche)
					->set('member_id', $this->member_id)
					->set('team_id', $this->team_id)
					->display();

				return;
			}
			else if ($plot_id != "")
			{
				Pathway::append('Analyze PSC Survey Selection: ' . $plot_id);

				$this->_grade($mode);

				return;
			}
			else
			{
				App::abort(404, "Not found");
			}
		}
	}

	public function viewPlotTask()
	{
		$this->_displayPlot('view');
	}

	public function gradePlotTask()
	{
		$this->_displayPlot('grade');
	}

	private function _displayPlot($mode = 'view')
	{
		if (!in_array(Request::getMethod(), array('GET','POST')))
		{
			App::abort(405, 'Method Not Allowed');
		}

		if (!$this->member_id)
		{
			App::abort(403, 'You are not a member of the PSRsearch project and therefore do not have permission to grade this plot search result.');
		}

		if (!$this->team_id)
		{
			App::abort(403, 'You are not a member of a PSRsearch team and therefore do not have permission to grade this plot search result.');
		}

		$plot_id   = Request::getCmd('plot_id', '');
		$action    = Request::getCmd('action', '');
		$return    = Request::getCmd('return', '');

		if (Request::getMethod() == 'POST')
		{
			if ($action == 'cancel')
			{
				$return = $return ? base64_decode($return) : "/psrsearch/plots/$mode/psc-survey/$survey_id";

				App::redirect($return);
			}
			else if ($action == 'grade')
			{
				$this->_grade($mode);

				$return = $return ? base64_decode($return) : "/psrsearch/plots/$mode/psc-survey/$survey_id";

				App::redirect($return);
			}
			else if ($action == 'ungrade')
			{
				$this->_grade($mode);
				Notify::success('Your grade of this plot has been removed');
				App::redirect("/psrsearch/plots/$mode/plot/$plot_id");
			}
			else
			{
				App::abort(404, 'Not Found.');
			}
		}
		else if (Request::getMethod() == 'GET')
		{
			$this->_grade($mode);
		}

		return;
	}

	private function _grade($mode = 'view')
	{
		$plot_id = Request::getInt('plot_id', null);

		$plot = Models\Plots::plot($plot_id);

		if (!$plot)
		{
			App::abort(404, 'This plot does not exist.');
		}

		$survey_id = Request::getCmd('survey_id', null);

		if ($survey_id)
		{
			$survey = Models\Surveys::survey($survey_id);

			if ($survey)
			{
				if ($survey['survey_id'] != $plot->survey_id)
				{
					Notify::error("Plot $plot_id is not part of survey " . $survey['title'] . ".");
					App::redirect('/psrsearch/surveys/' . $survey['alias']);
				}
			}
		}

		
		$plot->data = array(1);

		$survey = Models\Surveys::survey($plot->survey_id);

		if (!$survey)
		{
			App::abort(404, 'The survey this plot belongs to does not exist.');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'grade') && !$this->admin)
		{
			Notify::error('You do not have permission to grade plots in this survey (not a member, manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['alias']);
		}

		if (!Models\Roles::in_role($this->member_id, 'psc-certified') && $survey['cert_required'] && !$this->admin)
		{
			App::abort(403, 'You do not have permission to grade this plot.');
		}

		if (Request::getMethod() == "POST")
		{
			Request::checkToken();

			$action = Request::getCmd('action',null);  // grade, ungrade, previous, skip/next, cancel
			$switch = Request::getInt('switch', 0);    // true=swith to expert mode, false=switch to non-expert mode
			$return = Request::getCmd('return', null); // url to return to if cancel action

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

			if ($action == 'ungrade')
			{
				return Models\Plots::grade_plot($plot_id, $this->member_id, null);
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

				return Models\Plots::grade_plot($plot_id, $this->member_id, $grade);
			}
	
			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() == "GET")
		{
			$return          = Request::getString('return', base64_encode('/psrsearch/dashboard'));
			$layout          = ($plot->plot_type == 1) ? 'prepfold' : 'singlepulse';
			$prepfold        = Models\Plots::plot_prepfold_exists($plot->plot_id);
			$json            = Models\Plots::plot_json_exists($plot->plot_id);
			$mygrade         = Models\ViewedPlots::viewed_plot_get_grade($plot->plot_id, $this->member_id);
			$sm              = Models\Surveys::survey_member($survey['survey_id'], $this->member_id);
			$showSkipBtn     = ($mode != 'plot');
			$showCancelBtn   = ($mode == 'plot');
			$showPreviousBtn = ($mode != 'plot');
			$showGradeBtn    = true;
			$showUngradeBtn  = true;
			$expert          = ($sm['experience'] >= $survey['exp_expertview']);
			$showViews       = false;
			$showAggregate   = false;
			$message         = Request::getString('message','');
			$views 		 = array();
			$aggregate	 = array();

			if (Models\Roles::in_role($this->member_id, array('admin')))
			{
				$showViews =  true;
				$showAggregate = true;
				$views = Models\ViewedPlots::viewed_plots_get($plot_id);
				$aggregate = Models\FinishedPlots::finished_plots_get($plot_id);
			}

			$this->view
				->setLayout($layout)
				->set('mode', $mode)
				->set('data', $plot)
				->set('plot_id', $plot_id)
				->set('prepfold', $prepfold)
				->set('json', $json)
				->set('showViews', $showViews)
				->set('showAggregate', $showAggregate)
				->set('views', $views)
				->set('aggregate', $aggregate)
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
				->set('message', $message)
				->display();
		}
	}
	
	private function _view()
	{
		$plot_id = Request::getInt('plot_id', null);

		$plot = Models\Plots::plot($plot_id);

		if (!$plot)
		{
			App::abort(404, 'This plot does not exist.');
		}

		$plot->data = array(1);

		$survey = Models\Surveys::survey($plot->survey_id);

		if (!$survey)
		{
			App::abort(404, 'The survey this plot belongs to does not exist.');
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'view') && !$this->admin)
		{
			Notify::error('You do not have permission to view plots in this survey (not a member, manager or owner of survey).');
			App::redirect('/psrsearch/surveys/' . $survey['survey_alias']);
		}

		if (!Models\Roles::in_role($this->member_id, 'psc-certified') && $survey['cert_required'] && !$this->admin)
		{
			App::abort(403, 'You do not have permission to view this plot.');
		}

		if (Request::getMethod() == "POST")
		{
			Request::checkToken();

			$action = Request::getCmd('action',null);  // grade, ungrade, previous, skip/next, cancel
			$switch = Request::getInt('switch', 0);    // true=swith to expert mode, false=switch to non-expert mode
			$return = Request::getCmd('return', null); // url to return to if cancel action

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
	
			App::abort(404, "Not Found");
		}
		else if (Request::getMethod() == "GET")
		{
			$return          = Request::getString('return', base64_encode('/psrsearch/dashboard'));
			$layout          = ($plot->plot_type == 1) ? 'prepfold' : 'singlepulse';
			$prepfold        = Models\Plots::plot_prepfold_exists($plot->plot_id);
			$json            = Models\Plots::plot_json_exists($plot->plot_id);
			$mygrade         = Models\ViewedPlots::viewed_plot_get_grade($plot->plot_id, $this->member_id);
			$sm              = Models\Surveys::survey_member($survey['survey_id'], $this->member_id);
			$showSkipBtn     = ($mode != 'plot');
			$showCancelBtn   = ($mode == 'plot');
			$showPreviousBtn = ($mode != 'plot');
			$showGradeBtn    = true;
			$showUngradeBtn  = true;
			$expert          = ($sm['experience'] >= $survey['exp_expertview']);
			$showViews       = false;
			$showAggregate   = false;
			$message         = Request::getString('message','');

			if (Models\Roles::in_role($this->member_id, array('admin')))
			{
				$showViews =  true;
				$showAggregate = true;
			}

			$this->view
				->setLayout($layout)
				->set('task', 'grade')
				->set('data', $plot)
				->set('plot_id', $plot_id)
				->set('prepfold', $prepfold)
				->set('json', $json)
				->set('showViews', $showViews)
				->set('showAggregate', $showAggregate)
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
				->set('message', $message)
				->display();
		}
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

		if (!$this->member_id)
		{
			App::abort(403, 'You do not have permission to view this plot, you do not appear to be logged in');
		}

		if (!$this->team_id)
		{
			App::abort(403, 'You do not have permission to view this plot because you are not a team member.');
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

		if (!Models\Surveys::isAllowed($this->member_id, $plot->survey_id, 'read') && !$this->admin)
		{
			App::abort(403, 'You do not have permission to view plots that are part of this survey.');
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
		Pathway::append('View Plot ' . $plot_id, "/psrsearch/plots/$mode/" . $plot_id );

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
