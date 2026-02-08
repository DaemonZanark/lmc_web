<?php

namespace App\Http\Controllers\Web;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //

    public function index()
    {

        $user = Auth::user();

        $reservations = Reservation::with('manifestation')
            ->where('iduser', $user->id)
            ->whereNotNull('datepaiement')
            ->orderByDesc('datereservation')
            ->limit(5)
            ->get();


        return view('dashboard', compact('user', 'reservations'));
    }


}
