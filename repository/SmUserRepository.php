<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\SmUser;

class SmUserRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, SmUser::class));
    }

    public function getUsersCount(): int {
        return $this->select()->count();
    }
}