<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\SmSession;

class SmSessionRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, SmSession::class));
    }

    /**
     * Get sessions
     * 
     * @param int $steamId
     * 
     * @return SmSession[]
     */
    public function getSessions(int $steamId, int $limit, int $offset): array
    {
        return $this->select()
                    ->where(["accountid" => $steamId])
                    ->orderBy(["id" => "DESC"])
                    ->limit($limit)
                    ->offset($offset)
                    ->fetchAll();
    }

    /**
     * Get session count
     * 
     * @param int $steamId
     * 
     * @return int
     */
    public function getSessionCount(int $steamId): int
    {
        return $this->select()
                    ->where(["accountid" => $steamId])
                    ->count();
    }
}