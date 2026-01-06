<?php

namespace App\Http\Controllers;

use App\Models\Manifestation;
use Illuminate\Http\Request;

class ProgrammationController extends Controller
{
    //

    public function index()
    {
        $manifestations = Manifestation::with(['lieu', 'theme']) // Fetch or define your manifestations data here
            ->orderBy('datedebut')
            ->get();
        return view('programmation.index', compact('manifestations'));
    }

    public function show(Manifestation $manifestation)
    {
        $manifestation->load(['lieu', 'theme', 'typePublics']);
        return view('programmation.show', compact('manifestation'));
    }
}
