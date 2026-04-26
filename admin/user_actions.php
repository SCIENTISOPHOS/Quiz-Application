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
    header('Location: users.php');
    exit;
}

// Vérifier le jeton CSRF
if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    $_SESSION['alert'] = [
        'type' => 'danger',
        'message' => 'Erreur de sécurité. Veuillez réessayer.'
    ];
    header('Location: users.php');
    exit;
}

// Récupérer l'action demandée
$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'add':
        // Ajouter un utilisateur
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $is_admin = isset($_POST['is_admin']) ? 1 : 0;
        
        // Valider les champs
        if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Tous les champs sont obligatoires.'
            ];
            header('Location: users.php');
            exit;
        }
        
        // Vérifier si les mots de passe correspondent
        if ($password !== $confirm_password) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Les mots de passe ne correspondent pas.'
            ];
            header('Location: users.php');
            exit;
        }
        
        // Vérifier la longueur du mot de passe
        if (strlen($password) < 6) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Le mot de passe doit contenir au moins 6 caractères.'
            ];
            header('Location: users.php');
            exit;
        }
        
        // Créer l'utilisateur
        $result = createUser([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'is_admin' => $is_admin
        ]);
        
        if (is_numeric($result)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Utilisateur ajouté avec succès.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => $result
            ];
        }
        
        header('Location: users.php');
        break;
        
    case 'edit':
        // Modifier un utilisateur
        $id = (int)$_POST['id'];
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $is_admin = isset($_POST['is_admin']) ? 1 : 0;
        
        // Valider les champs
        if (empty($username) || empty($email)) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Le nom d\'utilisateur et l\'email sont obligatoires.'
            ];
            header('Location: users.php');
            exit;
        }
        
        // Vérifier si les mots de passe correspondent
        if (!empty($password) && $password !== $confirm_password) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Les mots de passe ne correspondent pas.'
            ];
            header('Location: users.php');
            exit;
        }
        
        // Vérifier la longueur du mot de passe
        if (!empty($password) && strlen($password) < 6) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Le mot de passe doit contenir au moins 6 caractères.'
            ];
            header('Location: users.php');
            exit;
        }
        
        // Préparer les données à mettre à jour
        $data = [
            'username' => $username,
            'email' => $email,
            'is_admin' => $is_admin
        ];
        
        // Ajouter le mot de passe s'il est fourni
        if (!empty($password)) {
            $data['password'] = $password;
        }
        
        // Mettre à jour l'utilisateur
        $result = updateUser($id, $data);
        
        if ($result === true) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Utilisateur mis à jour avec succès.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => $result
            ];
        }
        
        header('Location: users.php');
        break;
        
    case 'delete':
        // Supprimer un utilisateur
        $id = (int)$_POST['id'];
        
        // Vérifier si l'utilisateur n'est pas en train de se supprimer lui-même
        if ($id == $_SESSION['user_id']) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Vous ne pouvez pas supprimer votre propre compte.'
            ];
            header('Location: users.php');
            exit;
        }
        
        // Supprimer l'utilisateur
        $result = deleteUser($id);
        
        if ($result) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Utilisateur supprimé avec succès.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Erreur lors de la suppression de l\'utilisateur.'
            ];
        }
        
        header('Location: users.php');
        break;
        
    default:
        $_SESSION['alert'] = [
            'type' => 'danger',
            'message' => 'Action non reconnue.'
        ];
        header('Location: users.php');
        break;
}
