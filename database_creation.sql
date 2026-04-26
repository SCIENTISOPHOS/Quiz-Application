-- Script de création de la base de données pour MyIUC Quiz
-- Ce script crée la base de données, les tables et les relations nécessaires

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS myiuc_quiz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Utilisation de la base de données
USE myiuc_quiz;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME DEFAULT NULL,
    is_admin TINYINT(1) DEFAULT 0
) ENGINE=InnoDB;

-- Table des catégories (optionnelle, peut être utilisée pour une gestion plus flexible des catégories)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50) DEFAULT 'fas fa-question'
) ENGINE=InnoDB;

-- Table des questions
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    difficulty ENUM('facile', 'moyen', 'difficile') DEFAULT 'moyen',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (category),
    INDEX (difficulty)
) ENGINE=InnoDB;

-- Table des options de réponse
CREATE TABLE IF NOT EXISTS question_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    option_text TEXT NOT NULL,
    is_correct TINYINT(1) DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    INDEX (question_id)
) ENGINE=InnoDB;

-- Table des résultats de quiz
CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    time_taken INT NOT NULL COMMENT 'Temps en secondes',
    date_taken DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (category),
    INDEX (date_taken)
) ENGINE=InnoDB;

-- Table des badges (pour une fonctionnalité future)
CREATE TABLE IF NOT EXISTS badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT,
    icon VARCHAR(50) DEFAULT 'fas fa-award',
    criteria TEXT COMMENT 'Critères pour obtenir le badge (JSON)'
) ENGINE=InnoDB;

-- Table de liaison utilisateurs-badges
CREATE TABLE IF NOT EXISTS user_badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    date_earned DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE,
    UNIQUE KEY (user_id, badge_id)
) ENGINE=InnoDB;

-- Insertion des catégories par défaut
INSERT INTO categories (name, slug, description, icon) VALUES
('Sciences', 'sciences', 'Questions sur la physique, la chimie, la biologie et autres sciences', 'fas fa-flask'),
('Histoire', 'histoire', 'Questions sur l\'histoire mondiale et les événements historiques', 'fas fa-landmark'),
('Culture', 'culture', 'Questions sur l\'art, la littérature, la musique et le cinéma', 'fas fa-theater-masks'),
('Tech', 'tech', 'Questions sur la technologie, l\'informatique et l\'innovation', 'fas fa-laptop-code');

-- Création d'un utilisateur administrateur par défaut (mot de passe: admin123)
-- Note: En production, changez ce mot de passe immédiatement
INSERT INTO users (username, email, password, is_admin) VALUES
('admin', 'admin@myiucquiz.com', '$2y$10$8MNXAOYQxSUXlvQsVKLZxeEn1QgzRTShGLQrCQY0.vK/y.Q4CkPT2', 1);

-- Création de vues pour faciliter les requêtes courantes

-- Vue pour les questions avec leurs options
CREATE OR REPLACE VIEW view_questions_with_options AS
SELECT 
    q.id AS question_id,
    q.question,
    q.category,
    q.difficulty,
    GROUP_CONCAT(
        CONCAT(
            qo.id, ':', 
            qo.option_text, ':', 
            qo.is_correct
        ) SEPARATOR '|'
    ) AS options
FROM 
    questions q
JOIN 
    question_options qo ON q.id = qo.question_id
GROUP BY 
    q.id;

-- Vue pour le classement général
CREATE OR REPLACE VIEW view_leaderboard AS
SELECT 
    u.id AS user_id,
    u.username,
    r.category,
    r.score,
    r.total_questions,
    r.time_taken,
    r.date_taken,
    ROUND((r.score / r.total_questions) * 100, 2) AS percentage
FROM 
    quiz_results r
JOIN 
    users u ON r.user_id = u.id
ORDER BY 
    percentage DESC, 
    r.time_taken ASC;

-- Vue pour les statistiques des utilisateurs
CREATE OR REPLACE VIEW view_user_stats AS
SELECT 
    u.id AS user_id,
    u.username,
    COUNT(r.id) AS total_quizzes,
    ROUND(AVG((r.score / r.total_questions) * 100), 2) AS avg_score,
    MAX((r.score / r.total_questions) * 100) AS best_score,
    AVG(r.time_taken) AS avg_time,
    (
        SELECT category 
        FROM quiz_results 
        WHERE user_id = u.id 
        GROUP BY category 
        ORDER BY COUNT(*) DESC 
        LIMIT 1
    ) AS favorite_category
FROM 
    users u
LEFT JOIN 
    quiz_results r ON u.id = r.user_id
GROUP BY 
    u.id;

-- Procédure stockée pour obtenir les questions aléatoires d'une catégorie
DELIMITER //
CREATE PROCEDURE get_random_questions(IN p_category VARCHAR(50), IN p_limit INT)
BEGIN
    SELECT 
        q.id, 
        q.question, 
        q.difficulty, 
        GROUP_CONCAT(
            CONCAT(
                qo.id, ':', 
                qo.option_text, ':', 
                qo.is_correct
            ) SEPARATOR '|'
        ) as options
    FROM 
        questions q
    JOIN 
        question_options qo ON q.id = qo.question_id
    WHERE 
        q.category = p_category
    GROUP BY 
        q.id
    ORDER BY 
        RAND()
    LIMIT p_limit;
END //
DELIMITER ;

-- Procédure stockée pour calculer le classement d'un utilisateur
DELIMITER //
CREATE PROCEDURE get_user_rank(IN p_user_id INT, IN p_category VARCHAR(50))
BEGIN
    SET @rank := 0;
    SET @prev_score := -1;
    SET @prev_time := -1;
    SET @user_rank := 0;
    SET @total_users := 0;
    
    -- Créer une table temporaire pour le classement
    CREATE TEMPORARY TABLE IF NOT EXISTS temp_ranking (
        rank_num INT,
        user_id INT,
        best_score DECIMAL(5,2),
        best_time INT
    );
    
    -- Insérer les données de classement
    INSERT INTO temp_ranking
    SELECT 
        @rank := IF(@prev_score = best_score AND @prev_time = best_time, @rank, @rank + 1) AS rank_num,
        user_id,
        @prev_score := best_score,
        @prev_time := best_time
    FROM (
        SELECT 
            user_id,
            MAX((score / total_questions) * 100) AS best_score,
            MIN(time_taken) AS best_time
        FROM 
            quiz_results
        WHERE 
            category = IFNULL(p_category, category)
        GROUP BY 
            user_id
        ORDER BY 
            best_score DESC, 
            best_time ASC
    ) AS ranked_users;
    
    -- Obtenir le rang de l'utilisateur
    SELECT 
        rank_num INTO @user_rank
    FROM 
        temp_ranking
    WHERE 
        user_id = p_user_id;
    
    -- Obtenir le nombre total d'utilisateurs
    SELECT 
        COUNT(*) INTO @total_users
    FROM 
        temp_ranking;
    
    -- Retourner le résultat
    SELECT 
        IFNULL(@user_rank, 0) AS user_rank,
        @total_users AS total_users;
    
    -- Supprimer la table temporaire
    DROP TEMPORARY TABLE IF EXISTS temp_ranking;
END //
DELIMITER ;

-- Trigger pour mettre à jour la date de dernière connexion
DELIMITER //
CREATE TRIGGER update_last_login
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    IF NEW.last_login IS NULL THEN
        SET NEW.last_login = NOW();
    END IF;
END //
DELIMITER ;
