<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = Utilisateur::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Utilisateur non trouvé',
            ], 401);
        }

        // If you use hashed passwords
        // if (!Hash::check($request->password, $user->passworde)) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'Mot de passe incorrect',
        //     ], 401);
        // }

        // Plain-text password comparison
        if ($user->passworde !== $request->password) {
            return response()->json([
                'status' => 'error',
                'message' => 'Mot de passe incorrect',
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'role' => $user->roles,
            'token' => 'FAKE_TOKEN', // Replace with real token if using JWT or Sanctum
        ]);
    }
}
