CREATE DATABASE IF NOT EXISTS coop_livraison
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE coop_livraison;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS calcul_salaire_journalier;
DROP TABLE IF EXISTS parametre_salaire;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE moto (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(30) NOT NULL UNIQUE,
    modele VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE livreur (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE depot (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE zone (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE trajet (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    depot_id INT UNSIGNED NOT NULL,
    zone_id INT UNSIGNED NOT NULL,
    distance_km DECIMAL(8,2) NOT NULL,
    UNIQUE KEY uq_depot_zone (depot_id, zone_id),
    CONSTRAINT fk_trajet_depot FOREIGN KEY (depot_id) REFERENCES depot(id),
    CONSTRAINT fk_trajet_zone FOREIGN KEY (zone_id) REFERENCES zone(id)
) ENGINE=InnoDB;

CREATE TABLE tournee (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date_heure_debut DATETIME NOT NULL,
    date_heure_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    montant_carburant DECIMAL(12,2) NOT NULL,
    moto_id INT UNSIGNED NOT NULL,
    livreur_id INT UNSIGNED NOT NULL,
    trajet_id INT UNSIGNED NOT NULL,
    CONSTRAINT fk_tournee_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_tournee_trajet FOREIGN KEY (trajet_id) REFERENCES trajet(id),
    CONSTRAINT chk_tournee_dates CHECK (date_heure_fin > date_heure_debut),
    CONSTRAINT chk_recette CHECK (recette >= 0),
    CONSTRAINT chk_carburant CHECK (montant_carburant >= 0)
) ENGINE=InnoDB;

CREATE TABLE panne (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    moto_id INT UNSIGNED NOT NULL,
    date_heure_debut DATETIME NOT NULL,
    date_heure_fin DATETIME NULL,
    CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT chk_panne_dates CHECK (
        date_heure_fin IS NULL OR date_heure_fin > date_heure_debut
    )
) ENGINE=InnoDB;

CREATE TABLE parametre_salaire (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    moto_id INT UNSIGNED NOT NULL,
    date_application DATE NOT NULL,
    versement_minimum DECIMAL(12,2) NOT NULL,
    pourcentage_sous_minimum DECIMAL(5,2) NOT NULL,
    pourcentage_sur_minimum DECIMAL(5,2) NOT NULL,
    CONSTRAINT fk_parametre_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT chk_minimum CHECK (versement_minimum >= 0),
    CONSTRAINT chk_pourcentage_sous CHECK (
        pourcentage_sous_minimum >= 0 AND pourcentage_sous_minimum <= 100
    ),
    CONSTRAINT chk_pourcentage_sur CHECK (
        pourcentage_sur_minimum >= 0 AND pourcentage_sur_minimum <= 100
    ),
    UNIQUE KEY uq_parametre_moto_date (moto_id, date_application)
) ENGINE=InnoDB;

CREATE TABLE calcul_salaire_journalier (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date_calcul DATE NOT NULL,
    livreur_id INT UNSIGNED NOT NULL,
    moto_id INT UNSIGNED NOT NULL,
    versement_total DECIMAL(12,2) NOT NULL,
    pourcentage_utilise DECIMAL(5,2) NOT NULL,
    salaire DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_salaire_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_salaire_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    UNIQUE KEY uq_salaire_jour (date_calcul, livreur_id, moto_id)
) ENGINE=InnoDB;
