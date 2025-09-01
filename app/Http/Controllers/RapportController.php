<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapport;

class RapportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'technicianName' => 'required|string|max:100',
            'technicianFirstName' => 'required|string|max:100',
            'reportText' => 'required|string',
            'date' => 'required|date',
        ]);

        $rapport = Rapport::create([
            'technician_name' => $request->technicianName,
            'technician_first_name' => $request->technicianFirstName,
            'report_text' => $request->reportText,
            'report_date' => $request->date,
        ]);

        return response()->json([
            'message' => 'Rapport créé avec succès',
            'rapport' => $rapport
        ], 201);
    }
}
