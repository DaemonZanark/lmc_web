<?php

namespace App\Http\Controllers\Web;

use App\Models\Manifestation;
use App\Models\Panier;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PanierController extends Controller
{
    /**
     * Affiche le panier de l'utilisateur
     */
    public function index()
    {
        $panier = Panier::with([
            'manifestations.lieux',
            'manifestations.concert',
            'manifestations.atelier',
            'manifestations.conference',
            'manifestations.exposition',
        ])
            ->where('iduser', Auth::id())
            ->first();

        $total = $panier?->montanttotal ?? 0;
        $reservationsEnAttente = session('reservations_en_attente', []);

        return view('panier.index', compact('panier', 'total', 'reservationsEnAttente'));
    }

    /**
     * Ajoute une manifestation au panier
     */
    public function add(Request $request, Manifestation $manifestation)
    {
        $data = $request->validate([
            'nbplaces' => 'required|integer|min:1',
        ]);

        $nbplaces = $data['nbplaces'];
        $max = 4; // limite par manifestation dans le panier

        // Vérifier qu'on ne demande pas déjà plus que la limite d'un coup
        if ($nbplaces > $max) {
            return back()->with('error', "Vous ne pouvez pas réserver plus de {$max} places pour cet événement.");
        }

        // Vérifier les places disponibles
        if ($manifestation->placerestante !== null && $nbplaces > $manifestation->placerestante) {
            return back()->with('error', 'Pas assez de places disponibles.');
        }

        $panier = Panier::firstOrCreate([
            'iduser' => Auth::id(),
        ]);

        // Vérifier si la manifestation est déjà dans le panier
        $existingItem = $panier->manifestations()
            ->where('panier_manifs.idmanifestation', $manifestation->idmanifestation)
            ->first();

        if ($existingItem) {
            $currentQty = $existingItem->pivot->nbplaces;
            $newQty = $currentQty + $nbplaces;

            // Limite globale : ce qui est déjà au panier + ce qu'on ajoute
            if ($newQty > $max) {
                $reste = max($max - $currentQty, 0);
                $message = $reste > 0
                    ? "Vous avez déjà {$currentQty} place(s) dans votre panier pour cet événement. Vous pouvez encore en ajouter {$reste} (limite {$max})."
                    : "Vous avez atteint la limite de {$max} places pour cet événement dans votre panier.";

                return back()->with('error', $message);
            }

            // Vérifier aussi la capacité de la manifestation
            if ($manifestation->placerestante !== null && $newQty > $manifestation->placerestante) {
                return back()->with('error', 'Pas assez de places disponibles.');
            }

            $panier->manifestations()->updateExistingPivot($manifestation->idmanifestation, [
                'nbplaces' => $newQty,
            ]);
        } else {
            // Premier ajout pour cet événement : on a déjà vérifié nbplaces <= max
            $panier->manifestations()->attach($manifestation->idmanifestation, [
                'nbplaces' => $nbplaces,
            ]);
        }

        $this->updateTotal($panier);

        return redirect()->route('panier.index')->with('success', 'Événement ajouté au panier.');
    }


    /**
     * Met à jour la quantité d'une manifestation dans le panier
     */
    public function update(Request $request, Manifestation $manifestation)
    {
        $data = $request->validate([
            'nbplaces' => 'required|integer|min:1',
        ]);

        $max = 4;

        if ($data['nbplaces'] > $max) {
            return back()->with('error', "Vous ne pouvez pas réserver plus de {$max} places pour cet événement.");
        }

        $panier = Panier::where('iduser', Auth::id())->first();

        if (!$panier) {
            return back()->with('error', 'Panier non trouvé.');
        }

        // Vérifier les places disponibles
        if ($manifestation->placerestante !== null && $data['nbplaces'] > $manifestation->placerestante) {
            return back()->with('error', 'Pas assez de places disponibles.');
        }

        $panier->manifestations()->updateExistingPivot($manifestation->idmanifestation, [
            'nbplaces' => $data['nbplaces']
        ]);

        $this->updateTotal($panier);

        return back()->with('success', 'Quantité mise à jour.');
    }


    /**
     * Supprime une manifestation du panier
     */
    public function remove(Manifestation $manifestation)
    {
        $panier = Panier::where('iduser', Auth::id())->first();

        if (!$panier) {
            return back()->with('error', 'Panier non trouvé.');
        }

        $panier->manifestations()->detach($manifestation->idmanifestation);
        $this->updateTotal($panier);

        return back()->with('success', 'Événement retiré du panier.');
    }

    /**
     * Vide le panier
     */
    public function clear()
    {
        $panier = Panier::where('iduser', Auth::id())->first();

        if ($panier) {
            $panier->manifestations()->detach();
            $panier->update(['montanttotal' => 0]);
        }

        return back()->with('success', 'Panier vidé.');
    }

    /**
     * Valide l'achat et crée les réservations
     * @throws \Throwable
     */
    public function checkout(Request $request)
    {
        $panier = Panier::with('manifestations')->where('iduser', Auth::id())->first();

        if (!$panier || $panier->manifestations->isEmpty()) {
            return back()->with('error', 'Votre panier est vide.');
        }

        DB::beginTransaction();
        try {
            $reservationIds = [];

            foreach ($panier->manifestations as $manifestation) {
                $nbplaces = $manifestation->pivot->nbplaces;

                // Vérifier les places disponibles
                if ($manifestation->placerestante !== null && $nbplaces > $manifestation->placerestante) {
                    throw new \Exception("Pas assez de places disponibles pour {$manifestation->nom}.");
                }

                // Créer la réservation NON payée
                $reservation = Reservation::create([
                    'idmoyenpaiement'   => 1, // par ex. "Carte bancaire" par défaut
                    'iduser'            => Auth::id(),
                    'idmanifestation'   => $manifestation->idmanifestation,
                    'idcodepromo'       => null,
                    'nbplacesreservees' => $nbplaces,
                    'datereservation'   => now(),
                    'datepaiement'      => null, // pas encore payée
                ]);

                $reservationIds[] = $reservation->idreservation;

                // Décrémenter les places restantes
                if (!is_null($manifestation->placerestante)) {
                    $manifestation->decrement('placerestante', $nbplaces);
                }
            }

            // Vider le panier
            $panier->manifestations()->detach();
            $panier->update(['montanttotal' => 0]);

            // Stocker les réservations en attente dans la session
            session(['reservations_en_attente' => $reservationIds]);

            DB::commit();

            return redirect()
                ->route('paiement.show')
                ->with('success', 'Vos réservations ont été créées. Veuillez confirmer le paiement.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Met à jour le montant total du panier
     */
    private function updateTotal(Panier $panier): void
    {
        $panier->loadMissing('manifestations');

        $total = $panier->manifestations->sum(function ($manifestation) {
            $prix = $manifestation->payante ? ($manifestation->montant ?? 0) : 0;
            $qty  = $manifestation->pivot->nbplaces ?? 0;

            return $prix * $qty;
        });

        $panier->update(['montanttotal' => $total]);
    }
}
