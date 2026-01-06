<?php

namespace App\Http\Controllers\Web;
use App\Models\Manifestation;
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

            $themeActuel = ThemeFestival::where('annee', now()->format('Y'))->first();
            
            $concertOuverture = Manifestation::with(['lieux','concert.artistes', 'theme_festival'])
                ->whereHas('concert')    
                ->where('datedebut', '>=', now())
                ->orderBy('datedebut')
                ->first();

        return view('welcome', compact('manifestations', 'themeActuel', 'concertOuverture'));
    }
}
