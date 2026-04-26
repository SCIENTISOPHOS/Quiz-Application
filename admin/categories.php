<?php
// Définir le titre de la page
$page_title = 'Gestion des catégories';

// Inclure l'en-tête
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Récupérer les paramètres de pagination et de recherche
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Récupérer les catégories

$result = getCategories($page, 10, $search);
$categories = $result['categories'];
$pagination = $result['pagination'];

// Générer un jeton CSRF pour les formulaires
$csrf_token = generateCSRFToken();
?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-tags me-2"></i>Gestion des catégories</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Catégories</li>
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
                    <h5 class="card-title mb-0">Liste des catégories</h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="fas fa-plus me-2"></i>Ajouter une catégorie
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Recherche -->
                <div class="row mb-3">
                    <div class="col-md-6 ms-auto">
                        <form action="categories.php" method="get" class="d-flex">
                            <input type="text" name="search" class="form-control" placeholder="Rechercher une catégorie..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-outline-primary ms-2">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($search)): ?>
                                <a href="categories.php" class="btn btn-outline-secondary ms-2">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Tableau des catégories -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Slug</th>
                                <th>Icône</th>
                                <th>Description</th>
                                <th>Questions</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Aucune catégorie trouvée.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?php echo $category['id']; ?></td>
                                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                                        <td><?php echo htmlspecialchars($category['slug']); ?></td>
                                        <td>
                                            <?php if (!empty($category['icon'])): ?>
                                                <i class="<?php echo htmlspecialchars($category['icon']); ?>"></i>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                                $shortDesc = strlen($category['description']) > 50 ? 
                                                    substr($category['description'], 0, 50) . '...' : 
                                                    $category['description'];
                                                echo htmlspecialchars($shortDesc); 
                                            ?>
                                        </td>
                                        <td><?php echo $category['question_count']; ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-primary edit-category-btn" 
                                                        data-id="<?php echo $category['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($category['name']); ?>"
                                                        data-slug="<?php echo htmlspecialchars($category['slug']); ?>"
                                                        data-icon="<?php echo htmlspecialchars($category['icon']); ?>"
                                                        data-description="<?php echo htmlspecialchars($category['description']); ?>"
                                                        data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-category-btn" 
                                                        data-id="<?php echo $category['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($category['name']); ?>"
                                                        data-question-count="<?php echo $category['question_count']; ?>"
                                                        data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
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
                                <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo $page >= $pagination['total_pages'] ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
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

<!-- Modal Ajouter une catégorie -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">Ajouter une catégorie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="category_actions.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="mb-3">
                        <label for="add_name" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="add_name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="add_slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="add_slug" name="slug" required>
                        <div class="form-text">Identifiant unique pour l'URL (lettres minuscules, chiffres et tirets uniquement)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="add_icon" class="form-label">Icône (classe FontAwesome)</label>
                        <input type="text" class="form-control" id="add_icon" name="icon" placeholder="fas fa-book">
                        <div class="form-text">Exemple: fas fa-book, fas fa-code, etc.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="add_description" class="form-label">Description</label>
                        <textarea class="form-control" id="add_description" name="description" rows="3"></textarea>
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

