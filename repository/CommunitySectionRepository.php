<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\CommunitySection;

class CommunitySectionRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, CommunitySection::class));
    }

    /**
     * Get section by id
     * 
     * @param int $id
     * 
     * @return ?CommunitySection
     */
    public function find(int $id): ?CommunitySection
    {
        return $this->findOne(['id' => $id]);
    }

    /**
     * Get sections by parent category or all sections
     * 
     * @param ?int $parent: if null then get all sections
     * 
     * @return Section[]
     */
    public function getSections(?int $parent = null): array
    {
        return $this->select()->where(['belongsToCategory_id' => $parent])->fetchAll();
    }
}