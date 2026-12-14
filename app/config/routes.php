<?php
use App\Controllers\TourneController;

// Publiques
Flight::route('GET /', [TourneController::class, 'form']);
Flight::route('POST /', [TourneController::class, 'store']);
Flight::route('GET /tournees/nouvelle', [TourneController::class, 'form']);
Flight::route('POST /tournees/nouvelle', [TourneController::class, 'store']);

// Protégées (connexion requise)
Flight::group('', function () {
});
