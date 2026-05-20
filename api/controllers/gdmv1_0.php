<?php
namespace Components\Psrsearch\Api\Controllers;

include_once 'base.php';

class Gdmv1_0 extends Base
{
        /**
         * List available surveys
         *
         * @apiMethod GET
         * @apiUri    /psrsearch/survey
         * @return    string
         */
        public function computeTask()
        {
			if (!$this->member_id)
			{
				throw new \Exception('Unauthorized', 401);
			}
	
			if (Request::getMethod() != 'GET')
			{
				throw new \Exception('Method Not Allowed', 405);
			}

			$ra = Request::getVar('ra', null);
			$dec = Request::getVar('dec', null);
			$dm = Request::getVar('dm', null);
			$dmmodel = Request::getVar('dmmodel', null);

	
			if (!$ra || !$dec || !$dm || !$dmmodel)
			{
				throw new \Exception('Not Found', 404);
			}

			$client = new \GuzzleHttp\Client();

			try
			{
				$res = $client->request('GET', 'https://pulsar.cgca-hub.org/api', 
					[ 'query' => ['type' => 'compute', 'ra' => $ra, 'dec' => $dec, 'dm' => $dm, 'dmmodel' => $dmmodel] ]);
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

			$result = json_decode($res->getBody());
			
			$this->send($result);
        }
}
