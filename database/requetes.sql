USE coop_livraison;

-- 1. Liste par jour : moto, livreur, kilomètres, recette et carburant.
SELECT
    DATE(t.date_heure_debut) AS jour,
    m.immatriculation AS moto,
    l.nom AS livreur,
    tr.distance_km * 2 AS kilometres_effectues,
    t.recette AS montant_recette,
    t.montant_carburant AS montant_carburant
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN trajet tr ON tr.id = t.trajet_id
ORDER BY jour, t.date_heure_debut;

-- 2. Total du bénéfice par moto.
SELECT
    m.id AS moto_id,
    m.immatriculation AS moto,
    SUM(t.recette - t.montant_carburant) AS benefice_total
FROM tournee t
JOIN moto m ON m.id = t.moto_id
GROUP BY m.id, m.immatriculation
ORDER BY benefice_total DESC;

-- 3. Total du bénéfice par jour.
SELECT
    DATE(t.date_heure_debut) AS jour,
    SUM(t.recette - t.montant_carburant) AS benefice_total
FROM tournee t
GROUP BY DATE(t.date_heure_debut)
ORDER BY jour;

-- 4. Tournées les plus rentables par jour.
WITH tournees_classees AS (
    SELECT
        DATE(t.date_heure_debut) AS jour,
        t.id AS tournee_id,
        m.immatriculation AS moto,
        l.nom AS livreur,
        t.recette - t.montant_carburant AS benefice,
        ROW_NUMBER() OVER (
            PARTITION BY DATE(t.date_heure_debut)
            ORDER BY t.recette - t.montant_carburant DESC
        ) AS rang
    FROM tournee t
    JOIN moto m ON m.id = t.moto_id
    JOIN livreur l ON l.id = t.livreur_id
)
SELECT jour, tournee_id, moto, livreur, benefice, rang
FROM tournees_classees
WHERE rang <= 3
ORDER BY jour, rang;
