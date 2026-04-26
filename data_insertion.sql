-- Utilisation de la base de données
USE myiuc_quiz;

-- ======== CATÉGORIE: SCIENCES ========
-- Question 1
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la formule chimique de l\'eau?', 'sciences', 'facile');
SET @last_id_sciences_1 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_1, 'H2O', TRUE),
(@last_id_sciences_1, 'CO2', FALSE),
(@last_id_sciences_1, 'O2', FALSE),
(@last_id_sciences_1, 'H2O2', FALSE);

-- Question 2
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la planète la plus proche du soleil?', 'sciences', 'facile');
SET @last_id_sciences_2 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_2, 'Mercure', TRUE),
(@last_id_sciences_2, 'Vénus', FALSE),
(@last_id_sciences_2, 'Terre', FALSE),
(@last_id_sciences_2, 'Mars', FALSE);

-- Question 3
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est l\'élément chimique dont le symbole est "Fe"?', 'sciences', 'moyen');
SET @last_id_sciences_3 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_3, 'Fer', TRUE),
(@last_id_sciences_3, 'Fluor', FALSE),
(@last_id_sciences_3, 'Francium', FALSE),
(@last_id_sciences_3, 'Fermium', FALSE);

-- Question 4
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la vitesse de la lumière dans le vide?', 'sciences', 'moyen');
SET @last_id_sciences_4 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_4, '299 792 458 m/s', TRUE),
(@last_id_sciences_4, '300 000 000 m/s', FALSE),
(@last_id_sciences_4, '150 000 000 m/s', FALSE),
(@last_id_sciences_4, '199 792 458 m/s', FALSE);

-- Question 5
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est l\'organe responsable de la production d\'insuline dans le corps humain?', 'sciences', 'moyen');
SET @last_id_sciences_5 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_5, 'Pancréas', TRUE),
(@last_id_sciences_5, 'Foie', FALSE),
(@last_id_sciences_5, 'Rein', FALSE),
(@last_id_sciences_5, 'Rate', FALSE);

-- Question 6
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la loi de Newton qui stipule que "Tout corps persévère dans l\'état de repos ou de mouvement uniforme en ligne droite dans lequel il se trouve, à moins que quelque force n\'agisse sur lui"?', 'sciences', 'difficile');
SET @last_id_sciences_6 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_6, 'Première loi (loi d\'inertie)', TRUE),
(@last_id_sciences_6, 'Deuxième loi (F=ma)', FALSE),
(@last_id_sciences_6, 'Troisième loi (action-réaction)', FALSE),
(@last_id_sciences_6, 'Loi de la gravitation universelle', FALSE);

-- Question 7
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est le processus par lequel les plantes convertissent la lumière du soleil en énergie?', 'sciences', 'facile');
SET @last_id_sciences_7 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_7, 'Photosynthèse', TRUE),
(@last_id_sciences_7, 'Respiration', FALSE),
(@last_id_sciences_7, 'Transpiration', FALSE),
(@last_id_sciences_7, 'Fermentation', FALSE);

-- Question 8
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est le plus petit os du corps humain?', 'sciences', 'moyen');
SET @last_id_sciences_8 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_8, 'L\'étrier (dans l\'oreille)', TRUE),
(@last_id_sciences_8, 'Le marteau (dans l\'oreille)', FALSE),
(@last_id_sciences_8, 'L\'os hyoïde', FALSE),
(@last_id_sciences_8, 'La phalange distale du petit doigt', FALSE);

-- Question 9
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la théorie qui explique l\'origine de l\'univers par une expansion rapide à partir d\'un état extrêmement dense et chaud?', 'sciences', 'moyen');
SET @last_id_sciences_9 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_9, 'La théorie du Big Bang', TRUE),
(@last_id_sciences_9, 'La théorie des cordes', FALSE),
(@last_id_sciences_9, 'La théorie de la relativité', FALSE),
(@last_id_sciences_9, 'La théorie de l\'état stationnaire', FALSE);

-- Question 10
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel acide est présent dans le jus de citron?', 'sciences', 'facile');
SET @last_id_sciences_10 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_sciences_10, 'Acide citrique', TRUE),
(@last_id_sciences_10, 'Acide acétique', FALSE),
(@last_id_sciences_10, 'Acide lactique', FALSE),
(@last_id_sciences_10, 'Acide ascorbique', FALSE);

