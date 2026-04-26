<?php
// Fichier de fonctions pour MyIUC Quiz

// Connexion à la base de données
function connectDB() {
    global $db_host, $db_user, $db_pass, $db_name;
    
    try {
        $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        die("Erreur de connexion à la base de données: " . $e->getMessage());
    }
}

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Connexion utilisateur
function login($username, $password) {
    $conn = connectDB();
    
    try {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Mettre à jour la date de dernière connexion
            $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
            $updateStmt->bindParam(':id', $user['id']);
            $updateStmt->execute();
            
            // Démarrer la session et stocker les informations utilisateur
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            return true;
        } else {
            return "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } catch(PDOException $e) {
        return "Erreur lors de la connexion: " . $e->getMessage();
    }
}

// Inscription utilisateur
function register($username, $email, $password, $confirm_password) {
    // Vérifier si les mots de passe correspondent
    if ($password !== $confirm_password) {
        return "Les mots de passe ne correspondent pas.";
    }
    
    // Vérifier la longueur du mot de passe
    if (strlen($password) < 6) {
        return "Le mot de passe doit contenir au moins 6 caractères.";
    }
    
    $conn = connectDB();
    
    try {
        // Vérifier si le nom d'utilisateur existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return "Ce nom d'utilisateur est déjà utilisé.";
        }
        
        // Vérifier si l'email existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return "Cet email est déjà utilisé.";
        }
        
        // Hacher le mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Ins��rer le nouvel utilisateur
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();
        
        // Connecter automatiquement l'utilisateur
        $user_id = $conn->lastInsertId();
        session_start();
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        
        return true;
    } catch(PDOException $e) {
        return "Erreur lors de l'inscription: " . $e->getMessage();
    }
}

// Déconnexion utilisateur
function logout() {
    // Détruire toutes les variables de session
    $_SESSION = array();
    
    // Détruire la session
    session_destroy();
    
    // Rediriger vers la page d'accueil
    header('Location: index.php');
    exit;
}

// Récupérer les questions pour un quiz
function getQuizQuestions($category, $limit = 10) {
    $conn = connectDB();
    
    try {
        $stmt = $conn->prepare("
            SELECT q.id, q.question, q.difficulty, 
                   GROUP_CONCAT(CONCAT(qo.id, ':', qo.option_text, ':', qo.is_correct) SEPARATOR '|') as options
            FROM questions q
            JOIN question_options qo ON q.id = qo.question_id
            WHERE q.category = :category
            GROUP BY q.id
            ORDER BY RAND()
            LIMIT :limit
        ");
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $questions = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $options = [];
            $optionsData = explode('|', $row['options']);
            
            foreach ($optionsData as $optionData) {
                list($id, $text, $isCorrect) = explode(':', $optionData);
                $options[] = [
                    'id' => $id,
                    'text' => $text,
                    'is_correct' => $isCorrect
                ];
            }
            
            // Mélanger les options
            shuffle($options);
            
            $questions[] = [
                'id' => $row['id'],
                'question' => $row['question'],
                'difficulty' => $row['difficulty'],
                'options' => $options
            ];
        }
        
        return $questions;
    } catch(PDOException $e) {
        return [];
    }
}

// Récupérer les catégories de quiz
function getQuizCategories() {
    $conn = connectDB();
    
    try {
        // Récupérer les catégories depuis la table des catégories si elle existe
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
        // En cas d'erreur, retourner des catégories par défaut
        return [
            ['id' => 1, 'name' => 'Sciences', 'slug' => 'sciences'],
            ['id' => 2, 'name' => 'Histoire', 'slug' => 'histoire'],
            ['id' => 3, 'name' => 'Culture', 'slug' => 'culture'],
            ['id' => 4, 'name' => 'Tech', 'slug' => 'tech']
        ];
    }
}

// Calculer le score d'un quiz
function calculateQuizScore($userAnswers, $category) {
    $conn = connectDB();
    $score = 0;
    $totalQuestions = count($userAnswers);
    
    try {
        foreach ($userAnswers as $questionId => $answerId) {
            $stmt = $conn->prepare("
                SELECT is_correct 
                FROM question_options 
                WHERE id = :answerId AND question_id = :questionId
            ");
            $stmt->bindParam(':answerId', $answerId);
            $stmt->bindParam(':questionId', $questionId);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result && $result['is_correct'] == 1) {
                $score++;
            }
        }
        
        return [
            'score' => $score,
            'total_questions' => $totalQuestions,
            'percentage' => ($totalQuestions > 0) ? round(($score / $totalQuestions) * 100) : 0
        ];
    } catch(PDOException $e) {
        return [
            'score' => 0,
            'total_questions' => $totalQuestions,
            'percentage' => 0,
            'error' => $e->getMessage()
        ];
    }
}

