-- Base de données : bibliotheque_db
CREATE DATABASE IF NOT EXISTS bibliotheque_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque_db;

-- Table : livres
CREATE TABLE IF NOT EXISTS livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(255) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    annee YEAR NOT NULL,
    quantite INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données de test
INSERT INTO livres (titre, auteur, categorie, annee, quantite) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Roman', 1943, 5),
('L\'Alchimiste', 'Paulo Coelho', 'Roman', 1988, 3),
('Clean Code', 'Robert C. Martin', 'Informatique', 2008, 7),
('Harry Potter et la Pierre Philosophale', 'J.K. Rowling', 'Fantasy', 1997, 4),
('Les Misérables', 'Victor Hugo', 'Classique', 1862, 2);
