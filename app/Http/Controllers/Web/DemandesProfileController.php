<?php

namespace App\Http\Controllers\Web;

use App\Mail\NewDemandeProfil;
use App\Models\DemandesProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class DemandesProfileController extends Controller
{
    public function create()
    {
        $demandeEnAttente = DemandesProfile::where('iduser', Auth::id())
            ->where('statut', 'en_attente')
            ->first();

        return view('demandes.create', compact('demandeEnAttente'));
    }

    public function store(Request $request)
    {
        // Vérifier si l'utilisateur a déjà une demande en attente
        $demandeExistante = DemandesProfile::where('iduser', Auth::id())
            ->where('statut', 'en_attente')
            ->where('type_profil', $request->type_profil)
            ->exists();
        if ($demandeExistante) {
            return back()->with('error', 'Vous avez déjà une demande en attente de traitement');
        }
        $validated = $request->validate([
            'type_profil' => 'required|in:intervenant,artiste,animateur,sponsor',
            'motivation' => 'required|string|min:50|max:1000',
            'experience' => 'nullable|string|max:1000',
        ], [
            'type_profil.required' => 'Veuillez sélectionner un type de profil.',
            'type_profil.in' => 'Le type de profil sélectionné est invalide.',
            'motivation.required' => 'La lettre de motivation est obligatoire.',
            'motivation.min' => 'La lettre de motivation doit contenir au moins 50 caractères.',
            'motivation.max' => 'La lettre de motivation ne peut pas dépasser 1000 caractères.',
            'experience.max' => 'L\'expérience ne peut pas dépasser 1000 caractères.',
        ]);
        $demande = DemandesProfile::create([
            'iduser' => Auth::id(),
            'type_profil' => $validated['type_profil'],
            'motivation' => $validated['motivation'],
            'experience' => $validated['experience'],
            'statut' => 'en_attente',
            'date_demande' => now(),
        ]);
        // Envoyer l'email de notification
        $adminEmails = User::where('is_admin', 1)
            ->pluck('email')
            ->toArray();
            
        try {
            Mail::to($adminEmails)
                ->send(new NewDemandeProfil($demande));
        } catch (\Exception $e) {
            // Log l'erreur mais ne bloque pas la demande
            logger()->error('Erreur envoi email demande profil: '.$e->getMessage());
        }

        return redirect()->route('demandes.mes-demandes')
            ->with('success', 'Votre demande a été envoyée avec succès ! Vous recevrez une notification par email une fois qu\'elle aura été traitée.');

    }

    public function mesDemandes()
    {
        $demandes = DemandesProfile::where('iduser', Auth::id())
            ->orderBy('date_demande', 'desc')
            ->get();

        return view('demandes.mes-demandes', compact('demandes'));

    }
}
