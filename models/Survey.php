<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

include_once dirname(__DIR__) . DS . 'models' . DS . 'SurveyException.php';

class Survey
{
	static $surveypath = '/data/surveys';

	static function isVailidSurvey($str)
	{
		$validator = '/[A-Za-z0-9_\.\-]+/';
	}

	static function isValidMJD($str)
	{
		$validator = '/[0-9]+/';
	}

	static function isValidCoord($str)
	{
		$validator = '/J\d+\+\d+/';
	}

	static function isValidCandidate($str)
	{
		$validator = '/[0-9]+';

	}

	static function deleteKeyValueFile($survey, $mjd, $coord, $candidate)
	{
		/*
			Inputs are assumed to have passed isValidXXXX() validators
		*/

		$file = self::$surveypath . DS . $survey . DS . $mjd . DS . $coord . DS . $candidate . DS . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';
		$result = @unlink($file);

		$path = self::$surveypath . DS . $survey . DS . $mjd . DS . $coord . DS . $candidate;

		$result = @rmdir($path);

		$path = self::$surveypath . DS . $survey . DS . $mjd . DS . $coord;

		$result = @rmdir($path);

		$path = self::$surveypath . DS . $survey . DS . $mjd;

		$result = @rmdir($path);

		$path = self::$surveypath . DS . $survey;

		$result = @rmdir($path);

		return $result;

	}

	static function createKeyValueFile($survey, $mjd, $coord, $candidate)
	{
		/*
			Inputs are assumed to have passed isValidXXXX() validators
		*/
		
		$file = self::$surveypath . DS . $survey . DS . $mjd . DS . $coord . DS . $candidate . DS . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';

		if (is_file($file))
		{
			return true;
		}

		$path = self::$surveypath;

		if (!is_dir($path))
		{
			mkdir($path, 0750);
		}

		$path = $path . DS . $survey;

		if (!is_dir($path))
		{
			mkdir($path, 0750);
		}

		$path = $path . DS . $mjd;

		if (!is_dir($path))
		{
			mkdir($path, 0750);
		}

		$path = $path . DS . $coord;

		if (!is_dir($path))
		{
			mkdir($path, 0750);
		}

		$path = $path . DS . $candidate;

		if (!is_dir($path))
		{
			mkdir($path, 0750);
		}

		touch($file);

		return true;
	}

	/**
	 * Acquires a lock using flock, provide it a file stream, the 
	 * lock type, a timeout in microseconds, and a sleep_by in microseconds.
	 * PHP's flock does not currently have a timeout or queuing mechanism.
	 * So we have to hack a optimistic method of continuously sleeping 
	 * and retrying to acquire the lock until we reach a timeout.
	 * Doing this in microseconds is a good idea, as seconds are too 
	 * granular and can allow a new thread to cheat the queue.
	 * There's no actual queue of locks being implemented here, so 
	 * it is fundamentally non-deterministic when multiple threads 
	 * try to acquire a lock with a timeout.
	 * This means a possible failure is resource starvation.
	 * For example, if there's too many concurrent threads competing for 
	 * a lock, then this implementation may allow the second thread to be 
	 * starved and allow the third thread to acquire the lock.
	 * The trick here is in the combination of LOCK_NB and $blocking.
	 * The $blocking variable is assigned by reference, it returns 1 
	 * when the flock is blocked from acquiring a lock. With LOCK_NB 
	 * the flock returns immediately instead of waiting indefinitely.
	 * 
         * @author Roger Qiu <roger.qiu@polyhack.io>
	 * @param  resource $lockfile       Lock file resource that is opened.
	 * @param  constant $locktype       LOCK_EX or LOCK_SH
	 * @param  integer  $timeout_micro  In microseconds, where 1 second = 1,000,000 microseconds
	 * @param  float    $sleep_by_micro Microsecond sleep period, by default 0.01 of a second
	 * @return boolean
	 */

	static function flock_t($lockfile, $locktype, $timeout_micro, $sleep_by_micro = 10000) 
	{
		if (!is_resource($lockfile)) 
		{
			throw new \InvalidArgumentException ('The $lockfile was not a file resource or the resource was closed.');
		}

		if ($sleep_by_micro < 1) 
		{
			throw new \InvalidArgumentException ('The $sleep_by_micro cannot be less than 1, or else an infinite loop.');
		}

		if ($timeout_micro < 1) 
		{
			$locked = flock ($lockfile, $locktype | LOCK_NB);
		} 
		else 
		{
			$count_micro = 0;
			$locked = true;
			$blocking = false;

			while (!flock($lockfile, $locktype | LOCK_NB, $blocking)) 
			{
				if ($blocking AND (($count_micro += $sleep_by_micro) <= $timeout_micro)) 
				{
					usleep($sleep_by_micro);
				} 
				else 
				{
 					$locked = false;
					break;
 				}
			}
    		}

    		return $locked;

	}

        /**
         * List available surveys
         */
        static function listSurveys()
        {
		$path = self::$surveypath;

		$dirlist = @scandir($path,  SCANDIR_SORT_NONE);
	
		if ($dirlist === false)
		{
			throw New SurveyException("Not Found");
		}

		array_shift($dirlist);
		array_shift($dirlist);

                return $dirlist;
        }

        /**
         * List available Modified Julian Dates in :survey
         */
        static function listMJDs($survey)
        {
		$path = self::$surveypath . '/' . $survey;

		$dirlist = @scandir($path,  SCANDIR_SORT_NONE);
	
		if ($dirlist === false)
		{
			throw New SurveyException("Not Found");
		}

		array_shift($dirlist);
		array_shift($dirlist);

                return $dirlist;
        }

