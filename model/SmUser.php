<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Lexten\Repository\SmUserRepository;

#[Entity(database: 'DB2', table: 'lexten_server_users', repository: SmUserRepository::class)]
class SmUser implements AbstractEntity
{
    #[Column(type: 'primary')]
    private int $id;

    #[Column(type: 'string(32)')]
    private string $name;

    #[Column(type: 'text', name: 'knownas')]
    private string $knownAs;

    #[Column(type: 'string(32)')]
    private string $steamid;

    #[Column(type: 'text')]
    private string $ip;

    #[Column(type: 'string(20)', nullable: true)]
    private ?string $firstjoin = null;

    #[Column(type: 'string(20)', nullable: true)]
    private ?string $vip = null;

    #[Column(type: 'integer', name: 'fd_nr', default: 0)]
    private int $fdNr = 0;

    #[Column(type: 'integer', default: 0)]
    private int $fd = 0;

    #[Column(type: 'integer', name: 'ct_kills', default: 0)]
    private int $CtKills = 0;

    #[Column(type: 'integer', name: 'ct_kills_ns', default: 0)]
    private int $CtKillsNs = 0;

    #[Column(type: 'integer', name: 'ct_kills_hs', default: 0)]
    private int $CtKillsHs = 0;

    #[Column(type: 'integer', name: 'ct_deaths', default: 0)]
    private int $CtDeaths = 0;

    #[Column(type: 'integer', name: 't_kills', default: 0)]
    private int $TKills = 0;

    #[Column(type: 'integer', name: 't_kills_ns', default: 0)]
    private int $TKillsNs = 0;

    #[Column(type: 'integer', name: 't_kills_hs', default: 0)]
    private int $TKillsHs = 0;

    #[Column(type: 'integer', name: 't_deaths', default: 0)]
    private int $TDeaths = 0;

    #[Column(type: 'integer', name: 'bombs', default: 0)]
    private int $bombs = 0;

    #[Column(type: 'integer', name: 'lg_claims', default: 0)]
    private int $lgClaims = 0;

    #[Column(type: 'integer', name: 'pp_claims', default: 0)]
    private int $ppClaims = 0;

    #[Column(type: 'integer', name: 'warden_count', default: 0)]
    private int $wardenCount = 0;

    #[Column(type: 'integer', name: 'prest_wins', default: 0)]
    private int $prestWins = 0;

    #[Column(type: 'integer', name: 'oitc_wins', default: 0)]
    private int $oitcWins = 0;

    #[Column(type: 'integer', name: 'fd_count', default: 0)]
    private int $fdCount = 0;

    #[RefersTo(target: User::class, innerKey: 'accountid', outerKey: 'steamid')]
    private ?User $user = null;

    public function getSteamId(): string
    {
        return $this->steamid;
    }

    public function getKnownAs(): string
    {
        return $this->knownAs;
    }

    function getFirstJoin(): ?\DateTime
    {
        if ($this->firstjoin === null) return null;

        return new \DateTime()->setTimestamp((int) $this->firstjoin);
    }

    function getVip(): ?\DateTime
    {
        if ($this->vip === null) return null;

        return new \DateTime()->setTimestamp((int) $this->firstjoin);
    }

    function getFdNr(): int
    {
        return $this->fdNr;
    }

    function getFd(): int
    {
        return $this->fd;
    }

    function getCtKills(): int
    {
        return $this->CtKills;
    }

    function getCtKillsNs(): int
    {
        return $this->CtKillsNs;
    }

    function getCtKillsHs(): int
    {
        return $this->CtKillsHs;
    }

    function getCtDeaths(): int
    {
        return $this->CtDeaths;
    }

    function getTKills(): int
    {
        return $this->TKills;
    }

    function getTKillsNs(): int
    {
        return $this->TKillsNs;
    }

    function getTKillsHs(): int
    {
        return $this->TKillsHs;
    }

    function getTDeaths(): int
    {
        return $this->TDeaths;
    }

    function getBombs(): int
    {
        return $this->bombs;
    }

    function getLgClaims(): int
    {
        return $this->lgClaims;
    }

    function getPpClaims(): int
    {
        return $this->ppClaims;
    }

    function getWardenCount(): int
    {
        return $this->wardenCount;
    }

    function getPrestWins(): int
    {
        return $this->prestWins;
    }

    function getOitcWins(): int
    {
        return $this->oitcWins;
    }

    function getFdCount(): int
    {
        return $this->fdCount;
    }

}
