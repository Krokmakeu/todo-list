# ToDo List

Application web de gestion de tâches en PHP et MySQL : chaque utilisateur
crée un compte, se connecte, puis gère ses propres listes de tâches.

Projet de BTS SIO option SLAM (partie 1).

## Fonctionnalités

- Inscription, connexion et déconnexion
- Création, renommage et suppression de listes
- Ajout, changement de statut et suppression de tâches
- Filtres (statut, priorité), recherche dans le titre et tri
- Tableau de bord : nombre de listes, tâches par statut, 5 prochaines tâches

## Prérequis

- WampServer (Apache, MySQL, phpMyAdmin) avec **PHP 8.2 ou plus**
- Git

## Installation

1. Cloner le dépôt dans le dossier `www` de WampServer :
   ```
   cd C:\wamp64\www
   git clone https://github.com/VOTRE-COMPTE/todo-list.git
   ```
2. Démarrer WampServer (l'icône doit être verte).
3. Ouvrir phpMyAdmin (`http://localhost/phpmyadmin`), onglet **Importer**,
   choisir le fichier `sql/todo_list.sql` et lancer l'import.
   Le script crée la base `todo_list`, ses 3 tables et des données de test.
   Attention : s'il est relancé, il remet les données de test à zéro.
4. Vérifier les paramètres de connexion dans `includes/connexion-bdd.php`
   (par défaut : utilisateur `root`, sans mot de passe).
5. Ouvrir `http://localhost/todo-list/`.

## Comptes de test

| Identifiant | Mot de passe |
|---|---|
| alice | Alice2026! |
| bob | Bob2026! |

Alice possède 2 listes et 10 tâches, Bob possède 1 liste et 5 tâches.

## Structure du projet

- `*.php` à la racine : une page par écran ou par action
- `includes/` : connexion, démarrage, fonctions, requêtes SQL, gabarit
- `css/` : feuille de style
- `sql/` : script de création de la base et données de test