-- ======== CATÉGORIE: HISTOIRE ========
-- Question 1
INSERT INTO questions (question, category, difficulty) VALUES 
('En quelle année a eu lieu la Révolution française?', 'histoire', 'facile');
SET @last_id_histoire_1 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_1, '1789', TRUE),
(@last_id_histoire_1, '1799', FALSE),
(@last_id_histoire_1, '1769', FALSE),
(@last_id_histoire_1, '1776', FALSE);

-- Question 2
INSERT INTO questions (question, category, difficulty) VALUES 
('Qui était le premier président des États-Unis?', 'histoire', 'facile');
SET @last_id_histoire_2 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_2, 'George Washington', TRUE),
(@last_id_histoire_2, 'Thomas Jefferson', FALSE),
(@last_id_histoire_2, 'Abraham Lincoln', FALSE),
(@last_id_histoire_2, 'Benjamin Franklin', FALSE);

-- Question 3
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle civilisation a construit les pyramides de Gizeh?', 'histoire', 'facile');
SET @last_id_histoire_3 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_3, 'Les Égyptiens', TRUE),
(@last_id_histoire_3, 'Les Mayas', FALSE),
(@last_id_histoire_3, 'Les Romains', FALSE),
(@last_id_histoire_3, 'Les Grecs', FALSE);

-- Question 4
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel traité a mis fin à la Première Guerre mondiale?', 'histoire', 'moyen');
SET @last_id_histoire_4 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_4, 'Le Traité de Versailles', TRUE),
(@last_id_histoire_4, 'Le Traité de Paris', FALSE),
(@last_id_histoire_4, 'Le Traité de Westphalie', FALSE),
(@last_id_histoire_4, 'Le Traité de Tordesillas', FALSE);

-- Question 5
INSERT INTO questions (question, category, difficulty) VALUES 
('Qui a découvert l\'Amérique en 1492?', 'histoire', 'facile');
SET @last_id_histoire_5 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_5, 'Christophe Colomb', TRUE),
(@last_id_histoire_5, 'Amerigo Vespucci', FALSE),
(@last_id_histoire_5, 'Ferdinand Magellan', FALSE),
(@last_id_histoire_5, 'Vasco de Gama', FALSE);

-- Question 6
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle était la capitale de l\'Empire byzantin?', 'histoire', 'moyen');
SET @last_id_histoire_6 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_6, 'Constantinople', TRUE),
(@last_id_histoire_6, 'Rome', FALSE),
(@last_id_histoire_6, 'Athènes', FALSE),
(@last_id_histoire_6, 'Alexandrie', FALSE);

-- Question 7
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel roi de France était connu sous le nom de "Roi Soleil"?', 'histoire', 'moyen');
SET @last_id_histoire_7 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_7, 'Louis XIV', TRUE),
(@last_id_histoire_7, 'Louis XVI', FALSE),
(@last_id_histoire_7, 'Louis XIII', FALSE),
(@last_id_histoire_7, 'Henri IV', FALSE);

-- Question 8
INSERT INTO questions (question, category, difficulty) VALUES 
('En quelle année est tombé le mur de Berlin?', 'histoire', 'moyen');
SET @last_id_histoire_8 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_8, '1989', TRUE),
(@last_id_histoire_8, '1991', FALSE),
(@last_id_histoire_8, '1986', FALSE),
(@last_id_histoire_8, '1979', FALSE);

-- Question 9
INSERT INTO questions (question, category, difficulty) VALUES 
('Qui était le chef du gouvernement soviétique pendant la crise des missiles de Cuba?', 'histoire', 'difficile');
SET @last_id_histoire_9 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_9, 'Nikita Khrouchtchev', TRUE),
(@last_id_histoire_9, 'Joseph Staline', FALSE),
(@last_id_histoire_9, 'Léonid Brejnev', FALSE),
(@last_id_histoire_9, 'Mikhaïl Gorbatchev', FALSE);

-- Question 10
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle bataille navale a mis fin aux ambitions de Napoléon de conquérir l\'Angleterre?', 'histoire', 'difficile');
SET @last_id_histoire_10 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_histoire_10, 'La bataille de Trafalgar', TRUE),
(@last_id_histoire_10, 'La bataille d\'Aboukir', FALSE),
(@last_id_histoire_10, 'La bataille de Waterloo', FALSE),
(@last_id_histoire_10, 'La bataille de Borodino', FALSE);

