<?php
// Inclure les fichiers de configuration et fonctions
include 'includes/config.php';
include 'includes/functions.php';

// Récupérer les catégories de quiz
$categories = getQuizCategories();

// Récupérer les meilleurs scores (top 3)
$topScores = getTopScores(null, 3);

// Définir le titre de la page
$page_title = 'Accueil';

// Inclure l'en-tête
include 'includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <!-- Hero Section -->
        <section class="hero-section text-center mb-5">
            <div class="row align-items-center">
                <div class="col-lg-6 text-lg-start mb-4 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-3">Testez vos connaissances avec MyIUC Quiz</h1>
                    <p class="lead mb-4">Découvrez des quiz passionnants dans différentes catégories et défiez vos amis pour devenir le champion !</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-start justify-content-center">
                        <a href="#categories" class="btn btn-primary btn-lg">
                            <i class="fas fa-play me-2"></i>Commencer un quiz
                        </a>
                        <?php if (!isLoggedIn()): ?>
                            <a href="register.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>S'inscrire
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/quiz-hero.svg" alt="Quiz Illustration" class="img-fluid hero-image">
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section id="categories" class="categories-section mb-5">
            <div class="section-header text-center mb-4">
                <h2 class="fw-bold">Catégories de Quiz</h2>
                <p class="text-muted">Choisissez une catégorie et commencez à jouer</p>
            </div>
            
            <div class="row g-4">
                <?php foreach ($categories as $category): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="category-card card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <div class="category-icon mb-3">
                                    <?php
                                    // Icônes pour chaque catégorie
                                    $icon = 'fas fa-question';
                                    switch ($category['slug']) {
                                        case 'sciences':
                                            $icon = 'fas fa-flask';
                                            break;
                                        case 'histoire':
                                            $icon = 'fas fa-landmark';
                                            break;
                                        case 'culture':
                                            $icon = 'fas fa-theater-masks';
                                            break;
                                        case 'tech':
                                            $icon = 'fas fa-laptop-code';
                                            break;
                                    }
                                    ?>
                                    <i class="<?php echo $icon; ?> fa-3x text-primary"></i>
                                </div>
                                <h3 class="card-title h5 mb-3"><?php echo $category['name']; ?></h3>
                                <p class="card-text text-muted mb-4">Testez vos connaissances en <?php echo strtolower($category['name']); ?> avec nos quiz passionnants.</p>
                                <a href="quiz.php?category=<?php echo $category['slug']; ?>" class="btn btn-primary">
                                    <i class="fas fa-play me-2"></i>Commencer
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section mb-5 py-5 bg-light rounded">
            <div class="section-header text-center mb-4">
                <h2 class="fw-bold">Pourquoi choisir MyIUC Quiz ?</h2>
                <p class="text-muted">Une expérience de quiz unique et enrichissante</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center p-3">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-brain fa-3x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3">Stimulez votre esprit</h3>
                        <p class="text-muted">Des questions variées pour tester et améliorer vos connaissances dans différents domaines.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-3">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-trophy fa-3x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3">Compétition amicale</h3>
                        <p class="text-muted">Comparez vos scores avec vos amis et grimpez dans le classement général.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-3">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-chart-line fa-3x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3">Suivez vos progrès</h3>
                        <p class="text-muted">Analysez vos performances et voyez votre progression au fil du temps.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Leaderboard Preview Section -->
        <?php if (!empty($topScores)): ?>
            <section class="leaderboard-preview-section mb-5">
                <div class="section-header text-center mb-4">
                    <h2 class="fw-bold">Meilleurs joueurs</h2>
                    <p class="text-muted">Les champions actuels de MyIUC Quiz</p>
                </div>
                
                <div class="row g-4 justify-content-center">
                    <?php foreach ($topScores as $index => $score): ?>
                        <div class="col-md-4">
                            <div class="card leaderboard-card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="position-relative mb-3">
                                        <div class="avatar-circle mx-auto">
                                            <?php echo strtoupper(substr($score['username'], 0, 1)); ?>
                                        </div>
                                        <span class="position-badge badge bg-<?php echo $index === 0 ? 'warning' : ($index === 1 ? 'secondary' : 'danger'); ?>">
                                            #<?php echo $index + 1; ?>
                                        </span>
                                    </div>
                                    <h3 class="card-title h5 mb-2"><?php echo htmlspecialchars($score['username']); ?></h3>
                                    <p class="text-muted mb-2"><?php echo ucfirst($score['category']); ?></p>
                                    <p class="score-value fw-bold mb-3">
                                        <?php echo $score['score']; ?>/<?php echo $score['total_questions']; ?>
                                        <span class="text-muted">(<?php echo round(($score['score'] / $score['total_questions']) * 100); ?>%)</span>
                                    </p>
                                    <p class="text-muted">
                                        <i class="fas fa-clock me-2"></i><?php echo formatTime($score['time_taken']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center mt-4">
                    <a href="leaderboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-trophy me-2"></i>Voir le classement complet
                    </a>
                </div>
            </section>
        <?php endif; ?>

        <!-- Call to Action Section -->
        <section class="cta-section text-center p-5 rounded">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-3">Prêt à relever le défi ?</h2>
                    <p class="lead mb-4">Rejoignez notre communauté de quiz et testez vos connaissances dès maintenant !</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="#categories" class="btn btn-primary btn-lg">
                            <i class="fas fa-play me-2"></i>Commencer un quiz
                        </a>
                        <?php if (!isLoggedIn()): ?>
                            <a href="register.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>S'inscrire
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
