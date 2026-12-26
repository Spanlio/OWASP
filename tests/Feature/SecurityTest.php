<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Monolog\Handler\TestHandler;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function securityLog(): TestHandler
    {
        return Log::channel('security')->getLogger()->getHandlers()[0];
    }

    public function test_public_pages_render_for_guests(): void
    {
        $this->get('/')->assertOk()->assertSee('Artisan CLI');

        $page = $this->get('/security')->assertOk();
        foreach (range(1, 10) as $number) {
            $page->assertSee(sprintf('A%02d:', $number));
        }
    }

    public function test_security_headers_are_sent_also_on_error_pages(): void
    {
        foreach (['/', '/does-not-exist'] as $url) {
            $this->get($url)
                ->assertHeader('X-Frame-Options', 'DENY')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Content-Security-Policy');
        }

        $this->get('/does-not-exist')->assertNotFound()
            ->assertSee('<h1>404</h1>', false)
            ->assertSee('Lapa netika atrasta.');

        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security');
    }

    public function test_failed_logins_lockout_and_denied_access_are_logged(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 6) as $attempt) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password-value']);
        }

        $this->assertTrue($this->securityLog()->hasWarningThatContains('Login failed'));
        $this->assertTrue($this->securityLog()->hasAlertThatContains('Login locked'));
        $this->assertStringNotContainsString('wrong-password-value', json_encode(array_map(fn ($r) => $r->toArray(), $this->securityLog()->getRecords())));

        $ticket = Ticket::factory()->create();
        $this->actingAs($user)->get("/tickets/{$ticket->id}")->assertNotFound();
        $this->assertTrue($this->securityLog()->hasWarningThatContains('Request refused'));
    }

    public function test_internal_errors_show_no_technical_details(): void
    {
        config(['app.debug' => false]);
        $ticket = Ticket::factory()->create();
        DB::table('tickets')->update(['message' => 'tampered']); // breaks the encryption MAC

        $this->actingAs($ticket->user)->get("/tickets/{$ticket->id}")
            ->assertStatus(500)
            ->assertSee('Radās kļūda.')
            ->assertDontSee('DecryptException');
    }
}
