<?php

namespace App\Http\Controllers\Web;

use App\Models\Manifestation;
use App\Models\MoyenPaiement;
use App\Models\Reservation;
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
            'idmoyenpaiement' => 'required|integer|exists:moyenpaiement,idmoyenpaiement',
            'idcodepromo'     => 'nullable|integer|exists:codepromo,idcodepromo',
            'montant'         => 'nullable|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($manifestation, $user, $data) {
                $manifestation->refresh();

                if ($manifestation->placerestante === null || $manifestation->placerestante <= 0) {
                    abort(422, 'Les réservations ne sont pas disponibles pour cet événement.');
                }

                if ($manifestation->placerestante < $data['nbplaces']) {
                    abort(422, 'Il ne reste pas assez de places disponibles.');
                }

                Reservation::create([
                    'idmoyenpaiement'   => $data['idmoyenpaiement'],
                    'idmanifestation'   => $manifestation->idmanifestation,
                    'idcodepromo'       => $data['idcodepromo'] ?? null,
                    'iduser'            => $user->id,
                    'nbplacesreservees' => $data['nbplaces'],
                    'montant'           => $data['montant'] ?? null,
                    'datereservation'   => now(),
                    'datepaiement'      => null,
                ]);

                $manifestation->placerestante -= $data['nbplaces'];
                $manifestation->save();
            });

            return redirect()
                ->route('programmation.show', $manifestation)
                ->with('success', 'Votre réservation a été enregistrée.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
        
}