// Enregistrer le résultat d'un quiz
function saveQuizResult($userId, $category, $score, $totalQuestions, $timeTaken) {
    if (!$userId) {
        return false; // L'utilisateur doit être connecté
    }
    
    $conn = connectDB();
    
    try {
        $stmt = $conn->prepare("
            INSERT INTO quiz_results (user_id, category, score, total_questions, time_taken)
            VALUES (:userId, :category, :score, :totalQuestions, :timeTaken)
        ");
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':score', $score);
        $stmt->bindParam(':totalQuestions', $totalQuestions);
        $stmt->bindParam(':timeTaken', $timeTaken);
        $stmt->execute();
        
        return $conn->lastInsertId();
    } catch(PDOException $e) {
        return false;
    }
}

// Récupérer les résultats d'un utilisateur
function getUserResults($userId, $limit = 10) {
    $conn = connectDB();
    
    try {
        $stmt = $conn->prepare("
            SELECT * FROM quiz_results
            WHERE user_id = :userId
            ORDER BY date_taken DESC
            LIMIT :limit
        ");
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

// Récupérer les meilleurs scores pour une catégorie
function getTopScores($category = null, $limit = 10) {
    $conn = connectDB();
    
    try {
        $sql = "
            SELECT r.*, u.username
            FROM quiz_results r
            JOIN users u ON r.user_id = u.id
        ";
        
        if ($category) {
            $sql .= " WHERE r.category = :category";
        }
        
        $sql .= "
            ORDER BY r.score DESC, r.time_taken ASC
            LIMIT :limit
        ";
        
        $stmt = $conn->prepare($sql);
        
        if ($category) {
            $stmt->bindParam(':category', $category);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

// Formater le temps en minutes:secondes
function formatTime($seconds) {
    $minutes = floor($seconds / 60);
    $seconds = $seconds % 60;
    
    return sprintf('%02d:%02d', $minutes, $seconds);
}

// Récupérer les statistiques d'un utilisateur
function getUserStats($userId) {
    $conn = connectDB();
    
    try {
        // Nombre total de quiz
        $stmt = $conn->prepare("
            SELECT COUNT(*) as total_quizzes
            FROM quiz_results
            WHERE user_id = :userId
        ");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $totalQuizzes = $stmt->fetch(PDO::FETCH_ASSOC)['total_quizzes'];
        
        // Score moyen
        $stmt = $conn->prepare("
            SELECT AVG(score / total_questions * 100) as avg_score
            FROM quiz_results
            WHERE user_id = :userId
        ");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $avgScore = $stmt->fetch(PDO::FETCH_ASSOC)['avg_score'];
        
        // Meilleur score
        $stmt = $conn->prepare("
            SELECT MAX(score / total_questions * 100) as best_score
            FROM quiz_results
            WHERE user_id = :userId
        ");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $bestScore = $stmt->fetch(PDO::FETCH_ASSOC)['best_score'];
        
        // Temps moyen
        $stmt = $conn->prepare("
            SELECT AVG(time_taken) as avg_time
            FROM quiz_results
            WHERE user_id = :userId
        ");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $avgTime = $stmt->fetch(PDO::FETCH_ASSOC)['avg_time'];
        
        // Catégorie préférée
        $stmt = $conn->prepare("
            SELECT category, COUNT(*) as count
            FROM quiz_results
            WHERE user_id = :userId
            GROUP BY category
            ORDER BY count DESC
            LIMIT 1
        ");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $favoriteCategory = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return [
            'total_quizzes' => $totalQuizzes,
            'avg_score' => round($avgScore, 1),
            'best_score' => round($bestScore, 1),
            'avg_time' => $avgTime ? round($avgTime) : 0,
            'favorite_category' => $favoriteCategory ? $favoriteCategory['category'] : 'Aucune'
        ];
    } catch(PDOException $e) {
        return [
            'total_quizzes' => 0,
            'avg_score' => 0,
            'best_score' => 0,
            'avg_time' => 0,
            'favorite_category' => 'Aucune'
        ];
    }
}

// Récupérer le classement d'un utilisateur
function getUserRank($userId, $category = null) {
    $conn = connectDB();
    
    try {
        // Récupérer tous les scores
        $sql = "
            SELECT 
                user_id,
                MAX(score / total_questions * 100) as best_score
            FROM quiz_results
        ";
        
        if ($category) {
            $sql .= " WHERE category = :category";
        }
        
        $sql .= "
            GROUP BY user_id
            ORDER BY best_score DESC
        ";
        
        $stmt = $conn->prepare($sql);
        
        if ($category) {
            $stmt->bindParam(':category', $category);
        }
        
        $stmt->execute();
        
        $scores = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Trouver le rang de l'utilisateur
        $rank = 0;
        foreach ($scores as $index => $score) {
            if ($score['user_id'] == $userId) {
                $rank = $index + 1;
                break;
            }
        }
        
        return [
            'rank' => $rank,
            'total_users' => count($scores)
        ];
    } catch(PDOException $e) {
        return [
            'rank' => 0,
            'total_users' => 0
        ];
    }
}
