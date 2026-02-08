<?php

namespace App\Http\Controllers\Web;

use App\Models\Manifestation;
use Illuminate\Routing\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Panier;
use App\Models\Billet;
use App\Models\Etatbillet;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\ConfirmationPaiementMail;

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
            'card_number' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $digits = preg_replace('/\D/', '', $value);
                    if (strlen($digits) < 12 || strlen($digits) > 19) {
                        $fail('Le numéro de carte semble invalide.');
                    }
                },
            ],
            'bank'      => 'required|string',
            'exp_month' => 'required|integer|min:1|max:12',
            'exp_year'  => 'required|integer|min:' . now()->year . '|max:' . (now()->year + 10),
            'cvc'       => 'required|string|min:3|max:4',
        ]);

        // 1) Marquer les réservations comme payées
        Reservation::where('iduser', Auth::id())
            ->whereIn('idreservation', $ids)
            ->update([
                'datepaiement' => now(),
            ]);

        // Récupérer les réservations fraîchement payées
        $reservations = Reservation::where('iduser', Auth::id())
            ->whereIn('idreservation', $ids)
            ->with(['manifestation', 'user'])
            ->get();

        if ($reservations->isEmpty()) {
            $request->session()->forget('reservations_en_attente');

            return redirect()
                ->route('panier.index')
                ->with('error', 'Aucune réservation trouvée pour ce paiement.');
        }

        $user = $reservations->first()->user;

        // 2) Créer les billets (un billet par place)
        $etatValide = Etatbillet::where('libelleetat', 'Valide')->first();

        foreach ($reservations as $reservation) {
            for ($i = 0; $i < $reservation->nbplacesreservees; $i++) {
                Billet::create([
                    'idreservation' => $reservation->idreservation,
                    'idetatbillet'  => $etatValide->idetatbillet,
                    'qrcode'        => Str::uuid()->toString(),
                    'datescann'     => null,
                ]);
            }
        }

        // Récupérer tous les billets liés à ces réservations
        $billets = Billet::whereIn('idreservation', $reservations->pluck('idreservation'))
            ->with(['reservation.manifestation', 'reservation.user'])
            ->get();

        if (class_exists(\Debugbar::class)) {
            \Debugbar::disable();
        } // eviter les problèmes de génération PDF avec Debugbar activé
        // 3) Générer le PDF des billets
        $pdf = Pdf::loadView('pdf.billets', [
            'user'    => $user,
            'billets' => $billets,
        ]);

        $pdfContent = $pdf->output();

        // 4) Envoyer l’email avec le PDF en pièce jointe
        Mail::to($user->email)->send(
            new ConfirmationPaiementMail($user, $reservations, $pdfContent)
        );

        // 5) Nettoyer la session
        $request->session()->forget('reservations_en_attente');




        return redirect()
            ->route('reservations.index')
            ->with('success', 'Paiement confirmé. Vos billets ont été envoyés par email.');
    }

    public function annuler(Request $request)
    {
        $ids = session('reservations_en_attente', []);

        if (empty($ids)) {
            return redirect()
                ->route('panier.index')
                ->with('error', 'Aucune réservation en attente à annuler.');
        }

        $reservations = Reservation::with('manifestation')
            ->where('iduser', Auth::id())
            ->whereIn('idreservation', $ids)
            ->get();

        if ($reservations->isEmpty()) {
            $request->session()->forget('reservations_en_attente');

            return redirect()
                ->route('panier.index')
                ->with('error', 'Aucune réservation en attente à annuler.');
        }

        // Recréer / récupérer le panier de l’utilisateur
        $panier = Panier::firstOrCreate([
            'iduser' => Auth::id(),
        ]);

        foreach ($reservations as $reservation) {
            $manifestation = $reservation->manifestation;
            if (!$manifestation) {
                continue;
            }

            $existingItem = $panier->manifestations()
                ->where('panier_manifs.idmanifestation', $manifestation->idmanifestation)
                ->first();

            if ($existingItem) {
                $currentQty = $existingItem->pivot->nbplaces;
                $newQty = $currentQty + $reservation->nbplacesreservees;

                $panier->manifestations()
                    ->updateExistingPivot($manifestation->idmanifestation, [
                        'nbplaces' => $newQty,
                    ]);
            } else {
                $panier->manifestations()->attach($manifestation->idmanifestation, [
                    'nbplaces' => $reservation->nbplacesreservees,
                ]);
            }

            // Remettre les places dans placerestante
            if (!is_null($manifestation->placerestante)) {
                $manifestation->increment('placerestante', $reservation->nbplacesreservees);
            }
        }

        // Supprimer les réservations en attente
        Reservation::where('iduser', Auth::id())
            ->whereIn('idreservation', $ids)
            ->delete();

        // Nettoyer la session
        $request->session()->forget('reservations_en_attente');

        // Recalculer le total du panier (optionnel : tu peux appeler updateTotal via PanierController si tu extrais la logique)
        $total = $panier->manifestations->sum(function ($m) {
            $prix = $m->payante ? ($m->montant ?? 0) : 0;
            $qty  = $m->pivot->nbplaces ?? 0;
            return $prix * $qty;
        });
        $panier->update(['montanttotal' => $total]);

        return redirect()
            ->route('panier.index')
            ->with('success', 'Paiement annulé. Vos réservations ont été remises dans le panier.');
    }

}
