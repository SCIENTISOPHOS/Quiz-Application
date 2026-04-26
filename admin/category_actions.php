<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclure les fichiers nécessaires
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';

// Vérifier si l'utilisateur est un administrateur connecté
requireAdmin();

// Vérifier si la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['alert'] = [
        'type' => 'danger',
        'message' => 'Méthode non autorisée.'
    ];
    header('Location: categories.php');
    exit;
}

// Vérifier le jeton CSRF
if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    $_SESSION['alert'] = [
        'type' => 'danger',
        'message' => 'Erreur de sécurité. Veuillez réessayer.'
    ];
    header('Location: categories.php');
    exit;
}

// Récupérer l'action demandée
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Connexion à la base de données
$conn = connectDB();

switch ($action) {
    case 'add':
        // Ajouter une catégorie
        $name = trim($_POST['name']);
        $slug = trim($_POST['slug']);
        $icon = trim($_POST['icon']);
        $description = trim($_POST['description']);
        
        // Valider les champs
        if (empty($name) || empty($slug)) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Le nom et le slug sont obligatoires.'
            ];
            header('Location: categories.php');
            exit;
        }
        
        try {
            // Vérifier si le slug existe déjà
            $stmt = $conn->prepare("SELECT id FROM categories WHERE slug = :slug");
            $stmt->bindParam(':slug', $slug);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['alert'] = [
                    'type' => 'danger',
                    'message' => 'Ce slug est déjà utilisé.'
                ];
                header('Location: categories.php');
                exit;
            }
            
            // Insérer la nouvelle catégorie
            $stmt = $conn->prepare("
                INSERT INTO categories (name, slug, description, icon) 
                VALUES (:name, :slug, :description, :icon)
            ");
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':slug', $slug);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':icon', $icon);
            $stmt->execute();
            
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Catégorie ajoutée avec succès.'
            ];
        } catch(PDOException $e) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Erreur lors de l\'ajout de la catégorie: ' . $e->getMessage()
            ];
        }
        
        header('Location: categories.php');
        break;
        
    case 'edit':
        // Modifier une catégorie
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $slug = trim($_POST['slug']);
        $icon = trim($_POST['icon']);
        $description = trim($_POST['description']);
        
        // Valider les champs
        if (empty($name) || empty($slug)) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Le nom et le slug sont obligatoires.'
            ];
            header('Location: categories.php');
            exit;
        }
        
        try {
            // Vérifier si le slug existe déjà pour une autre catégorie
            $stmt = $conn->prepare("SELECT id FROM categories WHERE slug = :slug AND id != :id");
            $stmt->bindParam(':slug', $slug);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['alert'] = [
                    'type' => 'danger',
                    'message' => 'Ce slug est déjà utilisé par une autre catégorie.'
                ];
                header('Location: categories.php');
                exit;
            }
            
            // Mettre à jour la catégorie
            $stmt = $conn->prepare("
                UPDATE categories 
                SET name = :name, slug = :slug, description = :description, icon = :icon 
                WHERE id = :id
            ");
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':slug', $slug);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':icon', $icon);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            // Mettre à jour les questions associées à cette catégorie
            $stmt = $conn->prepare("
                UPDATE questions 
                SET category = :new_slug 
                WHERE category = (
                    SELECT slug FROM categories WHERE id = :id
                )
            ");
            
            $stmt->bindParam(':new_slug', $slug);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Catégorie mise à jour avec succès.'
            ];
        } catch(PDOException $e) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Erreur lors de la mise à jour de la catégorie: ' . $e->getMessage()
            ];
        }
        
        header('Location: categories.php');
        break;
        
    case 'delete':
        // Supprimer une catégorie
        $id = (int)$_POST['id'];
        
        try {
            // Vérifier si des questions utilisent cette catégorie
            $stmt = $conn->prepare("
                SELECT COUNT(*) as count 
                FROM questions 
                WHERE category = (
                    SELECT slug FROM categories WHERE id = :id
                )
            ");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            if ($count > 0) {
                $_SESSION['alert'] = [
                    'type' => 'danger',
                    'message' => 'Impossible de supprimer cette catégorie car elle est utilisée par ' . $count . ' question(s).'
                ];
                header('Location: categories.php');
                exit;
            }
            
            // Supprimer la catégorie
            $stmt = $conn->prepare("DELETE FROM categories WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Catégorie supprimée avec succès.'
            ];
        } catch(PDOException $e) {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Erreur lors de la suppression de la catégorie: ' . $e->getMessage()
            ];
        }
        
        header('Location: categories.php');
        break;
        
    default:
        $_SESSION['alert'] = [
            'type' => 'danger',
            'message' => 'Action non reconnue.'
        ];
        header('Location: categories.php');
        break;
}
