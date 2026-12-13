<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Supprimer une personne</h1>
    <!-- Exo 15 - Formulaire de suppression (voir slide 40) : envoie l'id en POST vers deletePerson.php -->
    <form action="deletePerson.php" method="POST">
        <label for="form_id">Id de la personne</label>
        <input type="number" name="valId" id="form_id" required>

        <input type="submit" value="Supprimer">
    </form>
    <p><a href="index.html">Retour à l'accueil</a></p>
</body>
</html>
