<?php

use app\controllers\AuthController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) use ($app) {
    
    // Routes d'authentification
    $router->get('/login', function() use ($app) {
        $authController = new AuthController($app);
        $authController->showLogin();
    });
    
    $router->post('/login', function() use ($app) {
        $authController = new AuthController($app);
        $authController->login();
    });

    
    $router->get('/logout', function() use ($app) {
        $authController = new AuthController($app);
        $authController->logout();
    });

}, [SecurityHeadersMiddleware::class]);

?>
