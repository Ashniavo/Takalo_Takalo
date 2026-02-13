<?php

namespace app\controllers;

use app\models\Categorie;
use flight\Engine;

class CategorieController {
    
    private $app;
    private $categorieModel;
    
    public function __construct(Engine $app) {
        $this->app = $app;
        $this->categorieModel = new Categorie($app->db());
    }
    
    /**
     * Affiche la liste des catégories
     */
    public function showListeCategories() {
        try {
            $categories = $this->categorieModel->getAll();
            $this->app->render('categories/liste', [
                'categories' => $categories,
                'title' => 'Liste des catégories'
            ]);
        } catch (Exception $e) {
            error_log("Erreur affichage catégories: " . $e->getMessage());
            $this->app->render('categories/liste', [
                'categories' => [],
                'title' => 'Liste des catégories',
                'error' => 'Une erreur est survenue lors du chargement des catégories'
            ]);
        }
    }
    
    /**
     * Affiche la page de gestion des catégories (admin)
     */
    public function showGestionCategories() {
        try {
            $categories = $this->categorieModel->getAll();
            $this->app->render('admin/categories/gestion', [
                'categories' => $categories,
                'title' => 'Gestion des catégories'
            ]);
        } catch (Exception $e) {
            error_log("Erreur gestion catégories: " . $e->getMessage());
            $this->app->render('admin/categories/gestion', [
                'categories' => [],
                'title' => 'Gestion des catégories',
                'error' => 'Une erreur est survenue lors du chargement des catégories'
            ]);
        }
    }
    
    /**
     * Affiche le formulaire d'ajout de catégorie
     */
    public function showAjoutCategorie() {
        $this->app->render('admin/categories/ajout', [
            'title' => 'Ajouter une catégorie'
        ]);
    }
    
    /**
     * Affiche le formulaire de modification de catégorie
     */
    public function showModifierCategorie($id) {
        try {
            $categorie = $this->categorieModel->getById($id);
            if (!$categorie) {
                $this->app->halt(404, 'Catégorie non trouvée');
                return;
            }
            
            $this->app->render('admin/categories/modifier', [
                'categorie' => $categorie,
                'title' => 'Modifier une catégorie'
            ]);
        } catch (Exception $e) {
            error_log("Erreur modification catégorie: " . $e->getMessage());
            $this->app->halt(500, 'Erreur lors du chargement de la catégorie');
        }
    }
    
    /**
     * Insère une nouvelle catégorie
     */
    public function insertCategorie() {
        $libelle = $_POST['libelle'] ?? '';
        
        if (empty(trim($libelle))) {
            $_SESSION['error'] = 'Le libellé est obligatoire';
            $this->app->redirect('/admin/categories/ajout');
            return;
        }
        
        try {
            $id = $this->categorieModel->create($libelle);
            if ($id) {
                $_SESSION['success'] = 'Catégorie ajoutée avec succès';
            } else {
                $_SESSION['error'] = 'Cette catégorie existe déjà ou erreur lors de l\'ajout';
            }
        } catch (Exception $e) {
            error_log("Erreur insertion catégorie: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de l\'ajout';
        }
        
        $this->app->redirect('/admin/categories');
    }
    
    /**
     * Met à jour une catégorie
     */
    public function updateCategorie() {
        $id = $_POST['id'] ?? '';
        $libelle = $_POST['libelle'] ?? '';
        
        if (empty($id) || empty(trim($libelle))) {
            $_SESSION['error'] = 'Tous les champs sont obligatoires';
            $this->app->redirect('/admin/categories/modifier/' . $id);
            return;
        }
        
        try {
            $success = $this->categorieModel->update($id, $libelle);
            if ($success) {
                $_SESSION['success'] = 'Catégorie mise à jour avec succès';
            } else {
                $_SESSION['error'] = 'Erreur lors de la mise à jour';
            }
        } catch (Exception $e) {
            error_log("Erreur mise à jour catégorie: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de la mise à jour';
        }
        
        $this->app->redirect('/admin/categories');
    }
    
    /**
     * Supprime une catégorie
     */
    public function deleteCategorie($id) {
        try {
            $success = $this->categorieModel->delete($id);
            if ($success) {
                $_SESSION['success'] = 'Catégorie supprimée avec succès';
            } else {
                $_SESSION['error'] = 'Impossible de supprimer cette catégorie (des objets y sont peut-être associés)';
            }
        } catch (Exception $e) {
            error_log("Erreur suppression catégorie: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de la suppression';
        }
        
        $this->app->redirect('/admin/categories');
    }
    
    /**
     * API: Récupère toutes les catégories au format JSON
     */
    public function getAllCategories() {
        try {
            $categories = $this->categorieModel->getAll();
            $this->app->json(['success' => true, 'data' => $categories]);
        } catch (Exception $e) {
            error_log("Erreur API catégories: " . $e->getMessage());
            $this->app->json(['success' => false, 'error' => 'Erreur lors de la récupération des catégories'], 500);
        }
    }
    
    /**
     * API: Récupère une catégorie par son ID au format JSON
     */
    public function getCategorie($id) {
        try {
            $categorie = $this->categorieModel->getById($id);
            if ($categorie) {
                $this->app->json(['success' => true, 'data' => $categorie]);
            } else {
                $this->app->json(['success' => false, 'error' => 'Catégorie non trouvée'], 404);
            }
        } catch (Exception $e) {
            error_log("Erreur API catégorie: " . $e->getMessage());
            $this->app->json(['success' => false, 'error' => 'Erreur lors de la récupération de la catégorie'], 500);
        }
    }
}
