<?php
namespace Components\Psrsearch\Api\Controllers;

use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Survey.php';

class Surveyv1_0 extends \Hubzero\Component\ApiController
{
        /**
         * List available surveys
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/survey
         * @return    string
         */
        public function listSurveysTask()
        {
		try
		{
			echo json_encode(Models\Survey::listSurveys());
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
		}
        }

        /**
         * List available Modified Julian Dates in :survey
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/survey/:survey
         * @return    string
         */
        public function listMJDsTask()
        {
                $survey = Request::getCmd('survey', null);

		if (empty($survey))
		{
			App:abort(400, 'Bad Request');
		}

		try
		{
			echo json_encode(Models\Survey::listMJDs($survey), true);
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
		}
        }

        /**
         * List available Coordinates in (:survey,:mjd)
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/survey/:survey/:mjd
         * @return    string
         */
        public function listCoordsTask()
        {
		$survey = Request::getCmd('survey', null);
		$mjd = Request::getInt('mjd', null);

		if (empty($survey) || empty($mjd))
		{
			App:abort(400, 'Bad Request');
		}

		try
		{
                	echo json_encode(Models\Survey::listCoords($survey, $mjd));
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
		}
        }

        /**
         * List available Candidates in (:survey,:mjd,:coord)
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/survey/:survey/:mjd/:coord
         * @return    string
         */
        public function listCandidatesTask()
        {
		$survey = Request::getCmd('survey', null);
		$mjd = Request::getInt('mjd', null);
		$coord = Request::getVar('coord', null);

		if (empty($survey) || empty($mjd) || empty($coord))
		{
			App:abort(400, 'Bad Request');
		}

		try
		{
                	echo json_encode(Models\Survey::listCandidates($survey, $mjd, $coord));
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
		}
        }

        /**
         * List available keys in (:survey,:mjd,:coord,:candidate)
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/survey/:survey/:mjd/:coord/:candidate
         * @return    string
         */
        public function listKeysTask()
        {
		$survey = Request::getCmd('survey', null);
		$mjd = Request::getInt('mjd', null);
		$coord = Request::getVar('coord', null);
	        $candidate = Request::getInt('candidate', null);

		if (empty($survey) || empty($mjd) || empty($coord) || empty($candidate))
		{
			App:abort(400, 'Bad Request');
		}

		try
		{
			echo json_encode(Models\Survey::listKeys($survey, $mjd, $coord, $candidate));
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
		}

	}

        /**
         * Get value of key from (:survey,:mjd,:coord,:candidate,:key)
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/survey/:survey/:mjd/:coord/:candidate/:key
         * @return    string
         */
        public function readKeyValueTask()
        {
		$survey = Request::getCmd('survey', null);
		$mjd = Request::getInt('mjd', null);
		$coord = Request::getVar('coord', null);
	        $candidate = Request::getInt('candidate', null);
	        $key = Request::getVar('key', null);
		$kv = Request::getBool('kv', false);
		$hm = Request::getBool('hm', false);

		if (empty($survey) || empty($mjd) || empty($coord) || empty($candidate) | empty($key))
		{
			App:abort(400, 'Bad Request');
		}

		try
		{
			$value = Models\Survey::readKeyValue($survey, $mjd, $coord, $candidate, $key);
                        
			if ($kv)
			{
				$data[$key] = $value;

				$this->send($data);
			}
			else if ($hm)
			{
				$newdata = array();

				for ($x = 0; $x <= 63; $x++) 
				{
					for ($y = 0; $y <= 63; $y++) 
					{
						$v['x'] = $x;
						$v['y'] = $y;
						$v['value'] = $value[64*$y+$x];
						$newdata[] = $v;
					}
				}

				$this->send($newdata);
			}
			else
			{
				$this->send($value);
			}
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
			else if ($e->getMessage() == 'File Error')
			{
				App::abort(500, 'Internal Error');
			}
		}
	}

        /**
         * Create :key,:value in (:survey,:mjd,:coord,:candidate)
         *
         * @apiMethod POST
         * @apiUri    /psrsearch/survey/:survey/:mjd/:coord/:candidate/:key
         * @return    string
         */
        public function createKeyValueTask()
        {
		$survey = Request::getCmd('survey', null);
		$mjd = Request::getInt('mjd', null);
		$coord = Request::getVar('coord', null);
	        $candidate = Request::getInt('candidate', null);
	        $key = Request::getVar('key', null);

		if (empty($survey) || empty($mjd) || empty($coord) || empty($candidate) | empty($key))
		{
			App::abort(400, 'Bad Request');
		}

		if (Request::header('Content-Type') != 'application/json')
		{
			App::abort(400, 'Bad Request');
		}

                $value = Request::getContent();

		try
		{	
			Models\Survey::createKeyValue($survey, $mjd, $coord, $candidate, $key, $value);
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Exists')
			{
				App::abort(403, 'Forbidden');
			}
			else if ($e->getMessage() == 'File Error')
			{
				App::abort(500, 'Internal Error');
			}
		}
		
        }

        /**
         * Delete :key,:value from (:survey,:mjd,:coord,:candidate)
         *
         * @apiMethod DELETE
         * @apiUri    /psrsearch/survey/:survey/:mjd/:coord/:candidate/:key
         * @return    string
         */
        public function deleteKeyValueTask()
        {
		$survey = Request::getCmd('survey', null);
		$mjd = Request::getInt('mjd', null);
		$coord = Request::getVar('coord', null);
	        $candidate = Request::getInt('candidate', null);
	        $key = Request::getVar('key', null);

		if (empty($survey) || empty($mjd) || empty($coord) || empty($candidate) | empty($key))
		{
			App:abort(400, 'Bad Request');
		}

		try
		{
			Models\Survey::deleteKeyValue($survey, $mjd, $coord, $candidate, $key);
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
			else if ($e->getMessage() == 'File Error')
			{
				App::abort(500, 'Internal Error');
			}
		}
		
        }

        /**
         * Update :key,:value in (:survey,:mjd,:coord,:candidate)
         *
         * @apiMethod PUT
         * @apiUri    /psrsearch/survey/:survey/:mjd/:coord/:candidate/:key
         * @return    string
         */
        public function updateKeyValueTask()
        {
		$survey = Request::getCmd('survey', null);
		$mjd = Request::getInt('mjd', null);
		$coord = Request::getVar('coord', null);
	        $candidate = Request::getInt('candidate', null);
	        $key = Request::getVar('key', null);

		if (empty($survey) || empty($mjd) || empty($coord) || empty($candidate) | empty($key))
		{
			App::abort(400, 'Bad Request');
		}

		if (Request::header('Content-Type') != 'application/json')
		{
			App::abort(400, 'Bad Request');
		}

                $value = Request::getContent();

		try
		{
			Models\Survey::updateKeyValue($survey, $mjd, $coord, $candidate, $key, $value);
		}
		catch(Models\SurveyException $e)
		{
			if ($e->getMessage() == 'Not Found')
			{
				App::abort(404, 'Not Found');
			}
			else if ($e->getMessage() == 'File Error')
			{
				App::abort(500, 'Internal Error');
			}
		}

        }
}

