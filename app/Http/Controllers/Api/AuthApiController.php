<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthApiController
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email',
            'phone'      => 'nullable|string|max:30',
            'idpays'     => 'nullable|integer|exists:pays,idpays',
            'zip'        => 'nullable|string|max:20',
            'password'   => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'       => trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')),
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] ?? null,
            'idpays'     => $data['idpays'] ?? null,
            'zip'        => $data['zip'] ?? '',
            'password'   => Hash::make($data['password']),
            'is_admin'   => false,
        ]);

        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Identifiants incorrects.'],
            ]);
        }

        $user  = $request->user();
        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Déconnecté',
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $role = $user->getUserRole();

        return response()->json([
            'user' => $user,
            'role' => $role,
        ]);
    }
}
