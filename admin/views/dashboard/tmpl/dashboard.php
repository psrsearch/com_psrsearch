<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2020 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

// No direct access
defined('_HZEXEC_') or die();

Toolbar::title(Lang::txt('COM_PSRSEARCH_TITLE'), 'Psrsearch');

if (User::authorise('core.admin', $this->option))
{
	Toolbar::preferences($this->option, '550');
}
?>

<section>
    <div>
        <p>All administrative functions for this component are provided through the front-end.</p>
    </div>
</section>
