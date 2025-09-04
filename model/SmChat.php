<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Lexten\Repository\SmChatRepository;

#[Entity(database: 'DB2', table: 'lexten_sm_chat', repository: SmChatRepository::class)]
#[Index(columns: ['accountid'])]
#[Index(columns: ['map'])]
class SmChat implements AbstractEntity
{
    #[Column(type: 'primary')]
    private int $id;

    #[RefersTo(target: User::class, innerKey: 'accountid', outerKey: 'steamid')]
    private ?User $user = null;

    #[Column(type: 'timestamp', default: 'CURRENT_TIMESTAMP')]
    private string $time;

    #[Column(type: 'string', length: 32)]
    private string $map;

    #[Column(type: 'integer', default: 0)]
    private int $dead = 0;

    #[Column(type: 'integer', default: 0)]
    private int $team = 0;

    #[Column(type: 'integer', name: 'teamchat', default: 0)]
    private int $teamChat = 0;

    #[Column(type: 'integer', default: 0)]
    private int $shout = 0;

    #[Column(type: 'text')]
    private string $message;

    public function getId(): int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getMap(): string
    {
        return $this->map;
    }

    public function getTime(): string
    {
        return $this->time;
    }

    public function getDead(): int
    {
        return $this->dead;
    }

    public function getTeam(): int
    {
        return $this->team;
    }

    public function getTeamChat(): int
    {
        return $this->teamChat;
    }

    public function getShout(): int
    {
        return $this->shout;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}