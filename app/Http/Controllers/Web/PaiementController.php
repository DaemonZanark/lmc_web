<?php

namespace App\Http\Controllers\Web;

use App\Models\Manifestation;
use Illuminate\Routing\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    public function show()
    {
        $ids = session('reservations_en_attente', []);


        if (empty($ids)) {
            return redirect()
                ->route('panier.index')
                ->with('error', 'Aucune réservation en attente de paiement.');
        }

        $reservations = Reservation::with('manifestation')
            ->where('iduser', Auth::id())
            ->whereIn('idreservation', $ids)
            ->get();

        if ($reservations->isEmpty()) {
            return redirect()
                ->route('panier.index')
                ->with('error', 'Aucune réservation en attente de paiement.');
        }

        $total = $reservations->sum(function ($reservation) {
            $m = $reservation->manifestation;
            if (!$m || !$m->payante) {
                return 0;
            }
            $prix = $m->montant ?? 0;
            return $prix * $reservation->nbplacesreservees;
        });

        return view('paiement.show', compact('reservations', 'total'));
    }


    public function confirmer(Request $request)
    {
        $ids = session('reservations_en_attente', []);

        if (empty($ids)) {
            return redirect()
                ->route('panier.index')
                ->with('error', 'Aucune réservation en attente de paiement.');
        }

        $request->validate([
            'card_holder' => 'required|string|max:255',
            'card_number' => 'required|string|min:12|max:19',
            'bank'        => 'required|string',
            'exp_month'   => 'required|integer|min:1|max:12',
            'exp_year'    => 'required|integer|min:' . now()->year . '|max:' . (now()->year + 10),
            'cvc'         => 'required|string|min:3|max:4',
        ]);

        // Simulation de validation bancaire
        Reservation::where('iduser', Auth::id())
            ->whereIn('idreservation', $ids)
            ->update([
                'datepaiement' => now(),
            ]);

        $request->session()->forget('reservations_en_attente');

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Paiement confirmé. Vos réservations sont maintenant validées.');
    }

}
