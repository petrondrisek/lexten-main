<?php
namespace Lexten\Controller;

use Lexten\Service\DiscordService;
use Lexten\Service\UserService;
use Lexten\Service\EnvService;

class DiscordauthController extends Controller {
    public function __construct(
        private EnvService $envService,
        private UserService $userService,
        private DiscordService $discordService
    ){}

    public function index() {
        $params = array(
            'client_id' => $this->envService->get('DISCORD_API_ID'),
            'redirect_uri' => PUBLIC_URL . '/discordauth/process',
            'response_type' => 'code',
            'scope' => 'identify guilds'
        );

        // Redirect the user to Discord's authorization page
        header('Location: https://discordapp.com/api/oauth2/authorize' . '?' . http_build_query($params));
    }

    public function showAction() {
        throw new \Exception("Stránka nenalezena.");
    }

    public function processAction() {
        if(!$this->isLogged())
            throw new \Exception("Pro propojení účtu s Discordem je nutné být přihlášen.");

        if(!isset($this->requestData['code']))
            throw new \Exception("Nebyl zadán kód.");

        $token = $this->discordService->apiRequest("https://discord.com/api/oauth2/token", array(
            "grant_type" => "authorization_code",
            'client_id' => $this->envService->get('DISCORD_API_ID'),
            'client_secret' => $this->envService->get('DISCORD_API_SECRET'),
            'redirect_uri' => PUBLIC_URL . '/discordauth/process',
            'code' => $this->requestData['code']
        ));

        $_SESSION['discord_access_token'] = $token["access_token"];

        $user = $this->discordService->apiRequest("https://discord.com/api/users/@me");
        if(!isset($user["username"]) || !isset($user["id"]))
            throw new \Exception("Nepodařilo se ziskat informace o uživateli.");

        LOGGED_USER->setDiscordTag($user["username"]);
        LOGGED_USER->setDiscordId($user["id"]);
        $this->userService->saveEntity(LOGGED_USER);

        $this->redirect(PUBLIC_URL);
    }
}