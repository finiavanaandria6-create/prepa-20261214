<?php
$host = '127.0.0.1';
$database = 'coop_livraison';
$user = 'root';
$pass = '';

try {
    $server = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $server->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    $pdo->exec('DROP TABLE IF EXISTS calcul_salaire_journalier');
    $pdo->exec('DROP TABLE IF EXISTS parametre_salaire');
    $pdo->exec('DROP TABLE IF EXISTS panne');
    $pdo->exec('DROP TABLE IF EXISTS tournee');
    $pdo->exec('DROP TABLE IF EXISTS trajet');
    $pdo->exec('DROP TABLE IF EXISTS zone');
    $pdo->exec('DROP TABLE IF EXISTS depot');
    $pdo->exec('DROP TABLE IF EXISTS moto');
    $pdo->exec('DROP TABLE IF EXISTS livreur');
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    $pdo->exec('CREATE TABLE moto (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        immatriculation VARCHAR(30) NOT NULL UNIQUE,
        modele VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE livreur (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE depot (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL UNIQUE
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE zone (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL UNIQUE
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE trajet (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        depot_id INT UNSIGNED NOT NULL,
        zone_id INT UNSIGNED NOT NULL,
        distance_km DECIMAL(8,2) NOT NULL,
        UNIQUE KEY uq_depot_zone (depot_id, zone_id),
        FOREIGN KEY (depot_id) REFERENCES depot(id),
        FOREIGN KEY (zone_id) REFERENCES zone(id)
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE tournee (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        date_heure_debut DATETIME NOT NULL,
        date_heure_fin DATETIME NOT NULL,
        recette DECIMAL(12,2) NOT NULL,
        montant_carburant DECIMAL(12,2) NOT NULL,
        moto_id INT UNSIGNED NOT NULL,
        livreur_id INT UNSIGNED NOT NULL,
        trajet_id INT UNSIGNED NOT NULL,
        FOREIGN KEY (moto_id) REFERENCES moto(id),
        FOREIGN KEY (livreur_id) REFERENCES livreur(id),
        FOREIGN KEY (trajet_id) REFERENCES trajet(id),
        CHECK (date_heure_fin > date_heure_debut)
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE panne (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        moto_id INT UNSIGNED NOT NULL,
        date_heure_debut DATETIME NOT NULL,
        date_heure_fin DATETIME NULL,
        FOREIGN KEY (moto_id) REFERENCES moto(id),
        CHECK (date_heure_fin IS NULL OR date_heure_fin > date_heure_debut)
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE parametre_salaire (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        moto_id INT UNSIGNED NOT NULL,
        date_application DATE NOT NULL,
        versement_minimum DECIMAL(12,2) NOT NULL,
        pourcentage_sous_minimum DECIMAL(5,2) NOT NULL,
        pourcentage_sur_minimum DECIMAL(5,2) NOT NULL,
        FOREIGN KEY (moto_id) REFERENCES moto(id),
        CHECK (versement_minimum >= 0),
        CHECK (pourcentage_sous_minimum >= 0 AND pourcentage_sous_minimum <= 100),
        CHECK (pourcentage_sur_minimum >= 0 AND pourcentage_sur_minimum <= 100),
        UNIQUE KEY uq_parametre_moto_date (moto_id, date_application)
    ) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE calcul_salaire_journalier (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        date_calcul DATE NOT NULL,
        livreur_id INT UNSIGNED NOT NULL,
        moto_id INT UNSIGNED NOT NULL,
        versement_total DECIMAL(12,2) NOT NULL,
        pourcentage_utilise DECIMAL(5,2) NOT NULL,
        salaire DECIMAL(12,2) NOT NULL,
        FOREIGN KEY (livreur_id) REFERENCES livreur(id),
        FOREIGN KEY (moto_id) REFERENCES moto(id),
        UNIQUE KEY uq_salaire_jour (date_calcul, livreur_id, moto_id)
    ) ENGINE=InnoDB');

    echo "Base MySQL créée sans données : $database\n";
} catch (PDOException $exception) {
    fwrite(STDERR, 'Erreur MySQL : ' . $exception->getMessage() . "\n");
    exit(1);
}
