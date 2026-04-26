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

// Récupérer les résultats de l'utilisateur
$user_id = $_SESSION['user_id'];
$results = getUserResults($user_id);

// Récupérer les statistiques de l'utilisateur
$stats = getUserStats($user_id);

// Récupérer le classement de l'utilisateur
$ranking = getUserRank($user_id);

// Définir le titre de la page
$page_title = 'Mes résultats';

// Inclure l'en-tête
include 'includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="results-header">
            <h1 class="mb-3">Mes résultats</h1>
            <p class="text-muted">Historique de vos performances aux quiz</p>
        </div>
        
        <div class="results-container">
            <?php if (empty($results)): ?>
                <div class="alert alert-info text-center p-5">
                    <p class="mb-3">Vous n'avez pas encore participé à un quiz.</p>
                    <a href="index.php" class="btn btn-primary">Commencer un quiz</a>
                </div>
            <?php else: ?>
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-tasks fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Total de quiz</h5>
                                <p class="summary-value"><?php echo $stats['total_quizzes']; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                                <h5 class="card-title">Score moyen</h5>
                                <p class="summary-value"><?php echo $stats['avg_score']; ?>%</p>
                                <div class="progress mt-2">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $stats['avg_score']; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                                <h5 class="card-title">Meilleur score</h5>
                                <p class="summary-value"><?php echo $stats['best_score']; ?>%</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-stopwatch fa-3x text-info mb-3"></i>
                                <h5 class="card-title">Temps moyen</h5>
                                <p class="summary-value"><?php echo formatTime($stats['avg_time']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-star fa-3x text-danger mb-3"></i>
                                <h5 class="card-title">Catégorie préférée</h5>
                                <p class="summary-value"><?php echo ucfirst($stats['favorite_category']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-medal fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Classement global</h5>
                                <p class="summary-value"><?php echo $ranking['rank']; ?><span class="text-muted fs-6"> / <?php echo $ranking['total_users']; ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h3 class="card-title mb-0"><i class="fas fa-history me-2"></i>Historique des quiz</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Catégorie</th>
                                        <th>Score</th>
                                        <th>Pourcentage</th>
                                        <th>Temps</th>
                                        <th>Difficulté</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($results as $result): 
                                        $percentage = round(($result['score'] / $result['total_questions']) * 100);
                                        $badgeClass = '';
                                        if ($percentage >= 80) {
                                            $badgeClass = 'bg-success';
                                        } elseif ($percentage >= 50) {
                                            $badgeClass = 'bg-warning text-dark';
                                        } else {
                                            $badgeClass = 'bg-danger';
                                        }
                                    ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y H:i', strtotime($result['date_taken'])); ?></td>
                                            <td><?php echo ucfirst($result['category']); ?></td>
                                            <td><?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?></td>
                                            <td>
                                                <div class="progress" style="height: 8px; width: 100px;">
                                                    <div class="progress-bar <?php echo $badgeClass; ?>" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                                </div>
                                                <span class="ms-2"><?php echo $percentage; ?>%</span>
                                            </td>
                                            <td><?php echo formatTime($result['time_taken']); ?></td>
                                            <td>
                                                <?php 
                                                    // Simuler une difficulté moyenne (dans une version réelle, cela viendrait de la base de données)
                                                    $difficulties = ['facile', 'moyen', 'difficile'];
                                                    $diffIndex = $result['id'] % 3;
                                                    $badgeClass = $diffIndex == 0 ? 'bg-success' : ($diffIndex == 1 ? 'bg-warning text-dark' : 'bg-danger');
                                                    echo '<span class="badge ' . $badgeClass . '">' . ucfirst($difficulties[$diffIndex]) . '</span>';
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="leaderboard.php" class="btn btn-primary">
                        <i class="fas fa-trophy me-2"></i>Voir le classement général
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    // Animation pour les valeurs numériques
    document.addEventListener('DOMContentLoaded', function() {
        // Animer les cartes de résumé
        const summaryCards = document.querySelectorAll('.card');
        summaryCards.forEach((card, index) => {
            card.style.opacity = 0;
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = 1;
                card.style.transform = 'translateY(0)';
            }, 100 + (index * 100));
        });
        
        // Animer les barres de progression
        setTimeout(() => {
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        }, 800);
    });
</script>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
