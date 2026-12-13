<?php
// Exo 13 - Insertion d'une personne dans la table person (voir slide 33)
require 'db.php';

// Récupération des données envoyées par le formulaire (POST)
$nom    = $_POST['valNom'] ?? '';
$prenom = $_POST['valPrenom'] ?? '';
$points = $_POST['valPoints'] ?? '';

// Requête préparée : protège contre les injections SQL
$stmt = $pdo->prepare('INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)');
$stmt->execute([$nom, $prenom, (int)$points]);

// Redirection vers la liste des personnes (voir slide 33, étape 3)
header('Location: persons.php');
exit;
