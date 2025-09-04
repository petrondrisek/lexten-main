<?php
namespace Lexten\Controller;

use Lexten\Service\UserService;
use Lexten\Service\CommunityService;

class AsideController extends Controller {
    public function __construct(
        private UserService $userService,
        private CommunityService $communityService    
    ) {
        parent::__construct();

        $this->view = "components/aside";
        $this->data = [
            "users" => $this->userService->getLastjoinUsers(5, 0),
            "posts" => $this->communityService->getPosts(null, 0, 5, true)
        ];
    }
}