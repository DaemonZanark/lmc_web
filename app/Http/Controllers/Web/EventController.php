<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Web\Controller;

class EventController extends Controller
{

    public function actu()
    {
        return view('pages.actualite');
    }
}