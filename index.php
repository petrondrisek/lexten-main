<?php
declare(strict_types=1);
include_once "vendor/autoload.php";
include_once "script/functions.php";

use Lexten\Service\ContainerDIService;

// Dependency injection container
$services = glob('service/*.php');
include_once('service/Service.php');
foreach($services as $service) include_once($service);

$repositories = glob('repository/*.php');
foreach($repositories as $repository) include_once($repository);

$models = glob('model/*.php');
foreach($models as $model) include_once($model);

$containerDI = new ContainerDIService();

// Singletons
$env = $containerDI->get('Lexten\Service\EnvService', true);
$logger = $containerDI->get('Lexten\Service\LoggerService', true);

// Steam API Oauth
include_once "script/steamauth/steamauth.php";
include_once "script/steamauth/userInfo.php";

// Init database ORM
include_once "script/cycle_orm_init.php";
$containerDI->registerSingleton(
    new Cycle\ORM\ORM(
        new Cycle\ORM\Factory($dbal), 
        new Cycle\ORM\Schema($schema)
    )
);

// Environment variables
define('PUBLIC_URL', $env->get('PUBLIC_URL'));
define('CLIENT_IP', getUserIp());
define('LOGGED_USER', isset($_SESSION["user"]) 
                       ? $containerDI->get('Lexten\Service\UserService')->getUser(steamId: $_SESSION["user"]["steamId"])
                       : null
);

// UTF-8
mb_internal_encoding("UTF-8");

// Autoloader for controller, model and shortcode
function autoloaderMVC(string $className): void
{  
    $classNameNamespace = explode('\\', $className);
    $className = end($classNameNamespace);

    if (preg_match('/Shortcode$/', $className)){
        if(!file_exists("shortcode/$className.php")) 
            throw new Exception("Shortcode '$className' was not found.");
        
        require_once("shortcode/$className.php");
    }
    else if (preg_match('/Controller$/', $className)){
        if(!file_exists("controller/$className.php")) 
            throw new Exception("Stránka nenalezena.");
        
        require_once("controller/$className.php");
    }
}

spl_autoload_register("autoloaderMVC");

// Router
require_once("router.php");

// Shortcode render function && pagination
require_once("script/render_shortcodes.php");
require_once("script/render_pagination.php");

$router = $containerDI->get('Lexten\Router');
$process = $router->process(getCurrentUrl());

try {
    $controller = $containerDI->get("Lexten\\Controller\\" . $process["controller"]);

    $method = $_SERVER['REQUEST_METHOD'];
    $data = [...$_GET, ...$_POST, ...$_FILES];

    $controller->processData($process["params"], $method, $data);
} catch (Exception $e) {
    $router->error($e->getMessage());
}

ob_start();
require_once('view/layout.phtml');
$content = ob_get_clean();

echo $content;
?>