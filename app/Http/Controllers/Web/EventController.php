<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Web\Controller;
use App\Models\Lieux;
use App\Models\Manifestation;

class EventController extends Controller
{

    public function actu()
    {
        return view('pages.actualite');
    }

    public function lieux()
    {
        $lieux = Lieux::all();
        return view('pages.lieux', compact( 'lieux'));
    }
}