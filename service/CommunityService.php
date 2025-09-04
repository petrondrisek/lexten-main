<?php
namespace Lexten\Service;

use Cycle\ORM\ORM;
use Lexten\Model\CommunitySection;
use Lexten\Model\CommunityPost;
use Lexten\Model\CommunityReaction;
use Lexten\Repository\CommunityPostRepository;
use Lexten\Repository\CommunityReactionRepository;
use Lexten\Repository\CommunitySectionRepository;

class CommunityService extends Service
{
    public function __construct(
        ORM $orm,
        private CommunitySectionRepository $sectionRepository,
        private CommunityPostRepository $postRepository,
        private CommunityReactionRepository $reactionRepository
    ) {
        parent::__construct($orm);
    }

    /**
     * Get section by id
     * 
     * @param int $id
     * 
     * @return ?CommunitySection
     */
    public function getSection(int $id): ?CommunitySection {
        return $this->sectionRepository->find($id);
    }

    /**
     * Get sections by parent category or all sections
     * 
     * @return Section[]
     */
    public function getSections() {
        $list = [];
        
        $sections = $this->sectionRepository->getSections(null);
        foreach ($sections as $section) {
            $sec = $this->sectionRepository->getSections($section->getId());
            foreach($sec as $i => $s) {
                $sec[$i] = ["section" => $s, "lastPost" => $this->postRepository->getLastPost(sectionId: $s->getId())];
            }

            $list[$section->getLabel()] = $sec;
        }

        return $list;
    }

    /**
     * Get topics
     * 
     * @param ?int $sectionId
     * 
     * @return CommunityPost[]
     */
    public function getTopics(?int $sectionId, int $offset, int $limit) {
        $topics = $this->postRepository->getTopics($sectionId, $offset, $limit);

        foreach($topics as $i => $topic) {
            $topics[$i] = [
                "topic" => $topic,
                "lastPost" => $this->getLastPost(topicId: $topic->getId())
            ];
        }

        return $topics;
    }

    /**
     * Get posts
     * 
     * @param ?int $id: if null then get all posts
     * @param int $offset
     * @param int $limit
     * @param bool $desc: default false
     * 
     * @return CommunityPost[]
     */
    public function getPosts(?int $id, int $offset, int $limit, bool $desc = false): array 
    {
        $list = [];

        $post = $id ? $this->postRepository->getTopic($id) : null;
        if($id && !$post) 
            throw new \Exception("Stránka nenalezena.");
        
        if($post) {
            $post = [
                "post" => $post,
                "userReaction" => LOGGED_USER != null ? $this->getUserReaction($post->getId(), LOGGED_USER->getId()) : null,
                "userPostsCount" => $this->getUserPostsCount($post->getAuthor()->getId())
            ];
        }

        $posts = $this->postRepository->getPosts($id, $limit, $offset, $desc);
        foreach($posts as $i => $p) {
            $posts[$i] = [
                "post" => $p,
                "userReaction" => LOGGED_USER != null ? $this->getUserReaction($p->getId(), LOGGED_USER->getId()) : null,
                "userPostsCount" => $this->getUserPostsCount($p->getAuthor()->getId())
            ];
        }

        $list = $id ? [$post, ...$posts] : $posts;

        return $list;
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
        return $this->postRepository->getUserPostsCount($userId);
    }

    /**
     * Add post
     * 
     * @param array $data
     * 
     * @return CommunityPost
     * @throws Exception: title too short, content too short, section not found, post is locked.
     */
    public function addPost(array $data): CommunityPost {
        // has parentOf = adding reply, otherwise new topic
        $this->requireData(
            isset($data["parentOf"]) ? ["parentOf", "content"] : ["title", "content", "section"], 
            $data
        );

        $post = new CommunityPost();

        // Check only if its added as new topic (no parentOf) - otherwise don't check title (automatic filling).
        if(strlen(trim(html_entity_decode($data['title'] ?? ''))) < 10 && !isset($data['parentOf'])) 
            throw new \Exception("Nadpis musí obsahovat minimálně 10 znaků.");
        $post->setTitle($data['title'] ?? '');

        if(strlen(trim(html_entity_decode($data['content'] ?? ''))) < 30) 
            throw new \Exception("Obsah musí obsahovat minimálně 30 znaků.");
        $post->setContent($data['content']);

        $post->setAuthor(LOGGED_USER);
        $post->setDate(new \DateTime("now"));

        // Reply
        if(isset($data['parentOf'])){
            $parentPost = $this->postRepository->find($data['parentOf']);
            $post->setTitle("Re: " . $parentPost->getTitle());

            if($parentPost !== null && ($parentPost->getLockedByUser() !== null || $parentPost->getDeletedByUser() !== null))
                throw new \Exception("K tomuto tématu nelze přidávat další komentáře."); 

            if($parentPost) 
                $post->setCommentOfPost($parentPost);

            $post->setSection($parentPost->getSection());
        }
        // Topic
        else {
            $section = $this->sectionRepository->find($data['section']);
            if(!$section) 
                throw new \Exception("Sekce nenalezena.");

            $post->setSection($section);
        }
        
        $this->saveEntity($post);
        return $post;
    }

