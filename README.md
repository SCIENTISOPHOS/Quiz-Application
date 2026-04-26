# 🎯 MyIUC Quiz

Une application web de quiz interactive avec système d'authentification, classement et suivi des performances, développée en PHP et MySQL.

---

## 📋 Table des matières

- [Aperçu](#aperçu)
- [Fonctionnalités](#fonctionnalités)
- [Technologies utilisées](#technologies-utilisées)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Structure du projet](#structure-du-projet)
- [Base de données](#base-de-données)
- [Utilisation](#utilisation)
- [Auteurs](#auteurs)

---

## Aperçu

MyIUC Quiz est une plateforme de quiz en ligne permettant aux utilisateurs de tester leurs connaissances dans différentes catégories, de comparer leurs scores avec d'autres joueurs et de suivre leur progression au fil du temps.

---

## Fonctionnalités

- 🔐 **Authentification** — Inscription, connexion et déconnexion sécurisées
- 🧠 **Quiz interactif** — Questions avec chronomètre et barre de progression
- 📂 **4 catégories** — Sciences, Histoire, Culture, Tech
- 🏆 **Classement** — Tableau des meilleurs scores filtrable par catégorie
- 📊 **Profil & statistiques** — Score moyen, meilleur score, temps moyen, catégorie préférée
- 👑 **Panel administrateur** — Gestion des utilisateurs et des questions
- 💾 **Sauvegarde automatique** des résultats après chaque quiz

---

## Technologies utilisées

- **Backend** — PHP 8+
- **Base de données** — MySQL / MariaDB
- **Frontend** — HTML5, CSS3, JavaScript, Bootstrap 5
- **Icônes** — Font Awesome

---

## Prérequis

- PHP >= 8.0
- MySQL >= 5.7 ou MariaDB
- Apache / Nginx (ou XAMPP / WAMP pour le développement local)

---

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/ton-username/myiuc-quiz.git
cd myiuc-quiz
```

### 2. Configurer la base de données

Importe les scripts SQL dans l'ordre suivant via phpMyAdmin ou en ligne de commande :

```bash
mysql -u root -p < database_creation.sql
mysql -u root -p myiuc_quiz < data_insertion.sql
```

### 3. Configurer la connexion

Édite le fichier `includes/config.php` avec tes identifiants de base de données :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'myiuc_quiz');
define('DB_USER', 'ton_utilisateur');
define('DB_PASS', 'ton_mot_de_passe');
```

### 4. Lancer le projet

Place le projet dans le répertoire web de ton serveur (ex: `htdocs` pour XAMPP) et accède à :

```
http://localhost/myiuc-quiz/
```

### 5. Compte administrateur par défaut

| Champ | Valeur |
|---|---|
| Nom d'utilisateur | `admin` |
| Email | `admin@myiucquiz.com` |
| Mot de passe | `admin123` |

> ⚠️ **Changez ce mot de passe immédiatement en production !**

---

## Structure du projet

```
myiuc-quiz/
│
├── index.php               # Page d'accueil
├── quiz.php                # Page de quiz
├── results.php             # Résultats personnels
├── leaderboard.php         # Classement général
├── profile.php             # Profil utilisateur
├── login.php               # Connexion
├── register.php            # Inscription
├── logout.php              # Déconnexion
├── save_result.php         # API : sauvegarde des scores
│
├── includes/
│   ├── config.php          # Configuration BDD
│   ├── functions.php       # Fonctions utilitaires
│   ├── header.php          # En-tête commun
│   └── footer.php          # Pied de page commun
│
├── assets/
│   ├── css/                # Feuilles de style
│   ├── js/                 # Scripts JavaScript (quiz.js, ...)
│   └── images/             # Images et illustrations
│
├── database_creation.sql   # Script de création de la BDD
└── data_insertion.sql      # Script d'insertion des données
```

---

## Base de données

### Tables principales

| Table | Description |
|---|---|
| `users` | Comptes utilisateurs |
| `categories` | Catégories de quiz |
| `questions` | Questions |
| `question_options` | Options de réponse |
| `quiz_results` | Résultats des quiz |
| `badges` | Badges (fonctionnalité future) |
| `user_badges` | Association utilisateurs ↔ badges |

### Vues disponibles

- `view_questions_with_options` — Questions avec leurs options agrégées
- `view_leaderboard` — Classement général calculé
- `view_user_stats` — Statistiques par utilisateur

---

## Utilisation

### Jouer à un quiz

1. Accède à la page d'accueil
2. Sélectionne une catégorie
3. Réponds aux 10 questions avant la fin du chronomètre
4. Consulte ton score et compare-toi au classement

### Consulter ses statistiques

Une fois connecté, accède à **Mes résultats** pour voir :
- Ton nombre total de quiz joués
- Ton score moyen et ton meilleur score
- Ton temps moyen
- Ta catégorie préférée
- Ton classement global

---

## Auteurs

- **[Mahomed Arafat ANJOUENEYA MOUANSIE]** — [GitHub](https://github.com/SCIENTISOPHOS)
