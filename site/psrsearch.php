<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site;

$user = User::getInstance();

if ($user->isGuest())
{
	$return   = Request::getString('REQUEST_URI', '', 'server');
	$redirect = Route::url('index.php?option=com_users&view=login&return=' . base64_encode($return));

	//redirect
	App::redirect($redirect, Lang::txt('COM_PSRSEARCH_LOGIN_TO_USE'), 'warning');
}

Request::setVar('tmpl','psrsearch');

$controller = \Request::getCmd('controller', 'psrsearch');

include_once __DIR__ . DS . 'controllers' . DS . $controller . '.php';

$controllerName = __NAMESPACE__ . '\\Controllers\\' . ucfirst(strtolower($controller));

$component = new $controllerName();

$component->execute();

$component->redirect();