        /**
         * List available Coordinates in (:survey,:mjd)
         */
        static function listCoords($survey, $mjd)
        {
                $path = self::$surveypath . '/' . $survey . '/' . $mjd;

		$dirlist = @scandir($path,  SCANDIR_SORT_NONE);
	
		if ($dirlist === false)
		{
			throw New SurveyException("Not Found");
		}

		array_shift($dirlist);
		array_shift($dirlist);

                return $dirlist;
        }

        /**
         * List available Candidates in (:survey,:mjd,:coord)
         */
        static function listCandidates($survey, $mjd, $coord)
        {
                $path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord;

		$dirlist = @scandir($path,  SCANDIR_SORT_NONE);
	
		if ($dirlist === false)
		{
			throw New SurveyException("Not Found");
		}

		array_shift($dirlist);
		array_shift($dirlist);

                return $dirlist;
        }

	/**
 	*/

        static function findFile($survey, $mjd, $coord, $candidate)
	{
                $path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord . '/' . $candidate; 

                $file = $path . '/' . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';

		if (is_file($file))
		{
			return($file);
		}


		$path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord;


		if (!is_dir($path))
		{
			return false;
		}


		//search for *$candidate*.json  in path

		//if one result return it

		//if more than one result return false


                //$file = $path . '/' . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';
		// The 

	}

        /**
         * List available keys in (:survey,:mjd,:coord,:candidate)
         */
        static function listKeys($survey, $mjd, $coord, $candidate)
        {
                $path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord . '/' . $candidate; 

                $file = $path . '/' . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';

		$lock = fopen($file,"rb");

		flock($lock, LOCK_SH);

		$data = fread($lock, filesize($file));

		fclose($lock);

		if ($data === false)
		{
			throw New SurveyException("Not Found");
		}

		$kv = json_decode($data, true);

		return array_keys($kv);
	}

        /**
         * Get value of key from (:survey,:mjd,:coord,:candidate,:key)
         */
        static function readKeyValue($survey, $mjd, $coord, $candidate, $key)
        {
                $path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord . '/' . $candidate; 

                $file = $path . '/' . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';

		$lock = fopen($file,"rb");

		flock($lock, LOCK_SH);

		$data = fread($lock, filesize($file));

		fclose($lock);

		if ($data === false)
		{
			throw new SurveyException("Not Found");
		}

		$kv = json_decode($data, true);

		if ($key == '~all')
		{
			return $kv;
		}
		else
		{
			return $kv[$key];
		}
	}

        /**
         * Create :key,:value in (:survey,:mjd,:coord,:candidate)
         */
        static function createKeyValue($survey, $mjd, $coord, $candidate, $key, $value)
        {
                $path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord . '/' . $candidate; 

                $file = $path . '/' . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';

		$lock = fopen($file,"rb");

		flock($lock, LOCK_EX);

		$data = fread($lock, filesize($file));

		if ($data === false)
		{
			$data = "[]";
		}

		$kv = json_decode($data, true);

		if (array_key_exists($key,$kv))
		{
			fclose($lock);

			throw new SurveyException("Exists");
		}

		$kv[$key] = json_decode($value,true);

		createKeyValueFile($survey,$mjd,$coord,$candidate);

	        $result = fwrite($lock, json_encode($kv));

		fclose($lock);

		if ($result === false)
		{
			throw new SurveyException("File Error");
		}
        }

        /**
         * Delete :key,:value from (:survey,:mjd,:coord,:candidate)
         */
        static function deleteKeyValue($survey, $mjd, $coord, $candidate, $key)
        {
                $path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord . '/' . $candidate; 

                $file = $path . '/' . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';

		$lock = fopen($file,"rb");

		flock($lock, LOCK_EX);

		$data = fread($lock, filesize($file));

		if ($data === false)
		{
			$data = "[]";
		}

		$kv = json_decode($data, true);

		if (!array_key_exists($key, $kv))
		{
			fclose($lock);

			throw new SurveyException("Not Found");
		}

		unset($kv[$key]);

		$result = fwrite($lock, json_encode($kv));

		if ($result === false)
		{
			fclose($lock);

			throw new SurveyException("File Error");
		}

		if ($kv == array())
		{
			deleteKeyValueFile($survey, $mjd, $coord, $candidate);
		}

		fclose($lock);
        }

        /**
         * Update :key,:value in (:survey,:mjd,:coord,:candidate)
         */
        static function updateKeyValue($survey, $mjd, $coord, $candidate, $key, $value)
        {
                $path = self::$surveypath . '/' . $survey . '/' . $mjd . '/' . $coord . '/' . $candidate; 

                $file = $path . '/' . $survey . '_' . $mjd . '_' . $coord . '_' . $candidate . '.json';

		$lock = fopen($file,"rb");

		flock($lock, LOCK_EX);

		$data = fread($lock, filesize($file));

		if ($data === false)
		{
			$data = "[]";
		}

		$kv = json_decode($data, true);

		if (!array_key_exists($key, $kv))
		{
			fclose($lock);

			throw new SurveyException("Not Found");
		}

		$kv[$key] = $value;

		$result = fwrite($lock, json_encode($kv));

		fclose($lock);

		if ($result === false)
		{
			throw new SurveyException("File Error");
		}
        }




	/*
		The methods above are obsolete. Candidate naming is too simplistic.

		In practice the directory and filenames are arbitrary and could change
		The meta data for each file is loaded into the database and processes
		query the database to determine the plot they want and then will
		request that plot id from the api. The api simply looks up the directory
		and filename in the database and returns the data from the corresponding file.
	*/








}

