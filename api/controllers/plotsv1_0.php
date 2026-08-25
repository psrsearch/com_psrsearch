<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Plots.php';
include_once 'base.php';

class Plotsv1_0 extends Base
{
	public function plotsPreviosIdTask()
	{
		$survey_id = Request::getInt('survey_id', null);

		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new Exception('Forbidden', 403);
		}

		$plot_id = Models\Plots::prev_plot_id($survey_id, $this->member_id);

		$this->send($plot_id);
	}

        /**
         * Get next plot id to grade
         *
         * @apiMethod GET
         * @apiUri    /plots/next/id
         */

	public function plotsNextIdTask()
	{
		$survey_id = Request::getInt('survey_id', null);

		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new Exception('Forbidden', 403);
		}

		$plot_id = Models\Plots::next_plot_id($survey_id, $this->member_id, $this->team_id);

		$this->send($plot_id);
	}

        /**
         * Get next plot data to grade
         *
         * @apiMethod GET
         * @apiUri    /plots/next/data
         */

	public function plotsNextDataTask()
	{
		$survey_id = Request::getInt('survey_id', null);

		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		if (!Models\Surveys::isAllowed($this->member_id, $survey_id, 'read'))
		{
			throw new \Exception('Forbidden', 403);
		}

		$id = Models\Plots::next_plot_id($survey_id, $this->member_id, $this->team_id);

		$data = Models\Plots::plot_data($id, false);

		$this->send($data);
	}

        /**
         * Get plot data to grade
         *
         * @apiMethod GET
         * @apiUri    /plots/:id/data
         */

	/**
	 * Return raw plot data by id — INTENTIONALLY PUBLIC (no auth required).
	 *
	 * A JupyterLab notebook app running on another host reads plot data
	 * through this endpoint. It has no PSRsearch session cookie and no OAuth
	 * token, so this endpoint MUST NOT gate on $this->member_id. Do not
	 * re-add auth here without coordinating with the notebook client. See
	 * BUGS.md F10 (paired with F5, which does the same thing for metadata).
	 *
	 * Contrast this with the sibling plotdatav1_0::plotDataTask, which serves
	 * bulk plot data files and IS auth-gated.
	 */
	public function plotsDataTask()
	{
		if (Request::getMethod() != 'GET')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		$id = Request::getCmd('id', null);

		try
		{
			$data = Models\Plots::plot_data($id);
		}
		catch(Exception $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				throw new Exception('Not Found', 404);
			}

			// Any other error is unexpected — surface it as a 500 rather
			// than silently returning stale/undefined $data below.
			throw new Exception('Internal Server Error', 500);
		}

		$this->send($data->data);
	}

	// plotsGradeTask: DELETED — this endpoint has never worked (it called a
	// non-existent method Plots::plots_grade — the real method is grade_plot,
	// with a different signature). Grading happens through the site
	// controller Plots\displayTask → Plots::grade_plot, never through the
	// API. The /plots/:id/grade router mapping has been removed too. See
	// BUGS.md F11.

	/**
	 * Skip the caller's current plot.
	 *
	 * @apiMethod POST
	 * @apiUri    /plots/:id/skip
	 *
	 * POST-only + CSRF token: this is a state change on the caller's own
	 * work queue (marks the plot state=1 → state=2 in
	 * psrsearch_unfinished_plots for the caller's member_id). The
	 * server-side WHERE clause pins it to the caller so there is no IDOR,
	 * but requiring a CSRF token stops <img src="…/skip"> and similar
	 * cross-site vectors from silently skipping the victim's current plot.
	 */
	public function plotsSkipTask()
	{
		if (!$this->member_id)
		{
			throw new Exception('Unauthorized', 401);
		}

		if (Request::getMethod() != 'POST')
		{
			throw new Exception('Method Not Allowed', 405);
		}

		\Request::checkToken();

		$id = Request::getCmd('id', null);

		Models\Plots::skip_psc_plot_id($id, $this->member_id);

		$this->send(true);
	}

	/**
	 * Return plot metadata as JSON — INTENTIONALLY PUBLIC (no auth required).
	 *
	 * A JupyterLab notebook app running on another host fetches plot metadata
	 * by id through this endpoint. It has no PSRsearch session cookie and no
	 * OAuth token, so this endpoint MUST NOT gate on $this->member_id or on
	 * Surveys::isAllowed. Do not re-add auth here without coordinating with
	 * the notebook client. See BUGS.md F5.
	 *
	 * Contrast this with the sibling plotdatav1_0::plotDataTask, which serves
	 * bulk plot data files and IS auth-gated.
	 */
	public function jsonTask()
	{
		if (Request::getMethod() != 'GET')
		{
			App::abort(404, 'Not Found');
		}

		$plot_id = Request::getInt('id', 0);

		$plot = Models\Plots::plot($plot_id);

		if (!$plot)
		{
			App::abort(404, 'Not Found');
		}

		$path_parts = pathinfo($plot->filename);

		$filename = $path_parts['filename'];

		$filename = $plot->directory . '/' . $filename . ".json";

		if (!file_exists($filename))
		{
			if ($plot->plot_type == 2)
			{
				$data = array("meta" => [], "spp" => [] );
				$data['meta']['telescope'] = strval($plot->telescope);
				$data['meta']['MJD'] = floatval($plot->mjd);
				$data['meta']['ra_hms'] = $plot->RA_hr . ":" . $plot->RA_min . ":" . $plot->RA_sec;
				$data['meta']['dec_dms'] = $plot->Dec_deg . ":" . $plot->Dec_min . ":" . $plot->Dec_sec;
				$data['meta']['ra_d'] = $plot->ra ? floatval($plot->ra) : floatval($plot->RA_hr) + floatval($plot->RA_min) / 60.0 + floatval($plot->RA_sec) / 3600.0;
				$data['meta']['dec_d'] = $plot->dec ? floatval($plot->dec) : floatval($plot->Dec_deg) + floatval($plot->Dec_min) / 60.0 + floatval($plot->Dec_sec) / 3600.0;
				$data['meta']['input_file'] = $plot->filename;
			}
			else
			{
				$data = array("meta" => [], "TvP" => [], "FvP" => [], "profile" => [], "DMc" => [] );
				$data['meta']['telescope'] = strval($plot->telescope);
				$data['meta']['period'] = floatval($plot->period);
				if ($plot->pdot)
					$data['meta']['pdot'] = floatval($plot->pdot);
				$data['meta']['bestdm'] = floatval($plot->DM);
				$data['meta']['redchisqr'] = floatval($plot->chi2);
				$data['meta']['MJD'] = floatval($plot->mjd);
				$data['meta']['ra_hms'] = $plot->RA_hr . ":" . $plot->RA_min . ":" . $plot->RA_sec;
				$data['meta']['dec_dms'] = $plot->Dec_deg . ":" . $plot->Dec_min . ":" . $plot->Dec_sec;
				$data['meta']['ra_d'] = $plot->ra ? floatval($plot->ra) : floatval($plot->RA_hr) + floatval($plot->RA_min) / 60.0 + floatval($plot->RA_sec) / 3600.0;
				$data['meta']['dec_d'] = $plot->dec ? floatval($plot->dec) : floatval($plot->Dec_deg) + floatval($plot->Dec_min) / 60.0 + floatval($plot->Dec_sec) / 3600.0;
				$data['meta']['dm_min'] = floatval($plot->lowdm);
				$data['meta']['dm_max'] = floatval($plot->highdm);
				$data['meta']['input_file'] = $plot->filename;

				if ($plot->peace_score)
					$data['meta']['peace_score'] = floatval($plot->peace_score);
			}

			while(ob_get_level())
				ob_end_clean();

			header_remove(null);

			header("Content-Type: application/json");
        	header('Content-Disposition: inline;' . ' filename=' . $filename . ".json");

			echo json_encode( $data );
			exit;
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

}
