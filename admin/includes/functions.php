<?php
// Fonctions spécifiques à l'administration

/**
 * Récupère tous les utilisateurs avec pagination
 * 
 * @param int $page Numéro de page
 * @param int $perPage Nombre d'éléments par page
 * @param string $search Terme de recherche (optionnel)
 * @return array Tableau contenant les utilisateurs et les informations de pagination
 */
function getUsers($page = 1, $perPage = 10, $search = '') {
    $conn = connectDB();
    $offset = ($page - 1) * $perPage;
    
    try {
        // Construire la requête de base
        $sql = "SELECT id, username, email, registration_date, last_login, is_admin FROM users";
        $countSql = "SELECT COUNT(*) as total FROM users";
        
        // Ajouter la condition de recherche si nécessaire
        if (!empty($search)) {
            $searchTerm = "%$search%";
            $sql .= " WHERE username LIKE :search OR email LIKE :search";
            $countSql .= " WHERE username LIKE :search OR email LIKE :search";
        }
        
        // Ajouter l'ordre et la pagination
        $sql .= " ORDER BY registration_date DESC LIMIT :offset, :perPage";
        
        // Préparer et exécuter la requête pour compter le total
        $countStmt = $conn->prepare($countSql);
        if (!empty($search)) {
            $countStmt->bindParam(':search', $searchTerm);
        }
        $countStmt->execute();
        $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Préparer et exécuter la requête principale
        $stmt = $conn->prepare($sql);
        if (!empty($search)) {
            $stmt->bindParam(':search', $searchTerm);
        }
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
        $stmt->execute();
        
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculer les informations de pagination
        $totalPages = ceil($totalCount / $perPage);
        
        return [
            'users' => $users,
            'pagination' => [
                'total' => $totalCount,
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => $totalPages
            ]
        ];
    } catch(PDOException $e) {
        return [
            'users' => [],
            'pagination' => [
                'total' => 0,
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => 0
            ],
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Récupère les détails d'un utilisateur
 * 
 * @param int $userId ID de l'utilisateur
 * @return array|bool Données de l'utilisateur ou false en cas d'erreur
 */
function getUserDetails($userId) {
    $conn = connectDB();
    
    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return false;
    }
}

/**
 * Met à jour les informations d'un utilisateur
 * 
 * @param int $userId ID de l'utilisateur
 * @param array $data Données à mettre à jour
 * @return bool|string True si la mise à jour réussit, message d'erreur sinon
 */
function updateUser($userId, $data) {
    $conn = connectDB();
    
    try {
        // Vérifier si l'email existe déjà pour un autre utilisateur
        if (isset($data['email'])) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':id', $userId);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return "Cet email est déjà utilisé par un autre utilisateur.";
            }
        }
        
        // Construire la requête de mise à jour
        $sql = "UPDATE users SET ";
        $params = [];
        
        foreach ($data as $key => $value) {
            if ($key == 'password' && !empty($value)) {
                $params[] = "$key = :$key";
                $data[$key] = password_hash($value, PASSWORD_DEFAULT);
            } elseif ($key != 'password') {
                $params[] = "$key = :$key";
            }
        }
        
        $sql .= implode(', ', $params);
        $sql .= " WHERE id = :id";
        
        $stmt = $conn->prepare($sql);
        
        foreach ($data as $key => $value) {
            if ($key == 'password' && empty($value)) {
                continue;
            }
            $stmt->bindValue(":$key", $value);
        }
        
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        
        return true;
    } catch(PDOException $e) {
        return "Erreur lors de la mise à jour: " . $e->getMessage();
    }
}

/**
 * Supprime un utilisateur
 * 
 * @param int $userId ID de l'utilisateur
 * @return bool True si la suppression réussit, sinon False
 */
function deleteUser($userId) {
    $conn = connectDB();
    
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        
        return true;
    } catch(PDOException $e) {
        return false;
    }
}

/**
 * Crée un nouvel utilisateur
 * 
 * @param array $data Données de l'utilisateur
 * @return bool|string ID de l'utilisateur créé ou message d'erreur
 */
