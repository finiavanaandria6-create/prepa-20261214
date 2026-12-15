<?php
namespace App\Models;

use PDO;

/** Accès à la table tournee : tout le SQL est ici. */
class TourneModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getMotos(): array
    {
        return $this->db->query(
            'SELECT id, immatriculation, modele FROM moto ORDER BY immatriculation'
        )->fetchAll();
    }

    public function getLivreurs(): array
    {
        return $this->db->query('SELECT id, nom FROM livreur ORDER BY nom')->fetchAll();
    }

    public function getTrajets(): array
    {
        $sql = 'SELECT tr.id, tr.distance_km, d.nom AS depot, z.nom AS zone
                FROM trajet tr
                JOIN depot d ON d.id = tr.depot_id
                JOIN zone z ON z.id = tr.zone_id
                ORDER BY d.nom, z.nom';

        return $this->db->query($sql)->fetchAll();
    }

    public function livrerurMotoChangePendantTournee(int $livreurId, int $motoId, string $debut, string $fin): bool
    {
        $sql = 'SELECT COUNT(*) FROM tournee
                WHERE livreur_id = :livreur_id
                  AND moto_id <> :moto_id
                  AND date_heure_debut < :fin
                  AND date_heure_fin > :debut';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'livreur_id' => $livreurId,
            'moto_id' => $motoId,
            'debut' => $debut,
            'fin' => $fin,
        ]);
        return $statement->fetchColumn() > 0;
    }
    public function insert(array $data): bool
    {
        $sql = 'INSERT INTO tournee
                (date_heure_debut, date_heure_fin, recette, montant_carburant,
                 moto_id, livreur_id, trajet_id)
                VALUES
                (:date_heure_debut, :date_heure_fin, :recette, :montant_carburant,
                 :moto_id, :livreur_id, :trajet_id)';

        $statement = $this->db->prepare($sql);
        return $statement->execute($data);
    }
    public function listeJour(): array
    {
        $sql = 'SELECT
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
                ORDER BY jour, t.date_heure_debut';

        return $this->db->query($sql)->fetchAll();
    }

    public function beneficeParMoto(): array
    {
        $sql = 'SELECT
                    m.immatriculation AS moto,
                    SUM(t.recette - t.montant_carburant) AS benefice_total
                FROM tournee t
                JOIN moto m ON m.id = t.moto_id
                GROUP BY m.id, m.immatriculation
                ORDER BY benefice_total DESC';

        return $this->db->query($sql)->fetchAll();
    }

    public function beneficeParJour(): array
    {
        $sql = 'SELECT
                    DATE(t.date_heure_debut) AS jour,
                    SUM(t.recette - t.montant_carburant) AS benefice_total
                FROM tournee t
                GROUP BY DATE(t.date_heure_debut)
                ORDER BY jour';

        return $this->db->query($sql)->fetchAll();
    }

    public function tourneesRentables(): array
    {
        $sql = 'WITH tournees_classees AS (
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
                ORDER BY jour, rang';

        return $this->db->query($sql)->fetchAll();
    }
}
