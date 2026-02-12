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
                    <h2>Gestion des catégories</h2>
                    <a href="/admin/categories/ajout" class="btn btn-primary">
                        Ajouter une catégorie
                    </a>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $_SESSION['success'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $_SESSION['error'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <?php if (empty($categories)): ?>
                            <div class="text-center py-5">
                                <h5 class="text-muted mb-3">Aucune catégorie trouvée</h5>
                                <p class="text-muted">Commencez par ajouter votre première catégorie.</p>
                                <a href="/admin/categories/ajout" class="btn btn-primary">
                                    Ajouter une catégorie
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Libellé</th>
                                            <th>Nombre d'objets</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($categories as $categorie): ?>
                                            <tr>
                                                <td><?= $categorie['id'] ?></td>
                                                <td><?= htmlspecialchars($categorie['libelle']) ?></td>
                                                <td>
                                                    <span class="badge bg-info">0</span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-warning" 
                                                                onclick="editCategorie(<?= $categorie['id'] ?>, '<?= htmlspecialchars($categorie['libelle']) ?>')">
                                                            Modifier
                                                        </button>
                                                        <button class="btn btn-sm btn-danger" 
                                                                onclick="deleteCategorie(<?= $categorie['id'] ?>, '<?= htmlspecialchars($categorie['libelle']) ?>')">
                                                            Supprimer
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmation de suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer la catégorie <strong id="categorieNom"></strong> ?</p>
                    <p class="text-danger">
                        Cette action est irréversible.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">
                        Supprimer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let categorieToDelete = null;

        function deleteCategorie(id, nom) {
            categorieToDelete = id;
            document.getElementById('categorieNom').textContent = nom;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        document.getElementById('confirmDelete').addEventListener('click', function() {
            if (categorieToDelete) {
                fetch(`/admin/categories/${categorieToDelete}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert('Erreur lors de la suppression: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erreur lors de la suppression');
                });
            }
        });

        function editCategorie(id, nom) {
            // TODO: Implémenter la modification
            alert('Fonction de modification à implémenter');
        }
    </script>
</body>
</html>
