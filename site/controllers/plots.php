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

class Plots extends Base
{
	public function prepfoldTask()
	{
		$id = Request::getInt('id', 0);

	    $plot = Models\Plots::plot($id);

		if (!Models\Surveys::has_access($plot['survey_id'], $this->member_id))
		{
			App::abort(401, 'Access denied');
		}

		$path_parts = pathinfo($plot->filename);

		$filename = $path_parts['filename'];

		$imgfilename = $plot->directory . '/' . $filename . ".ps.gz";

		if (!file_exists($imgfilename))
		{
			App::abort(404);
		}

		$fp = @gzopen($imgfilename, 'rb');

		if ($fp) 
		{
			$data = '';

        		while (!gzeof($fp)) 
			{
            			$data .= gzread($fp, 1024*1024);
        		}

			gzclose($fp);
		}

		$imagick = new \Imagick();
		$imagick->readImageBlob($data);
		$imagick->rotateimage('white', 90);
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

	public function gradeTask()
	{

		$id = Request::getInt('id', null);

		if ($id)
		{
			$plot = Models\Plots::plot_data($id);

			if (!$plot)
			{
				App::abort('Not Found');
			}
		}

		$survey = Request::getCmd('survey', NULL);

		if ($survey)
		{
			$survey = Models\Surveys::survey($survey);

			if (!$survey)
			{
				App::abort('Not Found');
			}
		}

		if ($id && !$survey)
		{
			$survey = Models\Surveys::survey($plot['survey_id']);

			if (!$survey)
			{
				App::abort('Not Found');
			}
		}

		if ($id && $survey['id'] != $plot['survey_id'])
		{
			App::abort(404, 'Not Found');
		}

		Pathway::append($survey['alias'], "/psrsearch/surveys/" . $survey['alias']);

		if (!Models\Surveys::isAllowed($this->member_id, $survey['survey_id'], 'read'))
		{
			App::abort(403,'Not authorized');
		}

		$certification_status = Models\Members::certification_status($this->member_id);

		if ($certification_status != 2)
		{
			App::redirect( Route::url('index.php?option=com_psrsearch&view=dashboard') );
			return;
		}

		if (Request::getMethod() == "POST")
		{
			if (!$id)
			{
				App::abort(404,'Not found');
			}

			$action = Request::getCmd('action',null);
			
			if ($action == 'skip')
			{
				Models\Plots::skip_plot($id, $this->member_id);
				$id = 0;
			}
			else if ($action == 'submit')
			{
				$profile = Request::getInt('profile',null);
				$subints = Request::getInt('subints',null);
				$subbands = Request::getInt('subbands',null);
				$DM = Request::getInt('DM',null);

				if ($profile !== null && $subints !== null && $subbands !== null && $DM !== null)
				{
					$plotType = Request::getInt('plotType',null);

					if ($plotType == 4)
					{
						$known = Request::getString('known',null);
					}
					else
					{
						$known = '';
					}

					$comment = Request::getString('comment',null);

					if ($plotType != 3 || ($plotType == 3 && $known !== null))
					{
						$grade = new \stdClass();
						$grade->profile = $profile;
						$grade->subints = $subints;
						$grade->subbands = $subbands;
						$grade->DM = $DM;
						$grade->plotType = $plotType;
						$grade->known = $known;
						$grade->comment = $comment;
						
						if (Models\Plots::grade_plot($id, $this->member_id, $grade))
						{
							$id = 0; // grading was successful, this will trigger a new plot below
						}
					}
				}

			}
		}

		if ($id == 0)
		{
			$id = Models\Plots::next_plot_id($survey['survey_id'], $this->member_id, $this->team_id);

			if ($id)
			{
				$plot = Models\Plots::plot_data($id);
			}
			else
			{
				$plot = false;
			}

		}

		Pathway::append('Grade');

		if (!$plot)
		{
			$layout = 'noplots';
		}
		else if ($plot->plot_type == 1)
		{
			$layout = 'prepfold';
		}
		else if ($plot->plot_type == 2)
		{
			$layout = 'singlepulse';
		}

		if ($plot)
		{
			$prepfold = Models\Plots::plot_prepfold_exists($plot->plot_id);
		}
		else
		{
			$prepfold = false;
		}

		$this->view
			->set('task', 'grade')
			->set('data', $plot)
			->set('plot_id', $id)
			->set('prepfold', $prepfold)
			->setLayout($layout)
			->display();

		return;
	}
	
	public function viewTask()
	{
		$id = Request::getInt('id', 0);

		$plot = Models\Plots::plot_data($id);

		if (!Models\Surveys::has_access($plot['survey_id'], $this->member_id))
		{
			App::abort(401, 'Access denied');
		}

		if ($plot == false)
		{
			$this->view->set('error', 'Data for this plot is not available');
		}
		else
		{
			$this->view->set('error', false);
		}

		$prepfold = Models\Plots::plot_prepfold_exists($id);

		$this->view
			->set('task', 'view')
			->set('data', $plot)
			->set('plot_id', $id)
			->set('prepfold', $prepfold)
			->setLayout('view')
			->display();

		return;
        }
}

