<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Ajouter une personne</h1>
    <!-- Exo 13 - Formulaire d'ajout (voir slide 32) : envoie les données en POST vers addPerson.php -->
    <form action="addPerson.php" method="POST">
        <label for="form_nom">Nom</label>
        <input type="text" name="valNom" id="form_nom" required>

        <label for="form_prenom">Prénom</label>
        <input type="text" name="valPrenom" id="form_prenom" required>

        <label for="form_points">Points</label>
        <input type="number" name="valPoints" id="form_points" required>

        <input type="submit" value="Ajouter">
    </form>
    <p><a href="index.html">Retour à l'accueil</a></p>
</body>
</html>