-- ======== CATÉGORIE: CULTURE ========
-- Question 1
INSERT INTO questions (question, category, difficulty) VALUES 
('Qui a peint "La Joconde"?', 'culture', 'facile');
SET @last_id_culture_1 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_1, 'Léonard de Vinci', TRUE),
(@last_id_culture_1, 'Pablo Picasso', FALSE),
(@last_id_culture_1, 'Vincent van Gogh', FALSE),
(@last_id_culture_1, 'Michel-Ange', FALSE);

-- Question 2
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est l\'auteur de "Les Misérables"?', 'culture', 'moyen');
SET @last_id_culture_2 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_2, 'Victor Hugo', TRUE),
(@last_id_culture_2, 'Émile Zola', FALSE),
(@last_id_culture_2, 'Gustave Flaubert', FALSE),
(@last_id_culture_2, 'Alexandre Dumas', FALSE);

-- Question 3
INSERT INTO questions (question, category, difficulty) VALUES 
('Dans quel pays se trouve le Taj Mahal?', 'culture', 'facile');
SET @last_id_culture_3 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_3, 'Inde', TRUE),
(@last_id_culture_3, 'Pakistan', FALSE),
(@last_id_culture_3, 'Iran', FALSE),
(@last_id_culture_3, 'Égypte', FALSE);

-- Question 4
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est le plus grand musée du monde?', 'culture', 'moyen');
SET @last_id_culture_4 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_4, 'Le Louvre', TRUE),
(@last_id_culture_4, 'Le British Museum', FALSE),
(@last_id_culture_4, 'Le Metropolitan Museum of Art', FALSE),
(@last_id_culture_4, 'L\'Ermitage', FALSE);

-- Question 5
INSERT INTO questions (question, category, difficulty) VALUES 
('Qui a composé "Les Quatre Saisons"?', 'culture', 'moyen');
SET @last_id_culture_5 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_5, 'Antonio Vivaldi', TRUE),
(@last_id_culture_5, 'Johann Sebastian Bach', FALSE),
(@last_id_culture_5, 'Wolfgang Amadeus Mozart', FALSE),
(@last_id_culture_5, 'Ludwig van Beethoven', FALSE);

-- Question 6
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel film a remporté le plus d\'Oscars?', 'culture', 'difficile');
SET @last_id_culture_6 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_6, 'Titanic, Ben-Hur et Le Seigneur des Anneaux: Le Retour du Roi (11 Oscars chacun)', TRUE),
(@last_id_culture_6, 'La La Land', FALSE),
(@last_id_culture_6, 'Avatar', FALSE),
(@last_id_culture_6, 'Forrest Gump', FALSE);

-- Question 7
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la capitale de l\'Australie?', 'culture', 'moyen');
SET @last_id_culture_7 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_7, 'Canberra', TRUE),
(@last_id_culture_7, 'Sydney', FALSE),
(@last_id_culture_7, 'Melbourne', FALSE),
(@last_id_culture_7, 'Brisbane', FALSE);

-- Question 8
INSERT INTO questions (question, category, difficulty) VALUES 
('Qui a écrit "Hamlet"?', 'culture', 'facile');
SET @last_id_culture_8 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_8, 'William Shakespeare', TRUE),
(@last_id_culture_8, 'Charles Dickens', FALSE),
(@last_id_culture_8, 'Jane Austen', FALSE),
(@last_id_culture_8, 'Oscar Wilde', FALSE);

-- Question 9
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est le plus haut sommet du monde?', 'culture', 'facile');
SET @last_id_culture_9 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_9, 'Le Mont Everest', TRUE),
(@last_id_culture_9, 'Le K2', FALSE),
(@last_id_culture_9, 'Le Mont Blanc', FALSE),
(@last_id_culture_9, 'Le Kilimandjaro', FALSE);

-- Question 10
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la langue la plus parlée au monde?', 'culture', 'moyen');
SET @last_id_culture_10 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_culture_10, 'Le mandarin (chinois)', TRUE),
(@last_id_culture_10, 'L\'anglais', FALSE),
(@last_id_culture_10, 'L\'espagnol', FALSE),
(@last_id_culture_10, 'L\'hindi', FALSE);

