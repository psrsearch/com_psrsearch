<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Helpers;

class PsrsearchLog
{
    private static $logger = null;

    private static function init()
    {
        $config = Component::params('com_psrsearch');

        $logfile = $config->get('logfile');

        self::$logger = new \Hubzero\Log\Writer(new \Monolog\Logger(\Config::get('application_env')), \Event::getRoot());
        self::$logger->useFiles($logfile, 'debug', "%datetime% %level_name% %message%\n", "Y-m-d\TH:i:s.uP", 0640);
    }

    /**
     * Writes the log statment out
     *
     * @return  void
     * @since   2.3.0
     **/
    public static function info($statement)
    {
        if (self::$logger == null)
        {
            self::init();
        }

        self::$logger->info($statement);
    }

    /**
     * Writes the log statment out
     *
     * @return  void
     * @since   2.3.0
     **/
    public static function debug($statement)
    {
        if (self::$logger == null)
        {
            self::init();
        }

        self::$logger->debug($statement);
    }

}
