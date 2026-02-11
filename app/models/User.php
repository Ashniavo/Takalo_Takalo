<?php

namespace app\models;

class User {

    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Authentifie un utilisateur avec son nom et mot de passe
     */
    public function authenticate(string $nom, string $mdp): ?array {
        try {
            $user = $this->db->fetchRow("
                SELECT u.id_user, u.nom, u.mdp, u.id_role, r.libelle as role_libelle
                FROM user u
                JOIN role r ON u.id_role = r.id
                WHERE u.nom = ?
                LIMIT 1
            ", [$nom]);
            
            
            $userArray = $user ? $user->getData() : null;
            
            
            if ($userArray && password_verify($mdp, $userArray['mdp'])) {
                unset($userArray['mdp']);
                return $userArray;
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log("Erreur d'authentification: " . $e->getMessage());
            return null;
        }
    }
    
 

    /**
     * Récupère un utilisateur par son ID
     */
    public function getById(int $id): ?array {
        try {
            $user = $this->db->fetchRow("
                SELECT u.id_user, u.nom, u.id_role, r.libelle as role_libelle
                FROM user u
                JOIN role r ON u.id_role = r.id
                WHERE u.id_user = ?
                LIMIT 1
            ", [$id]);
            
            return $user ? $user->toArray() : null;
            
        } catch (Exception $e) {
            error_log("Erreur récupération utilisateur: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Vérifie si un utilisateur existe avec ce nom
     */
    public function existsByName(string $nom): bool {
        try {
            $count = $this->db->fetchField("SELECT COUNT(*) FROM user WHERE nom = ?", [$nom]);
            return $count > 0;
            
        } catch (Exception $e) {
            error_log("Erreur vérification utilisateur: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Crée un nouvel utilisateur
     */
    public function create(string $nom, string $mdp, int $id_role = 2): ?int {
        try {
            $hashedPassword = password_hash($mdp, PASSWORD_DEFAULT);
            
            $this->db->runQuery("
                INSERT INTO user (nom, mdp, id_role) 
                VALUES (?, ?, ?)
            ", [$nom, $hashedPassword, $id_role]);
            
            return $this->db->lastInsertId();
            
        } catch (Exception $e) {
            error_log("Erreur création utilisateur: " . $e->getMessage());
            return null;
        }
    }
}
