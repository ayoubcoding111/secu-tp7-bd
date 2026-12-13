-- Exo 4 : création de la base de données (voir slide 11)
CREATE DATABASE IF NOT EXISTS db_persons;

-- Exo 6 : sélection de la base, puis création de la table person (voir slide 15)
USE db_persons;

CREATE TABLE IF NOT EXISTS person (
    id     INT AUTO_INCREMENT PRIMARY KEY, -- identifiant auto-incrémenté
    nom    VARCHAR(50) NOT NULL,           -- nom (chaîne)
    prenom VARCHAR(50) NOT NULL,           -- prénom (chaîne)
    points INT NOT NULL                    -- points (entier)
);

-- Quelques lignes de test (Exo 12 : tableau bien rempli, voir slide 30)
INSERT INTO person (nom, prenom, points) VALUES
    ('WOOD', 'ROSIE', 13),
    ('SMITH', 'JOHN', 20),
    ('DOE', 'JANE', 15);