    /**
     * Edit post
     *  
     * @param array $data
     * 
     * @return CommunityPost
     * @throws \Exception: Missing required data, Post not found, title too short, content too short, post is locked.
     */
    public function editPost(array $data): CommunityPost {
        $this->requireData(["id", "content"], $data);

        $post = $this->postRepository->find($data['id']);
        if(!$post) 
            throw new \Exception("Post nenalezen.");

        if(strlen(trim(html_entity_decode($data['content']))) < 30) 
            throw new \Exception("Obsah musí obsahovat minimálně 30 znaků.");

        $post->setContent($data['content']);
        $post->setEditedByUser(LOGGED_USER);
        $post->setUpdatedAt(new \DateTime("now"));

        if($post->getLockedByUser() || ($post->getCommentOfPost() && $post->getCommentOfPost()->getLockedByUser()))
            throw new \Exception("Téma je zavřené, není možné upravit jeho obsah.");
        
        $this->saveEntity($post);
        return $post;
    }
    
    /**
     * Get topics count in section
     * 
     * @param int $sectionId
     * 
     * @return int
     */
    public function getTopicsCount(int $sectionId): int {
        return $this->postRepository->getTopicsCount($sectionId);
    }

    /**
     * Get posts count in topic
     * 
     * @param int $topicId
     * 
     * @return int
     */
    public function getPostsCount(int $topicId): int {
        return $this->postRepository->getPostsCount($topicId);
    }

    /**
     * Gets last post either in section or topic.
     * 
     * Priority while passing arguments: sectionId > topicId
     * 
     * @param int $sectionId
     * @param int $topicId
     * 
     * @return ?CommunityPost
     */
    public function getLastPost(?int $sectionId = null, ?int $topicId = null): ?CommunityPost 
    {
        return $this->postRepository->getLastPost($sectionId, $topicId);
    }

    /**
     * Get user reaction
     * 
     * @param int $postId
     * @param int $userId
     * 
     * @return ?CommunityReaction
     */
    public function getUserReaction(int $postId, int $userId): ?CommunityReaction 
    {
        return $this->reactionRepository->getUserReaction($postId, $userId);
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
        return $this->reactionRepository->getUserReactionsCount($userId);
    }

    /**
     * Add user reaction
     * 
     * @param array $data: ["postId", "reactionId"]
     * 
     * @return ?CommunityReaction
     * @throws \Exception: Missing required data or post not found
     */
    public function addUserReaction(array $data): ?CommunityReaction
    {
        $this->requireData(["postId", "reactionId"], $data);

        $reaction = $this->getUserReaction($data['postId'], LOGGED_USER->getId());
        if(!$reaction){
            $reaction = new CommunityReaction();

            $post = $this->postRepository->find($data['postId']);
            if(!$post) 
                throw new \Exception("Téma nenalezeno.");
            $reaction->setPost($post);
            
            $reaction->setUser(LOGGED_USER);
        } else if($reaction->getReactionId() == $data['reactionId']) {
            $this->deleteEntity($reaction);    
            return null;
        }
        
        $reaction->setReactionId($data['reactionId']);
        
        $this->saveEntity($reaction);
        return $reaction;
    }

    /**
     * Lock topic
     * 
     * @param int $topicId
     * 
     * @return ?CommunityPost
     */
    public function lockTopic(int $topicId): ?CommunityPost
    {
        $topic = $this->postRepository->getTopic($topicId);
        if(!$topic) 
            throw new \Exception("Téma nenalezeno.");

        $topic->setLockedByUser($topic->getLockedByUser() ? null : LOGGED_USER);
        $this->saveEntity($topic);

        return $topic;
    }

    /**
     * Delete post
     * 
     * @param int $postId
     * 
     * @return ?CommunityPost
     */
    public function deletePost(int $postId): ?CommunityPost 
    {
        $post = $this->postRepository->find($postId);
        if(!$post) 
            throw new \Exception("Post nenalezen.");
        
        $post->setDeletedByUser(LOGGED_USER);
        $this->saveEntity($post);

        return $post;
    }

    /**
     * Get topic
     * 
     * @param int $topicId
     * 
     * @return ?CommunityPost
     */
    public function getTopic(int $topicId): ?CommunityPost 
    {
        return $this->postRepository->getTopic($topicId);
    }
}