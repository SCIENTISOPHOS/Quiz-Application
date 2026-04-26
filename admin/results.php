<?php
// Définir le titre de la page
$page_title = 'Résultats des quiz';

// Inclure l'en-tête
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Récupérer les paramètres de pagination, de catégorie et d'utilisateur
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$perPage = 20;

// Connexion à la base de données
$conn = connectDB();

// Récupérer les résultats avec pagination
try {
    // Construire la requête de base
    $sql = "
        SELECT r.*, u.username 
        FROM quiz_results r
        JOIN users u ON r.user_id = u.id
    ";
    
    $countSql = "
        SELECT COUNT(*) as total 
        FROM quiz_results r
        JOIN users u ON r.user_id = u.id
    ";
    
    $whereConditions = [];
    $params = [];
    
    // Ajouter la condition de catégorie si nécessaire
    if (!empty($category)) {
        $whereConditions[] = "r.category = :category";
        $params[':category'] = $category;
    }
    
    // Ajouter la condition d'utilisateur si nécessaire
    if ($user_id > 0) {
        $whereConditions[] = "r.user_id = :user_id";
        $params[':user_id'] = $user_id;
    }
    
    // Ajouter les conditions WHERE si nécessaire
    if (!empty($whereConditions)) {
        $whereClause = " WHERE " . implode(" AND ", $whereConditions);
        $sql .= $whereClause;
        $countSql .= $whereClause;
    }
    
    // Ajouter l'ordre et la pagination
    $sql .= " ORDER BY r.date_taken DESC LIMIT :offset, :perPage";
    
    // Préparer et exécuter la requête pour compter le total
    $countStmt = $conn->prepare($countSql);
    foreach ($params as $key => $value) {
        $countStmt->bindValue($key, $value);
    }
    $countStmt->execute();
    $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Calculer l'offset
    $offset = ($page - 1) * $perPage;
    
    // Préparer et exécuter la requête principale
    $stmt = $conn->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->execute();
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculer les informations de pagination
    $totalPages = ceil($totalCount / $perPage);
    
    // Récupérer toutes les catégories pour le filtre
    $categories = getAllCategories();
    
    // Récupérer tous les utilisateurs pour le filtre
    $userStmt = $conn->prepare("SELECT id, username FROM users ORDER BY username");
    $userStmt->execute();
    $users = $userStmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $results = [];
    $totalPages = 0;
    $totalCount = 0;
    $error = $e->getMessage();
}
?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-chart-bar me-2"></i>Résultats des quiz</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Résultats</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Liste des résultats</h5>
            </div>
            <div class="card-body">
                <!-- Filtres -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <form action="results.php" method="get" class="d-flex">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">Toutes les catégories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['slug']; ?>" <?php echo $category == $cat['slug'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($user_id > 0): ?>
                                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form action="results.php" method="get" class="d-flex">
                            <select name="user_id" class="form-select" onchange="this.form.submit()">
                                <option value="0">Tous les utilisateurs</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?php echo $user['id']; ?>" <?php echo $user_id == $user['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($user['username']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($category)): ?>
                                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="col-md-4 text-end">
                        <?php if (!empty($category) || $user_id > 0): ?>
                            <a href="results.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Réinitialiser les filtres
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tableau des résultats -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Utilisateur</th>
                                <th>Catégorie</th>
                                <th>Score</th>
                                <th>Temps</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($results)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Aucun résultat trouvé.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($results as $result): ?>
                                    <tr>
                                        <td><?php echo $result['id']; ?></td>
                                        <td>
                                            <a href="results.php?user_id=<?php echo $result['user_id']; ?>">
                                                <?php echo htmlspecialchars($result['username']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="results.php?category=<?php echo $result['category']; ?>">
                                                <?php echo ucfirst($result['category']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php 
                                                $percentage = round(($result['score'] / $result['total_questions']) * 100);
                                                $badgeClass = $percentage >= 80 ? 'bg-success' : ($percentage >= 50 ? 'bg-warning text-dark' : 'bg-danger');
                                            ?>
                                            <div class="d-flex align-items-center">
                                                <div class="progress me-2" style="height: 8px; width: 100px;">
                                                    <div class="progress-bar <?php echo $badgeClass; ?>" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                                </div>
                                                <span class="badge <?php echo $badgeClass; ?>">
                                                    <?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?> (<?php echo $percentage; ?>%)
                                                </span>
                                            </div>
                                        </td>
                                        <td><?php echo formatTime($result['time_taken']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($result['date_taken'])); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-result-btn" 
                                                        data-id="<?php echo $result['id']; ?>"
                                                        data-username="<?php echo htmlspecialchars($result['username']); ?>"
                                                        data-category="<?php echo ucfirst($result['category']); ?>"
                                                        data-bs-toggle="modal" data-bs-target="#deleteResultModal">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo $user_id > 0 ? '&user_id=' . $user_id : ''; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo $user_id > 0 ? '&user_id=' . $user_id : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo $user_id > 0 ? '&user_id=' . $user_id : ''; ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Supprimer un résultat -->
<div class="modal fade" id="deleteResultModal" tabindex="-1" aria-labelledby="deleteResultModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteResultModalLabel">Supprimer un résultat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="result_actions.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="id" id="delete_result_id">
                    
                    <p>Êtes-vous sûr de v
