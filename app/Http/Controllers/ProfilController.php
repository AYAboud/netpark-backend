<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function getProfil(Request $request)
    {
        $userId = auth()->id();
        $profil = Profil::where('user_id', $userId)->first();

        return response()->json([
            'profil' => $profil
        ]);
    }

    public function storeOrUpdate(Request $request)
    {
        $validated = $request->validate([
            'prenom' => 'nullable|string',
            'nom' => 'nullable|string',
            'email' => 'nullable|email',
            'departement' => 'nullable|string',
            'poste' => 'nullable|string',
            'about_me' => 'nullable|string',
        ]);

        $userId = auth()->id();

        $profil = Profil::updateOrCreate(
            ['user_id' => $userId],
            $validated + ['user_id' => $userId]
        );

        return response()->json([
            'status' => 'success',
            'profil' => $profil
        ]);
    }
}
