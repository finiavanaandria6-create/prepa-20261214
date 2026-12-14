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
}
