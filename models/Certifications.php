<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Certifications
{
	static function member_summaries()
	{
		$db = Models\Database::getPsrsearchDBO();

		$sql = "SELECT	psrsearch_completed_certifications.member_id, 
				firstname,
				lastname,
				MAX(cert_id) as max_cert_id,
				MAX(case when cert_id=1 then score else 0 end) as cert1_score, 
				MAX(case when cert_id=2 then score else 0 end) as cert2_score,
				MAX(case when cert_id=3 then score else 0 end) as cert3_score,
				MAX(case when cert_id=4 then score else 0 end) as cert4_score,
				MAX(case when cert_id=5 then score else 0 end) as cert5_score,
				SUM(case when cert_id=1 then 1 else 0 end) as cert1_count,
				SUM(case when cert_id=2 then 1 else 0 end) as cert2_count,
				SUM(case when cert_id=3 then 1 else 0 end) as cert3_count,
				SUM(case when cert_id=4 then 1 else 0 end) as cert4_count,
				SUM(case when cert_id=5 then 1 else 0 end) as cert5_count
			FROM psrsearch_completed_certifications, psrsearch_members
			WHERE psrsearch_completed_certifications.member_id = psrsearch_members.member_id
			GROUP BY member_id";

                $db->setQuery($sql);

                return $db->loadAssocList();
        }
}
