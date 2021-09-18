<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */
namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Plot
{
	static function getPlot($plot_id)
	{
		if (!\Hubzero\Utility\Validate::nonNegativeInteger($plot_id))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT * FROM psrsearch_plots where id = ?";

                $db->prepare($sql)->bind( array($plot_id) );

                return $db->loadObjectList();
	}

	static function getPlotData($plot_id, $json = true)
	{
		if (!\Hubzero\Utility\Validate::nonNegativeInteger($plot_id))
		{
			return false;
		}

		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT * FROM psrsearch_plots where id = ?";

                $db->prepare($sql)->bind( array($plot_id) );

                $result = $db->loadObjectList();

		if (!$result)
		{
			return false;
		}
		
		$filename = $result[0]->directory . "/" . $result[0]->filename;

		if ( !is_file($filename) ) 
		{
			return false;
		}

		$contents = file_get_contents($filename);

		if ($json)
		{
			return $contents;
		}

		$obj = json_decode($contents);

		return $obj;
	}
}

