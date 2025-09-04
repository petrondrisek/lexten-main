<?php
namespace Lexten\Model;

use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Index;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Lexten\Repository\MapdataRepository;

#[Entity(database: 'DB2', table: 'lexten_mapdata', repository: MapdataRepository::class)]
#[Index(columns: ['mapname'])]
class Mapdata implements AbstractEntity {
    #[Column(type: 'primary')]
    public int $id;

    #[Column(type: 'string')]
    public string $mapname;

    #[Column(type: 'int', default: 0)]
    public int $cellbutton;

    #[Column(type: 'string(32)', default: 'celldoor')]
    public string $cellname;

    #[Column(type: 'int', default: 0)]
    public int $kill01;

    #[Column(type: 'int', default: 0)]
    public int $kill02;

    #[Column(type: 'int', default: 0)]
    public int $kill03;

    #[Column(type: 'float', default: 0)]
    public int $openspot01;

    #[Column(type: 'float', default: 0)]
    public int $openspot02;

    #[Column(type: 'float', default: 0)]
    public int $openspot03;

    #[Column(type: 'int', default: 0)]
    public int $roundsplayed = 0;

    #[Column(type: 'int', default: 0)]
    public int $activerounds = 0;
    
    #[Column(type: 'int', default: 0)]
    public int $wins_CT;

    #[Column(type: 'int', default: 0)]
    public int $wins_T;
    
    #[Column(type: 'int', default: 0)]
    public int $awins_CT;
    
    #[Column(type: 'int', default: 0)]
    public int $awins_T;
}