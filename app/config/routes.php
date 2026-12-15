<?php
use App\Controllers\TourneController;

// Publiques
Flight::route('GET /', [TourneController::class, 'form']);
Flight::route('GET /tournees/nouvelle', [TourneController::class, 'form']);
Flight::route('POST /tournees/nouvelle', [TourneController::class, 'store']);
Flight::route('GET /rapport/journalier', [TourneController::class, 'listeJour']);
Flight::route('GET /rapport/benefice-moto', [TourneController::class, 'beneficeParMoto']);
Flight::route('GET /rapport/benefice-jour', [TourneController::class, 'beneficeParJour']);
Flight::route('GET /rapport/rentables', [TourneController::class, 'tourneesRentables']);

// Protégées (connexion requise)
