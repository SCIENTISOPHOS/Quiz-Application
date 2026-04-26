<?php
// Inclure les fichiers de configuration et fonctions
include 'includes/config.php';
include 'includes/functions.php';

// Vérifier si une catégorie est spécifiée
$category = isset($_GET['category']) ? $_GET['category'] : 'sciences';

// Récupérer les questions pour le quiz
$questions = getQuizQuestions($category, 10);

// Définir le titre de la page
$page_title = 'Quiz - ' . ucfirst($category);

// Inclure l'en-tête
include 'includes/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="quiz-header">
            <h1 class="mb-3">Quiz <?php echo ucfirst($category); ?></h1>
            <div class="quiz-info">
                <div class="quiz-timer">
                    <i class="fas fa-stopwatch"></i>
                    <span id="timer">00:00</span>
                </div>
                <div class="quiz-progress">
                    <i class="fas fa-tasks"></i>
                    Question <span id="current-question">1</span>/<span id="total-questions"><?php echo count($questions); ?></span>
                </div>
            </div>
            
            <!-- Progress Bar -->
            <div class="progress mt-3" style="height: 8px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 10%;" id="quiz-progress-bar"></div>
            </div>
        </div>
        
        <div class="quiz-container">
            <?php if (empty($questions)): ?>
                <div class="alert alert-warning text-center p-5">
                    <p class="mb-3">Aucune question disponible pour cette catégorie.</p>
                    <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
                </div>
            <?php else: ?>
                <form id="quiz-form" data-category="<?php echo $category; ?>">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="question-card" id="question-<?php echo $index + 1; ?>" <?php echo $index > 0 ? 'style="display: none;"' : ''; ?>>
                            <div class="question-header">
                                <span class="question-number">Question <?php echo $index + 1; ?></span>
                                <span class="badge <?php echo $question['difficulty']; ?>"><?php echo ucfirst($question['difficulty']); ?></span>
                            </div>
                            
                            <div class="question-text">
                                <h2><?php echo htmlspecialchars($question['question']); ?></h2>
                            </div>
                            
                            <div class="question-options">
                                <?php foreach ($question['options'] as $option): ?>
                                    <div class="option">
                                        <input type="radio" 
                                               id="q<?php echo $question['id']; ?>-o<?php echo $option['id']; ?>" 
                                               name="q<?php echo $question['id']; ?>" 
                                               value="<?php echo $option['id']; ?>"
                                               data-question-id="<?php echo $question['id']; ?>">
                                        <label for="q<?php echo $question['id']; ?>-o<?php echo $option['id']; ?>">
                                            <?php echo htmlspecialchars($option['text']); ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="question-actions">
                                <?php if ($index > 0): ?>
                                    <button type="button" class="btn btn-outline-secondary prev-question">
                                        <i class="fas fa-arrow-left me-2"></i>Précédent
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($index < count($questions) - 1): ?>
                                    <button type="button" class="btn btn-primary next-question">
                                        Suivant<i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-success submit-quiz">
                                        <i class="fas fa-check me-2"></i>Terminer le quiz
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </form>
                
                <div id="quiz-result" style="display: none; opacity: 0; transition: opacity 0.5s ease;">
                    <div class="result-header">
                        <h2>Résultats du quiz</h2>
                    </div>
                    
                    <div class="result-content">
                        <div class="result-score">
                            <div class="score-circle">
                                <span id="score-value">0</span>/<span id="score-total">10</span>
                            </div>
                            <div class="score-percentage">
                                <span id="score-percentage">0</span>%
                            </div>
                        </div>
                        
                        <div class="result-details">
                            <p>Catégorie: <strong><?php echo ucfirst($category); ?></strong></p>
                            <p>Temps: <strong id="result-time">00:00</strong></p>
                        </div>
                        
                        <div class="result-message" id="result-message">
                            <!-- Le message sera inséré par JavaScript -->
                        </div>
                    </div>
                    
                    <div class="result-actions">
                        <a href="quiz.php?category=<?php echo $category; ?>" class="btn btn-primary">
                            <i class="fas fa-redo me-2"></i>Recommencer
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                        <?php if (isLoggedIn()): ?>
                            <a href="results.php" class="btn btn-outline-primary">
                                <i class="fas fa-chart-bar me-2"></i>Voir tous mes résultats
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    // Passer les données des questions au JavaScript
    window.quizData = <?php echo json_encode($questions); ?>;
</script>
<script src="assets/js/quiz.js"></script>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
