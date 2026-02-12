# TODO Sharon
    - [ok] fonction                          // Sharon
        - [ok] login
            - [ok] insertUser(id_role)
            - [ok] getUser(id_user)
            - [ok] authenticate($nom, $mdp)
            - [ok] logout()
            - [ok] showLogin()
            - [ok] isLoggedIn()
            - [ok] getCurrentUser()
            - [ok] requireAuth()
    - [] BackOffice (admin)                
        - [ok] fonction  
            - [ok] login
                - [ok] userExist() => existsByName()
                - [ok] insertAdmin() => create()
            - [ok] gestion categ
                - [ok] insertCategorie()
                - [ok] getAllCategorie()
        - [ok] pages
            - [ok] login
                - [ok] login par defaut
                - [ok] gestion categorie

    - [ok] Insert login par defaut dans la base  
    - [ok] Formulaire login.php dans app/views/login.php
    - [ok] Ajouter un repertoire models
    - [ok] User.php => authenticate(), getById(), existsByName(), create()
    - [ok] AuthController.php => login, logout, showLogin(), insertUser(), getUser()
    - [ok] Routes configurées dans app/config/routes.php
    - [ok] Base de données configurée avec identifiants sharon/sharon
    - [ok] Système de sessions PHP mis en place
    - [ok] Hash des mots de passe avec password_hash()
    - [ok] Utilisateur par défaut: admin/password
    - [ok] CategorieController.php créé avec toutes les méthodes CRUD
    - [ok] Categorie.php modèle créé avec getAll(), getById(), create(), delete()
    - [ok] Vues admin créées: gestion_categories.php, ajout_categorie.php
    - [ok] Conversion des données Collection -> Array avec getData()
    - [] Protection admin (middleware) dans app/middlewares/AuthMiddleware.php 
## 🎯 Objectifs complétés

### 1. AuthController (app/controllers/AuthController.php)
- ✅ **showLogin()** - Affiche la page de connexion
- ✅ **login()** - Traite l'authentification
- ✅ **logout()** - Déconnexion
- ✅ **insertUser($id_role)** - Crée un nouvel utilisateur
- ✅ **getUser($id_user)** - Récupère un utilisateur par ID
- ✅ **isLoggedIn()** - Vérifie si l'utilisateur est connecté
- ✅ **getCurrentUser()** - Retourne l'utilisateur connecté
- ✅ **requireAuth()** - Middleware de protection

### 2. User Model (app/models/User.php)
- ✅ **authenticate()** - Authentification avec vérification de mot de passe hashé
- ✅ **getById()** - Récupération par ID
- ✅ **existsByName()** - Vérification d'existence par nom
- ✅ **create()** - Création d'utilisateur avec hash du mot de passe

### 3. Routes (app/config/routes.php)
- ✅ **GET /login** - Page de connexion
- ✅ **POST /login** - Traitement du formulaire
- ✅ **GET /logout** - Déconnexion

### 4. Vue (app/views/login.php)
- ✅ Formulaire de connexion stylisé
- ✅ Affichage des erreurs
- ✅ Support Bootstrap

### 5. Base de données
- ✅ Script SQL pour créer les rôles (admin, utilisateur)
- ✅ Utilisateur par défaut: admin / password

## 🔧 Corrections techniques
- ✅ **Connexion DB**: Utilise PdoWrapper avec les identifiants sharon/sharon
- ✅ **Conversion des données**: getData() pour convertir Collection en array
- ✅ **Sécurité**: Hash des mots de passe avec password_hash()
- ✅ **Sessions**: Gestion complète des sessions utilisateur

## 📁 Fichiers créés/modifiés
- `app/controllers/AuthController.php` - Contrôleur d'authentification complet
- `app/models/User.php` - Modèle utilisateur avec toutes les méthodes CRUD
- `app/views/login.php` - Formulaire de connexion stylisé Bootstrap
- `app/config/routes.php` - Routes d'authentification configurées
- `sql/2026_02_11-01-rolesEtUser.sql` - Script SQL pour rôles et utilisateur par défaut
- `app/config/config.php` - Configuration base de données mise à jour

## 🚀 Fonctionnalités opérationnelles
- ✅ Authentification sécurisée avec hash de mots de passe
- ✅ Sessions PHP pour maintien de connexion
- ✅ Création d'utilisateurs avec rôle spécifié
- ✅ Récupération des infos utilisateur par ID
- ✅ Déconnexion et destruction de session
- ✅ Middleware de protection des routes (requireAuth)
- ✅ Interface utilisateur responsive avec gestion d'erreurs

---

## 🔄 Prochaines étapes (BackOffice Admin)
- [] Protection admin (middleware) dans app/middlewares/AuthMiddleware.php
- [] Gestion catégories
  - [] insertCategorie()
  - [] getAllCategorie()
- [] Page gestion catégorie
- [] Interface admin complète 