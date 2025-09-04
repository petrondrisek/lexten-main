<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\User;

class UserRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, User::class));
    }

    /**
     * Get user by id
     * 
     * @param int $id
     * 
     * @return ?User
     */
    public function find(int $id): ?User 
    {
        return $this->findOne(["id" => $id]);
    }

    /**
     * Get user by steam id
     * 
     * @param string $steamId
     * 
     * @return ?User
     */
    public function getUserBySteamId(string $steamId): ?User 
    {
        return $this->findOne(["steamId" => $steamId]);
    }

    /**
     * Get all users in group
     * 
     * @param int $group
     * 
     * @return User[]
     */
    public function getUsersInGroup(int $group): array 
    {
        return $this->select()
                    ->where(["group" => $group])
                    ->fetchAll();
    }

    /**
     * Get last join users
     * 
     * @param int $limit
     * 
     * @return User[]
     */
    public function getLastjoinUsers(int $limit, int $offset): array 
    {
        return $this->select()
                    ->orderBy(["lastjoin" => "DESC"])
                    ->limit($limit)
                    ->offset($offset)
                    ->fetchAll();
    }

    /**
     * Get users by name
     * 
     * @param string $name
     * @param int $limit
     * @param int $offset
     * 
     * @return User[]
     */
    public function getUsersByName(string $name, int $limit, int $offset): array
    {
        return $this->select()
                    ->where("username", "LIKE", $name . '%')
                    ->orderBy(["username" => "ASC"])
                    ->limit($limit)
                    ->offset($offset)
                    ->fetchAll();
    }
}