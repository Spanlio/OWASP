<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

// Lets an admin give the admin role to another registered user, or take it away.
// All routes here are protected by the can:admin middleware (see routes/web.php).
// Every change needs the password again. Nobody can remove their own role, and a lost
// role can always be restored from the command line (app:make-admin).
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

        $this->changeRole($request, $user, true);

        return back()->with('status', "{$user->username} tagad ir administrators.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);

        // One error bag per user, so the message appears next to the right form.
        $request->validateWithBag("remove{$user->id}", [
            'current_password' => ['required', 'current_password'],
        ]);

        if (! $user->is_admin) {
            return back()->with('status', "{$user->username} nav administrators.");
        }

        $this->changeRole($request, $user, false);

        return back()->with('status', "{$user->username} vairs nav administrators.");
    }

    private function changeRole(Request $request, User $user, bool $isAdmin): void
    {
        $user->is_admin = $isAdmin; // is_admin is not mass assignable
        $user->save();

        Log::channel('security')->warning('Admin role changed', [
            'user_id' => $user->id,
            'is_admin' => $isAdmin,
            'changed_by' => $request->user()->id,
            'ip' => $request->ip(),
        ]);
    }
}
