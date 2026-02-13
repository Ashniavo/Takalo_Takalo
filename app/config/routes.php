<?php

use app\controllers\AuthController;
use app\controllers\CategorieController;
use app\controllers\ObjetController;
use app\controllers\UserController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) use ($app) {
    
    // Routes catégories (public)
    $router->get('/categories', function() use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->showListeCategories();
    });

    // Routes objets (public)
    $router->get('/objets', function() use ($app) {
        $objetController = new ObjetController($app);
        $objetController->showListeObjets();
    });
    
    $router->get('/objets/categorie/@id', function($id) use ($app) {
        $objetController = new ObjetController($app);
        $objetController->showObjetsByCategorie($id);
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
    
    $router->get('/admin/categories/modifier/@id', function($id) use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->showModifierCategorie($id);
    });
    
    $router->post('/admin/categories/modifier', function() use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->updateCategorie();
    });

    // Routes admin objets
    $router->get('/admin/objets', function() use ($app) {
        $objetController = new ObjetController($app);
        $objetController->showGestionObjets();
    });
    
    $router->get('/admin/objets/ajout', function() use ($app) {
        $objetController = new ObjetController($app);
        $objetController->showAjoutObjet();
    });
    
    $router->post('/admin/objets/ajout', function() use ($app) {
        $objetController = new ObjetController($app);
        $objetController->insertObjet();
    });
    
    $router->get('/admin/objets/modifier/@id', function($id) use ($app) {
        $objetController = new ObjetController($app);
        $objetController->showModifierObjet($id);
    });
    
    $router->post('/admin/objets/modifier', function() use ($app) {
        $objetController = new ObjetController($app);
        $objetController->updateObjet();
    });
    
    $router->delete('/admin/objets/@id', function($id) use ($app) {
        $objetController = new ObjetController($app);
        $objetController->deleteObjet($id);
    });

    // Routes admin utilisateurs
    $router->get('/admin/users', function() use ($app) {
        $userController = new UserController($app);
        $userController->showGestionUsers();
    });
    
    $router->get('/admin/users/ajout', function() use ($app) {
        $userController = new UserController($app);
        $userController->showAjoutUser();
    });
    
    $router->post('/admin/users/ajout', function() use ($app) {
        $userController = new UserController($app);
        $userController->insertUser();
    });
    
    $router->get('/admin/users/modifier/@id', function($id) use ($app) {
        $userController = new UserController($app);
        $userController->showModifierUser($id);
    });
    
    $router->post('/admin/users/modifier', function() use ($app) {
        $userController = new UserController($app);
        $userController->updateUser();
    });
    
    $router->delete('/admin/users/@id', function($id) use ($app) {
        $userController = new UserController($app);
        $userController->deleteUser($id);
    });

    // Tableau de bord
    $router->get('/admin/dashboard', function() use ($app) {
        $userController = new UserController($app);
        $userController->showDashboard();
    });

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

    $router->delete('/admin/categories/@id', function($id) use ($app) {
        $categorieController = new CategorieController($app);
        $categorieController->deleteCategorie($id);
    });

  

}, [SecurityHeadersMiddleware::class]);

?>
