<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageMail;

class OtherController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function envoyer(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // adresse de réception (organisation)
        $to = config('mail.contact_address', 'contact@festival-caleson.com');

        Mail::to($to)->send(
            new ContactMessageMail(
                $data['name'],
                $data['email'],
                $data['subject'],
                $data['message'],
            )
        );


        return redirect()
            ->route('contact')
            ->with('success', 'Votre message a été envoyé avec succès !');
    }

    public function cgu()
    {
        return view('pages.cgu');
    }
}
