<?php
// Exo 15 - Suppression d'une personne (voir slides 40-41)
require 'db.php';

// Récupération de l'id envoyé par le formulaire (POST)
$id = $_POST['valId'] ?? '';

// Requête préparée : supprime la ligne dont l'id correspond
$stmt = $pdo->prepare('DELETE FROM person WHERE id = ?');
$stmt->execute([(int)$id]);

// Redirection vers la liste des personnes (voir slide 41)
header('Location: persons.php');
exit;
