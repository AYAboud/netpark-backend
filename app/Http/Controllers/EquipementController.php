<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipement;

class EquipementController extends Controller
{
    // Get all equipements
    public function index()
    {
        $equipements = Equipement::all();
        return response()->json($equipements);
    }

    // Get a single equipement by ID
    public function show($id)
    {
        $equipement = Equipement::find($id);

        if (!$equipement) {
            return response()->json(['message' => 'Equipement not found'], 404);
        }

        return response()->json($equipement);
    }

    // Create new equipement
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'mac' => 'required|string|max:255',
            'serialNumber' => 'required|string|max:255',
            'ip' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'version' => 'required|string|max:255',
            'poo' => 'required|string|max:255',
            'localisation' => 'required|string|max:255',
            'marque' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'dateLivraison' => 'required|date',
            'societe' => 'required|string|max:255',
        ]);

        $equipement = Equipement::create($validatedData);

        return response()->json($equipement, 201);
    }

    // Update equipement
    public function update(Request $request, $id)
    {
        $equipement = Equipement::find($id);

        if (!$equipement) {
            return response()->json(['message' => 'Equipement not found'], 404);
        }

        $validatedData = $request->validate([
            'mac' => 'required|string|max:255',
            'serialNumber' => 'required|string|max:255',
            'ip' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'version' => 'required|string|max:255',
            'poo' => 'required|string|max:255',
            'localisation' => 'required|string|max:255',
            'marque' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'dateLivraison' => 'required|date',
            'societe' => 'required|string|max:255',
        ]);

        $equipement->update($validatedData);

        return response()->json($equipement);
    }

    // Delete equipement
    public function destroy($id)
    {
        $equipement = Equipement::find($id);

        if (!$equipement) {
            return response()->json(['message' => 'Equipement not found'], 404);
        }

        $equipement->delete();

        return response()->json(['message' => 'Equipement deleted successfully']);
    }
}
