<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\CommunityPost;

class CommunityPostRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, CommunityPost::class));
    }

    /**
     * Get post by id
     * 
     * @param int $id
     * 
     * @return ?CommunityPost
     */
    public function find(int $id): ?CommunityPost
    {
        return $this->findOne(['id' => $id, 'deletedByUser_id' => null]);
    }

    /**
     * Get topic by id
     * 
     * @param int $id
     * 
     * @return ?CommunityPost
     */
    public function getTopic(int $id): ?CommunityPost
    {
        return $this->findOne(['id' => $id, 'commentOfPost_id' => null, 'deletedByUser_id' => null]);
    }

    /**
     * Get topics
     * 
     * @param ?int $sectionId
     * 
     * @return CommunityPost[]
     */
    public function getTopics(?int $sectionId, int $offset, int $limit): array 
    {
        $topics = [];

        $topics = $this->select();

        if($sectionId)
            $topics = $topics->where(['section_id' => $sectionId]);

        return $topics->andWhere(['commentOfPost_id' => null, 'deletedByUser_id' => null])
                    ->orderBy('id', 'DESC')
                    ->limit($limit)
                    ->offset($offset)
                    ->fetchAll();
    }

    /**
     * Get topics count in section
     * 
     * @param int $sectionId
     * 
     * @return int
     */
    public function getTopicsCount(int $sectionId): int {
        return $this->select()->where(['section_id' => $sectionId, 'commentOfPost_id' => null, 'deletedByUser_id' => null])->count();
    }

    /**
     * Get posts
     * 
     * @param ?int $id: if null then get all posts
     * @param int $limit
     * @param int $offset
     * 
     * @return CommunityPost[]
     */
    public function getPosts(?int $id, int $limit, int $offset, bool $desc = false): array
    {
        return $this->select()
                    ->where($id ? ['commentOfPost_id' => $id, 'deletedByUser_id' => null] : ['deletedByUser_id' => null])
                    ->load('reactions')
                    ->limit($limit)
                    ->offset($offset)
                    ->orderBy('id', $desc ? 'DESC' : 'ASC')
                    ->fetchAll();
    }

    /**
     * Get posts count in topic
     * 
     * @param int $topicId
     * 
     * @return int
     */
    public function getPostsCount(int $topicId): int {
        return $this->select()->where(['commentOfPost_id' => $topicId, 'deletedByUser_id' => null])->count();
    }

    /**
     * Get user posts count
     * 
     * @param int $userId
     * 
     * @return int
     */
    public function getUserPostsCount(int $userId): int
    {
        return $this->select()->where(['author_id' => $userId, 'deletedByUser_id' => null])->count();
    }

    /**
     * Get last post either in section or topic.
     * 
     * Priority while passing arguments: sectionId > topicId
     * 
     * @param ?int $sectionId
     * @param ?int $topicId
     * 
     * @return ?CommunityPost
     */
    public function getLastPost(?int $sectionId = null, ?int $topicId = null): ?CommunityPost 
    {
        $post = null;
        if($sectionId !== null)
            $post = $this->select()->where(['section_id' => $sectionId, 'deletedByUser_id' => null])->orderBy('id', 'DESC')->fetchOne();
        
        else if($topicId !== null)
            $post = $this->select()->where(['commentOfPost_id' => $topicId, 'deletedByUser_id' => null])->orderBy('id', 'DESC')->fetchOne();
        
        if($post && $post->getCommentOfPost() && $post->getCommentOfPost()->getDeletedByUser())
            $post = null;

        return $post;
    }
}