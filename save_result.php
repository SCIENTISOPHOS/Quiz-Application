<?php
// Fichier pour enregistrer les résultats du quiz

// Inclure les fichiers de configuration et fonctions
include 'includes/config.php';
include 'includes/functions.php';

// Vérifier si la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté pour enregistrer vos résultats']);
    exit;
}

// Récupérer les données du quiz
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['answers']) || !isset($data['category']) || !isset($data['timeTaken'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

// Calculer le score
$scoreData = calculateQuizScore($data['answers'], $data['category']);

// Enregistrer le résultat
$resultId = saveQuizResult(
    $_SESSION['user_id'],
    $data['category'],
    $scoreData['score'],
    $scoreData['total_questions'],
    $data['timeTaken']
);

if ($resultId) {
    // Ajouter l'ID du résultat aux données de score
    $scoreData['result_id'] = $resultId;
    
    echo json_encode([
        'success' => true,
        'message' => 'Résultat enregistré avec succès',
        'data' => $scoreData
    ]);
} else {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de l\'enregistrement du résultat'
    ]);
}
