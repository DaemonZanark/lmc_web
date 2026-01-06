<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;

class TicketShopController extends Controller
{
    //

    public function index()
    {
        return view('tickets.shop');
    }
}
