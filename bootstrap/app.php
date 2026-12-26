<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
        // Reject requests with a forged Host header (active outside local and testing).
        $middleware->trustHosts();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Log refused requests: forbidden pages, other users' records, bad CSRF tokens, rate limits.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();

            if (in_array($status, [403, 419, 429], true) || $e->getPrevious() instanceof AuthorizationException) {
                Log::channel('security')->warning('Request refused', [
                    'status' => $status,
                    'method' => $request->method(),
                    'path' => $request->path(),
                    'user_id' => Auth::id(),
                    'ip' => $request->ip(),
                ]);
            }

            return $response;
        });
    })->create();
