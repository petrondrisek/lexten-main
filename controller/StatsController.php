<?php
namespace Lexten\Controller;

use Lexten\Repository\SmSessionRepository;
use Lexten\Service\UserService;
use Lexten\Service\SteamService;
use Lexten\Service\CommunityService;

final class StatsController extends Controller
{
    public function __construct(
        private UserService $userService,
        private SteamService $steamService,
        private CommunityService $communityService,
        private SmSessionRepository $smSessionRepository
    ){
        $this->scripts = [PUBLIC_URL . "/asset/js/main.js"];
    }

    /**
     * /stats
     */
    public function index() {
        $this->view = "pages/Stats/Search";
        $this->head["title"] = "Hledání hráčů";
        $this->data = [];
    }

    /**
     * /stats/search/?name={name}
     */
    public function searchAction() {
        if(isset($this->requestData["name"]) && !empty($this->requestData["name"])){
            $users = $this->userService->getUsersByName($this->requestData["name"], 10, 0);
            $data = array_map(fn($user) => $user->toArray(), $users);

            echo json_encode($data);
        
        }
        else echo json_encode([]);  

        exit();
    }

    /**
     * /stats/{steamid}
     */
    public function showAction() {
        $user = $this->userService->getUser(steamId: $this->urlParams[1]);
        if(!$user)
            throw new \Exception("Uživatel nenalezen.");
        
        $this->view = "pages/Stats/User";
        $this->head["title"] = "{$user->getUsername()} - Statistiky";

        $this->data = [
            "user" => $user,
            "steam" => $this->steamService->getUserInfo($user->getSteamId()),
            "sessions" => $this->smSessionRepository->getSessions($user->getSteamId(), 10, 0),
            "sessionsCount" => $this->smSessionRepository->getSessionCount($user->getSteamId()),
            "reactionsCount" => $this->communityService->getUserReactionsCount($user->getId()),
            "postsCount" => $this->communityService->getUserPostsCount($user->getId())
        ];
    }
}
?>