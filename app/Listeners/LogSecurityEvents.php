<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Log;

// Writes authentication events to storage/logs/security-*.log. Passwords are never logged.
class LogSecurityEvents
{
    public function subscribe(Dispatcher $events): void
    {
        $events->listen(Registered::class, fn (Registered $e) => $this->write('info', 'User registered', ['user_id' => $e->user->getAuthIdentifier()]));
        $events->listen(Login::class, fn (Login $e) => $this->write('info', 'Login succeeded', ['user_id' => $e->user->getAuthIdentifier()]));
        $events->listen(Failed::class, fn (Failed $e) => $this->write('warning', 'Login failed', ['email' => $e->credentials['email'] ?? null]));
        $events->listen(Logout::class, fn (Logout $e) => $this->write('info', 'Logout', ['user_id' => $e->user?->getAuthIdentifier()]));
        // "alert" level is also forwarded to Slack when a webhook is configured.
        $events->listen(Lockout::class, fn (Lockout $e) => $this->write('alert', 'Login locked, possible brute force', ['email' => $e->request->input('email')]));
    }

    private function write(string $level, string $message, array $context): void
    {
        Log::channel('security')->log($level, $message, $context + ['ip' => request()->ip()]);
    }
}
