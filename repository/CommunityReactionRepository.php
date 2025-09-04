<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\CommunityReaction;

class CommunityReactionRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, CommunityReaction::class));
    }

    /**
     * Get user reaction on post
     * 
     * @param int $postId
     * @param int $userId
     * 
     * @return ?CommunityReaction
     */
    public function getUserReaction(int $postId, int $userId): ?CommunityReaction 
    {
        return $this->findOne(['post_id' => $postId, 'user_id' => $userId]);
    }

    /**
     * Get user reactions count
     * 
     * @param int $userId
     * 
     * @return int
     */
    public function getUserReactionsCount(int $userId): int
    {
        return $this->select()->where(['user_id' => $userId])->count();
    }
}