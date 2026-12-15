<?php
namespace App\Controllers;

use App\Models\TourneModel;
use Flight;

class TourneController
{
    public function form(): void
    {
        $model = new TourneModel(Flight::db());
        Flight::render('form', [
            'motos' => $model->getMotos(),
            'livreurs' => $model->getLivreurs(),
            'trajets' => $model->getTrajets(),
            'errors' => [],
            'success' => null,
            'old' => [],
        ]);
    }

    public function store(): void
    {
        $model = new TourneModel(Flight::db());
        $old = Flight::request()->data;
        $errors = [];
        $debut = trim((string) ($old['date_heure_debut'] ?? ''));
        $fin = trim((string) ($old['date_heure_fin'] ?? ''));
        $recette = (string) ($old['recette'] ?? '');
        $carburant = (string) ($old['montant_carburant'] ?? '');
        $motoId = (int) ($old['moto_id'] ?? 0);
        $livreurId = (int) ($old['livreur_id'] ?? 0);
        $trajetId = (int) ($old['trajet_id'] ?? 0);

        if ($debut === '') {
            $errors[] = 'La date et l’heure de début sont obligatoires.';
        }
        if ($fin === '') {
            $errors[] = 'La date et l’heure de fin sont obligatoires.';
        }
        if ($debut !== '' && $fin !== '' && strtotime($fin) <= strtotime($debut)) {
            $errors[] = 'La date de fin doit être postérieure à la date de début.';
        }
        if (!is_numeric($recette) || (float) $recette < 0) {
            $errors[] = 'La recette doit être un montant positif.';
        }
        if (!is_numeric($carburant) || (float) $carburant < 0) {
            $errors[] = 'Le carburant doit être un montant positif.';
        }
        if ($motoId <= 0) {
            $errors[] = 'Choisissez une moto.';
        }
        if ($livreurId <= 0) {
            $errors[] = 'Choisissez un livreur.';
        }
        if ($trajetId <= 0) {
            $errors[] = 'Choisissez un dépôt et une zone de livraison.';
        }

        if (empty($errors) && $model->livrerurMotoChangePendantTournee(
            $livreurId,
            $motoId,
            str_replace('T', ' ', $debut),
            str_replace('T', ' ', $fin)
        )) {
            $errors[] = 'Ce livreur utilise déjà une autre moto pendant cette période.';
        }
        $success = null;
        if (empty($errors)) {
            $model->insert([
                'date_heure_debut' => str_replace('T', ' ', $debut),
                'date_heure_fin' => str_replace('T', ' ', $fin),
                'recette' => (float) $recette,
                'montant_carburant' => (float) $carburant,
                'moto_id' => $motoId,
                'livreur_id' => $livreurId,
                'trajet_id' => $trajetId,
            ]);
            $success = 'La tournée a été enregistrée avec succès.';
            $old = [];
        }

        Flight::render('form', [
            'motos' => $model->getMotos(),
            'livreurs' => $model->getLivreurs(),
            'trajets' => $model->getTrajets(),
            'errors' => $errors,
            'success' => $success,
            'old' => $old,
        ]);
    }

    public function listeJour(): void
    {
        $model = new TourneModel(Flight::db());
        Flight::render('requetes', [
            'titre' => 'Liste quotidienne des motos et livreurs',
            'lignes' => $model->listeJour(),
        ]);
    }
    public function beneficeParMoto(): void
    {
        $model = new TourneModel(Flight::db());
        Flight::render('requetes', [
            'titre' => 'Bénéfice total par moto',
            'lignes' => $model->beneficeParMoto(),
        ]);
    }
    public function beneficeParJour(): void
    {
        $model = new TourneModel(Flight::db());
        Flight::render('requetes', [
            'titre' => 'Bénéfice total par jour',
            'lignes' => $model->beneficeParJour(),
        ]);
    }

    public function tourneesRentables(): void
    {
        $model = new TourneModel(Flight::db());
        Flight::render('requetes', [
            'titre' => 'Tournées les plus rentables par jour',
            'lignes' => $model->tourneesRentables(),
        ]);
    }
}