function createUser($data) {
    $conn = connectDB();
    
    try {
        // Vérifier si le nom d'utilisateur existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->bindParam(':username', $data['username']);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return "Ce nom d'utilisateur est déjà utilisé.";
        }
        
        // Vérifier si l'email existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $data['email']);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return "Cet email est déjà utilisé.";
        }
        
        // Hacher le mot de passe
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Insérer le nouvel utilisateur
        $stmt = $conn->prepare("
            INSERT INTO users (username, email, password, is_admin) 
            VALUES (:username, :email, :password, :is_admin)
        ");
        
        $stmt->bindParam(':username', $data['username']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':is_admin', $data['is_admin']);
        $stmt->execute();
        
        return $conn->lastInsertId();
    } catch(PDOException $e) {
        return "Erreur lors de la création: " . $e->getMessage();
    }
}

/**
 * Récupère toutes les questions avec pagination
 * 
 * @param int $page Numéro de page
 * @param int $perPage Nombre d'éléments par page
 * @param string $category Catégorie (optionnel)
 * @param string $search Terme de recherche (optionnel)
 * @return array Tableau contenant les questions et les informations de pagination
 */
function getQuestions($page = 1, $perPage = 10, $category = '', $search = '') {
    $conn = connectDB();
    $offset = ($page - 1) * $perPage;
    
    try {
        // Construire la requête de base
        $sql = "SELECT q.id, q.question, q.category, q.difficulty, q.created_at, 
                COUNT(qo.id) as options_count, 
                SUM(qo.is_correct) as correct_options_count
                FROM questions q
                LEFT JOIN question_options qo ON q.id = qo.question_id";
        
        $countSql = "SELECT COUNT(*) as total FROM questions q";
        
        $whereConditions = [];
        $params = [];
        
        // Ajouter la condition de catégorie si nécessaire
        if (!empty($category)) {
            $whereConditions[] = "q.category = :category";
            $params[':category'] = $category;
        }
        
        // Ajouter la condition de recherche si nécessaire
        if (!empty($search)) {
            $whereConditions[] = "q.question LIKE :search";
            $params[':search'] = "%$search%";
        }
        
        // Ajouter les conditions WHERE si nécessaire
        if (!empty($whereConditions)) {
            $whereClause = " WHERE " . implode(" AND ", $whereConditions);
            $sql .= $whereClause;
            $countSql .= $whereClause;
        }
        
        // Ajouter le GROUP BY, l'ordre et la pagination
        $sql .= " GROUP BY q.id ORDER BY q.created_at DESC LIMIT :offset, :perPage";
        
        // Préparer et exécuter la requête pour compter le total
        $countStmt = $conn->prepare($countSql);
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value);
        }
        $countStmt->execute();
        $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Préparer et exécuter la requête principale
        $stmt = $conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
        $stmt->execute();
        
        $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculer les informations de pagination
        $totalPages = ceil($totalCount / $perPage);
        
        return [
            'questions' => $questions,
            'pagination' => [
                'total' => $totalCount,
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => $totalPages
            ]
        ];
    } catch(PDOException $e) {
        return [
            'questions' => [],
            'pagination' => [
                'total' => 0,
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => 0
            ],
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Récupère les détails d'une question avec ses options
 * 
 * @param int $questionId ID de la question
 * @return array|bool Données de la question ou false en cas d'erreur
 */
function getQuestionDetails($questionId) {
    $conn = connectDB();
    
    try {
        // Récupérer les détails de la question
        $stmt = $conn->prepare("SELECT * FROM questions WHERE id = :id");
        $stmt->bindParam(':id', $questionId);
        $stmt->execute();
        
        $question = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$question) {
            return false;
        }
        
        // Récupérer les options de la question
        $stmt = $conn->prepare("SELECT * FROM question_options WHERE question_id = :question_id");
        $stmt->bindParam(':question_id', $questionId);
        $stmt->execute();
        
        $options = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $question['options'] = $options;
        
        return $question;
    } catch(PDOException $e) {
        return false;
    }
}

/**
 * Crée une nouvelle question avec ses options
 * 
 * @param array $data Données de la question
 * @return bool|string ID de la question créée ou message d'erreur
 */
function createQuestion($data) {
    $conn = connectDB();
    
    try {
        $conn->beginTransaction();
        
        // Insérer la question
        $stmt = $conn->prepare("
            INSERT INTO questions (question, category, difficulty) 
            VALUES (:question, :category, :difficulty)
        ");
        
        $stmt->bindParam(':question', $data['question']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':difficulty', $data['difficulty']);
        $stmt->execute();
        
        $questionId = $conn->lastInsertId();
        
        // Insérer les options
        foreach ($data['options'] as $option) {
            $stmt = $conn->prepare("
                INSERT INTO question_options (question_id, option_text, is_correct) 
                VALUES (:question_id, :option_text, :is_correct)
            ");
            
            $stmt->bindParam(':question_id', $questionId);
            $stmt->bindParam(':option_text', $option['text']);
            $stmt->bindParam(':is_correct', $option['is_correct']);
            $stmt->execute();
        }
        
        $conn->commit();
        return $questionId;
    } catch(PDOException $e) {
        $conn->rollBack();
        return "Erreur lors de la création: " . $e->getMessage();
    }
}

/**
 * Met à jour une question et ses options
 * 
 * @param int $questionId ID de la question
 * @param array $data Données à mettre à jour
 * @return bool|string True si la mise à jour réussit, message d'erreur sinon
 */
function updateQuestion($questionId, $data) {
    $conn = connectDB();
    
    try {
        $conn->beginTransaction();
        
        // Mettre à jour la question
        $stmt = $conn->prepare("
            UPDATE questions 
            SET question = :question, category = :category, difficulty = :difficulty 
            WHERE id = :id
        ");
        
        $stmt->bindParam(':question', $data['question']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':difficulty', $data['difficulty']);
        $stmt->bindParam(':id', $questionId);
        $stmt->execute();
        
        // Supprimer les anciennes options
        $stmt = $conn->prepare("DELETE FROM question_options WHERE question_id = :question_id");
        $stmt->bindParam(':question_id', $questionId);
        $stmt->execute();
        
        // Insérer les nouvelles options
        foreach ($data['options'] as $option) {
            $stmt = $conn->prepare("
                INSERT INTO question_options (question_id, option_text, is_correct) 
                VALUES (:question_id, :option_text, :is_correct)
            ");
            
            $stmt->bindParam(':question_id', $questionId);
            $stmt->bindParam(':option_text', $option['text']);
            $stmt->bindParam(':is_correct', $option['is_correct']);
            $stmt->execute();
        }
        
        $conn->commit();
        return true;
    } catch(PDOException $e) {
        $conn->rollBack();
        return "Erreur lors de la mise à jour: " . $e->getMessage();
    }
}

/**
 * Supprime une question et ses options
 * 
 * @param int $questionId ID de la question
 * @return bool True si la suppression réussit, sinon False
 */
function deleteQuestion($questionId) {
    $conn = connectDB();
    
    try {
        $conn->beginTransaction();
        
        // Supprimer les options de la question
        $stmt = $conn->prepare("DELETE FROM question_options WHERE question_id = :question_id");
        $stmt->bindParam(':question_id', $questionId);
        $stmt->execute();
        
        // Supprimer la question
        $stmt = $conn->prepare("DELETE FROM questions WHERE id = :id");
        $stmt->bindParam(':id', $questionId);
        $stmt->execute();
        
        $conn->commit();
        return true;
    } catch(PDOException $e) {
        $conn->rollBack();
        return false;
    }
}

/**
 * Récupère toutes les catégories
 * 
 * @return array Liste des catégories
 */
function getAllCategories() {
    $conn = connectDB();
    
    try {
        // Vérifier si la table des catégories existe
        $stmt = $conn->prepare("SHOW TABLES LIKE 'categories'");
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // Sinon, récupérer les catégories distinctes depuis la table des questions
            $stmt = $conn->prepare("SELECT DISTINCT category FROM questions ORDER BY category");
            $stmt->execute();
            
            $categories = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $categories[] = [
                    'id' => count($categories) + 1,
                    'name' => ucfirst($row['category']),
                    'slug' => $row['category']
                ];
            }
            
            return $categories;
        }
    } catch(PDOException $e) {
        return [];
    }
}

/**
 * Récupère les statistiques générales pour le tableau de bord
 * 
 * @return array Statistiques
 */
function getDashboardStats() {
    $conn = connectDB();
    
    try {
        // Nombre total d'utilisateurs
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
        $stmt->execute();
        $totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Nombre total de questions
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM questions");
        $stmt->execute();
        $totalQuestions = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Nombre total de quiz complétés
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM quiz_results");
        $stmt->execute();
        $totalQuizzes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Nombre d'utilisateurs inscrits ce mois-ci
        $stmt = $conn->prepare("
            SELECT COUNT(*) as total 
            FROM users 
            WHERE registration_date >= DATE_FORMAT(NOW() ,'%Y-%m-01')
        ");
        $stmt->execute();
        $newUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Répartition des questions par catégorie
        $stmt = $conn->prepare("
            SELECT category, COUNT(*) as count 
            FROM questions 
            GROUP BY category 
            ORDER BY count DESC
        ");
        $stmt->execute();
        $questionsByCategory = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Répartition des questions par difficulté
        $stmt = $conn->prepare("
            SELECT difficulty, COUNT(*) as count 
            FROM questions 
            GROUP BY difficulty 
            ORDER BY FIELD(difficulty, 'facile', 'moyen', 'difficile')
        ");
        $stmt->execute();
        $questionsByDifficulty = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Activité récente (derniers quiz)
        $stmt = $conn->prepare("
            SELECT r.id, r.score, r.total_questions, r.category, r.date_taken, u.username
            FROM quiz_results r
            JOIN users u ON r.user_id = u.id
            ORDER BY r.date_taken DESC
            LIMIT 5
        ");
        $stmt->execute();
        $recentActivity = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'total_users' => $totalUsers,
            'total_questions' => $totalQuestions,
            'total_quizzes' => $totalQuizzes,
            'new_users' => $newUsers,
            'questions_by_category' => $questionsByCategory,
            'questions_by_difficulty' => $questionsByDifficulty,
            'recent_activity' => $recentActivity
        ];
    } catch(PDOException $e) {
        return [
            'error' => $e->getMessage()
        ];
    }
}
function getCategories($page = 1, $per_page = 10, $search = '') {
    $conn = connectDB();
    
    // Calculer l'offset pour la pagination
    $offset = ($page - 1) * $per_page;
    
    // Préparer la requête de base
    $query = "
        SELECT c.*, COUNT(q.id) as question_count
        FROM categories c
        LEFT JOIN questions q ON c.slug = q.category
    ";
    
    // Ajouter la condition de recherche si nécessaire
    if (!empty($search)) {
        $query .= " WHERE c.name LIKE :search OR c.slug LIKE :search OR c.description LIKE :search";
    }
    
    // Grouper par catégorie et ajouter l'ordre et la limite
    $query .= " GROUP BY c.id ORDER BY c.name ASC LIMIT :offset, :per_page";
    
    // Préparer et exécuter la requête
    $stmt = $conn->prepare($query);
    
    if (!empty($search)) {
        $searchParam = '%' . $search . '%';
        $stmt->bindParam(':search', $searchParam);
    }
    
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindParam(':per_page', $per_page, PDO::PARAM_INT);
    $stmt->execute();
    
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Compter le nombre total de catégories pour la pagination
    $countQuery = "SELECT COUNT(*) as total FROM categories";
    
    if (!empty($search)) {
        $countQuery .= " WHERE name LIKE :search OR slug LIKE :search OR description LIKE :search";
    }
    
    $countStmt = $conn->prepare($countQuery);
    
    if (!empty($search)) {
        $countStmt->bindParam(':search', $searchParam);
    }
    
    $countStmt->execute();
    $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Calculer le nombre total de pages
    $total_pages = ceil($totalCount / $per_page);
    
    return [
        'categories' => $categories,
        'pagination' => [
            'total' => $totalCount,
            'per_page' => $per_page,
            'current_page' => $page,
            'total_pages' => $total_pages
        ]
    ];
}