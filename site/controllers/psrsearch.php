<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;

class Psrsearch extends SiteController
{
        public function displayTask()
        {
		$user = User::getInstance();

		if ($user->isGuest())
		{
		  	$return   = Route::url('index.php?option=com_psrsearch');
                        $redirect = Route::url('index.php?option=com_users&view=login&return=' . base64_encode($return));

                        //redirect
                        App::redirect($redirect, Lang::txt('COM_PSRSEARCH_LOGIN_TO_USE'), 'warning');
		}

		if (0)  // Check if user is linked to member
		{
		  	$return   = Route::url('index.php?option=com_psrsearch');
                        $redirect = Route::url('index.php?option=com_psrsearch&view=register&return=' . base64_encode($return));

                        //redirect
                        App::redirect($redirect);
		}

                $redirect = Route::url('index.php?option=com_psrsearch&view=plots');

                //redirect
                App::redirect($redirect);

        }
}
