<?php

namespace app\models;

class Objet {

    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Récupère tous les objets avec leur catégorie
     */
    public function getAll(): array {
        try {
            $objets = $this->db->fetchAll("
                SELECT o.id_objet, o.titre, o.description, o.id_categorie, o.prix, c.libelle as categorie_libelle
                FROM objets o
                LEFT JOIN categorie c ON o.id_categorie = c.id
                ORDER BY o.titre ASC
            ");
            
            return $objets ?: [];
            
        } catch (Exception $e) {
            error_log("Erreur récupération objets: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère un objet par son ID avec sa catégorie
     */
    public function getById(int $id): ?array {
        try {
            $objet = $this->db->fetchRow("
                SELECT o.id_objet, o.titre, o.description, o.id_categorie, o.prix, c.libelle as categorie_libelle
                FROM objets o
                LEFT JOIN categorie c ON o.id_categorie = c.id
                WHERE o.id_objet = ?
                LIMIT 1
            ", [$id]);
            
            if ($objet) {
                return [
                    'id' => $objet->id_objet,
                    'titre' => $objet->titre,
                    'description' => $objet->description,
                    'id_categorie' => $objet->id_categorie,
                    'prix' => $objet->prix,
                    'categorie_libelle' => $objet->categorie_libelle
                ];
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log("Erreur récupération objet: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Récupère les objets par catégorie
     */
    public function getByCategorie(int $idCategorie): array {
        try {
            $objets = $this->db->fetchAll("
                SELECT id_objet, titre, description, id_categorie, prix
                FROM objets 
                WHERE id_categorie = ?
                ORDER BY titre ASC
            ", [$idCategorie]);
            
            return $objets ?: [];
            
        } catch (Exception $e) {
            error_log("Erreur récupération objets par catégorie: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Vérifie si un objet existe avec ce titre
     */
    public function existsByTitre(string $titre): bool {
        try {
            $count = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM objets 
                WHERE titre = ?
            ", [$titre]);
            
            return $count > 0;
            
        } catch (Exception $e) {
            error_log("Erreur vérification objet: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Crée un nouvel objet
     */
    public function create(string $titre, string $description, float $prix, int $idCategorie): ?int {
        try {
            // Vérifier si l'objet existe déjà
            if ($this->existsByTitre($titre)) {
                return null;
            }
            
            // Vérifier si la catégorie existe
            $categorieExists = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM categorie 
                WHERE id = ?
            ", [$idCategorie]);
            
            if (!$categorieExists) {
                return null;
            }
            
            $this->db->runQuery("
                INSERT INTO objets (titre, description, prix, id_categorie) 
                VALUES (?, ?, ?, ?)
            ", [$titre, $description, $prix, $idCategorie]);
            
            return $this->db->lastInsertId();
            
        } catch (Exception $e) {
            error_log("Erreur création objet: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Met à jour un objet
     */
    public function update(int $id, string $titre, string $description, float $prix, int $idCategorie): bool {
        try {
            // Vérifier si la catégorie existe
            $categorieExists = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM categorie 
                WHERE id = ?
            ", [$idCategorie]);
            
            if (!$categorieExists) {
                return false;
            }
            
            $this->db->runQuery("
                UPDATE objets 
                SET titre = ?, description = ?, prix = ?, id_categorie = ? 
                WHERE id_objet = ?
            ", [$titre, $description, $prix, $idCategorie, $id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur mise à jour objet: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprime un objet
     */
    public function delete(int $id): bool {
        try {
            $this->db->runQuery("
                DELETE FROM objets 
                WHERE id_objet = ?
            ", [$id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur suppression objet: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Compte le nombre d'objets par catégorie
     */
    public function countByCategorie(int $idCategorie): int {
        try {
            $count = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM objets 
                WHERE id_categorie = ?
            ", [$idCategorie]);
            
            return (int) $count;
            
        } catch (Exception $e) {
            error_log("Erreur comptage objets: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Recherche des objets par titre ou description
     */
    public function search(string $query): array {
        try {
            $objets = $this->db->fetchAll("
                SELECT o.id_objet, o.titre, o.description, o.id_categorie, o.prix, c.libelle as categorie_libelle
                FROM objets o
                LEFT JOIN categorie c ON o.id_categorie = c.id
                WHERE o.titre LIKE ? OR o.description LIKE ?
                ORDER BY o.titre ASC
            ", ["%$query%", "%$query%"]);
            
            return $objets ?: [];
            
        } catch (Exception $e) {
            error_log("Erreur recherche objets: " . $e->getMessage());
            return [];
        }
    }
}
