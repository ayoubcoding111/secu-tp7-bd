<?php
// Connexion à MySQL (voir slide 2 : localhost, 3306, root, mot de passe vide)
$host = 'localhost';
$port = 3306;
$user = 'root';
// Mot de passe vide par défaut (exigé par le TP) ; peut être fourni via la variable d'environnement DB_PASS
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbname = 'db_persons';

try {
    // PDO : exceptions activées pour détecter les erreurs SQL
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . htmlspecialchars($e->getMessage()));
}
