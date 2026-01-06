<?php

namespace App\Http\Controllers\Web;

use App\Models\Manifestation;
use Illuminate\Http\Request;

class ProgrammationController extends Controller
{
    //

    public function index(Request $request)
    {
        $query = Manifestation::with([
            'lieux',
            'theme_festival',
            'concert.artistes',
            'atelier.animateurs',
            'conference.intervenants',
            'exposition.artistes'
        ])
            ->where('datedebut', '>=', now())
            ->orderBy('datedebut');

        // Filtrage par type si demandé
        if ($request->has('type')) {
            $type = $request->input('type');
            switch ($type) {
                case 'concert':
                    $query->has('concert');
                    break;
                case 'atelier':
                    $query->has('atelier');
                    break;
                case 'conference':
                    $query->has('conference');
                    break;
                case 'exposition':
                    $query->has('exposition');
                    break;
            }
        }

        // ✅ UTILISER paginate() au lieu de get()
        $manifestations = $query->paginate(12);

        return view('programmation.index', compact('manifestations'));
    }


    public function show(Manifestation $manifestation)
    {
        $manifestation->load([
            'lieux',
            'theme_festival',
            'concert.artistes',
            'atelier.seance_ateliers.animers.animateur',
            'atelier.animateurs',
            'conference.intervenants',
            'exposition.artistes',
            'avis' => function ($query) {
                $query->where('idetat', 1)
                    ->orderBy('idavis', 'desc')  // ✅ Tri par ID
                    ->limit(10);
            }
        ]);

        return view('programmation.show', compact('manifestation'));
    }

}
