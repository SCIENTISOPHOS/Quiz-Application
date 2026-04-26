<?php
// Informations de connexion à la base de données
$db_host = 'localhost';
$db_name = 'myiuc_quiz';
$db_user = 'root';
$db_pass = '';

// Connexion à la base de données
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données: " . $conn->connect_error);
}

// Définir le jeu de caractères
$conn->set_charset("utf8mb4");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Autres configurations, comme la connexion à la base de données, constantes, etc.

// Démarrer la session

// Définir le nom de l'application
$app_name = "MyIUC QUIZ";
?>