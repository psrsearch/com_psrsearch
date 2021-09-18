<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

//include_once dirname(__DIR__) . DS . 'models' . DS . 'DatabaseException.php';

class Database
{
	/**
         * Return a psrsearch database object
         *
         * @return     mixed
         */
        public static function getPsrsearchDBO()
        {
                static $instance;

                if (!is_object($instance))
                {
                        $options['driver']   = App::get('config')->get('psrsearch_dbtype');
                        $options['host']     = App::get('config')->get('psrsearch_dbhost');
                        $options['port']     = App::get('config')->get('psrsearch_dbport');
                        $options['user']     = App::get('config')->get('psrsearch_dbuser');
                        $options['password'] = App::get('config')->get('psrsearch_dbpassword');
                        $options['database'] = App::get('config')->get('psrsearch_db');
                        $options['prefix']   = App::get('config')->get('psrsearch_dbprefix');

                        $instance = \Hubzero\Database\Driver::getInstance($options);

                        if ($instance instanceof Exception)
                        {
                            $instance = \App::get('db');
                        }
                }

                if ($instance instanceof Exception)
                {
                        return null;
                }

                return $instance;
        }

}

