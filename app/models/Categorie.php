<?php

namespace app\models;

class Categorie {

    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Récupère toutes les catégories
     */
    public function getAll(): array {
        try {
            $categories = $this->db->fetchAll("
                SELECT id, libelle 
                FROM categorie 
                ORDER BY libelle ASC
            ");
            
            // DEBUG temporaire
            error_log("Categories brutes: " . print_r($categories, true));
            
            return $categories ;
            
        } catch (Exception $e) {
            error_log("Erreur récupération catégories: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère une catégorie par son ID
     */
    public function getById(int $id): ?array {
        try {
            $categorie = $this->db->fetchRow("
                SELECT id, libelle 
                FROM categorie 
                WHERE id = ?
                LIMIT 1
            ", [$id]);
            
            if ($categorie) {
                return [
                    'id' => $categorie->id,
                    'libelle' => $categorie->libelle
                ];
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log("Erreur récupération catégorie: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Vérifie si une catégorie existe avec ce libellé
     */
    public function existsByLibelle(string $libelle): bool {
        try {
            $count = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM categorie 
                WHERE libelle = ?
            ", [$libelle]);
            
            return $count > 0;
            
        } catch (Exception $e) {
            error_log("Erreur vérification catégorie: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Crée une nouvelle catégorie
     */
    public function create(string $libelle): ?int {
        try {
            // Vérifier si la catégorie existe déjà
            if ($this->existsByLibelle($libelle)) {
                return null;
            }
            
            $this->db->runQuery("
                INSERT INTO categorie (libelle) 
                VALUES (?)
            ", [$libelle]);
            
            return $this->db->lastInsertId();
            
        } catch (Exception $e) {
            error_log("Erreur création catégorie: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Met à jour une catégorie
     */
    public function update(int $id, string $libelle): bool {
        try {
            $this->db->runQuery("
                UPDATE categorie 
                SET libelle = ? 
                WHERE id = ?
            ", [$libelle, $id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur mise à jour catégorie: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprime une catégorie
     */
    public function delete(int $id): bool {
        try {
            // Vérifier si des objets sont associés à cette catégorie
            $objetsCount = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM objets 
                WHERE id_categorie = ?
            ", [$id]);
            
            // Convertir en entier si c'est une Collection
            $count = is_object($objetsCount) ? $objetsCount->getData() : $objetsCount;
            
            if ($count > 0) {
                return false; // Ne pas supprimer si des objets sont liés
            }
            
            $this->db->runQuery("
                DELETE FROM categorie 
                WHERE id = ?
            ", [$id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur suppression catégorie: " . $e->getMessage());
            return false;
        }
    }
}
