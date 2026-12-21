<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $user = $request->user();

        unset($data['avatar'], $data['cover']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar_path);
            }

            $data['avatar_path'] = $request->file('avatar')->store('profiles/avatars', 'public');
        }

        if ($request->hasFile('cover')) {
            if ($user->cover_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->cover_path);
            }

            $data['cover_path'] = $request->file('cover')->store('profiles/covers', 'public');
        }

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Guardamos tus datos.');
    }


    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // El modelo guarda la contraseña ya hasheada (cast "hashed").
        $request->user()->update(['password' => $request->input('password')]);

        return redirect()->route('profile.edit')->with('success', 'Cambiaste tu contraseña.');
    }
}
