<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\Mapdata;

class MapdataRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, Mapdata::class));
    }

    /**
     * Get current map state, score for CT and T by database record.
     * 
     * @param string $map
     * 
     * @return array: array(awins_CT, awins_T)
     */
    public function getCurrentMapState(string $map) {
        //"SELECT awins_CT, awins_T FROM mapdata WHERE mapname=:map", [":map"=>$map]

        return [10, 5];
    }
}