<!-- Modal Modifier une catégorie -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">Modifier une catégorie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="category_actions.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="edit_slug" name="slug" required>
                        <div class="form-text">Identifiant unique pour l'URL (lettres minuscules, chiffres et tirets uniquement)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_icon" class="form-label">Icône (classe FontAwesome)</label>
                        <input type="text" class="form-control" id="edit_icon" name="icon" placeholder="fas fa-book">
                        <div class="form-text">Exemple: fas fa-book, fas fa-code, etc.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Supprimer une catégorie -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteCategoryModalLabel">Supprimer une catégorie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="category_actions.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="id" id="delete_id">
                    
                    <p>Êtes-vous sûr de vouloir supprimer cette catégorie ?</p>
                    <p><strong id="delete_category_name"></strong></p>
                    
                    <div id="category_has_questions" class="alert alert-warning" style="display: none;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Cette catégorie contient <span id="question_count"></span> question(s). 
                        La suppression ne sera pas possible tant que des questions sont associées à cette catégorie.
                    </div>
                    
                    <p class="text-danger">Cette action est irréversible.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger" id="confirm_delete_btn">Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-générer le slug à partir du nom lors de l'ajout
        document.getElementById('add_name').addEventListener('input', function() {
            const name = this.value;
            const slug = name.toLowerCase()
                .replace(/[^\w\s-]/g, '') // Supprimer les caractères spéciaux
                .replace(/\s+/g, '-')     // Remplacer les espaces par des tirets
                .replace(/--+/g, '-')     // Remplacer les tirets multiples par un seul
                .trim();                  // Supprimer les espaces au début et à la fin
            
            document.getElementById('add_slug').value = slug;
        });
        
        // Gérer le clic sur le bouton de modification
        const editButtons = document.querySelectorAll('.edit-category-btn');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const slug = this.getAttribute('data-slug');
                const icon = this.getAttribute('data-icon');
                const description = this.getAttribute('data-description');
                
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_slug').value = slug;
                document.getElementById('edit_icon').value = icon;
                document.getElementById('edit_description').value = description;
            });
        });
        
        // Gérer le clic sur le bouton de suppression
        const deleteButtons = document.querySelectorAll('.delete-category-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const questionCount = parseInt(this.getAttribute('data-question-count'));
                
                document.getElementById('delete_id').value = id;
                document.getElementById('delete_category_name').textContent = name;
                
                const hasQuestionsAlert = document.getElementById('category_has_questions');
                const confirmDeleteBtn = document.getElementById('confirm_delete_btn');
                
                if (questionCount > 0) {
                    hasQuestionsAlert.style.display = 'block';
                    document.getElementById('question_count').textContent = questionCount;
                    confirmDeleteBtn.disabled = true;
                } else {
                    hasQuestionsAlert.style.display = 'none';
                    confirmDeleteBtn.disabled = false;
                }
            });
        });
    });
</script>

