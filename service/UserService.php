<?php
namespace Lexten\Service;

use Cycle\ORM\ORM;
use Lexten\Model\User;
use Lexten\Repository\UserRepository;

class UserService extends Service {
    public function __construct(
        ORM $orm,
        private UserRepository $userRepository
    ){
        parent::__construct($orm);
    }

    /**
     * Create a new user
     * 
     * @param array $data
     * 
     * @return User
     * @throws \Exception: If any required data is missing
     */
    public function create(array $data): User 
    {
        $required = ["personaname", "avatar", "avatarmedium", "avatarfull", "steamid", "profileurl"];
        $this->requireData($required, $data);

        $user = new User();
        $user->setUsername($data["personaname"]);
        $user->setAvatar($data["avatar"]);
        $user->setAvatarMedium($data["avatarmedium"]);
        $user->setAvatarFull($data["avatarfull"]);
        $user->setSteamId($data["steamid"]);
        $user->setSteamProfileId($data["profileurl"]);
        $user->setFirstJoin(new \DateTime("now"));
        $user->setLastJoin(new \DateTime("now"));
    
        $this->saveEntity($user);
    }

    /**
     * Get user by id or steam id
     * 
     * Priority: id > steam id
     * 
     * @param ?int $id
     * @param ?string $steamId
     * 
     * @return ?User
     */
    public function getUser(?int $id = null, ?string $steamId = null): ?User
    {
        if($id) return $this->userRepository->find($id);
        if($steamId) return $this->userRepository->getUserBySteamId($steamId);

        return null;
    }


    /**
     * Find users by name
     * 
     * @param string $name
     * 
     * @return User[]
     */
    public function getUsersByName(string $name, int $limit, int $offset): array
    {
        if(strlen($name) < 3) return [];

        return $this->userRepository->getUsersByName($name, $limit, $offset);
    }

    /**
     * Get last join users
     * 
     * @param int $limit
     * @param int $offset
     * 
     * @return User[]
     */
    public function getLastjoinUsers(int $limit, int $offset): array
    {
        return $this->userRepository->getLastjoinUsers($limit, $offset);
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
        return $this->userRepository->getUsersInGroup($group);
    }
}