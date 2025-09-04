<?php
namespace Lexten\Controller;

use Lexten\Service\UserService;

class SteamauthController extends Controller {
    public function __construct(
        private UserService $userService
    ){}

    public function index() {
        if(isset($_SESSION["user"])) {
            if(!$this->userService->getUser(steamId: $_SESSION["user"]["steamId"]))
            {
                $this->userService->create([
                    "personaname" => $_SESSION["user"]["personaname"],
                    "avatar" => $_SESSION["user"]["avatar"]["small"],
                    "avatarmedium" =>$_SESSION["user"]["avatar"]["medium"],
                    "avatarfull" => $_SESSION["user"]["avatar"]["full"],
                    "steamid" => $_SESSION["user"]["steamId"],
                    "profileurl" => $_SESSION["user"]["steamProfileUrl"]
                ]);
            }

            $this->redirect(PUBLIC_URL);
        }
    }

    public function showAction() {
        $this->redirect(PUBLIC_URL);
    }
}