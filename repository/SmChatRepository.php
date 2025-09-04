<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\SmChat;

class SmChatRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, SmChat::class));
    }

    /**
     * Gets messages from chatlog
     * 
     * @param int $offset
     * @param int $limit
     * 
     * @return SmChat[]
     */

    public function getMessages(int $offset, int $limit): array
    {
        return $this->select()
                    ->orderBy('time', 'DESC')
                    ->limit($limit)
                    ->offset($offset)
                    ->fetchAll();
    }

    /**
     * Gets count of messages in chatlog
     * 
     * @return int
     */
    public function getMessagesCount(): int
    {
        return $this->select()->count();
    }
}