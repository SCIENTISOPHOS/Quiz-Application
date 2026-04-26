<?php
// Inclure les fichiers de configuration et fonctions
include 'includes/config.php';
include 'includes/functions.php';

// Récupérer la catégorie sélectionnée (si elle existe)
$category = isset($_GET['category']) ? $_GET['category'] : null;

// Récupérer les meilleurs scores
$topScores = getTopScores($category, 50); // Récupérer les 50 meilleurs scores

// Récupérer toutes les catégories pour le filtre
$categories = getQuizCategories();

// Définir le titre de la page
$page_title = 'Classement';

// Inclure l'en-tête
include 'includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="leaderboard-header">
            <h1 class="mb-3">Classement des meilleurs joueurs</h1>
            <p class="text-muted">Découvrez qui sont les champions de MyIUC Quiz !</p>
        </div>
        
        <div class="leaderboard-filters mb-4">
            <div class="card shadow-sm p-3">
                <div class="d-flex align-items-center flex-wrap">
                    <label for="category-filter" class="me-3 mb-0 mb-md-0"><i class="fas fa-filter me-2"></i>Filtrer par catégorie:</label>
                    <select id="category-filter" class="form-select" style="max-width: 250px;" onchange="window.location.href='leaderboard.php?category=' + this.value">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['name']; ?>" <?php echo ($category == $cat['name']) ? 'selected' : ''; ?>>
                                <?php echo $cat['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="leaderboard-container">
            <?php if (empty($topScores)): ?>
                <div class="alert alert-info text-center p-5">
                    <p class="mb-3">Aucun score n'a encore été enregistré.</p>
                    <a href="index.php" class="btn btn-primary">Commencer un quiz</a>
                </div>
            <?php else: ?>
                <div class="top-players">
                    <?php 
                    // Afficher les 3 premiers joueurs
                    $topThree = array_slice($topScores, 0, 3);
                    $positions = [1 => 'first', 2 => 'second', 3 => 'third'];
                    
                    foreach ($topThree as $index => $score): 
                        $position = $index + 1;
                        $positionClass = $positions[$position];
                    ?>
                        <div class="top-player <?php echo $positionClass; ?>-place">
                            <div class="medal">
                                <span class="medal-icon"><?php echo $position; ?></span>
                            </div>
                            <div class="player-avatar">
                                <div class="avatar-circle">
                                    <?php echo strtoupper(substr($score['username'], 0, 1)); ?>
                                </div>
                            </div>
                            <div class="player-info">
                                <h3><?php echo htmlspecialchars($score['username']); ?></h3>
                                <p class="player-score">
                                    <span class="score-value"><?php echo $score['score']; ?>/<?php echo $score['total_questions']; ?></span>
                                    <span class="score-percentage">(<?php echo round(($score['score'] / $score['total_questions']) * 100); ?>%)</span>
                                </p>
                                <p class="player-category"><i class="fas fa-tag me-2"></i><?php echo ucfirst($score['category']); ?></p>
                                <p class="player-time"><i class="fas fa-clock me-2"></i><?php echo formatTime($score['time_taken']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="card shadow-sm mt-5">
                    <div class="card-header bg-light">
                        <h3 class="card-title mb-0"><i class="fas fa-trophy me-2"></i>Classement complet</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Rang</th>
                                        <th>Joueur</th>
                                        <th>Catégorie</th>
                                        <th>Score</th>
                                        <th>Pourcentage</th>
                                        <th>Temps</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topScores as $index => $score): ?>
                                        <tr <?php echo ($index < 3) ? 'class="table-' . ($index == 0 ? 'warning' : ($index == 1 ? 'light' : 'light')) . '"' : ''; ?>>
                                            <td class="rank-cell">
                                                <span class="rank"><?php echo $index + 1; ?></span>
                                            </td>
                                            <td class="player-cell">
                                                <div class="player-name">
                                                    <span class="avatar-mini"><?php echo strtoupper(substr($score['username'], 0, 1)); ?></span>
                                                    <?php echo htmlspecialchars($score['username']); ?>
                                                </div>
                                            </td>
                                            <td><?php echo ucfirst($score['category']); ?></td>
                                            <td><?php echo $score['score']; ?>/<?php echo $score['total_questions']; ?></td>
                                            <td>
                                                <div class="progress" style="height: 8px; width: 100px;">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo round(($score['score'] / $score['total_questions']) * 100); ?>%"></div>
                                                </div>
                                                <span class="ms-2"><?php echo round(($score['score'] / $score['total_questions']) * 100); ?>%</span>
                                            </td>
                                            <td><?php echo formatTime($score['time_taken']); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($score['date_taken'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    // Animation pour les médailles
    document.addEventListener('DOMContentLoaded', function() {
        // Ajouter des effets de confetti pour le premier joueur
        if (document.querySelector('.first-place')) {
            setTimeout(function() {
                createConfetti();
            }, 1000);
        }
    });
</script>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
