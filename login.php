<?php
// Inclure les fichiers de configuration et fonctions
include 'includes/config.php';
include 'includes/functions.php';

// Vérifier si l'utilisateur est déjà connecté
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Traiter le formulaire de connexion
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $result = login($username, $password);
        
        if ($result === true) {
            // Redirection vers la page d'accueil
            header('Location: index.php');
            exit;
        } else {
            $error = $result;
        }
    }
}

// Définir le titre de la page
$page_title = 'Connexion';

// Inclure l'en-tête
include 'includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm auth-card">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h2 class="card-title mb-0"><i class="fas fa-sign-in-alt me-2"></i>Connexion</h2>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post" action="login.php" class="auth-form">
                            <div class="mb-3">
                                <label for="username" class="form-label">Nom d'utilisateur</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light text-center py-3">
                        <p class="mb-0">Vous n'avez pas de compte ? <a href="register.php" class="text-primary">S'inscrire</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
