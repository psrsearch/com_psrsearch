<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Astronomers
{
        static function activate($astro_id)
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql="UPDATE psrsearch_members, psrsearch_astronomers SET psrsearch_members.activated=1 WHERE psrsearch_members.member_id=psrsearch_astronomers.member_id AND psrsearch_astronomers.astro_id=?";

                $db->prepare($sql)->bind( array($astro_id));

                $db->execute();

                return;
        }

        static function inactivate($astro_id)
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql="UPDATE psrsearch_members, psrsearch_astronomers SET psrsearch_members.activated=0 WHERE psrsearch_members.member_id=psrsearch_astronomers.member_id AND psrsearch_astronomers.astro_id=?";
                
                $db->prepare($sql)->bind( array($astro_id));

                $db->execute();

                return;
        }

        static function inactivated()
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql="SELECT psrsearch_astronomers.astro_id, psrsearch_members.firstname, psrsearch_members.lastname FROM psrsearch_astronomers, psrsearch_members WHERE psrsearch_members.member_id=psrsearch_astronomers.member_id AND psrsearch_members.activated=0 ORDER BY psrsearch_members.lastname";

                $db->setQuery($sql);

                return $db->loadAssocList();
        }

        static function activated()
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql="SELECT psrsearch_astronomers.astro_id, psrsearch_members.firstname, psrsearch_members.lastname FROM psrsearch_astronomers, psrsearch_members WHERE psrsearch_members.member_id=psrsearch_astronomers.member_id AND psrsearch_members.activated=1 ORDER BY psrsearch_members.lastname";

                $db->setQuery($sql);

                return $db->loadAssocList();
        }

	static function member_id($astro_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT m.member_id FROM psrsearch_members AS m, psrsearch_astronomers AS a WHERE m.member_id = a.member_id AND a.astro_id=? LIMIT 1";

                $db->prepare($sql)->bind( array($astro_id));

                return $db->loadResult();
	}

	static function astro_id($member_id)
	{
		$db = Models\Database::getPsrsearchDBO();

                $sql = "SELECT astro_id FROM psrsearch_astronomers WHERE member_id = ?";

                $db->prepare($sql)->bind( array($member_id));

                return $db->loadResult();
	}

        static function create($member_id)
        {
                $db = Models\Database::getPsrsearchDBO();

                $sql = "INSERT INTO psrsearch_astronomers (astro_id, member_id)  VALUE (NULL, ?)";

                $db->prepare($sql)->bind( array($member_id) );

                $db->execute();

                $id = $db->insertid();

                if ($id < 1)
                {
                        return false;
                }

                return $id;
        }
}
