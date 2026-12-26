<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests never call the real breached-password service or write real logs.
        Http::fake(['api.pwnedpasswords.com/*' => Http::response('')]);
        config(['logging.channels.security' => ['driver' => 'monolog', 'handler' => \Monolog\Handler\TestHandler::class]]);
    }
}
