<?php
namespace Lexten\Controller;

class Controller {
    protected array $urlParams = [];
    protected string $method = "GET";
    protected array $requestData = [];

    protected array $head = ["name" => "LEXTEN.cz", "title" => "", "desc" => ""];
    protected string $view;
    public bool $asidePanel = false;
    protected array $data = [];
    protected array $links = [];
    protected array $scripts = [];

    public function __construct(){}

    public function processData(array $urlParams, string $method, array $requestData): void {
        $this->urlParams = $urlParams;
        $this->method = $method;
        $this->requestData = $requestData;

        $action = $this->urlParams[1] ?? null;

        // URL: /clanek/
        if($action === null)
            $this->index();

        // URL: /clanek/show (must exist method showAction())
        // If POST request: URL: /clanek/show, then method showActionPost()
        else if(method_exists($this, strtolower($action) . "Action" . ($this->method === "POST" ? "Post" : "")))
            $this->{strtolower($action) . "Action" . ($this->method === "POST" ? "Post" : "")}();

        // Otherwise if POST Request, then $_POST["action"] must be set and method [action]ActionPost must exist
        // For example for buttons, $_POST["action"] = "delete", method: deleteActionPost
        else if($this->method === "POST")
        {
            $action = isset($this->requestData["action"]) ? $this->requestData["action"] : null;

            if(!$action) 
                throw new \Exception("Stránka nenalezena.");

            if(method_exists($this, strtolower($action) . "ActionPost"))
                $this->{$action."ActionPost"}();
        }

        // URL: /clanek/<non-existing-action-method>: what should happen when action doesn't exists and method is GET
        else if($this->method === "GET") $this->showAction();

        else throw new \Exception("Stránka nenalezena.");
    }

    public function sendFlashMessage(string $message, string $type = "success"): void {
        if(isset($type)) $_SESSION['flash_type'] = $type;

        $_SESSION['flash_message'] = $message;
    }

    public function renderStyles(): void {
        foreach($this->links as $link){
            echo '<link rel="stylesheet" type="text/css" href="'.$link.'">';
        }
    }

    public function renderScripts(): void {
        foreach($this->scripts as $script){
            echo '<script type="text/javascript" src="'.$script.'"></script>';
        }
    }

    public function render(): string {
        extract($this->data, EXTR_SKIP);
        ob_start();
        require("view/" . $this->view . ".phtml");
        return ob_get_clean();
    }

    public function info(): array {
        return $this->head;
    }

    public function redirect(string $url): void {
        header("Location: " . $url);
        header("Connection: close");
        exit();
    }

    protected function isLogged(): bool {
        return LOGGED_USER !== null;
    }

    protected function checkPermission(array $groups): bool {
        return LOGGED_USER && in_array(LOGGED_USER->getGroup(), $groups);
    }
}