<!-- Modal Sélecteur d'icônes -->
<div class="modal fade" id="iconSelectorModal" tabindex="-1" aria-labelledby="iconSelectorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="iconSelectorModalLabel">Sélectionner une icône</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" class="form-control" id="iconSearch" placeholder="Rechercher une icône...">
                </div>
                <div class="icon-grid" id="iconGrid">
                    <!-- Les icônes seront générées ici par JavaScript -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Liste des icônes FontAwesome courantes
        const icons = [
            'fas fa-home', 'fas fa-user', 'fas fa-users', 'fas fa-cog', 'fas fa-wrench', 
            'fas fa-book', 'fas fa-bookmark', 'fas fa-tag', 'fas fa-tags', 'fas fa-file',
            'fas fa-image', 'fas fa-video', 'fas fa-music', 'fas fa-film', 'fas fa-camera',
            'fas fa-envelope', 'fas fa-phone', 'fas fa-mobile', 'fas fa-desktop', 'fas fa-laptop',
            'fas fa-tablet', 'fas fa-car', 'fas fa-plane', 'fas fa-train', 'fas fa-ship',
            'fas fa-bicycle', 'fas fa-motorcycle', 'fas fa-truck', 'fas fa-shopping-cart', 'fas fa-money-bill',
            'fas fa-credit-card', 'fas fa-dollar-sign', 'fas fa-euro-sign', 'fas fa-pound-sign', 'fas fa-yen-sign',
            'fas fa-bitcoin', 'fas fa-chart-line', 'fas fa-chart-bar', 'fas fa-chart-pie', 'fas fa-chart-area',
            'fas fa-calendar', 'fas fa-clock', 'fas fa-stopwatch', 'fas fa-bell', 'fas fa-flag',
            'fas fa-star', 'fas fa-heart', 'fas fa-thumbs-up', 'fas fa-thumbs-down', 'fas fa-comment',
            'fas fa-comments', 'fas fa-quote-left', 'fas fa-quote-right', 'fas fa-share', 'fas fa-retweet',
            'fas fa-sync', 'fas fa-undo', 'fas fa-redo', 'fas fa-trash', 'fas fa-edit',
            'fas fa-pencil-alt', 'fas fa-pen', 'fas fa-eraser', 'fas fa-cut', 'fas fa-copy',
            'fas fa-paste', 'fas fa-save', 'fas fa-print', 'fas fa-search', 'fas fa-search-plus',
            'fas fa-search-minus', 'fas fa-filter', 'fas fa-sort', 'fas fa-sort-up', 'fas fa-sort-down',
            'fas fa-check', 'fas fa-times', 'fas fa-plus', 'fas fa-minus', 'fas fa-exclamation',
            'fas fa-question', 'fas fa-info', 'fas fa-lock', 'fas fa-unlock', 'fas fa-key',
            'fas fa-shield-alt', 'fas fa-crown', 'fas fa-trophy', 'fas fa-award', 'fas fa-medal',
            'fas fa-gift', 'fas fa-birthday-cake', 'fas fa-cookie', 'fas fa-pizza-slice', 'fas fa-hamburger',
            'fas fa-coffee', 'fas fa-beer', 'fas fa-wine-glass', 'fas fa-cocktail', 'fas fa-utensils',
            'fas fa-apple-alt', 'fas fa-carrot', 'fas fa-lemon', 'fas fa-pepper-hot', 'fas fa-egg',
            'fas fa-bread-slice', 'fas fa-cheese', 'fas fa-ice-cream', 'fas fa-candy-cane', 'fas fa-cookie-bite',
            'fas fa-drumstick-bite', 'fas fa-fish', 'fas fa-bone', 'fas fa-bacon', 'fas fa-hotdog',
            'fas fa-sun', 'fas fa-moon', 'fas fa-cloud', 'fas fa-cloud-rain', 'fas fa-cloud-sun',
            'fas fa-cloud-moon', 'fas fa-bolt', 'fas fa-wind', 'fas fa-snowflake', 'fas fa-umbrella',
            'fas fa-fire', 'fas fa-mountain', 'fas fa-tree', 'fas fa-leaf', 'fas fa-seedling',
            'fas fa-paw', 'fas fa-cat', 'fas fa-dog', 'fas fa-horse', 'fas fa-dragon',
            'fas fa-spider', 'fas fa-fish', 'fas fa-frog', 'fas fa-hippo', 'fas fa-otter',
            'fas fa-kiwi-bird', 'fas fa-crow', 'fas fa-dove', 'fas fa-dragon', 'fas fa-horse-head',
            'fas fa-baby', 'fas fa-child', 'fas fa-female', 'fas fa-male', 'fas fa-user-graduate',
            'fas fa-user-md', 'fas fa-user-nurse', 'fas fa-user-astronaut', 'fas fa-user-ninja', 'fas fa-user-secret',
            'fas fa-user-tie', 'fas fa-user-shield', 'fas fa-user-check', 'fas fa-user-clock', 'fas fa-user-cog',
            'fas fa-user-edit', 'fas fa-user-friends', 'fas fa-user-plus', 'fas fa-user-minus', 'fas fa-user-slash',
            'fas fa-user-tag', 'fas fa-user-times', 'fas fa-users-cog', 'fas fa-users-slash', 'fas fa-people-arrows',
            'fas fa-people-carry', 'fas fa-person-booth', 'fas fa-person-sign', 'fas fa-person-dolly', 'fas fa-person-dolly-empty',
            'fas fa-brain', 'fas fa-atom', 'fas fa-dna', 'fas fa-microscope', 'fas fa-flask',
            'fas fa-vial', 'fas fa-virus', 'fas fa-bacteria', 'fas fa-pills', 'fas fa-prescription-bottle',
            'fas fa-capsules', 'fas fa-tablets', 'fas fa-syringe', 'fas fa-thermometer', 'fas fa-stethoscope',
            'fas fa-heartbeat', 'fas fa-lungs', 'fas fa-lungs-virus', 'fas fa-head-side-cough', 'fas fa-head-side-mask',
            'fas fa-head-side-virus', 'fas fa-hospital', 'fas fa-ambulance', 'fas fa-medkit', 'fas fa-first-aid',
            'fas fa-briefcase-medical', 'fas fa-tooth', 'fas fa-teeth', 'fas fa-teeth-open', 'fas fa-x-ray',
            'fas fa-bed', 'fas fa-procedures', 'fas fa-wheelchair', 'fas fa-crutch', 'fas fa-band-aid',
            'fas fa-notes-medical', 'fas fa-file-medical', 'fas fa-file-medical-alt', 'fas fa-file-prescription', 'fas fa-prescription',
            'fas fa-laptop-code', 'fas fa-code', 'fas fa-terminal', 'fas fa-keyboard', 'fas fa-mouse',
            'fas fa-microchip', 'fas fa-sim-card', 'fas fa-memory', 'fas fa-hdd', 'fas fa-sd-card',
            'fas fa-database', 'fas fa-server', 'fas fa-network-wired', 'fas fa-wifi', 'fas fa-broadcast-tower',
            'fas fa-satellite-dish', 'fas fa-satellite', 'fas fa-signal', 'fas fa-rss', 'fas fa-podcast',
            'fas fa-microphone', 'fas fa-headphones', 'fas fa-volume-up', 'fas fa-volume-down', 'fas fa-volume-mute',
            'fas fa-volume-off', 'fas fa-play', 'fas fa-pause', 'fas fa-stop', 'fas fa-backward',
            'fas fa-forward', 'fas fa-step-backward', 'fas fa-step-forward', 'fas fa-fast-backward', 'fas fa-fast-forward',
            'fas fa-eject', 'fas fa-expand', 'fas fa-compress', 'fas fa-random', 'fas fa-redo-alt',
            'fas fa-undo-alt', 'fas fa-sync-alt', 'fas fa-history', 'fas fa-exchange-alt', 'fas fa-reply',
            'fas fa-reply-all', 'fas fa-share-alt', 'fas fa-share-square', 'fas fa-external-link-alt', 'fas fa-external-link-square-alt',
            'fas fa-sign-in-alt', 'fas fa-sign-out-alt', 'fas fa-upload', 'fas fa-download', 'fas fa-cloud-upload-alt',
            'fas fa-cloud-download-alt', 'fas fa-file-upload', 'fas fa-file-download', 'fas fa-file-import', 'fas fa-file-export',
            'fas fa-file-archive', 'fas fa-file-audio', 'fas fa-file-video', 'fas fa-file-image', 'fas fa-file-pdf',
            'fas fa-file-word', 'fas fa-file-excel', 'fas fa-file-powerpoint', 'fas fa-file-alt', 'fas fa-file-csv',
            'fas fa-file-code', 'fas fa-file-contract', 'fas fa-file-invoice', 'fas fa-file-signature', 'fas fa-folder',
            'fas fa-folder-open', 'fas fa-folder-plus', 'fas fa-folder-minus', 'fas fa-copy', 'fas fa-cut',
            'fas fa-paste', 'fas fa-clone', 'fas fa-layer-group', 'fas fa-object-group', 'fas fa-object-ungroup',
            'fas fa-sitemap', 'fas fa-project-diagram', 'fas fa-diagram-project', 'fas fa-share-nodes', 'fas fa-chart-network',
            'fas fa-map', 'fas fa-map-marked', 'fas fa-map-marked-alt', 'fas fa-map-marker', 'fas fa-map-marker-alt',
            'fas fa-map-pin', 'fas fa-map-signs', 'fas fa-compass', 'fas fa-location-arrow', 'fas fa-directions',
            'fas fa-route', 'fas fa-road', 'fas fa-street-view', 'fas fa-globe', 'fas fa-globe-africa',
            'fas fa-globe-americas', 'fas fa-globe-asia', 'fas fa-globe-europe', 'fas fa-earth-americas', 'fas fa-earth-africa',
            'fas fa-earth-asia', 'fas fa-earth-europe', 'fas fa-earth-oceania', 'fas fa-landmark', 'fas fa-university',
            'fas fa-school', 'fas fa-graduation-cap', 'fas fa-book-open', 'fas fa-book-reader', 'fas fa-chalkboard',
            'fas fa-chalkboard-teacher', 'fas fa-apple-alt', 'fas fa-award', 'fas fa-medal', 'fas fa-trophy',
            'fas fa-theater-masks', 'fas fa-ticket-alt', 'fas fa-film', 'fas fa-video', 'fas fa-camera',
            'fas fa-photo-video', 'fas fa-image', 'fas fa-images', 'fas fa-portrait', 'fas fa-camera-retro',
            'fas fa-palette', 'fas fa-paint-brush', 'fas fa-paint-roller', 'fas fa-brush', 'fas fa-pencil-ruler',
            'fas fa-ruler-combined', 'fas fa-ruler-horizontal', 'fas fa-ruler-vertical', 'fas fa-ruler', 'fas fa-compass',
            'fas fa-drafting-compass', 'fas fa-draw-polygon', 'fas fa-crop', 'fas fa-crop-alt', 'fas fa-fill',
            'fas fa-fill-drip', 'fas fa-tint', 'fas fa-tint-slash', 'fas fa-vector-square', 'fas fa-bezier-curve',
            'fas fa-shapes', 'fas fa-puzzle-piece', 'fas fa-gamepad', 'fas fa-dice', 'fas fa-chess',
            'fas fa-chess-bishop', 'fas fa-chess-board', 'fas fa-chess-king', 'fas fa-chess-knight', 'fas fa-chess-pawn',
            'fas fa-chess-queen', 'fas fa-chess-rook', 'fas fa-dice-d20', 'fas fa-dice-d6', 'fas fa-dice-five',
            'fas fa-dice-four', 'fas fa-dice-one', 'fas fa-dice-six', 'fas fa-dice-three', 'fas fa-dice-two',
            'fas fa-ghost', 'fas fa-headset', 'fas fa-hat-wizard', 'fas fa-mask', 'fas fa-ring',
            'fas fa-scroll', 'fas fa-skull-crossbones', 'fas fa-skull', 'fas fa-wand-magic', 'fas fa-hat-cowboy',
            'fas fa-hat-cowboy-side', 'fas fa-hat-wizard', 'fas fa-mask', 'fas fa-ring', 'fas fa-scroll',
            'fas fa-skull-crossbones', 'fas fa-skull', 'fas fa-wand-magic', 'fas fa-hat-cowboy', 'fas fa-hat-cowboy-side'
        ];

        // Référence au champ d'icône actif (add ou edit)
        let activeIconField = null;

        // Fonction pour générer la grille d'icônes
        function generateIconGrid(searchTerm = '') {
            const iconGrid = document.getElementById('iconGrid');
            iconGrid.innerHTML = '';

            // Filtrer les icônes si un terme de recherche est fourni
            const filteredIcons = searchTerm 
                ? icons.filter(icon => icon.toLowerCase().includes(searchTerm.toLowerCase()))
                : icons;

            // Créer les éléments d'icône
            filteredIcons.forEach(icon => {
                const iconElement = document.createElement('div');
                iconElement.className = 'icon-item';
                iconElement.innerHTML = `<i class="${icon}"></i><span>${icon}</span>`;
                iconElement.addEventListener('click', () => {
                    if (activeIconField) {
                        activeIconField.value = icon;
                    }
                    // Fermer le modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('iconSelectorModal'));
                    modal.hide();
                });
                iconGrid.appendChild(iconElement);
            });

            // Afficher un message si aucune icône n'est trouvée
            if (filteredIcons.length === 0) {
                const noResults = document.createElement('div');
                noResults.className = 'no-results';
                noResults.textContent = 'Aucune icône trouvée pour cette recherche.';
                iconGrid.appendChild(noResults);
            }
        }

        // Recherche d'icônes
        document.getElementById('iconSearch').addEventListener('input', function() {
            generateIconGrid(this.value);
        });

        // Ajouter des boutons de sélection d'icônes à côté des champs d'icônes
        function addIconSelectorButton(inputId) {
            const input = document.getElementById(inputId);
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-secondary icon-selector-btn';
            button.innerHTML = '<i class="fas fa-icons"></i> Choisir une icône';
            button.addEventListener('click', function() {
                activeIconField = input;
                generateIconGrid();
                const modal = new bootstrap.Modal(document.getElementById('iconSelectorModal'));
                modal.show();
            });
            
            // Créer un wrapper pour le champ et le bouton
            const wrapper = document.createElement('div');
            wrapper.className = 'input-group';
            
            // Déplacer le champ dans le wrapper
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);
            wrapper.appendChild(button);
        }

        // Ajouter les boutons aux champs d'icônes
        addIconSelectorButton('add_icon');
        addIconSelectorButton('edit_icon');
    });
</script>

<style>
    .icon-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
        max-height: 400px;
        overflow-y: auto;
    }
    
    .icon-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 10px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .icon-item:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .icon-item i {
        font-size: 24px;
        margin-bottom: 5px;
    }
    
    .icon-item span {
        font-size: 10px;
        text-align: center;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        width: 100%;
    }
    
    .no-results {
        grid-column: 1 / -1;
        text-align: center;
        padding: 20px;
        color: #6c757d;
    }
    
    .icon-selector-btn {
        white-space: nowrap;
    }
</style>

<?php
// Inclure le pied de page
require_once 'includes/footer.php';
?>
