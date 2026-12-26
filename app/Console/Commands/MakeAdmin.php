<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

// The only way to grant the admin role: it needs access to the server, not to the website.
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
