<?php
namespace Components\Psrsearch\Api\Controllers;

class Pssv1_0 extends \Hubzero\Component\ApiController
{
	/**
	 * List available surveys
	 *
	 * @apiMethod GET
	 * @apiUri    /psrsearch/survey
	 * @return    string
	 */
	public function searchTask()
	{
		if (!$this->member_id)
		{
				App::abort(403, 'Forbidden');
		}

		if (Request::getMethod() != 'GET')
		{
				App::abort(404, 'Not Found');
		}

		$ra = Request::getVar('ra',null);
		$dec = Request::getVar('dec',null);
		$radius = Request::getVar('radius',null);
		$dm = Request::getVar('dm',null);
		$dmtol = Request::getVar('dmtol',null);

		if (!$ra || !$dec || !$radius || !$dm || !$dmtol)
		{
			App::abort(404, 'Not Found');
		}

		$client = new \GuzzleHttp\Client();

		try
		{
			$res = $client->request('GET', 'https://pulsar.cgca-hub.org/api', 
				[ 'query' => ['type' => 'search', 'ra' => $ra, 'dec' => $dec, 'radius' => $radius, 'dm' => $dm, 'dmtol' => $dmtol] ]);
		}
		catch (\GuzzleHttp\Exception\BadResponseException $e) {
			Log::debug("Exception " . var_export($e, true));
			$this->send( $e->getResponse()->getBody()->getContents() );
			exit();
		}
		catch (ClientException $e)
		{
			Log:Debug("Exception " . var_export($e, true));
		}
		
		Log::debug("After request");
		$body = $res->getBody();

		$body = str_replace('NaN', 'null',$body);
		echo $body; exit();
		$this->send(json_decode($body));
	}
}
