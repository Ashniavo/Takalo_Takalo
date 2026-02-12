<?php

namespace app\controllers;

use flight\Engine;

class CategorieController {

    protected Engine $app;

    public function __construct($app) {
        $this->app = $app;
    }

    /**
     * Affiche la page de gestion des catégories
     */
    public function showGestionCategories() {
        $categorieModel = new \app\models\Categorie($this->app->db());
        $categories = $categorieModel->getAll();
        
        $this->app->render('admin/gestion_categories', [
            'title' => 'Gestion des catégories - Takalo Takalo',
            'categories' => $categories
        ]);
    }

    /**
     * Affiche le formulaire d'ajout de catégorie
     */
    public function showAjoutCategorie() {
        $this->app->render('admin/ajout_categorie', [
            'title' => 'Ajouter une catégorie - Takalo Takalo'
        ]);
    }

    /**
     * Traite l'ajout d'une nouvelle catégorie
     */
    public function insertCategorie() {
        $data = $this->app->request()->data;
        
        $libelle = $data['libelle'] ?? '';
        
        if (empty($libelle)) {
            $this->app->render('admin/ajout_categorie', [
                'title' => 'Ajouter une catégorie - Takalo Takalo',
                'error' => 'Le libellé de la catégorie est requis',
                'libelle' => $libelle
            ]);
            return;
        }
        
        $categorieModel = new \app\models\Categorie($this->app->db());
        $result = $categorieModel->create($libelle);
        
        if ($result) {
            $this->app->redirect('/admin/categories');
        } else {
            $this->app->render('admin/ajout_categorie', [
                'title' => 'Ajouter une catégorie - Takalo Takalo',
                'error' => 'Erreur lors de la création de la catégorie',
                'libelle' => $libelle
            ]);
        }
    }

    /**
     * API pour récupérer toutes les catégories (format JSON)
     */
    public function getAllCategories() {
        $categorieModel = new \app\models\Categorie($this->app->db());
        $categories = $categorieModel->getAll();
        
        $this->app->json([
            'success' => true,
            'categories' => $categories
        ], 200);
    }

    /**
     * API pour récupérer une catégorie par ID (format JSON)
     */
    public function getCategorie($id) {
        if (empty($id)) {
            $this->app->json(['error' => 'ID catégorie est requis'], 400);
            return;
        }
        
        $categorieModel = new \app\models\Categorie($this->app->db());
        $categorie = $categorieModel->getById($id);
        
        if ($categorie) {
            $this->app->json([
                'success' => true,
                'categorie' => $categorie
            ], 200);
        } else {
            $this->app->json(['error' => 'Catégorie non trouvée'], 404);
        }
    }

    /**
     * Supprime une catégorie
     */
    public function deleteCategorie($id) {
        if (empty($id)) {
            $this->app->json(['error' => 'ID catégorie est requis'], 400);
            return;
        }
        
        $categorieModel = new \app\models\Categorie($this->app->db());
        $result = $categorieModel->delete($id);
        
        if ($result) {
            $this->app->json([
                'success' => true,
                'message' => 'Catégorie supprimée avec succès'
            ], 200);
        } else {
            $this->app->json(['error' => 'Erreur lors de la suppression de la catégorie'], 500);
        }
    }
}
