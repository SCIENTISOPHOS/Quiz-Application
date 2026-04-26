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
requireAdmin();

// Vérifier si la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['alert'] = [
        'type' => 'danger',
        'message' => 'Méthode non autorisée.'
    ];
    header('Location: questions.php');
    exit;
}

// Vérifier le jeton CSRF
if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    $_SESSION['alert'] = [
        'type' => 'danger',
        'message' => 'Erreur de sécurité. Veuillez réessayer.'
    ];
    header('Location: questions.php');
    exit;
}

// Récupérer l'action demandée
$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'add':
        // Ajouter une question
        $question = trim($_POST['question']);
        $category = trim($_POST['category']);
        $difficulty = trim($_POST['difficulty']);
        $options = isset($_POST['options']) ? $_POST['options'] : [];
        
        // Valider les champs
        if (empty($question) || empty($category) || empty($difficulty)) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Tous les champs sont obligatoires.'
            ];
            header('Location: questions.php');
            exit;
        }
        
        // Valider les options
        if (count($options) < 2) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Vous devez ajouter au moins 2 options.'
            ];
            header('Location: questions.php');
            exit;
        }
        
        // Vérifier qu'au moins une option est correcte
        $hasCorrectOption = false;
        foreach ($options as $option) {
            if (isset($option['is_correct']) && $option['is_correct'] == 1) {
                $hasCorrectOption = true;
                break;
            }
        }
        
        if (!$hasCorrectOption) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Vous devez marquer au moins une option comme correcte.'
            ];
            header('Location: questions.php');
            exit;
        }
        
        // Créer la question
        $result = createQuestion([
            'question' => $question,
            'category' => $category,
            'difficulty' => $difficulty,
            'options' => $options
        ]);
        
        if (is_numeric($result)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Question ajoutée avec succès.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => $result
            ];
        }
        
        header('Location: questions.php');
        break;
        
    case 'edit':
        // Modifier une question
        $id = (int)$_POST['id'];
        $question = trim($_POST['question']);
        $category = trim($_POST['category']);
        $difficulty = trim($_POST['difficulty']);
        $options = isset($_POST['options']) ? $_POST['options'] : [];
        
        // Valider les champs
        if (empty($question) || empty($category) || empty($difficulty)) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Tous les champs sont obligatoires.'
            ];
            header('Location: questions.php');
            exit;
        }
        
        // Valider les options
        if (count($options) < 2) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Vous devez ajouter au moins 2 options.'
            ];
            header('Location: questions.php');
            exit;
        }
        
        // Vérifier qu'au moins une option est correcte
        $hasCorrectOption = false;
        foreach ($options as $option) {
            if (isset($option['is_correct']) && $option['is_correct'] == 1) {
                $hasCorrectOption = true;
                break;
            }
        }
        
        if (!$hasCorrectOption) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Vous devez marquer au moins une option comme correcte.'
            ];
            header('Location: questions.php');
            exit;
        }
        
        // Mettre à jour la question
        $result = updateQuestion($id, [
            'question' => $question,
            'category' => $category,
            'difficulty' => $difficulty,
            'options' => $options
        ]);
        
        if ($result === true) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Question mise à jour avec succès.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => $result
            ];
        }
        
        header('Location: questions.php');
        break;
        
    case 'delete':
        // Supprimer une question
        $id = (int)$_POST['id'];
        
        // Supprimer la question
        $result = deleteQuestion($id);
        
        if ($result) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Question supprimée avec succès.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Erreur lors de la suppression de la question.'
            ];
        }
        
        header('Location: questions.php');
        break;
        
    default:
        $_SESSION['alert'] = [
            'type' => 'danger',
            'message' => 'Action non reconnue.'
        ];
        header('Location: questions.php');
        break;
}
