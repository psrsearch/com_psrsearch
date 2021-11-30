<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Helpers;

use \Components\Psrsearch\Models;

include_once dirname(__DIR__) . DS . 'models' . DS . 'Usermap.php';
include_once dirname(__DIR__) . DS . 'models' . DS . 'Members.php';

class PsrsearchSession
{
	static private function base64url_encode($data)
	{
		return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
	}

	static function clear_certification_cookie()
	{
		setcookie('session', '', time() - 3600, '/');
	}

	static function set_certification_cookie()
	{
		$user = User::getInstance();

		$member_id = Models\Usermap::member_id( $user->get('id') );

		if ($member_id)
		{
			$member = Models\Members::member($member_id);
			$username = $member['user_name'];
			$member_type = $member['member_type'];
			$token = array(
				"username" => $username,
				"member_id" => $member_id,
				"basic_is_logged_in" => true
				);

			// payload
			$data_json = json_encode($token);
			$dataz = gzcompress($data_json);

			if (strlen($dataz) < (strlen($data_json) - 1))
			{
				$dataz64 = "." . self::base64url_encode($dataz);
			}
			else
			{
				$dataz64 = self::base64url_encode($data_json);
			}

			// Time
			$EPOCH = 1293840000; #2011/01/01
			$salt = "cookie-session";
			$secret_key = "xxx";
			$digest_method = "sha1";

			$timestamp = time() - $EPOCH;
			$timestamp_b = pack("L", $timestamp); #unpack("C*", $x);
			$timestamp64 = self::base64url_encode($timestamp_b);
			$payload = $dataz64 . "." . $timestamp64;
			$ctx = hash_init($digest_method, HASH_HMAC, $secret_key);
			hash_update($ctx, $salt);
			$derived_secret = hash_final($ctx, true);

			$signature = hash_hmac ($digest_method , $payload , $derived_secret, true);
			$signature64 = self::base64url_encode($signature);

			$session = $payload . "." . $signature64;
			setcookie("session",$session, 0, "/"); // @TODO a timed cookie might be better with a renewel on psrsearch app page loads via base controller
		}
	}
}
