<?php

namespace App\Http\Controllers\Api;

use App\Models\DemandesProfile;
use Illuminate\Http\Request;

class DemandesProfilApiController 
{
    public function index(Request $request)
    {
        $demandes = DemandesProfile::where('iduser', $request->user()->id)
            ->orderBy('date_demande', 'desc')
            ->get();

        return response()->json($demandes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type_profil' => 'required|in:Artiste,Animateur,Intervenant,Staff',
            'motivation'  => 'required|string|min:20|max:2000',
            'experience'  => 'nullable|string|max:2000',
        ]);

        $demandeExistante = DemandesProfile::where('iduser', $request->user()->id)
            ->where('statut', 'en_attente')
            ->exists();

        if ($demandeExistante) {
            return response()->json([
                'message' => 'Vous avez déjà une demande en attente.',
            ], 422);
        }

        $demande = DemandesProfile::create([
            'iduser'       => $request->user()->id,
            'type_profil'  => $data['type_profil'],
            'motivation'   => $data['motivation'],
            'experience'   => $data['experience'] ?? null,
            'statut'       => 'en_attente',
            'date_demande' => now(),
        ]);

        return response()->json($demande, 201);
    }
}
