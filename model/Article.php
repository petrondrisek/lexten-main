<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Lexten\Repository\ArticleRepository;

#[Entity(database: 'DB1', table: 'lexten_articles', repository: ArticleRepository::class)]
#[Index(columns: ['title'])]
class Article implements AbstractEntity {
    #[Column(type: 'primary')]
    private int $id;

    #[Column(type: 'string(255)', name: 'slug')]
    private string $slug;

    #[Column(type: 'string(50)', name: 'title')]
    private string $title;

    #[Column(type: 'string(255)', name: 'image', nullable: true)]
    private ?string $image = null;

    #[Column(type: 'text', name: 'description', nullable: true)]
    private ?string $description = null;

    #[Column(type: 'text', name: 'content')]
    private string $content;

    #[Column(type: 'datetime', nullable: true)]
    private ?string $date = null;

    #[Column(type: 'boolean', name: 'published', default: 1)]
    private int $published = 1;

    #[RefersTo(target: User::class, nullable: true)]
    private ?User $author = null;

    #[Column(type: 'string(20)', name: 'views', default: 0)]
    private string $views;

    public function getId(): int {
        return $this->id;
    }

    public function getSlug(): string {
        return $this->slug;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getImage(): ?string {
        return $this->image;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function getContent(): string {
        return $this->content;
    }

    public function getDate(): \DateTime {
        return new \DateTime($this->date);
    }

    public function getPublished(): bool {
        return $this->published;
    }

    public function getAuthor(): ?User {
        return $this->author;
    }

    public function getViews(): string {
        return $this->views;
    }

    public function setSlug(string $slug): void {
        $this->slug = $slug;
    }

    public function setTitle(string $title): void {
        $this->title = $title;
    }

    public function setImage(?string $image): void {
        $this->image = $image;
    }

    public function setDescription(?string $description): void {
        $this->description = $description;
    }

    public function setContent(string $content): void {
        $this->content = $content;
    }

    public function setDate(\DateTime $date): void {
        $this->date = $date->format('Y-m-d H:i:s');
    }

    public function setPublished(bool $published): void {
        $this->published = $published;
    }

    public function setAuthor(?User $author): void {
        $this->author = $author;
    }

    public function setViews(string $views): void {
        $this->views = $views;
    }

}