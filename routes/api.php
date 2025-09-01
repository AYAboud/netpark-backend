<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\PingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\UserController;


use App\Http\Controllers\ProfilController;

Route::get('/users', [UserController::class, 'index']);       // Liste
Route::get('/users/{id}', [UserController::class, 'show']);   // Détails
Route::post('/users', [UserController::class, 'store']);      // Ajout
Route::put('/users/{id}', [UserController::class, 'update']); // Modification
Route::delete('/users/{id}', [UserController::class, 'destroy']); // Suppression


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profil', [ProfilController::class, 'getProfil']);
    Route::post('/profil', [ProfilController::class, 'storeOrUpdate']);
});


Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink']);
Route::post('/reset-password', [ResetPasswordController::class, 'reset']);

// Login route
Route::post('/login', [LoginController::class, 'login']);

// Optional GET fallback to avoid browser GET error
Route::get('/login', function() {
    return response()->json(['message' => 'Use POST to login']);
});
// Protected routes (requires Sanctum authentication)
Route::middleware('auth:sanctum')->group(function () {
    // User profile routes
    Route::get('/user-profile', function (Request $request) {
        return response()->json($request->user());
    });

    Route::put('/user-profile', function (Request $request) {
        $user = $request->user();
        $request->validate([
            'username' => 'sometimes|string',
            'email' => 'sometimes|email',
            'password' => 'sometimes|string|min:6',
        ]);

        if ($request->has('username')) $user->username = $request->username;
        if ($request->has('email')) $user->email = $request->email;
        if ($request->has('password')) $user->password = bcrypt($request->password);

        $user->save();

        return response()->json($user);
    });
});

// Ping route
Route::post('/ping', [PingController::class, 'ping']);

// Rapport routes
Route::post('/rapports', [RapportController::class, 'store']);

// Admin stats
Route::get('/stats', [AdminController::class, 'stats']);

// Intervention routes
Route::get('/interventions', [InterventionController::class, 'index']);

// Equipement routes
Route::get('/equipements', [EquipementController::class, 'index']);
Route::get('/equipements/{id}', [EquipementController::class, 'show']); // GET single equipement
Route::post('/equipements', [EquipementController::class, 'store']);
Route::put('/equipements/{id}', [EquipementController::class, 'update']); // PUT equipement
Route::delete('/equipements/{id}', [EquipementController::class, 'destroy']); // DELETE equipement
