<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Manifestation;
use Illuminate\Http\Request;

class ProgrammationApiController 
{
    public function index(Request $request)
    {
        $query = Manifestation::query()
            ->with(['lieux', 'theme_festival'])
            ->orderBy('datedebut', 'asc');


        if ($type = $request->query('type')) {
            if (in_array($type, ['concert', 'atelier', 'conference', 'exposition'])) {
                $query->whereHas($type);
            }
        }

     
        if ($from = $request->query('from')) {
            $query->whereDate('datedebut', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->whereDate('datedebut', '<=', $to);
        }

        $manifestations = $query->paginate(20);

        return response()->json($manifestations);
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
            'visers.type_public',
            'avis' => function ($query) {
                $query->where('idetat', 1)
                    ->orderBy('idavis', 'desc')
                    ->limit(10);
            },
        ]);

        return response()->json($manifestation);
    }
}
