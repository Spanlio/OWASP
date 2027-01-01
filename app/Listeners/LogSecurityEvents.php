<?php

namespace App\Listeners;

use App\Mail\RepeatedFailedLogins;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

// Writes authentication events to storage/logs/security-*.log. Passwords are never logged.
class LogSecurityEvents
{
    private const ALERT_AFTER_ATTEMPTS = 10;

    public function subscribe(Dispatcher $events): void
    {
        $events->listen(Registered::class, fn (Registered $e) => $this->write('info', 'User registered', ['user_id' => $e->user->getAuthIdentifier()]));
        $events->listen(Login::class, fn (Login $e) => $this->write('info', 'Login succeeded', ['user_id' => $e->user->getAuthIdentifier()]));
        $events->listen(Failed::class, function (Failed $e) {
            $this->write('warning', 'Login failed', ['email' => $e->credentials['email'] ?? null]);
            $this->countFailedAttempt();
        });
        $events->listen(Logout::class, fn (Logout $e) => $this->write('info', 'Logout', ['user_id' => $e->user?->getAuthIdentifier()]));
        // "alert" level is also forwarded to Slack when a webhook is configured.
        $events->listen(Lockout::class, function (Lockout $e) {
            $this->write('alert', 'Login locked, possible brute force', ['email' => $e->request->input('email')]);
            $this->countFailedAttempt();
        });
    }

    // Counts refused logins per IP address, including those refused while an account is locked.
    private function countFailedAttempt(): void
    {
        $ip = request()->ip();

        // "!==" sends the alert once per IP and minute, however long the attack goes on.
        if (RateLimiter::hit('failed-logins:'.$ip, 60) !== self::ALERT_AFTER_ATTEMPTS) {
            return;
        }

        $this->write('alert', 'Repeated failed logins', ['attempts' => self::ALERT_AFTER_ATTEMPTS]);

        // A broken mail server must not break the login page: report the error and carry on.
        try {
            $admins = User::where('is_admin', true)->pluck('email');

            if ($admins->isNotEmpty()) {
                Mail::to($admins)->send(new RepeatedFailedLogins($ip, self::ALERT_AFTER_ATTEMPTS));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function write(string $level, string $message, array $context): void
    {
        Log::channel('security')->log($level, $message, $context + ['ip' => request()->ip()]);
    }
}
