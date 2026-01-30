<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProfileApiController 
{
    public function show(Request $request)
    {
        $user = $request->user();
        $role = $user->getUserRole();

        return response()->json([
            'user' => $user,
            'role' => $role,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name'  => 'sometimes|required|string|max:255',
            'email'      => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone'      => 'sometimes|nullable|string|max:30',
            'idpays'     => 'sometimes|nullable|integer|exists:pays,idpays',
            'zip'        => 'sometimes|nullable|string|max:20',
        ]);

        $user->fill($data);

        if (isset($data['first_name']) || isset($data['last_name'])) {
            $user->name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        }

        $user->save();

        return response()->json($user);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Mot de passe actuel incorrect.',
            ], 422);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return response()->json([
            'message' => 'Mot de passe mis à jour.',
        ]);
    }

    public function updatePhoto(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5048',
        ]);

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $path = $request->file('photo')->store('profile_photos', 'public');

        $user->profile_photo = $path;
        $user->save();

        return response()->json([
            'message' => 'Photo de profil mise à jour.',
            //'photo_url' => Storage::disk('public')->url($path),
            'photo_path' => $path,
            'photo_url' => Storage::url($path),
            'user' => $user
        ]);
        
    }
}
