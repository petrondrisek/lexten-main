<?php 
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\BelongsTo;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Lexten\Repository\CommunityPostRepository;

#[Entity(database: 'DB1', table: 'lexten_community_posts', repository: CommunityPostRepository::class)]
#[Index(name: 'title', columns: ['title'])]
#[Index(name: 'section_id', columns: ['section_id'])]
#[Index(name: 'author_id', columns: ['author_id'])]
class CommunityPost implements AbstractEntity
{
    #[Column(type: 'primary')]
    private int $id;

    #[BelongsTo(target: CommunitySection::class)]
    private CommunitySection $section;

    #[RefersTo(target: CommunityPost::class, nullable: true)]
    private ?CommunityPost $commentOfPost = null;

    #[RefersTo(target: User::class)]
    private User $author;

    #[Column(type: 'string', length: 255)]
    private string $title;

    #[Column(type: 'text')]
    private string $content;

     #[Column(type: 'datetime', nullable: true)]
    private ?string $date = null;

    #[RefersTo(target: User::class, nullable: true)]
    private ?User $deletedByUser = null;

    #[RefersTo(target: User::class, nullable: true)]
    private ?User $lockedByUser = null;

    #[Column(type: 'boolean', name: 'is_pinned', default: 0)]
    private int $isPinned = 0;

    #[RefersTo(target: User::class, nullable: true)]
    private ?User $editedByUser = null;

    #[Column(type: 'datetime', nullable: true)]
    private ?string $updatedAt = null;

    #[HasMany(target: CommunityReaction::class, innerKey: 'id', outerKey: 'post_id')]
    private array $reactions = [];

    public function getId(): int
    {
        return $this->id;
    }

    public function getSection(): CommunitySection
    {
        return $this->section;
    }

    public function getCommentOfPost(): ?CommunityPost
    {
        return $this->commentOfPost;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getDate(): ?\DateTime
    {
        if($this->date === null) return null;

        return new \DateTime($this->date);
    }

    public function getDeletedByUser(): ?User
    {
        return $this->deletedByUser;
    }

    public function getLockedByUser(): ?User
    {
        return $this->lockedByUser;
    }

    public function getIsPinned(): bool
    {
        return $this->isPinned === 1;
    }

    public function getEditedByUser(): ?User
    {
        return $this->editedByUser;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        if($this->updatedAt === null) return null;

        return new \DateTime($this->updatedAt);
    }

    public function getReactions(): array
    {
        return $this->reactions;
    }

    public function setSection(CommunitySection $section): void
    {
        $this->section = $section;
    }

    public function setCommentOfPost(CommunityPost $commentOfPost): void
    {
        $this->commentOfPost = $commentOfPost;
    }

    public function setAuthor(User $author): void
    {
        $this->author = $author;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function setDate(\DateTime $date): void
    {
        $this->date = $date->format('Y-m-d H:i:s');
    }

    public function setDeletedByUser(User $deletedByUser): void
    {
        $this->deletedByUser = $deletedByUser;
    }

    public function setLockedByUser(?User $lockedByUser): void
    {
        $this->lockedByUser = $lockedByUser;
    }

    public function setIsPinned(bool $isPinned): void
    {
        $this->isPinned = $isPinned ? 1 : 0;
    }

    public function setEditedByUser(User $editedByUser): void
    {
        $this->editedByUser = $editedByUser;
    }

    public function setUpdatedAt(\DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt->format('Y-m-d H:i:s');
    }

}