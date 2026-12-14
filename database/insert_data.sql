USE coop_livraison;

SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM calcul_salaire_journalier;
DELETE FROM parametre_salaire;
DELETE FROM panne;
DELETE FROM tournee;
DELETE FROM trajet;
DELETE FROM zone;
DELETE FROM depot;
DELETE FROM livreur;
DELETE FROM moto;

ALTER TABLE calcul_salaire_journalier AUTO_INCREMENT = 1;
ALTER TABLE parametre_salaire AUTO_INCREMENT = 1;
ALTER TABLE panne AUTO_INCREMENT = 1;
ALTER TABLE tournee AUTO_INCREMENT = 1;
ALTER TABLE trajet AUTO_INCREMENT = 1;
ALTER TABLE zone AUTO_INCREMENT = 1;
ALTER TABLE depot AUTO_INCREMENT = 1;
ALTER TABLE livreur AUTO_INCREMENT = 1;
ALTER TABLE moto AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO moto (id, immatriculation, modele) VALUES
(1, '1012 TAA', 'Honda CG 125'),
(2, '2045 TAB', 'Yamaha YBR 125'),
(3, '3187 TAC', 'Suzuki GN 125'),
(4, '4451 TAD', 'TVS HLX 125');

INSERT INTO livreur (id, nom) VALUES
(1, 'Andry Rakoto'),
(2, 'Mialy Rabe'),
(3, 'Tiana Randria'),
(4, 'Soa Razafy');

INSERT INTO depot (id, nom) VALUES
(1, 'Analakely'),
(2, 'Ankadifotsy');

INSERT INTO zone (id, nom) VALUES
(1, 'Ivandry'),
(2, 'Anosy'),
(3, 'Ambohimanarina'),
(4, 'Ambatobe');

INSERT INTO trajet (id, depot_id, zone_id, distance_km) VALUES
(1, 1, 1, 8.50),
(2, 1, 2, 4.00),
(3, 1, 3, 10.00),
(4, 1, 4, 7.50),
(5, 2, 1, 6.00),
(6, 2, 2, 5.50),
(7, 2, 3, 7.00),
(8, 2, 4, 9.00);

INSERT INTO tournee
(date_heure_debut, date_heure_fin, recette, montant_carburant, moto_id, livreur_id, trajet_id)
VALUES
('2026-11-28 08:00:00', '2026-11-28 09:20:00', 45000, 8000, 1, 1, 1),
('2026-11-28 10:00:00', '2026-11-28 11:10:00', 32000, 5500, 2, 2, 2),
('2026-11-28 13:30:00', '2026-11-28 15:00:00', 51000, 9000, 3, 3, 3),
('2026-11-29 08:15:00', '2026-11-29 09:30:00', 40000, 7000, 4, 4, 4),
('2026-11-29 11:00:00', '2026-11-29 12:20:00', 47000, 8500, 1, 2, 5),
('2026-12-01 08:00:00', '2026-12-01 09:15:00', 55000, 8500, 1, 1, 6),
('2026-12-01 10:20:00', '2026-12-01 11:40:00', 36000, 6000, 2, 2, 7),
('2026-12-01 13:00:00', '2026-12-01 14:45:00', 62000, 11000, 3, 3, 8),
('2026-12-02 08:10:00', '2026-12-02 09:25:00', 43000, 7500, 2, 1, 1),
('2026-12-02 10:30:00', '2026-12-02 12:00:00', 50000, 9000, 4, 4, 5),
('2026-12-15 08:00:00', '2026-12-15 09:30:00', 58000, 9500, 1, 3, 2),
('2026-12-15 10:45:00', '2026-12-15 12:10:00', 35000, 6500, 3, 2, 4),
('2026-12-15 13:30:00', '2026-12-15 15:00:00', 67000, 12000, 4, 1, 3);

INSERT INTO panne (moto_id, date_heure_debut, date_heure_fin) VALUES
(2, '2026-11-28 18:00:00', '2026-12-03 08:00:00'),
(3, '2026-12-10 07:00:00', '2026-12-12 18:00:00'),
(4, '2026-12-20 09:00:00', NULL);

INSERT INTO parametre_salaire
(moto_id, date_application, versement_minimum, pourcentage_sous_minimum, pourcentage_sur_minimum)
VALUES
(1, '2026-11-01', 40000, 8.00, 25.00),
(2, '2026-11-01', 40000, 8.00, 25.00),
(3, '2026-11-01', 40000, 8.00, 25.00),
(4, '2026-11-01', 40000, 8.00, 25.00),
(1, '2026-12-01', 45000, 8.00, 25.00),
(2, '2026-12-01', 45000, 8.00, 25.00),
(3, '2026-12-01', 45000, 8.00, 25.00),
(4, '2026-12-01', 45000, 8.00, 25.00);
