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