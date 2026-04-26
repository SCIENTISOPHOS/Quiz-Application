<?php
// Inclure les fichiers de configuration et fonctions
include 'includes/config.php';
include 'includes/functions.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    // Rediriger vers la page de connexion
    header('Location: login.php');
    exit;
}

// Récupérer les informations de l'utilisateur
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Définir le titre de la page
$page_title = 'Mon profil';

// Inclure l'en-tête
include 'includes/header.php';
?>

<main class="profile-page">
    <div class="container">
        <div class="profile-container">
            <div class="profile-header">
                <h1>Mon profil</h1>
                <p>Bienvenue, <?php echo htmlspecialchars($username); ?> !</p>
            </div>
            
            <div class="profile-details">
                <h2>Informations du compte</h2>
                <p><strong>Nom d'utilisateur:</strong> <?php echo htmlspecialchars($username); ?></p>
                <p><strong>ID utilisateur:</strong> <?php echo $user_id; ?></p>
                
                <div class="profile-actions">
                    <a href="#" class="btn btn-outline">Modifier le profil</a>
                    <a href="#" class="btn btn-outline">Changer le mot de passe</a>
                </div>
            </div>
            
            <div class="profile-results">
                <h2>Mes derniers résultats</h2>
                <p>Aucun résultat enregistré pour le moment.</p>
            </div>
        </div>
    </div>
</main>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
