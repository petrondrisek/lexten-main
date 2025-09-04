<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\HasOne;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Lexten\Repository\UserRepository;

#[Entity(role: 'user', database: 'DB1', table: 'lexten_users', repository: UserRepository::class)]
#[Index(columns: ['steamid'], unique: true)]
#[Index(columns: ['nick'], unique: true)]
#[Index(columns: ['group'])]
class User implements AbstractEntity
{
    #[Column(type: 'primary')]
    private int $id; 

    #[Column(type: 'string(32)', name: 'nick', unique: true)]
    private string $username;

    #[Column(type: 'string(255)', name: 'avatar')]
    private string $avatar;

    #[Column(type: 'string(255)', name: 'avatarmedium')]
    private string $avatarmedium;

    #[Column(type: 'string(255)', name: 'avatarfull')]
    private string $avatarfull;

    #[Column(type: 'string(20)', name: 'steamid', unique: true)]
    private string $steamid;

    #[Column(type: 'string(255)', name: 'profileid', unique: true)]
    private string $steamProfileId;

    #[Column(type: 'boolean', name: 'activated', default: false)]
    private int $activate = 0;

    #[Column(type: 'boolean', name: 'immunity', default: false)]
    private int $hasImmunity = 0;

    #[Column(type: 'string(50)', name: 'discord', nullable: true)]
    private ?string $discordTag = null;

    #[Column(type: 'string(20)', name: 'discord_id', nullable: true)]
    private ?string $discordId = null;

    #[Column(type: 'text', name: 'ip', nullable: true)]
    private ?string $ip = null;

    #[Column(type: 'integer', name: 'group', default: 0)]
    private int $userGroup = 0;

    #[Column(type: 'text', name: 'admintext')]
    private string $adminTeamPageText = 'Uživatel zatím nedodal obsah';

    #[Column(type: 'text', name: 'administrace')]
    private string $adminCategoriesAccess = '-';

    #[Column(type: 'datetime', nullable: true)]
    private ?string $firstjoin = null;

    #[Column(type: 'datetime', nullable: true)]
    private ?string $lastjoin = null;

    #[HasOne(target: SmUser::class, innerKey: 'steamid', outerKey: 'accountid', nullable: true)]
    private ?SmUser $smUser = null;

    #[HasOne(target: SmPlaytime::class, innerKey: 'steamid', outerKey: 'accountid', nullable: true)]
    private ?SmPlaytime $smPlaytime = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getAvatar(): string
    {
        return $this->avatar;
    }

    public function getAvatarMedium(): string
    {
        return $this->avatarmedium;
    }

    public function getAvatarFull(): string
    {
        return $this->avatarfull;
    }

    public function getSteamId(): string
    {
        return $this->steamid;
    }

    public function getSteamProfileId(): string
    {
        return $this->steamProfileId;
    }

    public function getActivated(): bool
    {
        return $this->activated;
    }

    public function getHasImmunity(): bool
    {
        return $this->hasImmunity;
    }

    public function getDiscordTag(): ?string
    {
        return $this->discordTag;
    }

    public function getDiscordId(): ?string
    {
        return $this->discordId;
    }

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function getGroup(): int
    {
        return $this->userGroup;
    }

    public function getAdminTeamPageText(): string
    {
        return $this->adminTeamPageText;
    }

    public function getAdminCategoriesAccess(): string
    {
        return $this->adminCategoriesAccess;
    }

    public function getFirstjoin(): ?\DateTime
    {
        if($this->firstjoin === null) return null; 
        
        return new \DateTime($this->firstjoin);
    }

    public function getLastjoin(): ?\DateTime
    {
        if($this->lastjoin === null) return null; 
        
        return new \DateTime($this->lastjoin);
    }

    public function getSmUser(): ?SmUser
    {
        return $this->smUser;
    }

    public function getSmPlaytime(): ?SmPlaytime
    {
        return $this->smPlaytime;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function setAvatar(string $avatar): void
    {
        $this->avatar = $avatar;
    }

    public function setAvatarMedium(string $avatarmedium): void
    {
        $this->avatarmedium = $avatarmedium;
    }

    public function setAvatarFull(string $avatarfull): void
    {
        $this->avatarfull = $avatarfull;
    }

    public function setSteamId(string $steamid): void
    {
        $this->steamid = $steamid;
    }

    public function setSteamProfileId(string $steamProfileId): void
    {
        $this->steamProfileId = $steamProfileId;
    }

    public function setActivated(bool $activated): void
    {
        $this->activated = $activated;
    }

    public function setHasImmunity(bool $hasImmunity): void
    {
        $this->hasImmunity = $hasImmunity;
    }

    public function setDiscordTag(?string $discordTag): void
    {
        $this->discordTag = $discordTag;
    }

    public function setDiscordId(?string $discordId): void
    {
        $this->discordId = $discordId;
    }

    public function setIp(?string $ip): void
    {
        $this->ip = $ip;
    }

    public function setGroup(int $userGroup): void
    {
        $this->userGroup = $userGroup;
    }

    public function setAdminTeamPageText(string $adminTeamPageText): void
    {
        $this->adminTeamPageText = $adminTeamPageText;
    }

    public function setAdminCategoriesAccess(string $adminCategoriesAccess): void
    {
        $this->adminCategoriesAccess = $adminCategoriesAccess;
    }

    public function setFirstjoin(?\DateTime $firstjoin): void
    {
        $this->firstjoin = $firstjoin->format('Y-m-d H:i:s');
    }

    public function setLastjoin(?\DateTime $lastjoin): void
    {
        $this->lastjoin = $lastjoin->format('Y-m-d H:i:s');
    }

    public function toArray(): array
    {
        $stats = [];

        $stats = [...$stats, [
            "accountId" => $this->steamid,
            "username" => $this->username,
            "avatar" => $this->avatar,
        ]];

        return $stats;
    }

}