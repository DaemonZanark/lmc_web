<?php

namespace App\Http\Controllers\Web;

use App\Models\Manifestation;
use App\Models\MoyenPaiement;
use App\Models\Reservation;
use App\Models\Panier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservationController
{
    //
    public function index(Request $request)
    {
        $reservations = Reservation::with(['manifestation', 'moyen_paiement', 'code_promo'])
            ->where('iduser', Auth::id())
            ->whereNotNull('datereservation') // changer en datepaiement si on veut que ça n’affiche que les réservations payées
            ->orderByDesc('datereservation')
            ->get();

        return view('reservations.index', compact('reservations'));
    }

    public function create(Manifestation $manifestation)
    {
        if(is_null($manifestation->placerestante) || $manifestation->placerestante<= 0)
        {
            return redirect()
                ->route('programmation.show', $manifestation)
                ->with('error', 'Les réservation ne sont pas disponibles pour cet événement.');
        }

        $moyensPaiement = MoyenPaiement::all();

        return view('reservations.create', compact('manifestation', 'moyensPaiement'));
    }

    public function store(Request $request, Manifestation $manifestation)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nbplaces'        => 'required|integer|min:1',
            'idmoyenpaiement' => 'required|integer|exists:moyen_paiement,idmoyenpaiement',
            'idcodepromo'     => 'nullable|integer|exists:codepromo,idcodepromo',
        ]);

        // Vérifier les places dispo (mais NE PAS décrémenter ici)
        $manifestation->refresh();
        if ($manifestation->placerestante === null || $manifestation->placerestante <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Les réservations ne sont pas disponibles pour cet événement.');
        }

        if ($manifestation->placerestante < $data['nbplaces']) {
            return back()
                ->withInput()
                ->with('error', 'Il ne reste pas assez de places disponibles.');
        }

        // Ajouter / fusionner dans le panier
        $panier = Panier::firstOrCreate([
            'iduser' => $user->id,
        ]);

        $existingItem = $panier->manifestations()
            ->where('panier_manifs.idmanifestation', $manifestation->idmanifestation)
            ->first();

        $nbplaces = $data['nbplaces'];

        if ($existingItem) {
            $newQty = $existingItem->pivot->nbplaces + $nbplaces;
            if ($manifestation->placerestante < $newQty) {
                return back()
                    ->withInput()
                    ->with('error', 'Pas assez de places disponibles en tenant compte des lignes déjà au panier.');
            }
            $panier->manifestations()->updateExistingPivot($manifestation->idmanifestation, [
                'nbplaces'        => $newQty,
            ]);
        } else {
            $panier->manifestations()->attach($manifestation->idmanifestation, [
                'nbplaces'        => $nbplaces,
            ]);
        }

        return redirect()
            ->route('panier.index')
            ->with('success', 'L’événement a été ajouté à votre panier.');
    }

}
