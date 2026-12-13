<?php
// Exo 12 - Sélection (voir slide 30) : affiche le contenu de la table person dans un tableau HTML
require 'db.php';

// Sélection de toutes les personnes
$rows = $pdo->query('SELECT id, nom, prenom, points FROM person ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Liste des personnes</h1>
    <table>
        <tr><th>ID</th><th>NOM</th><th>PRENOM</th><th>POINTS</th></tr>
        <?php foreach ($rows as $r): ?>
        <!-- htmlspecialchars : évite l'injection de HTML -->
        <tr>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['nom']) ?></td>
            <td><?= htmlspecialchars($r['prenom']) ?></td>
            <td><?= htmlspecialchars($r['points']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p><a href="index.html">Retour à l'accueil</a></p>
</body>
</html>
