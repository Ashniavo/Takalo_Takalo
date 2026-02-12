<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 bg-dark p-0">
                <div class="p-3">
                    <h5 class="text-white mb-4">Admin Takalo</h5>
                    <nav class="nav flex-column">
                        <a href="/admin/dashboard" class="nav-link text-white">
                            Dashboard
                        </a>
                        <a href="/admin/categories" class="nav-link text-white active bg-primary">
                            Catégories
                        </a>
                        <a href="/admin/objets" class="nav-link text-white">
                            Objets
                        </a>
                        <a href="/admin/users" class="nav-link text-white">
                            Utilisateurs
                        </a>
                        <a href="/logout" class="nav-link text-white">
                            Déconnexion
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">
                <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Ajouter une catégorie</h2>
                    <a href="/admin/categories" class="btn btn-secondary">
                        Retour à la liste
                    </a>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST" action="/admin/categories/ajout">
                                    <div class="mb-3">
                                        <label for="libelle" class="form-label">Libellé de la catégorie *</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="libelle" 
                                               name="libelle" 
                                               value="<?= isset($libelle) ? htmlspecialchars($libelle) : '' ?>"
                                               placeholder="Entrez le libellé de la catégorie"
                                               required>
                                        <div class="form-text">
                                            Le libellé doit être unique et ne pas être vide.
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="button" 
                                                class="btn btn-secondary" 
                                                onclick="window.location.href='/admin/categories'">
                                            Annuler
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            Enregistrer
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations supplémentaires -->
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    Informations
                                </h6>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        Le libellé de la catégorie sera utilisé pour classer les objets
                                    </li>
                                    <li class="mb-2">
                                        Une catégorie ne peut pas être supprimée si des objets y sont associés
                                    </li>
                                    <li class="mb-2">
                                        Les catégories sont triées par ordre alphabétique
                                    </li>
                                    <li>
                                        <strong>Conseil:</strong> Utilisez des libellés clairs et descriptifs
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus sur le champ libellé
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('libelle').focus();
        });

        // Validation côté client
        document.querySelector('form').addEventListener('submit', function(e) {
            const libelle = document.getElementById('libelle').value.trim();
            
            if (libelle.length < 2) {
                e.preventDefault();
                alert('Le libellé doit contenir au moins 2 caractères');
                return false;
            }
            
            if (libelle.length > 255) {
                e.preventDefault();
                alert('Le libellé ne doit pas dépasser 255 caractères');
                return false;
            }
        });
    </script>
</body>
</html>
