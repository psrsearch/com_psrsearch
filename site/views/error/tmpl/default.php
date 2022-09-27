<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2020 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

// No direct access
defined('_HZEXEC_') or die();

//$this->css();
?>

<div class="page">
	<div class="inner">
		<div class="contentpane item-page">
			<div class="content-header">
				<h2>Error (<?= $this->code ?>)</h2>
			</div>
			<div class="contentpaneopen">
				<p class="error"><?= $this->message ?></p>
			</div>
		</div>
	</div>
</div>


