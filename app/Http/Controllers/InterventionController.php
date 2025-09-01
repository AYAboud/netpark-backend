<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Intervention;

class InterventionController extends Controller
{
    // Récupérer toutes les interventions
    public function index() {
        $interventions = Intervention::with('user', 'equipement')->get();
        return response()->json($interventions);
    }

    // Validation d'une intervention
    public function validateIntervention(Request $request) {
        $request->validate([
            'intervention_id' => 'required|integer|exists:intervention,id_intervention',
            'decision' => 'required|string',
            'description' => 'required|string',
            'technicianName' => 'required|string',
            'technicianFirstName' => 'required|string',
        ]);

        $intervention = Intervention::find($request->intervention_id);
        $intervention->resultat = $request->decision;
        $intervention->description .= ' | Validé par '.$request->technicianName.' '.$request->technicianFirstName;
        $intervention->save();

        return response()->json(['message' => 'Intervention validée avec succès']);
    }
}
