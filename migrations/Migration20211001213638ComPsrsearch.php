<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

use Hubzero\Content\Migration\Base;

// No direct access
defined('_HZEXEC_') or die();

/**
 * Migration script for adding component entry for com_psrsearch
 **/
class Migration20211001213638ComPsrsearch extends Base
{
	/**
	 * Up
	 **/
	public function up()
	{
		$this->addComponentEntry('psrsearch');
	}

	/**
	 * Down
	 **/
	public function down()
	{
		$this->deleteComponentEntry('psrsearch');
	}
}
