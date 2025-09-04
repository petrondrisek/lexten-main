<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Lexten\Repository\SmSessionRepository;

#[Entity(database: 'DB2', table: 'lexten_sm_session', repository: SmSessionRepository::class)]
#[Index(columns: ['accountid'])]
#[Index(columns: ['name'])]
class SmSession implements AbstractEntity
{
    #[Column(type: 'primary')]
    private int $id;

    #[RefersTo(target: User::class, innerKey: 'accountid', outerKey: 'steamid')]
    private ?User $user = null;

    #[Column(type: 'string', name: 'name', length: 255)]
    private string $username;

    #[Column(type: 'timestamp', nullable: true)]
    private ?string $start = null;

    #[Column(type: 'timestamp', nullable: true)]
    private ?string $end = null;
    
    #[Column(type: 'integer', name: 'connected', default: 0)]
    private int $playtime;

    public function getId(): int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getStart(): ?\DateTime
    {
        if ($this->start === null) return null;

        return new \DateTime()->setTimestamp($this->start);
    }

    public function getEnd(): ?\DateTime
    {
        if ($this->end === null) return null;

        return new \DateTime()->setTimestamp($this->end);
    }

    public function getPlaytime(): int
    {
        return $this->playtime;
    }
}