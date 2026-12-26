<?php

return [
    // Reverse proxies whose X-Forwarded-* headers may be trusted (needed when hosted behind one).
    'proxies' => env('TRUSTED_PROXIES'),
];
