<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2021-2023 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Helpers;

class Mail
{
    static $email_debug = "";

    static function rmail($to, $subject, $message, $additional_headers = [], $additional_params = "")
    {
        if (self::$email_debug != "")
        {
            $to = self::$email_debug;
        }

        $msg = new \Hubzero\Mail\Message();
        $msg->setSubject($subject);
        $msg->addFrom( App::get('config')->get('psrsearch_mailfrom'), 'Psrsearch Application');
        $msg->addPart($message, 'text/plain');
        $msg->setTo($to);
        $msg->setBcc("nkissebe@gmail.com","Nicholas J. Kisseberth");
        $msg->send();
    }
}
