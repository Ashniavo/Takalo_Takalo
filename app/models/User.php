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
     * Récupère tous les utilisateurs avec leur rôle
     */
    public function getAll(): array {
        try {
            $users = $this->db->fetchAll("
                SELECT u.id_user, u.nom, u.id_role, r.libelle as role_libelle
                FROM user u
                JOIN role r ON u.id_role = r.id
                ORDER BY u.nom ASC
            ");
            
            return $users ?: [];
            
        } catch (Exception $e) {
            error_log("Erreur récupération utilisateurs: " . $e->getMessage());
            return [];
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
            
            if ($user) {
                return [
                    'id_user' => $user->id_user,
                    'nom' => $user->nom,
                    'id_role' => $user->id_role,
                    'role_libelle' => $user->role_libelle
                ];
            }
            
            return null;
            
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
            // Vérifier si l'utilisateur existe déjà
            if ($this->existsByName($nom)) {
                return null;
            }
            
            // Vérifier si le rôle existe
            $roleExists = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM role 
                WHERE id = ?
            ", [$id_role]);
            
            if (!$roleExists) {
                return null;
            }
            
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
    
    /**
     * Met à jour un utilisateur
     */
    public function update(int $id, string $nom, int $id_role, ?string $mdp = null): bool {
        try {
            // Vérifier si le nom est déjà utilisé par un autre utilisateur
            $existingUser = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM user 
                WHERE nom = ? AND id_user != ?
            ", [$nom, $id]);
            
            if ($existingUser > 0) {
                return false;
            }
            
            // Vérifier si le rôle existe
            $roleExists = $this->db->fetchField("
                SELECT COUNT(*) 
                FROM role 
                WHERE id = ?
            ", [$id_role]);
            
            if (!$roleExists) {
                return false;
            }
            
            if ($mdp) {
                $hashedPassword = password_hash($mdp, PASSWORD_DEFAULT);
                $this->db->runQuery("
                    UPDATE user 
                    SET nom = ?, id_role = ?, mdp = ? 
                    WHERE id_user = ?
                ", [$nom, $id_role, $hashedPassword, $id]);
            } else {
                $this->db->runQuery("
                    UPDATE user 
                    SET nom = ?, id_role = ? 
                    WHERE id_user = ?
                ", [$nom, $id_role, $id]);
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur mise à jour utilisateur: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprime un utilisateur
     */
    public function delete(int $id): bool {
        try {
            $this->db->runQuery("
                DELETE FROM user 
                WHERE id_user = ?
            ", [$id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur suppression utilisateur: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère tous les rôles disponibles
     */
    public function getAllRoles(): array {
        try {
            $roles = $this->db->fetchAll("
                SELECT id, libelle 
                FROM role 
                ORDER BY libelle ASC
            ");
            
            return $roles ?: [];
            
        } catch (Exception $e) {
            error_log("Erreur récupération rôles: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Statistiques des utilisateurs
     */
    public function getStatistics(): array {
        try {
            $stats = [];
            
            // Nombre total d'utilisateurs
            $stats['total_users'] = $this->db->fetchField("
                SELECT COUNT(*) FROM user
            ");
            
            // Nombre d'utilisateurs par rôle
            $stats['users_by_role'] = $this->db->fetchAll("
                SELECT r.libelle, COUNT(u.id_user) as count
                FROM role r
                LEFT JOIN user u ON r.id = u.id_role
                GROUP BY r.id, r.libelle
                ORDER BY count DESC
            ");
            
            // Utilisateurs récents
            $stats['recent_users'] = $this->db->fetchAll("
                SELECT u.nom, r.libelle as role
                FROM user u
                JOIN role r ON u.id_role = r.id
                ORDER BY u.id_user DESC
                LIMIT 5
            ");
            
            return $stats;
            
        } catch (Exception $e) {
            error_log("Erreur statistiques utilisateurs: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Compte le nombre d'objets par utilisateur
     */
    public function countObjetsByUser(int $userId): int {
        try {
            // Pour l'instant, retourne 0 car la table objets n'a pas de champ id_user
            // Cette fonction pourra être implémentée quand la relation sera ajoutée
            return 0;
            
        } catch (Exception $e) {
            error_log("Erreur comptage objets utilisateur: " . $e->getMessage());
            return 0;
        }
    }
}
