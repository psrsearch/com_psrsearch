<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class PlotsTranche implements \ArrayAccess, \Countable
{
    var $tranche_id = NULL;
    var $member_id = NULL;
    var $survey_id = NULL;
    var $created = NULL;
    var $modified = NULL;
    var $data = NULL;
    var $current = NULL;
    var $count = 0;

    function __construct($member_id, $survey_id)
    {
        $this->tranche_id = NULL;
        $this->member_id = $member_id;
        $this->survey_id = $survey_id;
        $this->created = (new \DateTime())->format("c");
        $this->modified = (new \DateTime())->format("c");
        $this->data = array();
        $this->current = -1;
        $this->count = 0;
    }

    public static function getInstance($member_id, $survey_id)
    {
        $instance = new PlotsTranche($member_id, $survey_id);

        $result = $instance->load($member_id, $survey_id);

        return $result ? $instance : false;
    }

    function delete()
    {
        $db = Models\Database::getPsrsearchDBO();

        $sql = "DELETE FROM psrsearch_plots_tranche WHERE tranche_id=?";

        $db->prepare($sql)->bind(array($this->tranche_id));
        $db->execute();
    }

    function save()
    {
        $db = Models\Database::getPsrsearchDBO();
    
		$tranche = new \stdClass();

		$tranche->data = $this->data;
		$tranche->current = $this->current;
		$tranche->state = $this->valid() ? 0 : 1;

        $jsondata = json_encode($tranche);
    
        $sql = 'INSERT INTO psrsearch_plots_tranche (tranche_id, member_id, survey_id, created, modified, tranche) VALUE (NULL, ?, ?, NOW(), NOW(), ?) ' . 
                'ON DUPLICATE KEY UPDATE tranche=?, modified=NOW()';

        $db->prepare($sql)->bind( array($this->member_id, $this->survey_id, $jsondata, $jsondata) );

        $db->execute();  
    }

    function load($member_id, $survey_id)
    {
		$db = Models\Database::getPsrsearchDBO();

		$sql = 'SELECT * FROM psrsearch_plots_tranche WHERE member_id=? AND survey_id=?';

		$db->prepare($sql)->bind( array($member_id,$survey_id) );

		$result = $db->loadObject();

        if ($result)
		{
            $this->tranche_id = $result->tranche_id;
            $this->member_id = $result->member_id;
            $this->survey_id = $result->survey_id;
            $this->created = $result->created;
            $this->modified = $result->modified;
            $this->data = array();
            $this->current = -1;
            $this->count = 0;
    
    		$tranche = json_decode($result->tranche);

            if (isset($tranche->data) && is_array($tranche->data))
            {
                $this->data = $tranche->data;
                $this->count = count($this->data);
                $this->current = $tranche->current;
            }

            if (isset($tranche->state) && $tranche->state == 1)
            {
                $tranche->state = 0;
            }
            else if (isset($tranche->current))
            {
                if (($tranche->current < 0) || ($tranche->state != 0 && $tranche->current == 0))
                {
                    $this->current = -1;
                }
                else if (($tranche->current >= $this->count) || ($tranche->state != 0))
                {
                    $this->current = $this->count;
                }
                else
                {
                    $this->current = $tranche->current;
                }
            }

            return true;
        }

        return false;
	}

    function rewind()
    {
        $this->current = $this->count ? 0 : -1;
    }

    function offset($offset)
    {
        if ($offset !== null)
        {
            if ($offset < -1 || $offset > $this->count)
            {
                throw new \OutOfBoundsException('PlotsTranche offset out of range');
            }

            $this->current = $offset;
        }
    }

    function current($current = null)
    {
        return ($this->current < 0 || $this->current >= $this->count) ? NULL : $this->data[$this->current];
    }

    function key()
    {
        return ($this->current < 0 || $this->current >= $this->count) ? NULL : $this->current;
    }

    function next()
    {
        $this->current = ($this->current >= $this->count) ? $this->current : $this->current + 1;
    }

    function prev()
    {
        $this->current = ($this->current < 0) ? $this->current : $this->current - 1;
    }

    function end()
    {
        $this->current = $this->count ? $this->count - 1 : -1;
    }

    function eot()
    {
        return($this->current >= $this->count);
    }

    function bot()
    {
        return($this->current < 0);
    }

    function valid()
    {
        return ($this->current >= 0 && $this->current < $this->count);
    }

    #[\ReturnTypeWillChange]
    function count()
    {
        return $this->count;
    }

    function find($needle)
    {
        foreach($this->data as $key => $value)
        {
            if ($value == $needle)
            {
                return $key;
            }
        }

        return null;
    }

    public function serialize()
    {
    }

    public function unserialize($data)
    {
    }

    #[\ReturnTypeWillChange]
    public function offsetExists($offset)
    {
        return isset($this->data[$offset]);
    }

    #[\ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        return isset($this->data[$offset]) ? $this->data[$offset] : null;
    }

    #[\ReturnTypeWillChange]
    public function offsetSet($offset, $value)
    {
        if (is_null($offset))
        {
            $this->data[] = $value;
        }
        else if (isset($this->data[$offset]) || ($offset == $this->count))
        {
            $this->data[$offset] = $value;
        }
        else
        {
            throw new \OutOfBoundsException('PlotsTranche offset out of range');
        }

        $this->count = count($this->data);

        if ($this->current < 0 && $this->count > 0)
        {
            $this->current = 0;
        }
    }

    #[\ReturnTypeWillChange]
    public function offsetUnset($offset)
    {
        if (!isset($this->data[$offset]))
        {
            return;
        }

        unset($this->data[$offset]);

        $this->count = count($this->data);

        if ($this->current >= $offset)
        {
            $this->current--;
        }
    }
}
