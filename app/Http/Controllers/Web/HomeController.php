<?php

namespace App\Http\Controllers\Web;
use App\Models\Manifestation;
use App\Models\Sponsor;
use App\Models\ThemeFestival;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class HomeController extends Controller
{
    //

    public function index()
    {
        $manifestations = Manifestation::with(['lieux', 'theme_festival', 'concert', 'atelier', 'conference', 'exposition'])
            ->where('datedebut', '>=', now())
            ->orderBy('datedebut')
            ->limit(3)
            ->get();

        $lesManifs = Manifestation::with(['lieux', 'theme_festival', 'concert', 'atelier', 'conference', 'exposition'])
            ->where('datedebut', '>=', now())
            ->orderBy('datedebut')
            ->get();

        $themeActuel = ThemeFestival::where('annee', now()->format('Y'))->first();

        $concertOuverture = Manifestation::with(['lieux','concert.artistes', 'theme_festival'])
            ->whereHas('concert')
            ->where('datedebut', '>=', now())
            ->orderBy('datedebut')
            ->first();

        $sponsors = Sponsor::query()
            ->join('rangs_sponsors', 'sponsors.idrang', '=', 'rangs_sponsors.idrang')
            ->with('rangs_sponsor')
            ->orderByDesc('rangs_sponsors.quotaplaces')
            ->orderBy('sponsors.nomsponsor')
            ->select('sponsors.*')
            ->get();


        return view('welcome', compact('manifestations', 'lesManifs','sponsors', 'themeActuel', 'concertOuverture'));
    }
}
