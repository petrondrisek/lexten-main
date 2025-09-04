<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Lexten\Repository\SmPlaytimeRepository;

#[Entity(database: 'DB2', table: 'lexten_sm_playtime', repository: SmPlaytimeRepository::class)]
#[Index(columns: ['accountid'])]
class SmPlaytime implements AbstractEntity
{
    #[Column(type: 'primary')]
    private int $id;
    
    #[RefersTo(target: User::class, innerKey: 'accountid', outerKey: 'steamid')]
    private ?User $user = null;
    
    #[Column(type: 'string(20)', nullable: true)]
    private ?string $lastaccountuse;

    #[Column(type: 'bigInteger', default: 0)]
    private string $t;

    #[Column(type: 'bigInteger', default: 0)]
    private string $ct;

    #[Column(type: 'bigInteger', default: 0)]
    private string $spec;

    #[Column(type: 'bigInteger', default: 0)]
    private string $unassigned;

    #[Column(type: 'bigInteger', default: 0)]
    private string $warden;

    #[Column(type: 'bigInteger', default: 0)]
    private string $freeday;

    #[Column(type: 'bigInteger', default: 0)]
    private string $rebel;

    #[Column(type: 'bigInteger', default: 0)]
    private string $warmup;

    #[Column(type: 'bigInteger', default: 0)]
    private string $clantag;

    #[Column(type: 'bigInteger', default: 0)]
    private string $alive;

    #[Column(type: 'bigInteger', default: 0)]
    private string $dead;

    public function getLastAccountUse(): ?\DateTime
    {
        if($this->lastaccountuse === null) {
            return null;
        }
        
        return new \DateTime()->setTimestamp((int) $this->lastaccountuse);
    }

    public function getT(): int
    {
        return (int) $this->t;
    }

    public function getCt(): int
    {
        return (int) $this->ct;
    }

    public function getSpec(): int
    {
        return (int) $this->spec;
    }

    public function getUnassigned(): int
    {
        return (int) $this->unassigned;
    }

    public function getWarden(): int
    {
        return (int) $this->warden;
    }

    public function getFreeday(): int
    {
        return (int) $this->freeday;
    }

    public function getRebel(): int
    {
        return (int) $this->rebel;
    }

    public function getWarmup(): int
    {
        return (int) $this->warmup;
    }

    public function getClantag(): int
    {
        return (int) $this->clantag;
    }

    public function getAlive(): int
    {
        return (int) $this->alive;
    }

    public function getDead(): int
    {
        return (int) $this->dead;
    }
}