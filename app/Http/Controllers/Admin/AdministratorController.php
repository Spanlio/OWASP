<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

// Lets an admin give the admin role to another registered user.
// All routes here are protected by the can:admin middleware (see routes/web.php).
// The role can only be removed from the command line (app:make-admin --revoke),
// so a taken over admin account cannot lock the other admins out.
class AdministratorController extends Controller
{
    public function index(): View
    {
        return view('admin.administrators', [
            'administrators' => User::where('is_admin', true)->orderBy('username')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower($request->string('email'))]);

        // The password is required again, so a stolen open session cannot create new admins.
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'exists:users'],
            'current_password' => ['required', 'current_password'],
        ], [
            'email.exists' => 'Lietotājs ar šādu e-pastu nav reģistrēts.',
        ]);

        $user = User::where('email', $data['email'])->firstOrFail();

        if ($user->is_admin) {
            return back()->with('status', "{$user->username} jau ir administrators.");
        }

        $user->is_admin = true; // is_admin is not mass assignable
        $user->save();

        Log::channel('security')->warning('Admin role changed', [
            'user_id' => $user->id,
            'is_admin' => true,
            'granted_by' => $request->user()->id,
            'ip' => $request->ip(),
        ]);

        return back()->with('status', "{$user->username} tagad ir administrators.");
    }
}
