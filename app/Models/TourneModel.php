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
}
