<?php

require_once __DIR__ . '/../vendor/autoload.php';
$routes = require __DIR__ . '/../config/routes.php';

use App\Infrastructure\Database\Database;
use App\Infrastructure\Logging\LoggerFactory;
use App\Infrastructure\Persistence\PdoProductRepository;
use App\Application\Stock\AddStockMovement;
use App\Infrastructure\Controllers\StockController;
use App\Infrastructure\Controllers\LoginController;
use App\Infrastructure\Controllers\ProductController;
use App\Infrastructure\Security\AuthService;
use App\Infrastructure\Http\RequestFilter;

//Helper de réponse d'erreur
$sendError = function(int $code, string $message, ?\Psr\Log\LoggerInterface $logger = null) {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];
    if ($logger) {
        $logger->error($message, ['uri' => $uri, 'method' => $method, 'code' => $code]);
    }
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode([
        'status'  => 'error',
        'code'    => $code,
        'message' => $message,
        'path'    => $uri,
        'method'  => $method
    ]);
    exit;
};

try {  
    // 1. Initialisation
    $logger      = LoggerFactory::create();
    $pdo         = Database::getConnection();
    $authService = new AuthService();

    $uri         = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method      = $_SERVER['REQUEST_METHOD'];

    // 2. Filtre anti-pollution (pas de logs favicon, etc.)
    if (RequestFilter::isIgnored($uri)) {
        http_response_code(404);
        exit;
    }

    // 3. Recherche de la route
    $route = $routes[$method][$uri] ?? null;
    //var_dump($route);
    if (!$route) {
        $sendError(404, 'Route introuvable', $logger);
    }

    // 5. Vérification si route necessite un token JWT
    if ($route['secure']) {
        $headers = getallheaders();
        $token   = str_replace('Bearer ', '', $headers['Authorization'] ?? '');
        if (!$authService->validateToken($token)) {
            $sendError(401, 'Accès refusé. Token invalide ou manquant', $logger);
        }
    }

    // 6. Dispatching
    if (isset($route['handler'])) {
        $route['handler']();
    } else {
        $controllerClass = $route['controllers'];
        // Injection de dépendances manuelle
        if ($controllerClass === LoginController::class) {
            $controller = new LoginController($authService, $logger);
        } elseif ($controllerClass === StockController::class) {
            $repository = new PdoProductRepository($pdo);
            $useCase = new AddStockMovement($repository, $logger);
            $controller = new StockController($useCase, $logger);
        } elseif ($controllerClass === ProductController::class) {
            $repository = new PdoProductRepository($pdo);
            $controller = new ProductController($repository, $logger);
        }
       
        $methodName = $route['method'];
        $controller->$methodName();
    }
} catch (\Throwable $e) {
    $sendError(500, $e->getMessage(), $logger ?? null);
}