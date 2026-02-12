-- Insertion des rôles par défaut
INSERT INTO role (id, libelle) VALUES (1, 'admin');
INSERT INTO role (id, libelle) VALUES (2, 'utilisateur');

-- Insertion d'un utilisateur admin par défaut
INSERT INTO user (nom, mdp, id_role)
VALUES (
  'admin',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  1
);

-- Le mot de passe hashé ci-dessus correspond à "password"
