<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 * @trademark  HUBzero is a registered trademark of The Regents of the University of California.
 */

namespace Components\Psrsearch\Site;

Request::setVar('tmpl','psrsearch');

$controller = Request::getCmd('controller', 'psrsearch');

include_once "controllers/$controller.php";

$controllerName = 'Components\Psrsearch\Site\Controllers\\' . ucfirst(strtolower($controller));

$component = new $controllerName();

$component->execute();

$component->redirect();

