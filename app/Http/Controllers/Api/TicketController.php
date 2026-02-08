<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Billet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Validation d'un billet via son QR code.
     * POST /api/tickets/validate
     */
    public function validateBillet(Request $request)
    {
        $data = $request->validate([
            'qrcode' => 'required|string',
        ]);

        $billet = Billet::where('qrcode', $data['qrcode'])
            ->with(['reservation.manifestation', 'reservation.user', 'etatbillet'])
            ->first();

        if (! $billet) {
            return response()->json([
                'valid'  => false,
                'reason' => 'Billet introuvable.',
            ], 404);
        }

        // Vérifier que la réservation est payée
        if (! $billet->reservation->datepaiement) {
            return response()->json([
                'valid'  => false,
                'reason' => 'Billet non payé.',
            ], 409);
        }

        // Déjà scanné ?
        if ($billet->datescann) {
            return response()->json([
                'valid'  => false,
                'reason' => 'Billet déjà utilisé.',
                'scanned_at' => $billet->datescann->format('Y-m-d H:i:s'),
            ], 409);
        }

        // Marquer comme scanné
        $billet->datescann = now();
        $billet->save();

        return response()->json([
            'valid'  => true,
            'billet' => [
                'id'          => $billet->idbillet,
                'etat'        => $billet->etatbillet->libelleetat ?? null,
                'scanned_at'  => $billet->datescann->format('Y-m-d H:i:s'),
            ],
            'reservation' => [
                'id'         => $billet->reservation->idreservation,
                'places'     => $billet->reservation->nbplacesreservees,
            ],
            'user' => [
                'id'   => $billet->reservation->user->id,
                'name' => $billet->reservation->user->first_name.' '.$billet->reservation->user->last_name,
            ],
            'event' => [
                'id'    => $billet->reservation->manifestation->idmanifestation,
                'name'  => $billet->reservation->manifestation->nom,
                'date'  => optional($billet->reservation->manifestation->datedebut)->format('Y-m-d H:i:s'),
                'lieu'  => $billet->reservation->manifestation->lieux->nom ?? null,
            ],
        ]);
    }

    /**
     * Liste des billets pour un utilisateur connecté (si tu utilises Sanctum).
     * GET /api/my-tickets
     */
    public function myTickets(Request $request)
    {
        $user = Auth::user();

        $billets = Billet::whereHas('reservation', function ($q) use ($user) {
            $q->where('iduser', $user->id)
                ->whereNotNull('datepaiement');
        })
            ->with(['reservation.manifestation', 'etatbillet'])
            ->orderBy('idbillet', 'desc')
            ->get()
            ->map(function (Billet $billet) {
                return [
                    'id'          => $billet->idbillet,
                    'qrcode'      => $billet->qrcode,
                    'etat'        => $billet->etatbillet->libelleetat ?? null,
                    'scanned_at'  => optional($billet->datescann)->format('Y-m-d H:i:s'),
                    'event' => [
                        'id'    => $billet->reservation->manifestation->idmanifestation,
                        'name'  => $billet->reservation->manifestation->nom,
                        'date'  => optional($billet->reservation->manifestation->datedebut)->format('Y-m-d H:i:s'),
                    ],
                ];
            });

        return response()->json([
            'data' => $billets,
        ]);
    }

    /**
     * Détail d'un billet via son QR (pour afficher avant validation, par ex).
     * POST /api/tickets/show
     */
    public function showByQr(Request $request)
    {
        $data = $request->validate([
            'qrcode' => 'required|string',
        ]);

        $billet = Billet::where('qrcode', $data['qrcode'])
            ->with(['reservation.manifestation', 'reservation.user', 'etatbillet'])
            ->first();

        if (! $billet) {
            return response()->json([
                'found' => false,
            ], 404);
        }

        return response()->json([
            'found' => true,
            'billet' => [
                'id'         => $billet->idbillet,
                'etat'       => $billet->etatbillet->libelleetat ?? null,
                'scanned_at' => optional($billet->datescann)->format('Y-m-d H:i:s'),
            ],
            'user' => [
                'id'   => $billet->reservation->user->id,
                'name' => $billet->reservation->user->first_name.' '.$billet->reservation->user->last_name,
            ],
            'event' => [
                'id'    => $billet->reservation->manifestation->idmanifestation,
                'name'  => $billet->reservation->manifestation->nom,
                'date'  => optional($billet->reservation->manifestation->datedebut)->format('Y-m-d H:i:s'),
                'lieu'  => $billet->reservation->manifestation->lieux->nom ?? null,
            ],
        ]);
    }
}
