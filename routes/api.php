<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CultureController;
use App\Http\Controllers\RecolteController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\MeteoController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Routes API AgriFarm
|--------------------------------------------------------------------------
| Ici se trouvent toutes les routes principales du BackEnd AgriFarm.
| Le middleware "auth" protège les routes privées (utilisateurs connectés).
| Le middleware "admin" protège les routes réservées à l’administrateur.
|--------------------------------------------------------------------------
*/

// Authentification
Route::post('/register', [AuthController::class, 'register']);   // inscription
Route::post('/login', [AuthController::class, 'login']);         // connexion

// Routes protégées (utilisateurs connectés)
Route::middleware('simple.auth')->group(function () {

    // Profil utilisateur
    Route::get('/user', [AuthController::class, 'userProfile']);
    Route::put('/user/update', [AuthController::class, 'updateProfile']);
    Route::delete('/user/delete', [AuthController::class, 'deleteProfile']);

    // Cultures
    Route::apiResource('cultures', CultureController::class);

    // Récoltes
    Route::apiResource('recoltes', RecolteController::class);

    // Stocks
    Route::apiResource('stocks', StockController::class);

    // Météo locale (manuelle ou enregistrée)
    Route::apiResource('meteos', MeteoController::class);

    // Rapports
    Route::apiResource('rapports', RapportController::class);

    // Génération automatique de rapport par IA
    Route::post('/rapports/generer-ia', [RapportController::class, 'genererAutomatiquement']);

    // Ventes
    Route::apiResource('ventes', VenteController::class);

    // Notifications
    Route::apiResource('notifications', NotificationController::class);

    // Recherche globale (sections, sous-sections, etc.)
    Route::get('/search', [AuthController::class, 'search']);
});

// Routes météo (API OpenWeatherMap)
Route::middleware('simple.auth')->group(function () {
    Route::get('/meteo/actuelle', [MeteoController::class, 'getCurrentWeather']);
    Route::get('/meteo/historique', [MeteoController::class, 'getWeatherHistory']);
});

// Routes administrateur
Route::middleware(['auth.admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/utilisateurs', [AdminController::class, 'index']);
    Route::post('/admin/utilisateurs', [AdminController::class, 'store']);
    Route::put('/admin/utilisateurs/{id}', [AdminController::class, 'update']);
    Route::delete('/admin/utilisateurs/{id}', [AdminController::class, 'destroy']);
});