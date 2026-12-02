CREATE DATABASE IF NOT EXISTS todo_list
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todo_list;

-- On supprime dans l'ordre inverse des dépendances pour pouvoir relancer le script
DROP TABLE IF EXISTS tache;
DROP TABLE IF EXISTS liste;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE utilisateur (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  identifiant      VARCHAR(50)  NOT NULL UNIQUE,
  mdp_hash         VARCHAR(255) NOT NULL,
  date_inscription DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE liste (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nom            VARCHAR(100) NOT NULL,
  utilisateur_id INT UNSIGNED NOT NULL,
  date_creation  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_liste_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
) ENGINE=InnoDB;

CREATE TABLE tache (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  liste_id      INT UNSIGNED NOT NULL,
  titre         VARCHAR(150) NOT NULL,
  description   TEXT NULL,
  priorite      ENUM('basse','normale','haute')       NOT NULL DEFAULT 'normale',
  statut        ENUM('a_faire','en_cours','terminee') NOT NULL DEFAULT 'a_faire',
  echeance      DATE NULL,
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tache_liste
    FOREIGN KEY (liste_id) REFERENCES liste(id) ON DELETE CASCADE
) ENGINE=InnoDB;
-- ===== Données de test =====
-- Ordre : d'abord les tables « parentes », puis celles qui les référencent

INSERT INTO utilisateur (id, identifiant, mdp_hash) VALUES
(1, 'alice', '$2y$10$WAXhstR5/c9s4zFZAJ/W9.BAbFqaygYxXWa90H27bZNTNVw7NVtrS'),
(2, 'bob',   '$2y$10$SJnOra76ciiB.G1U4vfH9eUhDMebJspYjYZfDpOtF3hcvhBGRCmDe');

INSERT INTO liste (id, nom, utilisateur_id) VALUES
(1, 'Cours BTS SIO', 1),
(2, 'Maison',        1),
(3, 'Projet PHP',    2);

INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance) VALUES
-- Liste 1 : Cours BTS SIO (alice)
(1, 'Réviser le cours PHP',          'Revoir les requêtes préparées',       'haute',   'en_cours', '2026-12-05'),
(1, 'Rendre le TD API',              NULL,                                   'normale', 'terminee', '2026-11-20'),
(1, 'Préparer la soutenance de stage','Rédiger le support de présentation', 'haute',   'a_faire',  '2026-11-25'),
(1, 'Installer ESLint',              NULL,                                   'basse',   'terminee', NULL),
(1, 'Relire le dossier de conception','Corriger les fautes et les schémas', 'normale', 'a_faire',  '2026-12-15'),
(1, 'Créer la base du projet',       NULL,                                   'normale', 'en_cours', NULL),
-- Liste 2 : Maison (alice)
(2, 'Faire les courses',             'Lait, pain, fruits',                   'normale', 'a_faire',  '2026-12-01'),
(2, 'Réparer le vélo',               'Changer la chambre à air',             'basse',   'a_faire',  NULL),
(2, 'Payer la facture d''électricité',NULL,                                  'haute',   'terminee', '2026-11-15'),
(2, 'Ranger le bureau',              NULL,                                   'basse',   'en_cours', NULL),
-- Liste 3 : Projet PHP (bob)
(3, 'Dessiner le schéma de la base', 'Tables utilisateur, liste et tache',   'haute',   'terminee', '2026-11-18'),
(3, 'Coder la page de connexion',    NULL,                                   'haute',   'en_cours', '2026-12-03'),
(3, 'Tester les droits d''accès',    'Changer un identifiant dans l''adresse du navigateur', 'normale', 'a_faire', '2026-12-10'),
(3, 'Rédiger le README',             NULL,                                   'basse',   'a_faire',  NULL),
(3, 'Choisir les couleurs du site',  NULL,                                   'basse',   'terminee', NULL);