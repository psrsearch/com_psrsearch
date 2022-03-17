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
include_once dirname(dirname(__DIR__)) . DS . 'helpers' . DS . 'Html.php';
include 'base.php';

class Plots extends Base
{
	public function prepfoldTask()
	{
		$id = Request::getInt('id', 0);
		
	        $plot = Models\Plots::plot($id);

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
		$certification_status = Models\Members::certification_status($this->member_id);

		if ($certification_status != 2)
		{
			App::redirect( Route::url('index.php?option=com_psrsearch&view=dashboard') );
			return;
		}
		
		$id = Request::getInt('id', 0);

		if (Request::getMethod() == "POST")
		{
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
			$id = Models\Plots::next_plot_id(8, $this->member_id, $this->team_id);
		}

	        $plot = Models\Plots::plot_data($id);

		if ($plot->plot_type == 1)
		{
			$layout = 'prepfold';
		}
		else if ($plot->plot_type == 2)

		{
			$layout = 'singlepulse';
		}
		else
		{
			$layout = 'missing';
		}

		$prepfold = Models\Plots::plot_prepfold_exists($id);

		$this->view
			->set('task', 'grade')
			->set('data', $plot)
			->set('plot_id', $id)
			->set('prepfold', $prepfold)
			->setLayout($layout)
			->display();

		return;
	}
	
	public function displayTask()
	{
		$id = Request::getInt('id', 0);

		if ($id == 0)
		{
			$id = 1292911;
		}

		$plot = Models\Plots::plot_data($id);

		$this->view
			->set('task', 'grade')
			->set('data', $plot)
			->set('plot_id', $id)
			->setLayout('display')
			->display();

		return;
	}

	public function viewTask()
	{
		$id = Request::getInt('id', 0);

		if ($id == 0)
		{
			$id = 1292911;
		}

		$plot = Models\Plots::plot_data($id);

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

