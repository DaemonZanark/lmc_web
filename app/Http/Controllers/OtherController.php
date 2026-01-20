<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OtherController
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
    
    public function CGU()
    {
        return view('pages.CGU');
    }
}
