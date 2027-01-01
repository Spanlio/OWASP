<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

// Creates the first admin (admins can then add more on the website) and is the only way
// to remove the role. It needs access to the server.
class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin {email} {--revoke : Remove the admin role}';

    protected $description = 'Grant or revoke the admin role';

    public function handle(): int
    {
        $user = User::where('email', strtolower($this->argument('email')))->first();

        if (! $user) {
            $this->error('User not found.');

            return self::FAILURE;
        }

        $user->is_admin = ! $this->option('revoke'); // is_admin is not mass assignable
        $user->save();

        Log::channel('security')->warning('Admin role changed', ['user_id' => $user->id, 'is_admin' => $user->is_admin]);
        $this->info($user->is_admin ? "{$user->email} is now an admin." : "{$user->email} is no longer an admin.");

        return self::SUCCESS;
    }
}
