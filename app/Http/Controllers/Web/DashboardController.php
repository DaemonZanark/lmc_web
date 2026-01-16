<?php

namespace App\Http\Controllers\Web;

use Illuminate\Container\Attributes\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController
{
    //

    public function index()
    {
        return view('dashboard');
    }


}
