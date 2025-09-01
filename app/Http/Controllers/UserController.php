<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        try {
            $users = Utilisateur::select('id_utilisateur', 'nom', 'email', 'passworde', 'roles', 'tele')->get();
            return response()->json($users);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des utilisateurs: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du chargement des utilisateurs'], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Utilisateur::find($id);
            if (!$user) {
                return response()->json(['error' => 'Utilisateur non trouvé'], 404);
            }
            return response()->json($user);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de l\'utilisateur: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du chargement de l\'utilisateur'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:110',
                'email' => 'required|email|max:110|unique:utilisateur,email',
                'passworde' => 'required|string|max:110',
                'roles' => 'nullable|string|max:110',
                'tele' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $user = Utilisateur::create([
                'nom' => $request->nom,
                'email' => $request->email,
                'passworde' => Hash::make($request->passworde),
                'roles' => $request->roles,
                'tele' => $request->tele,
            ]);

            $this->logHistory('Création', 'Utilisateur créé: ' . $user->nom);

            return response()->json($user, 201);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de l\'utilisateur: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la création de l\'utilisateur'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = Utilisateur::find($id);
            if (!$user) {
                return response()->json(['error' => 'Utilisateur non trouvé'], 404);
            }

            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:110',
                'email' => 'required|email|max:110|unique:utilisateur,email,' . $id . ',id_utilisateur',
                'passworde' => 'required|string|max:110',
                'roles' => 'nullable|string|max:110',
                'tele' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $user->update([
                'nom' => $request->nom,
                'email' => $request->email,
                'passworde' => Hash::make($request->passworde),
                'roles' => $request->roles,
                'tele' => $request->tele,
            ]);

            $this->logHistory('Modification', 'Utilisateur modifié: ' . $user->nom);

            return response()->json($user);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la modification de l\'utilisateur: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la modification de l\'utilisateur'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Utilisateur::find($id);
            if (!$user) {
                return response()->json(['error' => 'Utilisateur non trouvé'], 404);
            }

            $userName = $user->nom;
            $user->delete();

            $this->logHistory('Suppression', 'Utilisateur supprimé: ' . $userName);

            return response()->json(['message' => 'Utilisateur supprimé avec succès']);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression de l\'utilisateur: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la suppression de l\'utilisateur'], 500);
        }
    }

    private function logHistory($action, $description)
    {
        // Log pour l'historique des actions
        Log::info("Action: $action - $description");
    }
} 