<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Web\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:128'],
            'first_name' => ['required', 'string', 'max:128'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
            'idpays' => ['required', 'exists:pays,idpays'],
            'zip' => ['required', 'string', 'max:10'],
        ], 
        ['password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
                'password.required' => 'Le mot de passe est obligatoire.',
                'email.required' => "L'adresse e-mail est obligatoire.",
                'email.lowercase' => "L'adresse e-mail ne doit pas contenir de majuscules.",
                'email.unique' => "Cette adresse e-mail est déjà utilisée.",
                'name.required' => 'Le nom d\'utilisateur est obligatoire.',
                'last_name.required' => 'Le nom de famille est obligatoire.',
                'first_name.required' => 'Le prénom est obligatoire.',
                'idpays.required' => 'Le pays est obligatoire.',
                'zip.required' => 'Le code postal est obligatoire.',
                ]
        );

        $user = User::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'idpays' => $request->idpays,
            'zip' => $request->zip,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
