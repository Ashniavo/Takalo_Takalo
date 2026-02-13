-- Insertion de données pour les catégories de test
USE takalo_takalo;

-- Catégories par défaut pour Takalo Takalo
INSERT INTO categorie (libelle) VALUES 
('Électronique'),
('Informatique'),
('Vêtements'),
('Livres'),
('Jeux vidéo'),
('Sports et Loisirs'),
('Maison et Jardin'),
('Automobile'),
('Beauté et Santé'),
('Alimentation'),
('Bébés et Enfants'),
('Art et Collection'),
('Musique et Instruments'),
('Bureaux et Fournitures'),
('Animaux et Accessoires');

-- Vérification des données insérées
SELECT 
    id,
    libelle,
    'Nombre d\'objets' as objets_count
FROM categorie 
ORDER BY libelle;
