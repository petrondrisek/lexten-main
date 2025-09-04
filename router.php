<?php
namespace Lexten;

use Lexten\Service\EnvService;

class Router {
    // Key: from, Value: to
    private const REDIRECT = [
        "/zakoupeni-vip" => "/clanek/zakoupeni-vip/",
        "/vip" => "/clanek/zakoupeni-vip/",
        "/discord" => "https://discord.gg/wjfRHm7"
    ];

    protected $controller;
    
    public function __construct(
        private EnvService $envService
    ) {}

    public function process(string $requestUrl): mixed
    {
        $url = $this->envService->get('PUBLIC_URL');
        $path = str_replace($url, "", $requestUrl);

        // Redirects
        if(in_array($path, array_keys(self::REDIRECT))) {
            $redirectPath = self::REDIRECT[$path];

            if(!str_starts_with($redirectPath, 'http'))
                $redirectPath = $this->envService->get('PUBLIC_URL') . $redirectPath;

            header("Location: ".self::REDIRECT[$path]);
            header("Connection: close");
            exit;
        }

        $path = str_replace(['.', '%'], '', $path);
        $path = explode("?", $path)[0];
        $params = explode("/", trim(ltrim($path, "/")));

        // if path is empty, set it to Main
        $params[0] === "" ? $params[0] = "main" : $params[0];

        return [
            "controller" => str_replace("-", "", ucwords($params[0])) . "Controller", 
            "params" => $params
        ];
    }

    public function error($message){
        $_SESSION['error_message'] = $message;

        header('Location: ' . $this->envService->get('PUBLIC_URL') . '/chyba');
        header('Connection: close');
        exit();
    }
}