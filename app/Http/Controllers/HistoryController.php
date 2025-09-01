<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        // Données d'exemple pour l'historique
        $history = [
            [
                'id' => 1,
                'date' => '2024-01-15 10:30:00',
                'action' => 'Création',
                'description' => 'Nouvel utilisateur ajouté',
                'utilisateur' => 'Admin',
                'type' => 'Utilisateur',
                'statut' => 'Terminé'
            ],
            [
                'id' => 2,
                'date' => '2024-01-14 15:45:00',
                'action' => 'Modification',
                'description' => 'Profil utilisateur mis à jour',
                'utilisateur' => 'Technicien',
                'type' => 'Utilisateur',
                'statut' => 'Terminé'
            ],
            [
                'id' => 3,
                'date' => '2024-01-13 09:20:00',
                'action' => 'Suppression',
                'description' => 'Équipement réseau supprimé',
                'utilisateur' => 'Admin',
                'type' => 'Équipement',
                'statut' => 'Terminé'
            ]
        ];

        return response()->json($history);
    }

    public function store(Request $request)
    {
        return response()->json(['message' => 'Historique enregistré avec succès']);
    }
}