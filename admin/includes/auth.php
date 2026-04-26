<?php
// Fichier de vérification d'authentification pour l'administration

// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclure les fichiers de configuration et fonctions si nécessaire
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

/**
 * Vérifie si l'utilisateur est connecté en tant qu'administrateur
 * 
 * @return bool True si l'utilisateur est un administrateur connecté, sinon False
 */
function isAdminLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

/**
 * Redirige vers la page de connexion admin si l'utilisateur n'est pas un administrateur connecté
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        // Stocker l'URL actuelle pour rediriger après la connexion
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        
        // Rediriger vers la page de connexion admin
        header('Location: login.php');
        exit;
    }
}

/**
 * Authentifie un administrateur
 * 
 * @param string $username Nom d'utilisateur
 * @param string $password Mot de passe
 * @return bool|string True si l'authentification réussit, message d'erreur sinon
 */
function adminLogin($username, $password) {
    $conn = connectDB();
    
    try {
        $stmt = $conn->prepare("SELECT id, username, password, is_admin FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Vérifier si l'utilisateur est un administrateur
            if ($user['is_admin'] != 1) {
                return "Vous n'avez pas les droits d'administration.";
            }
            
            // Mettre à jour la date de dernière connexion
            $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
            $updateStmt->bindParam(':id', $user['id']);
            $updateStmt->execute();
            
            // Démarrer la session et stocker les informations utilisateur
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            return true;
        } else {
            return "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } catch(PDOException $e) {
        return "Erreur lors de la connexion: " . $e->getMessage();
    }
}

/**
 * Génère un jeton CSRF et le stocke en session
 * 
 * @return string Jeton CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie si le jeton CSRF est valide
 * 
 * @param string $token Jeton CSRF à vérifier
 * @return bool True si le jeton est valide, sinon False
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
