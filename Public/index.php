<?php

use Dotenv\Dotenv;
use App\Core\Database;

use App\Repositories\CatalogRepository;
use App\Repositories\FormatRepository;
use App\Repositories\UserRepository;

use App\Services\CatalogService;
use App\Services\FormatService;
use App\Services\UserService;

use App\Controllers\CatalogController;
use App\Controllers\DetailsController;
use App\Controllers\SuggestController;
use App\Controllers\AuthController;

use App\Validation\Validator;

/*
|--------------------------------------------------------------------------
| ERROR REPORTING
|--------------------------------------------------------------------------
*/

error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
|--------------------------------------------------------------------------
| SESSION
|--------------------------------------------------------------------------
*/
session_start();

/*
|--------------------------------------------------------------------------
| BASE PATH
|--------------------------------------------------------------------------
*/
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/App/Core/Database.php';
require_once BASE_PATH . '/inc/CustomPath.php';

/*
|--------------------------------------------------------------------------
| ENV
|--------------------------------------------------------------------------
*/
$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

/*
|--------------------------------------------------------------------------
| DB
|--------------------------------------------------------------------------
*/
$db = Database::getConnection();

/*
|--------------------------------------------------------------------------
| REPOSITORIES
|--------------------------------------------------------------------------
*/
$catalogRepo = new CatalogRepository($db);
$formatRepo  = new FormatRepository($db);
$userRepo    = new UserRepository($db);

/*
|--------------------------------------------------------------------------
| SERVICES
|--------------------------------------------------------------------------
*/
$catalogService = new CatalogService($catalogRepo);
$formatService  = new FormatService($formatRepo);

/*
|--------------------------------------------------------------------------
| VALIDATOR (FIXED)
|--------------------------------------------------------------------------
*/
$validator = new Validator();

/*
|--------------------------------------------------------------------------
| USER SERVICE
|--------------------------------------------------------------------------
*/
$userService = new UserService(
    $userRepo,
    $validator
);

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/
$catalogController = new CatalogController($catalogService);
$detailsController = new DetailsController($catalogService);
$suggestController = new SuggestController($formatService);

$authController = new AuthController(
    $userService,
    $validator
);

/*
|--------------------------------------------------------------------------
| ROUTER
|--------------------------------------------------------------------------
*/
$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
        $catalogController->home();
        break;

    case 'catalog':
        $catalogController->index();
        break;

    case 'details':
        $detailsController->show();
        break;

    case 'suggest':
        $suggestController->index();
        break;

    case 'register':
        $authController->showRegister();
        break;

    case 'register-submit':
        $authController->register();
        break;

    case 'login':
        $authController->showLogin();
        break;

    case 'login-submit':
        $authController->login();
        break;

    case 'logout':
        $authController->logout();
        break;

    default:
        $catalogController->home();
        break;
}
