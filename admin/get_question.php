<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclure les fichiers nécessaires
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Vérifier si l'utilisateur est un administrateur connecté
if (!isAdminLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

// Vérifier si l'ID de la question est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'ID de question non valide']);
    exit;
}

$questionId = (int)$_GET['id'];

// Récupérer les détails de la question
$question = getQuestionDetails($questionId);

if (!$question) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Question non trouvée']);
    exit;
}

// Renvoyer les détails de la question au format JSON
header('Content-Type: application/json');
echo json_encode(['success' => true, 'question' => $question]);
