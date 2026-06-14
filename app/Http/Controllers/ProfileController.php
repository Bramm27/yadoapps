<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     * Pakai view custom yang extend layouts.app
     */
    public function edit(Request $request): View
    {
        return view('profile.edit-custom', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        $role = auth()->user()->role;
        return Redirect::route($role . '.profile.edit')->with('success', 'Profile berhasil diupdate.');
    }

    /**
     * Ganti password
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', Password::min(8), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        $role = auth()->user()->role;
        return Redirect::route($role . '.profile.edit')->with('success', 'Password berhasil diubah.');
    }

    /**
     * Delete the user's account.
     * Dinonaktifkan — pakai soft delete via manajer saja
     */
    public function destroy(Request $request): RedirectResponse
    {
        return back()->with('error', 'Penghapusan akun tidak diizinkan. Hubungi manajer.');
    }
}
