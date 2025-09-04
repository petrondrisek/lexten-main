<?php
namespace Lexten\Controller;

use App\Model\Main;
use Lexten\Service\CSGOService;
use Lexten\Service\ArticleService;
use Lexten\Service\SteamService;
use Lexten\Service\DiscordService;
use Lexten\Service\UserService;
use Lexten\Repository\SmChatRepository;
use Lexten\Repository\SmUserRepository;
use Lexten\Service\CommunityService;

final class MainController extends Controller {
    
    public function __construct(
        private CSGOService $csgoService,
        private ArticleService $articleService,
        private SteamService $steamService,
        private DiscordService $discordService,
        private UserService $userService,
        private SmChatRepository $smChatRepository,
        private SmUserRepository $smUserRepository,
        private CommunityService $communityService 
    ){
        parent::__construct();

        $this->view = "pages/Main";
        $this->head["title"] = "Hlavní stránka";
        $this->scripts = [PUBLIC_URL . "/asset/js/serverstatus.js"];
        $this->data = [
            "serverStatus" => $this->csgoService->getCurrentInfo(),
            "chatMessageCount" => $this->smChatRepository->getMessagesCount(),
            "steamgroupCount" => $this->steamService->countGroupMembers(),
            "discordserverCount" => $this->discordService->countServerOnline(),
            "usersOnServerCount" => $this->smUserRepository->getUsersCount(),
            "news" => $this->articleService->getArticles(0, 3),
            "posts" => $this->communityService->getPosts(null, 0, 5, true)
        ];
        $this->asidePanel = false;
    }

    /**
     * /
     */
    public function index() {}
}