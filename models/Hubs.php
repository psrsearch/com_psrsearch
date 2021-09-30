<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Hubs
{
	static function all()
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT * FROM psrsearch_hubs;";

                $db->setQuery($sql);

                return $db->loadAssocList();
	}
}
