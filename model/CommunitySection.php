<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Lexten\Repository\CommunitySectionRepository;

#[Entity(database: 'DB1', table: 'lexten_community_sections', repository: CommunitySectionRepository::class)]
class CommunitySection
{
    #[Column(type: 'primary')]
    private int $id;

    #[RefersTo(target: CommunitySection::class, nullable: true)]
    private ?CommunitySection $belongsToCategory = null;

    #[Column(type: 'enum(icon,url)', name: 'icon_type', default: 'icon')]
    private string $iconType = 'icon';

    #[Column(type: 'string')]
    private string $icon;

    #[Column(type: 'string')]
    private string $label;

    #[Column(type: 'string(255)', nullable: true)]
    private ?string $description = null;

    #[Column(type: 'json', nullable: true)]
    private ?string $isAllowedToCreatePost = '[0]';

    #[Column(type: 'json', nullable: true)]
    private ?string $isAllowedToReplyPost = '[0]';

    #[Column(type: 'json', nullable: true)]
    private ?string $isAllowedToModerate = '[1, 2]';

    public function getId(): int
    {
        return $this->id;
    }

    public function getBelongsToCategory(): ?CommunitySection
    {
        return $this->belongsToCategory;
    }

    public function getIconType(): string
    {
        return $this->iconType;
    }

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIsAllowedToCreatePost(): ?array
    {
        if($this->isAllowedToCreatePost === null) 
            return null;

        return json_decode($this->isAllowedToCreatePost, false);
    }

    public function getIsAllowedToReplyPost(): ?array
    {
        if($this->isAllowedToReplyPost === null) 
            return null;

        return json_decode($this->isAllowedToReplyPost, false);
    }

    public function getIsAllowedToModerate(): ?array
    {
        if($this->isAllowedToModerate === null) 
            return null;

        return json_decode($this->isAllowedToModerate, false);
    }

    public function setBelongsToCategory(CommunitySection $belongsToCategory): void
    {
        $this->belongsToCategory = $belongsToCategory;
    }

    public function setIconType(string $iconType): void
    {
        if($iconType !== 'icon' && $iconType !== 'url') {
            throw new \InvalidArgumentException('Icon type must be icon or url');
        }

        $this->iconType = $iconType;
    }

    public function setIcon(string $icon): void
    {
        $this->icon = $icon;
    }

    public function setLabel(string $label): void
    {
        $this->label = $label;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setIsAllowedToCreatePost(?array $isAllowedToCreatePost): void
    {
        if($isAllowedToCreatePost !== null) {
            $isAllowedToCreatePost = json_encode($isAllowedToCreatePost);
        }

        $this->isAllowedToCreatePost = $isAllowedToCreatePost;
    }

    public function setIsAllowedToReplyPost(?array $isAllowedToReplyPost): void
    {
        if($isAllowedToReplyPost !== null) {
            $isAllowedToReplyPost = json_encode($isAllowedToReplyPost);
        }

        $this->isAllowedToReplyPost = $isAllowedToReplyPost;
    }

    public function setIsAllowedToModerate(?array $isAllowedToModerate): void
    {
        if($isAllowedToModerate !== null) {
            $isAllowedToModerate = json_encode($isAllowedToModerate);
        }

        $this->isAllowedToModerate = $isAllowedToModerate;
    }

}