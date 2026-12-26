<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function updateUsername(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->update($request->validate([
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii', Rule::unique('users')->ignore($user)],
        ]));

        return back()->with('status', 'Lietotājvārds nomainīts.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => $data['password']]);

        // Other devices are signed out by the auth.session middleware, because the hash changed.
        $request->session()->regenerate();
        Log::channel('security')->info('Password changed', ['user_id' => $request->user()->id, 'ip' => $request->ip()]);

        return back()->with('status', 'Parole nomainīta.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        // The password is required again, so a stolen open session cannot delete the account.
        $request->validateWithBag('delete', ['delete_password' => ['required', 'current_password']]);

        $user = $request->user();
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Log::channel('security')->info('Account deleted', ['user_id' => $user->id, 'ip' => $request->ip()]);

        return redirect()->route('home')->with('status', 'Konts izdzēsts.');
    }
}
