<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use App\Models\Intervention;
use App\Models\Equipement;

class AdminController extends Controller
{
    // Return stats for dashboard
    public function stats()
{
    $totalEquipment = Equipement::count();
    $totalInterventions = Intervention::count();
    $totalUsers = Utilisateur::count();

    // Example details
    $equipmentDetails = [
        'Actifs' => Equipement::where('status', 'actif')->count(),
        'En panne' => Equipement::where('status', 'panne')->count(),
    ];

    $interventionDetails = [
    'Réussi' => Intervention::where('resultat', 'Réussi')->count(), // ici 7
    'Échec' => Intervention::where('resultat', 'Échec')->count(),   // ici 2
    ];

    $userDetails = [
        'Admins' => Utilisateur::where('roles', 'Admin')->count(),
        'Techniciens' => Utilisateur::where('roles', 'Technicien')->count(),
        'Clients' => Utilisateur::where('roles', 'Client')->count(),
    ];

    return response()->json([
        'totalEquipment' => $totalEquipment,
        'equipmentDetails' => $equipmentDetails,
        'totalInterventions' => $totalInterventions,
        'interventionDetails' => $interventionDetails,
        'totalUsers' => $totalUsers,
        'userDetails' => $userDetails,
    ]);
}



}
