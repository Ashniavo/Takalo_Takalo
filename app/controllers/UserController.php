<?php

namespace app\controllers;

use app\models\User;
use app\models\Categorie;
use app\models\Objet;
use flight\Engine;

class UserController {
    
    private $app;
    private $userModel;
    private $categorieModel;
    private $objetModel;
    
    public function __construct(Engine $app) {
        $this->app = $app;
        $this->userModel = new User($app->db());
        $this->categorieModel = new Categorie($app->db());
        $this->objetModel = new Objet($app->db());
    }
    
    /**
     * Affiche la page de gestion des utilisateurs (admin)
     */
    public function showGestionUsers() {
        try {
            $users = $this->userModel->getAll();
            $roles = $this->userModel->getAllRoles();
            $this->app->render('admin/users/gestion', [
                'users' => $users,
                'roles' => $roles,
                'title' => 'Gestion des utilisateurs'
            ]);
        } catch (Exception $e) {
            error_log("Erreur gestion utilisateurs: " . $e->getMessage());
            $this->app->render('admin/users/gestion', [
                'users' => [],
                'roles' => [],
                'title' => 'Gestion des utilisateurs',
                'error' => 'Une erreur est survenue lors du chargement des utilisateurs'
            ]);
        }
    }
    
    /**
     * Affiche le formulaire d'ajout d'utilisateur
     */
    public function showAjoutUser() {
        try {
            $roles = $this->userModel->getAllRoles();
            $this->app->render('admin/users/ajout', [
                'roles' => $roles,
                'title' => 'Ajouter un utilisateur'
            ]);
        } catch (Exception $e) {
            error_log("Erreur affichage ajout utilisateur: " . $e->getMessage());
            $this->app->render('admin/users/ajout', [
                'roles' => [],
                'title' => 'Ajouter un utilisateur',
                'error' => 'Une erreur est survenue lors du chargement des rôles'
            ]);
        }
    }
    
    /**
     * Affiche le formulaire de modification d'utilisateur
     */
    public function showModifierUser($id) {
        try {
            $user = $this->userModel->getById($id);
            $roles = $this->userModel->getAllRoles();
            
            if (!$user) {
                $this->app->halt(404, 'Utilisateur non trouvé');
                return;
            }
            
            $this->app->render('admin/users/modifier', [
                'user' => $user,
                'roles' => $roles,
                'title' => 'Modifier un utilisateur'
            ]);
        } catch (Exception $e) {
            error_log("Erreur modification utilisateur: " . $e->getMessage());
            $this->app->halt(500, 'Erreur lors du chargement de l\'utilisateur');
        }
    }
    
