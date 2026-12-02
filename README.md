# ToDo List

Application web de gestion de tâches en PHP et MySQL : chaque utilisateur
se connecte, puis gère ses propres listes de tâches.

Projet de BTS SIO option SLAM.

## Prérequis

- WampServer (Apache, PHP, MySQL, phpMyAdmin)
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
4. Vérifier les paramètres de connexion dans `includes/connexion-bdd.php`
   (par défaut : utilisateur `root`, sans mot de passe).
5. Ouvrir `http://localhost/todo-list/`.

## Comptes de test

| Identifiant | Mot de passe |
|---|---|
| alice | Alice2026! |
| bob | Bob2026! |

## Structure du projet

- `*.php` à la racine : les pages
- `includes/` : connexion, démarrage, fonctions, requêtes SQL, gabarit
- `css/` : feuille de style
- `sql/` : script de création de la base et données de test