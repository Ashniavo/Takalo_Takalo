<?php

use app\controllers\AuthController;
use app\controllers\CategorieController;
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

    // Routes admin catégories
    $router->get('/admin/categories', function() use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->showGestionCategories();
    });
    
    $router->get('/admin/categories/ajout', function() use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->showAjoutCategorie();
    });
    
    $router->post('/admin/categories/ajout', function() use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->insertCategorie();
    });
    
    // API catégories
    $router->get('/api/categories', function() use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->getAllCategories();
    });
    
    $router->get('/api/categories/@id', function($id) use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->getCategorie($id);
    });
    
    $router->delete('/admin/categories/@id', function($id) use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->deleteCategorie($id);
    });

}, [SecurityHeadersMiddleware::class]);

?>
