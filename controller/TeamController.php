<?php
namespace Lexten\Controller;

use Lexten\Service\UserService;

final class TeamController extends Controller {
    public function __construct(UserService $userService)
    {
        $this->head["title"] = "Team";
        $this->view = "pages/Team/Main";
        $this->data = [
            "hq" => $userService->getUsersInGroup(1),
            "moderators" => $userService->getUsersInGroup(2),
            "helpers" => $userService->getUsersInGroup(3)
        ];
    }

    public function index() {}

    public function showAction() {}
}