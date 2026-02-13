<?php

namespace app\controllers;

use app\models\Objet;
use app\models\Categorie;
use flight\Engine;

class ObjetController {
    
    private $app;
    private $objetModel;
    private $categorieModel;
    
    public function __construct(Engine $app) {
        $this->app = $app;
        $this->objetModel = new Objet($app->db());
        $this->categorieModel = new Categorie($app->db());
    }
    
    /**
     * Affiche la liste des objets
     */
    public function showListeObjets() {
        try {
            $objets = $this->objetModel->getAll();
            $this->app->render('objets/liste', [
                'objets' => $objets,
                'title' => 'Liste des objets'
            ]);
        } catch (Exception $e) {
            error_log("Erreur affichage objets: " . $e->getMessage());
            $this->app->render('objets/liste', [
                'objets' => [],
                'title' => 'Liste des objets',
                'error' => 'Une erreur est survenue lors du chargement des objets'
            ]);
        }
    }
    
    /**
     * Affiche la page de gestion des objets (admin)
     */
    public function showGestionObjets() {
        try {
            $objets = $this->objetModel->getAll();
            $categories = $this->categorieModel->getAll();
            $this->app->render('admin/objets/gestion', [
                'objets' => $objets,
                'categories' => $categories,
                'title' => 'Gestion des objets'
            ]);
        } catch (Exception $e) {
            error_log("Erreur gestion objets: " . $e->getMessage());
            $this->app->render('admin/objets/gestion', [
                'objets' => [],
                'categories' => [],
                'title' => 'Gestion des objets',
                'error' => 'Une erreur est survenue lors du chargement des objets'
            ]);
        }
    }
    
    /**
     * Affiche le formulaire d'ajout d'objet
     */
    public function showAjoutObjet() {
        try {
            $categories = $this->categorieModel->getAll();
            $this->app->render('admin/objets/ajout', [
                'categories' => $categories,
                'title' => 'Ajouter un objet'
            ]);
        } catch (Exception $e) {
            error_log("Erreur affichage ajout objet: " . $e->getMessage());
            $this->app->render('admin/objets/ajout', [
                'categories' => [],
                'title' => 'Ajouter un objet',
                'error' => 'Une erreur est survenue lors du chargement des catégories'
            ]);
        }
    }
    
    /**
     * Affiche le formulaire de modification d'objet
     */
    public function showModifierObjet($id) {
        try {
            $objet = $this->objetModel->getById($id);
            $categories = $this->categorieModel->getAll();
            
            if (!$objet) {
                $this->app->halt(404, 'Objet non trouvé');
                return;
            }
            
            $this->app->render('admin/objets/modifier', [
                'objet' => $objet,
                'categories' => $categories,
                'title' => 'Modifier un objet'
            ]);
        } catch (Exception $e) {
            error_log("Erreur modification objet: " . $e->getMessage());
            $this->app->halt(500, 'Erreur lors du chargement de l\'objet');
        }
    }
    
    /**
     * Insère un nouvel objet
     */
    public function insertObjet() {
        $nom = $_POST['nom'] ?? '';
        $description = $_POST['description'] ?? '';
        $idCategorie = $_POST['id_categorie'] ?? '';
        
        if (empty(trim($nom)) || empty($idCategorie)) {
            $_SESSION['error'] = 'Le nom et la catégorie sont obligatoires';
            $this->app->redirect('/admin/objets/ajout');
            return;
        }
        
        try {
            $id = $this->objetModel->create($nom, $description, $idCategorie);
            if ($id) {
                $_SESSION['success'] = 'Objet ajouté avec succès';
            } else {
                $_SESSION['error'] = 'Cet objet existe déjà ou erreur lors de l\'ajout';
            }
        } catch (Exception $e) {
            error_log("Erreur insertion objet: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de l\'ajout';
        }
        
        $this->app->redirect('/admin/objets');
    }
    
    /**
     * Met à jour un objet
     */
    public function updateObjet() {
        $id = $_POST['id'] ?? '';
        $nom = $_POST['nom'] ?? '';
        $description = $_POST['description'] ?? '';
        $idCategorie = $_POST['id_categorie'] ?? '';
        
        if (empty($id) || empty(trim($nom)) || empty($idCategorie)) {
            $_SESSION['error'] = 'Tous les champs sont obligatoires';
            $this->app->redirect('/admin/objets/modifier/' . $id);
            return;
        }
        
        try {
            $success = $this->objetModel->update($id, $nom, $description, $idCategorie);
            if ($success) {
                $_SESSION['success'] = 'Objet mis à jour avec succès';
            } else {
                $_SESSION['error'] = 'Erreur lors de la mise à jour';
            }
        } catch (Exception $e) {
            error_log("Erreur mise à jour objet: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de la mise à jour';
        }
        
        $this->app->redirect('/admin/objets');
    }
    
    /**
     * Supprime un objet
     */
    public function deleteObjet($id) {
        try {
            $success = $this->objetModel->delete($id);
            if ($success) {
                $_SESSION['success'] = 'Objet supprimé avec succès';
            } else {
                $_SESSION['error'] = 'Erreur lors de la suppression';
            }
        } catch (Exception $e) {
            error_log("Erreur suppression objet: " . $e->getMessage());
            $_SESSION['error'] = 'Une erreur est survenue lors de la suppression';
        }
        
        $this->app->redirect('/admin/objets');
    }
    
    /**
     * Affiche les objets par catégorie
     */
    public function showObjetsByCategorie($idCategorie) {
        try {
            $objets = $this->objetModel->getByCategorie($idCategorie);
            $categorie = $this->categorieModel->getById($idCategorie);
            
            if (!$categorie) {
                $this->app->halt(404, 'Catégorie non trouvée');
                return;
            }
            
            $this->app->render('objets/categorie', [
                'objets' => $objets,
                'categorie' => $categorie,
                'title' => 'Objets - ' . htmlspecialchars($categorie['libelle'])
            ]);
        } catch (Exception $e) {
            error_log("Erreur affichage objets par catégorie: " . $e->getMessage());
            $this->app->halt(500, 'Erreur lors du chargement des objets');
        }
    }
    
    /**
     * API: Récupère tous les objets au format JSON
     */
    public function getAllObjets() {
        try {
            $objets = $this->objetModel->getAll();
            $this->app->json(['success' => true, 'data' => $objets]);
        } catch (Exception $e) {
            error_log("Erreur API objets: " . $e->getMessage());
            $this->app->json(['success' => false, 'error' => 'Erreur lors de la récupération des objets'], 500);
        }
    }
    
    /**
     * API: Recherche des objets
     */
    public function searchObjets() {
        $query = $_GET['q'] ?? '';
        
        try {
            $objets = $this->objetModel->search($query);
            $this->app->json(['success' => true, 'data' => $objets]);
        } catch (Exception $e) {
            error_log("Erreur recherche objets: " . $e->getMessage());
            $this->app->json(['success' => false, 'error' => 'Erreur lors de la recherche'], 500);
        }
    }
}
