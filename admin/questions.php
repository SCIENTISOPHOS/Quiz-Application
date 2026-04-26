<?php
// Définir le titre de la page
$page_title = 'Gestion des questions';

// Inclure l'en-tête
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Récupérer les paramètres de pagination, de catégorie et de recherche
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Récupérer les questions
$result = getQuestions($page, 10, $category, $search);
$questions = $result['questions'];
$pagination = $result['pagination'];

// Récupérer toutes les catégories pour le filtre
$categories = getAllCategories();

// Générer un jeton CSRF pour les formulaires
$csrf_token = generateCSRFToken();
?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-question-circle me-2"></i>Gestion des questions</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Questions</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Liste des questions</h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                        <i class="fas fa-plus me-2"></i>Ajouter une question
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filtres et recherche -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <form action="questions.php" method="get" class="d-flex">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">Toutes les catégories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['slug']; ?>" <?php echo $category == $cat['slug'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($search)): ?>
                                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="col-md-8">
                        <form action="questions.php" method="get" class="d-flex">
                            <input type="text" name="search" class="form-control" placeholder="Rechercher une question..." value="<?php echo htmlspecialchars($search); ?>">
                            <?php if (!empty($category)): ?>
                                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                            <?php endif; ?>
                            <button type="submit" class="btn btn-outline-primary ms-2">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($search) || !empty($category)): ?>
                                <a href="questions.php" class="btn btn-outline-secondary ms-2">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Tableau des questions -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Question</th>
                                <th>Catégorie</th>
                                <th>Difficulté</th>
                                <th>Options</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($questions)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Aucune question trouvée.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($questions as $question): ?>
                                    <tr>
                                        <td><?php echo $question['id']; ?></td>
                                        <td>
                                            <?php 
                                                // Limiter la longueur de la question pour l'affichage
                                                $shortQuestion = strlen($question['question']) > 50 ? 
                                                    substr($question['question'], 0, 50) . '...' : 
                                                    $question['question'];
                                                echo htmlspecialchars($shortQuestion); 
                                            ?>
                                        </td>
                                        <td><?php echo ucfirst($question['category']); ?></td>
                                        <td>
                                            <?php 
                                                $badgeClass = '';
                                                switch ($question['difficulty']) {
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
                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($question['difficulty']); ?></span>
                                        </td>
                                        <td>
                                            <?php echo $question['options_count']; ?> options
                                            (<?php echo $question['correct_options_count']; ?> correcte<?php echo $question['correct_options_count'] > 1 ? 's' : ''; ?>)
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($question['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-info view-question-btn" 
                                                        data-id="<?php echo $question['id']; ?>"
                                                        data-bs-toggle="modal" data-bs-target="#viewQuestionModal">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary edit-question-btn" 
                                                        data-id="<?php echo $question['id']; ?>"
                                                        data-bs-toggle="modal" data-bs-target="#editQuestionModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-question-btn" 
                                                        data-id="<?php echo $question['id']; ?>"
                                                        data-question="<?php echo htmlspecialchars(substr($question['question'], 0, 50) . (strlen($question['question']) > 50 ? '...' : '')); ?>"
                                                        data-bs-toggle="modal" data-bs-target="#deleteQuestionModal">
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
                <?php if ($pagination['total_pages'] > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo $page >= $pagination['total_pages'] ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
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

<!-- Modal Voir une question -->
<div class="modal fade" id="viewQuestionModal" tabindex="-1" aria-labelledby="viewQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewQuestionModalLabel">Détails de la question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Chargement des détails...</p>
                </div>
                <div id="question-details" style="display: none;">
                    <h4 id="view-question-text"></h4>
                    <div class="row mt-3 mb-3">
                        <div class="col-md-6">
                            <p><strong>Catégorie:</strong> <span id="view-category"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Difficulté:</strong> <span id="view-difficulty"></span></p>
                        </div>
                    </div>
                    <h5>Options:</h5>
                    <div id="view-options" class="list-group">
                        <!-- Les options seront ajoutées ici dynamiquement -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="edit-from-view">Modifier</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajouter une question -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addQuestionModalLabel">Ajouter une question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="question_actions.php" method="post" id="add-question-form">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="mb-3">
                        <label for="add_question" class="form-label">Question</label>
                        <textarea class="form-control" id="add_question" name="question" rows="3" required></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="add_category" class="form-label">Catégorie</label>
                            <select class="form-select" id="add_category" name="category" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['slug']; ?>"><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="add_difficulty" class="form-label">Difficulté</label>
                            <select class="form-select" id="add_difficulty" name="difficulty" required>
                                <option value="facile">Facile</option>
                                <option value="moyen" selected>Moyen</option>
                                <option value="difficile">Difficile</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Options</label>
                        <p class="text-muted">Ajoutez au moins 2 options et marquez la/les réponse(s) correcte(s).</p>
                        
                        <div id="add-options-container">
                            <div class="option-item mb-2">
                                <div class="input-group">
                                    <div class="input-group-text">
                                        <input type="checkbox" name="options[0][is_correct]" value="1" aria-label="Option correcte">
                                    </div>
                                    <input type="text" class="form-control" name="options[0][text]" placeholder="Option 1" required>
                                    <button type="button" class="btn btn-outline-danger remove-option" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="option-item mb-2">
                                <div class="input-group">
                                    <div class="input-group-text">
                                        <input type="checkbox" name="options[1][is_correct]" value="1" aria-label="Option correcte">
                                    </div>
                                    <input type="text" class="form-control" name="options[1][text]" placeholder="Option 2" required>
                                    <button type="button" class="btn btn-outline-danger remove-option" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-option-btn">
                            <i class="fas fa-plus me-2"></i>Ajouter une option
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Modifier une question -->
<div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editQuestionModalLabel">Modifier une question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center" id="edit-loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p>Chargement des données...</p>
                </div>
                <form action="question_actions.php" method="post" id="edit-question-form" style="display: none;">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label for="edit_question" class="form-label">Question</label>
                        <textarea class="form-control" id="edit_question" name="question" rows="3" required></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_category" class="form-label">Catégorie</label>
                            <select class="form-select" id="edit_category" name="category" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['slug']; ?>"><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_difficulty" class="form-label">Difficulté</label>
                            <select class="form-select" id="edit_difficulty" name="difficulty" required>
                                <option value="facile">Facile</option>
                                <option value="moyen">Moyen</option>
                                <option value="difficile">Difficile</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Options</label>
                        <p class="text-muted">Ajoutez au moins 2 options et marquez la/les réponse(s) correcte(s).</p>
                        
                        <div id="edit-options-container">
                            <!-- Les options seront ajoutées ici dynamiquement -->
                        </div>
                        
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="edit-add-option-btn">
                            <i class="fas fa-plus me-2"></i>Ajouter une option
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="edit-submit-btn">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Supprimer une question -->
<div class="modal fade" id="deleteQuestionModal" tabindex="-1" aria-labelledby="deleteQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteQuestionModalLabel">Supprimer une question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="question_actions.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="id" id="delete_id">
                    
                    <p>Êtes-vous sûr de vouloir supprimer cette question ?</p>
                    <p><strong id="delete_question"></strong></p>
                    <p class="text-danger">Cette action est irréversible.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Variables pour suivre le nombre d'options
        let addOptionCount = 2;
        let editOptionCount = 0;
        
        // Fonction pour ajouter une option dans le formulaire d'ajout
        document.getElementById('add-option-btn').addEventListener('click', function() {
            const container = document.getElementById('add-options-container');
            const newOption = document.createElement('div');
            newOption.className = 'option-item mb-2';
            newOption.innerHTML = `
                <div class="input-group">
                    <div class="input-group-text">
                        <input type="checkbox" name="options[${addOptionCount}][is_correct]" value="1" aria-label="Option correcte">
                    </div>
                    <input type="text" class="form-control" name="options[${addOptionCount}][text]" placeholder="Option ${addOptionCount + 1}" required>
                    <button type="button" class="btn btn-outline-danger remove-option">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.appendChild(newOption);
            addOptionCount++;
            
            // Activer tous les boutons de suppression si plus de 2 options
            if (addOptionCount > 2) {
                document.querySelectorAll('#add-options-container .remove-option').forEach(btn => {
                    btn.disabled = false;
                });
            }
        });
        
        // Gérer la suppression d'options dans le formulaire d'ajout
        document.getElementById('add-options-container').addEventListener('click', function(e) {
            if (e.target.closest('.remove-option')) {
                const button = e.target.closest('.remove-option');
                const optionItem = button.closest('.option-item');
                
                // Ne pas supprimer si moins de 3 options
                const optionItems = document.querySelectorAll('#add-options-container .option-item');
                if (optionItems.length <= 2) {
                    return;
                }
                
                optionItem.remove();
                addOptionCount--;
                
                // Désactiver les boutons de suppression si seulement 2 options
                if (addOptionCount <= 2) {
                    document.querySelectorAll('#add-options-container .remove-option').forEach(btn => {
                        btn.disabled = true;
                    });
                }
                
                // Réindexer les options
                document.querySelectorAll('#add-options-container .option-item').forEach((item, index) => {
                    const checkbox = item.querySelector('input[type="checkbox"]');
                    const textInput = item.querySelector('input[type="text"]');
                    
                    checkbox.name = `options[${index}][is_correct]`;
                    textInput.name = `options[${index}][text]`;
                    textInput.placeholder = `Option ${index + 1}`;
                });
            }
        });
        
        // Fonction pour ajouter une option dans le formulaire d'édition
        document.getElementById('edit-add-option-btn').addEventListener('click', function() {
            const container = document.getElementById('edit-options-container');
            const newOption = document.createElement('div');
            newOption.className = 'option-item mb-2';
            newOption.innerHTML = `
                <div class="input-group">
                    <div class="input-group-text">
                        <input type="checkbox" name="options[${editOptionCount}][is_correct]" value="1" aria-label="Option correcte">
                    </div>
                    <input type="text" class="form-control" name="options[${editOptionCount}][text]" placeholder="Option ${editOptionCount + 1}" required>
                    <button type="button" class="btn btn-outline-danger edit-remove-option">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.appendChild(newOption);
            editOptionCount++;
            
            // Activer tous les boutons de suppression si plus de 2 options
            if (editOptionCount > 2) {
                document.querySelectorAll('#edit-options-container .edit-remove-option').forEach(btn => {
                    btn.disabled = false;
                });
            }
        });
        
        // Gérer la suppression d'options dans le formulaire d'édition
        document.getElementById('edit-options-container').addEventListener('click', function(e) {
            if (e.target.closest('.edit-remove-option')) {
                const button = e.target.closest('.edit-remove-option');
                const optionItem = button.closest('.option-item');
                
                // Ne pas supprimer si moins de 3 options
                const optionItems = document.querySelectorAll('#edit-options-container .option-item');
                if (optionItems.length <= 2) {
                    return;
                }
                
                optionItem.remove();
                editOptionCount--;
                
                // Désactiver les boutons de suppression si seulement 2 options
                if (editOptionCount <= 2) {
                    document.querySelectorAll('#edit-options-container .edit-remove-option').forEach(btn => {
                        btn.disabled = true;
                    });
                }
                
                // Réindexer les options
                document.querySelectorAll('#edit-options-container .option-item').forEach((item, index) => {
                    const checkbox = item.querySelector('input[type="checkbox"]');
                    const textInput = item.querySelector('input[type="text"]');
                    
                    checkbox.name = `options[${index}][is_correct]`;
                    textInput.name = `options[${index}][text]`;
                    textInput.placeholder = `Option ${index + 1}`;
                });
            }
        });
    });
</script>

<?php
// Inclure le pied de page
require_once 'includes/footer.php';
?>
