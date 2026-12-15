<?php
use App\Controllers\TourneController;

// Publiques
Flight::route('GET /', [TourneController::class, 'form']);
Flight::route('GET /tournees/nouvelle', [TourneController::class, 'form']);
Flight::route('POST /tournees/nouvelle', [TourneController::class, 'store']);

// Protégées (connexion requise)
