<?php
// Exo 16 - Mini-App (voir slide 44) : renvoie le contenu de la table person au format JSON
require 'db.php';

// En-tête indiquant que la réponse est du JSON
header('Content-Type: application/json; charset=utf-8');

$rows = $pdo->query('SELECT id, nom, prenom, points FROM person ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
