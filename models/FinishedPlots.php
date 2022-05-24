<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class FinishedPlots
{

	static function finished_plots_known_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE survey_id=? AND known=1";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_rfi_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE survey_id=? AND rfi=1";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_noise_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE survey_id=? AND rfi=0 AND known=0 AND new_pulsar=0";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_new_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE survey_id=? AND new_pulsar=1";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

	static function finished_plots_count($survey_id)
	{
        $db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT COUNT(p.plot_id) FROM psrsearch_plots AS p JOIN psrsearch_finished_plots fp ON p.plot_id=fp.plot_id WHERE survey_id=?";

		$db->prepare($sql)->bind( array($survey_id));

		return $db->loadResult();
	}

}

