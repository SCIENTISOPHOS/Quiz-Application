<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclure le fichier d'authentification
require_once 'auth.php';

// Vérifier si l'utilisateur est un administrateur connecté
requireAdmin();

// Déterminer la page active
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Administration MyIUC Quiz' : 'Administration MyIUC Quiz'; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-brain me-2"></i>MyIUC Quiz</h3>
                <p>Administration</p>
            </div>
            <ul class="sidebar-menu">
                <li class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                    <a href="index.php"><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</a>
                </li>
                <li class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                    <a href="users.php"><i class="fas fa-users me-2"></i>Utilisateurs</a>
                </li>
                <li class="<?php echo $current_page == 'questions.php' ? 'active' : ''; ?>">
                    <a href="questions.php"><i class="fas fa-question-circle me-2"></i>Questions</a>
                </li>
                <li class="<?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
                    <a href="categories.php"><i class="fas fa-tags me-2"></i>Catégories</a>
                </li>
                <li class="<?php echo $current_page == 'results.php' ? 'active' : ''; ?>">
                    <a href="results.php"><i class="fas fa-chart-bar me-2"></i>Résultats</a>
                </li>
                <li>
                    <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt me-2"></i>Voir le site</a>
                </li>
                <li>
                    <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <button id="sidebar-toggle" class="btn btn-link">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="d-flex align-items-center ms-auto">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i><?php echo $_SESSION['username']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content -->
            <div class="content-wrapper">
                <!-- Alerts -->
                <?php if (isset($_SESSION['alert'])): ?>
                    <div class="alert alert-<?php echo $_SESSION['alert']['type']; ?> alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['alert']['message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['alert']); ?>
                <?php endif; ?>