    /**
     * Insère un nouvel utilisateur
     */
    public function insertUser() {
        $nom = $_POST['nom'] ?? '';
        $mdp = $_POST['mdp'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        $idRole = $_POST['id_role'] ?? '';
        
        if (empty(trim($nom)) || empty($mdp) || empty($idRole)) {
            $_SESSION['error'] = 'Le nom, le mot de passe et le rôle sont obligatoires';
            $this->app->redirect('/admin/users/ajout');
            return;
        }
        
        if ($mdp !== $confirmation) {
            $_SESSION['error'] = 'Les mots de passe ne correspondent pas';
            $this->app->redirect('/admin/users/ajout');
            return;
        }
        
        if (strlen($mdp) < 6) {
            $_SESSION['error'] = 'Le mot de passe doit contenir au moins 6 caractères';
            $this->app->redirect('/admin/users/ajout');
            return;
        }
        
        try {
            $id = $this->userModel->create($nom, $mdp, $idRole);
            if ($id) {
                $_SESSION['success'] = 'Utilisateur ajouté avec succès';
            } else {
                $_SESSION['error'] = 'Cet utilisateur existe déjà ou erreur lors de l\'ajout';
            }
        } catch (Exception $e) {
            error_log("Erreur insertion utilisateur: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de l\'ajout';
        }
        
        $this->app->redirect('/admin/users');
    }
    
    /**
     * Met à jour un utilisateur
     */
    public function updateUser() {
        $id = $_POST['id'] ?? '';
        $nom = $_POST['nom'] ?? '';
        $idRole = $_POST['id_role'] ?? '';
        $mdp = $_POST['mdp'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        
        if (empty($id) || empty(trim($nom)) || empty($idRole)) {
            $_SESSION['error'] = 'L\'ID, le nom et le rôle sont obligatoires';
            $this->app->redirect('/admin/users/modifier/' . $id);
            return;
        }
        
        if (!empty($mdp) && $mdp !== $confirmation) {
            $_SESSION['error'] = 'Les mots de passe ne correspondent pas';
            $this->app->redirect('/admin/users/modifier/' . $id);
            return;
        }
        
        if (!empty($mdp) && strlen($mdp) < 6) {
            $_SESSION['error'] = 'Le mot de passe doit contenir au moins 6 caractères';
            $this->app->redirect('/admin/users/modifier/' . $id);
            return;
        }
        
        try {
            $mdpToUpdate = !empty($mdp) ? $mdp : null;
            $success = $this->userModel->update($id, $nom, $idRole, $mdpToUpdate);
            if ($success) {
                $_SESSION['success'] = 'Utilisateur mis à jour avec succès';
            } else {
                $_SESSION['error'] = 'Erreur lors de la mise à jour ou nom déjà utilisé';
            }
        } catch (Exception $e) {
            error_log("Erreur mise à jour utilisateur: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de la mise à jour';
        }
        
        $this->app->redirect('/admin/users');
    }
    
    /**
     * Supprime un utilisateur
     */
    public function deleteUser($id) {
        try {
            $success = $this->userModel->delete($id);
            if ($success) {
                $_SESSION['success'] = 'Utilisateur supprimé avec succès';
            } else {
                $_SESSION['error'] = 'Impossible de supprimer cet utilisateur (des objets y sont peut-être associés)';
            }
        } catch (Exception $e) {
            error_log("Erreur suppression utilisateur: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de la suppression';
        }
        
        $this->app->redirect('/admin/users');
    }
    
    /**
     * Affiche le tableau de bord avec les statistiques
     */
    public function showDashboard() {
        try {
            // Statistiques utilisateurs
            $userStats = $this->userModel->getStatistics();
            
            // Statistiques catégories
            $categories = $this->categorieModel->getAll();
            $categorieStats = [
                'total_categories' => count($categories),
                'categories' => $categories
            ];
            
            // Statistiques objets
            $objets = $this->objetModel->getAll();
            $objetStats = [
                'total_objets' => count($objets),
                'objets_by_categorie' => []
            ];
            
            // Regrouper les objets par catégorie
            foreach ($objets as $objet) {
                $categorieLibelle = $objet['categorie_libelle'] ?: 'Non catégorisé';
                if (!isset($objetStats['objets_by_categorie'][$categorieLibelle])) {
                    $objetStats['objets_by_categorie'][$categorieLibelle] = 0;
                }
                $objetStats['objets_by_categorie'][$categorieLibelle]++;
            }
            
            // Statistiques générales
            $generalStats = [
                'total_items' => $userStats['total_users'] + $categorieStats['total_categories'] + $objetStats['total_objets'],
                'date' => date('d/m/Y H:i:s'),
                'year' => date('Y')
            ];
            
            $this->app->render('admin/dashboard', [
                'userStats' => $userStats,
                'categorieStats' => $categorieStats,
                'objetStats' => $objetStats,
                'generalStats' => $generalStats,
                'title' => 'Tableau de bord - Statistiques'
            ]);
            
        } catch (Exception $e) {
            error_log("Erreur dashboard: " . $e->getMessage());
            $this->app->render('admin/dashboard', [
                'userStats' => [],
                'categorieStats' => [],
                'objetStats' => [],
                'generalStats' => [],
                'title' => 'Tableau de bord - Statistiques',
                'error' => 'Une erreur est survenue lors du chargement des statistiques'
            ]);
        }
    }
    
    /**
     * API: Récupère tous les utilisateurs au format JSON
     */
    public function getAllUsers() {
        try {
            $users = $this->userModel->getAll();
            $this->app->json(['success' => true, 'data' => $users]);
        } catch (Exception $e) {
            error_log("Erreur API utilisateurs: " . $e->getMessage());
            $this->app->json(['success' => false, 'error' => 'Erreur lors de la récupération des utilisateurs'], 500);
        }
    }
    
    /**
     * API: Récupère les statistiques au format JSON
     */
    public function getStatistics() {
        try {
            $stats = $this->userModel->getStatistics();
            $this->app->json(['success' => true, 'data' => $stats]);
        } catch (Exception $e) {
            error_log("Erreur API statistiques: " . $e->getMessage());
            $this->app->json(['success' => false, 'error' => 'Erreur lors de la récupération des statistiques'], 500);
        }
    }
}
