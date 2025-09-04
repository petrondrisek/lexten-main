<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\SmPlaytime;

class SmPlaytimeRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, SmPlaytime::class));
    }
}