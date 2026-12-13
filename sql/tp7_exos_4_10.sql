-- Remise à zéro de la base du TP (vide auparavant)
DROP DATABASE IF EXISTS db_persons;

-- Exo 4 : Création de la base de données (voir slide 11)
CREATE DATABASE db_persons;

-- Exo 5 : Consultation de la liste des BD (voir slide 13)
SHOW DATABASES;

-- Exo 6 : Sélection de la BD puis création de la table person (voir slide 15)
USE db_persons;
CREATE TABLE person (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nom    VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    points INT NOT NULL
);

-- Exo 7 : Consultation des tables (db_persons puis mysql) (voir slide 17)
SHOW TABLES;
SHOW TABLES FROM mysql;

-- Exo 8 : Lire le contenu d'une table (INFORMATION_SCHEMA.PARTITIONS) (voir slide 19)
USE information_schema;
SELECT table_catalog, table_name, avg_row_length FROM partitions LIMIT 5;
SELECT table_name FROM partitions LIMIT 5;

-- Exo 9 : Afficher la structure d'une table (voir slide 21)
USE db_persons;
DESCRIBE person;
DESCRIBE information_schema.partitions;

-- Exo 10 : CRUD sur la table person (voir slide 23)
-- Insérer des lignes
INSERT INTO person (nom, prenom, points) VALUES ('WOOD', 'ROSIE', 13);
INSERT INTO person (nom, prenom, points) VALUES ('SMITH', 'JOHN', 20);
INSERT INTO person (nom, prenom, points) VALUES ('DOE', 'JANE', 15);
SELECT * FROM person;
-- Modifier une ligne
UPDATE person SET points = 25 WHERE id = 2;
SELECT * FROM person;
-- Supprimer une ligne
DELETE FROM person WHERE id = 3;
SELECT * FROM person;
