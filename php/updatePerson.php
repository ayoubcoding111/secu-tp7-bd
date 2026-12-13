<?php
// Exo 14 - Mise à jour d'une personne (voir slide 37)
require 'db.php';

// Récupération des données envoyées par le formulaire (POST)
$id     = $_POST['valId'] ?? '';
$nom    = $_POST['valNom'] ?? '';
$prenom = $_POST['valPrenom'] ?? '';
$points = $_POST['valPoints'] ?? '';

// Requête préparée : modifie la ligne dont l'id correspond
$stmt = $pdo->prepare('UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?');
$stmt->execute([$nom, $prenom, (int)$points, (int)$id]);

// Redirection vers la liste des personnes (voir slide 37, étape 3)
header('Location: persons.php');
exit;
