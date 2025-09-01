<?php

namespace App\Http\Controllers;

use App\Models\Equipement;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;

class PingController extends Controller
{
    public function ping(Request $request)
    {
        $request->validate([
            'ip' => 'required|ip'
        ]);

        $ip = $request->ip;

        if (strncasecmp(PHP_OS, 'WIN', 3) == 0) {
            // Windows
            $process = new Process(["ping", "-n", "1", $ip]);
        } else {
            // Linux/Mac
            $process = new Process(["ping", "-c", "1", $ip]);
        }

        $process->run();
        $pingSuccess = $process->isSuccessful();
$equipement = Equipement::where('adresse_ip', $ip)->first();

// Pour éviter une erreur si l'équipement n'existe pas, tu peux utiliser optional()
return response()->json([
    "message" => $pingSuccess ? "✅ Ping réussi." : "❌ Ping échoué.",
    "equipement" => $equipement ? [
        "name" => $equipement->nom,
        "mac" => $equipement->adresse_mac,
        "ip" => $equipement->adresse_ip,
        "location" => $equipement->localisation,
        "status" => $pingSuccess ? "Active" : "Non Active"
    ] : null
]);

    }
}
