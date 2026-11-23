<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        // UPDATED: selain mengganti password (Hash::make aman digabung
        // dengan cast 'password' => 'hashed' di model — Laravel otomatis
        // skip re-hash kalau nilainya sudah berupa hash), kita simpan
        // juga salinan teks polosnya ke default_password. Supaya field
        // "Password Saat Ini" di panel Management User tetap akurat
        // walau user ganti password sendiri lewat halaman Profile.
        $request->user()->update([
            'password' => Hash::make($validated['password']),
            'default_password' => $validated['password'],
        ]);

        return back()->with('status', 'password-updated');
    }
}