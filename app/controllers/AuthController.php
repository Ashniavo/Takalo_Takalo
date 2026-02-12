<?php

namespace app\controllers;

use flight\Engine;
use app\models\User;

class AuthController {

    protected Engine $app;

    public function __construct($app) {
        $this->app = $app;
    }

    /**
     * Affiche la page de login
     */
    public function showLogin() {
        $this->app->render('login', [
            'title' => 'Connexion - Takalo Takalo'
        ]);
    }

    /**
     * Traite la soumission du formulaire de login
     */
    public function login() {
        $data = $this->app->request()->data;
        
        $nom = $data['nom'] ?? '';
        $mdp = $data['mdp'] ?? '';
        
        if (empty($nom) || empty($mdp)) {
            $this->app->render('login', [
                'title' => 'Connexion - Takalo Takalo',
                'error' => 'Veuillez remplir tous les champs'
            ]);
            return;
        }
        
        $userModel = new User($this->app->db());
        $user = $userModel->authenticate($nom, $mdp);
        
        if ($user) {
            // Démarrer la session et stocker les infos utilisateur
            session_start();
            $_SESSION['user'] = $user;
            $_SESSION['logged_in'] = true;
            
            // Rediriger vers la page de gestion des catégories
            $this->app->redirect('/admin/categories');
        } else {
            $this->app->render('login', [
                'title' => 'Connexion - Takalo Takalo',
                'error' => 'Nom d\'utilisateur ou mot de passe incorrect',
                'nom' => $nom
            ]);
        }
    }

    /**
     * Déconnecte l'utilisateur
     */
    public function logout() {
        session_start();
        session_destroy();
        
        $this->app->redirect('/login');
    }

    /**
     * Vérifie si l'utilisateur est connecté
     */
    public function isLoggedIn(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Retourne l'utilisateur connecté ou null
     */
    public function getCurrentUser(): ?array {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return $_SESSION['user'] ?? null;
    }

    /**
     * Middleware pour protéger les routes
     */
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            $this->app->redirect('/login');
            exit;
        }
    }

    
    public function insertUser($id_role) {
        $data = $this->app->request()->data;
        
        $nom = $data['nom'] ?? '';
        $mdp = $data['mdp'] ?? '';
        
        if (empty($nom) || empty($mdp)) {
            $this->app->json(['error' => 'Nom et mot de passe sont requis'], 400);
            return;
        }
        
        if (empty($id_role)) {
            $this->app->json(['error' => 'ID rôle est requis'], 400);
            return;
        }
        
        try {
            $roleExists = $this->app->db()->fetchRow(
                "SELECT id FROM role WHERE id = ?", 
                [$id_role]
            );
            
            if (!$roleExists) {
                $this->app->json(['error' => 'Rôle spécifié n\'existe pas'], 400);
                return;
            }
            
            $userExists = $this->app->db()->fetchRow(
                "SELECT id_user FROM user WHERE nom = ?", 
                [$nom]
            );
            
            if ($userExists) {
                $this->app->json(['error' => 'Nom d\'utilisateur déjà utilisé'], 400);
                return;
            }
            
            $hashedPassword = password_hash($mdp, PASSWORD_DEFAULT);
            
            $this->app->db()->runQuery(
                "INSERT INTO user (nom, mdp, id_role) VALUES (?, ?, ?)",
                [$nom, $hashedPassword, $id_role]
            );
            
            $userId = $this->app->db()->lastInsertId();
            
            $this->app->json([
                'success' => true,
                'message' => 'Utilisateur créé avec succès',
                'id_user' => $userId
            ], 201);
            
        } catch (Exception $e) {
            $this->app->json(['error' => 'Erreur lors de la création de l\'utilisateur'], 500);
        }
    }

    public function getUser($id_user) {
        if (empty($id_user)) {
            $this->app->json(['error' => 'ID utilisateur est requis'], 400);
            return;
        }
        
        try {
            $user = $this->app->db()->fetchRow(
                "SELECT u.id_user, u.nom, u.id_role, r.libelle as role_libelle 
                 FROM user u 
                 JOIN role r ON u.id_role = r.id 
                 WHERE u.id_user = ?", 
                [$id_user]
            );
            
            if ($user) {
                $this->app->json([
                    'success' => true,
                    'user' => $user
                ], 200);
            } else {
                $this->app->json(['error' => 'Utilisateur non trouvé'], 404);
            }
            
        } catch (Exception $e) {
            $this->app->json(['error' => 'Erreur lors de la récupération de l\'utilisateur'], 500);
        }
    }
}
