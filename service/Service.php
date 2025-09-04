<?php
namespace Lexten\Service;

use Cycle\ORM\ORM;
use Cycle\ORM\Select\Repository;
use Cycle\ORM\EntityManager;
use Lexten\Model\AbstractEntity;

class Service
{
    protected ORM $orm;
    protected EntityManager $entityManager;

    public function __construct(ORM $orm)
    {
        $this->orm = $orm;
        $this->entityManager = new EntityManager($orm);
    }

    public function requireData(array $requiredKeys, array $data) {
        foreach ($requiredKeys as $key) {
            if (!isset($data[$key]) || empty($data[$key])) {
                throw new \Exception("Missing required key: $key");
            }
        }
    }

    public function saveEntity(AbstractEntity $model) 
    {
        $this->entityManager->persist($model);
        $this->entityManager->run();
    }

    public function deleteEntity(AbstractEntity $model) 
    {
        $this->entityManager->delete($model);
        $this->entityManager->run();
    }
}