<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

class Database
{
	/**
	 * Cached DBO. Class-property (not function-static) so setTestOverride/reset
	 * can invalidate it between tests.
	 *
	 * @var  \Hubzero\Database\Driver|null
	 */
	private static $instance = null;

	/**
	 * Test-only connection override. When non-null, getPsrsearchDBO() uses these
	 * options instead of the App container's config keys. Set by the PHPUnit
	 * bootstrap; NEVER used in production.
	 *
	 * @var  array|null
	 */
	private static $override = null;

	/**
	 * Return a psrsearch database object
	 *
	 * @return  \Hubzero\Database\Driver|null
	 */
	public static function getPsrsearchDBO()
	{
		if (!is_object(self::$instance))
		{
			if (self::$override !== null)
			{
				$options = self::$override;
			}
			else
			{
				$options['driver']   = \App::get('config')->get('psrsearch_dbtype');
				$options['host']     = \App::get('config')->get('psrsearch_dbhost');
				$options['port']     = \App::get('config')->get('psrsearch_dbport');
				$options['user']     = \App::get('config')->get('psrsearch_dbuser');
				$options['password'] = \App::get('config')->get('psrsearch_dbpassword');
				$options['database'] = \App::get('config')->get('psrsearch_db');
				$options['prefix']   = \App::get('config')->get('psrsearch_dbprefix');
			}

			self::$instance = \Hubzero\Database\Driver::getInstance($options);

			if (self::$instance instanceof \Exception)
			{
				// Production fallback: use the CMS's default DB. In tests
				// $override is set so this branch is never entered.
				self::$instance = \App::get('db');
			}
		}

		if (self::$instance instanceof \Exception)
		{
			return null;
		}

		return self::$instance;
	}

	/**
	 * Inject a connection override (PHPUnit only).
	 *
	 * @param   array  $options  Driver options: driver, host, user, password,
	 *                           database, prefix, (optional) port.
	 * @return  void
	 */
	public static function setTestOverride(array $options)
	{
		self::$override = $options;
		self::$instance = null;   // force reconnect on next getPsrsearchDBO()
	}

	/**
	 * Reset the cached DBO and clear any test override. Call between tests that
	 * need a fresh connection, or at the end of a suite to restore normalcy.
	 *
	 * @return  void
	 */
	public static function reset()
	{
		self::$instance = null;
		self::$override = null;
	}
}
