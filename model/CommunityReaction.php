<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Lexten\Repository\CommunityReactionRepository;

#[Entity(database: 'DB1', table: 'lexten_community_reactions', repository: CommunityReactionRepository::class)]
#[Index(columns: ['post_id'], unique: true)]
#[Index(columns: ['user_id'], unique: true)]
class CommunityReaction implements AbstractEntity
{
    #[Column(type: 'primary')]
    private int $id;

    #[RefersTo(target: CommunityPost::class, innerKey: 'post_id')]
    private ?CommunityPost $post = null;

    #[Column(type: 'integer', name: 'reaction_id')]
    private int $reactionId;

    #[RefersTo(target: User::class, innerKey: 'user_id')]
    private ?User $user = null;

    #[Column(type: 'datetime', nullable: true)]
    private ?string $date = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function getReactionId(): int
    {
        return $this->reactionId;
    }

    public function getPost(): ?CommunityPost
    {
        return $this->post;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getDate(): \DateTime
    {
        if($this->date === null) return null;

        return new \DateTime($this->date);
    }

    public function setReactionId(int $reactionId): void
    {
        $this->reactionId = $reactionId;
    }

    public function setPost(CommunityPost $post): void
    {
        $this->post = $post;
    }

    public function setUser(User $user): void
    {
        $this->user = $user;
    }

    public function setDate(\DateTime $date): void
    {
        $this->date = $date->format('Y-m-d H:i:s');
    }
}