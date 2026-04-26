<?php
// Définir le titre de la page
$page_title = 'Tableau de bord';

// Inclure l'en-tête
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Récupérer les statistiques pour le tableau de bord
$stats = getDashboardStats();
?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item active">Tableau de bord</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <!-- Statistiques générales -->
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $stats['total_users']; ?></h3>
                            <p>Utilisateurs</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <small class="text-muted">
                            <i class="fas fa-user-plus me-1"></i>
                            <?php echo $stats['new_users']; ?> nouveaux ce mois-ci
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon bg-success">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $stats['total_questions']; ?></h3>
                            <p>Questions</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <small class="text-muted">
                            <i class="fas fa-tags me-1"></i>
                            <?php echo count($stats['questions_by_category']); ?> catégories
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon bg-info">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $stats['total_quizzes']; ?></h3>
                            <p>Quiz complétés</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <small class="text-muted">
                            <i class="fas fa-chart-line me-1"></i>
                            Statistiques détaillées
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="stat-details">
                            <h3>
                                <?php 
                                    // Calculer le score moyen
                                    $totalScore = 0;
                                    $totalQuestions = 0;
                                    foreach ($stats['recent_activity'] as $activity) {
                                        $totalScore += $activity['score'];
                                        $totalQuestions += $activity['total_questions'];
                                    }
                                    echo $totalQuestions > 0 ? round(($totalScore / $totalQuestions) * 100) : 0;
                                ?>%
                            </h3>
                            <p>Score moyen</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <small class="text-muted">
                            <i class="fas fa-chart-bar me-1"></i>
                            Basé sur les derniers résultats
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Répartition des questions par catégorie -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-chart-pie me-2"></i>Questions par catégorie</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Catégorie</th>
                                        <th>Nombre</th>
                                        <th>Pourcentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    foreach ($stats['questions_by_category'] as $category): 
                                        $percentage = round(($category['count'] / $stats['total_questions']) * 100);
                                    ?>
                                        <tr>
                                            <td><?php echo ucfirst($category['category']); ?></td>
                                            <td><?php echo $category['count']; ?></td>
                                            <td>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                                </div>
                                                <span class="ms-2"><?php echo $percentage; ?>%</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Répartition des questions par difficulté -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-chart-bar me-2"></i>Questions par difficulté</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Difficulté</th>
                                        <th>Nombre</th>
                                        <th>Pourcentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    foreach ($stats['questions_by_difficulty'] as $difficulty): 
                                        $percentage = round(($difficulty['count'] / $stats['total_questions']) * 100);
                                        $badgeClass = '';
                                        switch ($difficulty['difficulty']) {
                                            case 'facile':
                                                $badgeClass = 'bg-success';
                                                break;
                                            case 'moyen':
                                                $badgeClass = 'bg-warning text-dark';
                                                break;
                                            case 'difficile':
                                                $badgeClass = 'bg-danger';
                                                break;
                                        }
                                    ?>
                                        <tr>
                                            <td>
                                                <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($difficulty['difficulty']); ?></span>
                                            </td>
                                            <td><?php echo $difficulty['count']; ?></td>
                                            <td>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar <?php echo $badgeClass; ?>" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                                </div>
                                                <span class="ms-2"><?php echo $percentage; ?>%</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activité récente -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-history me-2"></i>Activité récente</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Utilisateur</th>
                                        <th>Catégorie</th>
                                        <th>Score</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['recent_activity'] as $activity): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($activity['username']); ?></td>
                                            <td><?php echo ucfirst($activity['category']); ?></td>
                                            <td>
                                                <?php 
                                                    $percentage = round(($activity['score'] / $activity['total_questions']) * 100);
                                                    $badgeClass = $percentage >= 80 ? 'bg-success' : ($percentage >= 50 ? 'bg-warning text-dark' : 'bg-danger');
                                                ?>
                                                <span class="badge <?php echo $badgeClass; ?>">
                                                    <?php echo $activity['score']; ?>/<?php echo $activity['total_questions']; ?> (<?php echo $percentage; ?>%)
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($activity['date_taken'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Inclure le pied de page
require_once 'includes/footer.php';
?>