-- ======== CATÉGORIE: TECH ========
-- Question 1
INSERT INTO questions (question, category, difficulty) VALUES 
('Qui est le fondateur de Microsoft?', 'tech', 'facile');
SET @last_id_tech_1 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_1, 'Bill Gates', TRUE),
(@last_id_tech_1, 'Steve Jobs', FALSE),
(@last_id_tech_1, 'Mark Zuckerberg', FALSE),
(@last_id_tech_1, 'Jeff Bezos', FALSE);

-- Question 2
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel langage de programmation est principalement utilisé pour le développement web côté client?', 'tech', 'moyen');
SET @last_id_tech_2 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_2, 'JavaScript', TRUE),
(@last_id_tech_2, 'Python', FALSE),
(@last_id_tech_2, 'Java', FALSE),
(@last_id_tech_2, 'C++', FALSE);

-- Question 3
INSERT INTO questions (question, category, difficulty) VALUES 
('Que signifie l\'acronyme HTML?', 'tech', 'facile');
SET @last_id_tech_3 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_3, 'HyperText Markup Language', TRUE),
(@last_id_tech_3, 'High Tech Modern Language', FALSE),
(@last_id_tech_3, 'Hyper Transfer Markup Language', FALSE),
(@last_id_tech_3, 'Home Tool Markup Language', FALSE);

-- Question 4
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel est le système d\'exploitation mobile d��veloppé par Google?', 'tech', 'facile');
SET @last_id_tech_4 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_4, 'Android', TRUE),
(@last_id_tech_4, 'iOS', FALSE),
(@last_id_tech_4, 'Windows Phone', FALSE),
(@last_id_tech_4, 'BlackBerry OS', FALSE);

-- Question 5
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle entreprise a créé le premier iPhone?', 'tech', 'facile');
SET @last_id_tech_5 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_5, 'Apple', TRUE),
(@last_id_tech_5, 'Samsung', FALSE),
(@last_id_tech_5, 'Nokia', FALSE),
(@last_id_tech_5, 'Motorola', FALSE);

-- Question 6
INSERT INTO questions (question, category, difficulty) VALUES 
('Qu\'est-ce que le "cloud computing"?', 'tech', 'moyen');
SET @last_id_tech_6 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_6, 'L\'utilisation de serveurs distants pour stocker et traiter des données', TRUE),
(@last_id_tech_6, 'Une technique de programmation', FALSE),
(@last_id_tech_6, 'Un type de réseau local', FALSE),
(@last_id_tech_6, 'Un système d\'exploitation', FALSE);

-- Question 7
INSERT INTO questions (question, category, difficulty) VALUES 
('Quel protocole est utilisé pour envoyer des emails?', 'tech', 'moyen');
SET @last_id_tech_7 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_7, 'SMTP', TRUE),
(@last_id_tech_7, 'HTTP', FALSE),
(@last_id_tech_7, 'FTP', FALSE),
(@last_id_tech_7, 'SSH', FALSE);

-- Question 8
INSERT INTO questions (question, category, difficulty) VALUES 
('Qu\'est-ce qu\'un algorithme?', 'tech', 'moyen');
SET @last_id_tech_8 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_8, 'Une séquence d\'instructions pour résoudre un problème', TRUE),
(@last_id_tech_8, 'Un langage de programmation', FALSE),
(@last_id_tech_8, 'Un composant matériel d\'ordinateur', FALSE),
(@last_id_tech_8, 'Un type de virus informatique', FALSE);

-- Question 9
INSERT INTO questions (question, category, difficulty) VALUES 
('Quelle est la plus grande entreprise de commerce électronique au monde?', 'tech', 'facile');
SET @last_id_tech_9 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_9, 'Amazon', TRUE),
(@last_id_tech_9, 'Alibaba', FALSE),
(@last_id_tech_9, 'eBay', FALSE),
(@last_id_tech_9, 'Walmart', FALSE);

-- Question 10
INSERT INTO questions (question, category, difficulty) VALUES 
('Qu\'est-ce que le "phishing"?', 'tech', 'moyen');
SET @last_id_tech_10 = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, is_correct) VALUES
(@last_id_tech_10, 'Une technique d\'arnaque visant à obtenir des informations personnelles', TRUE),
(@last_id_tech_10, 'Un langage de programmation', FALSE),
(@last_id_tech_10, 'Une méthode de sauvegarde de données', FALSE),
(@last_id_tech_10, 'Un protocole de sécurité', FALSE);
