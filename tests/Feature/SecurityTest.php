<?php

namespace Tests\Feature;

use App\Mail\RepeatedFailedLogins;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Monolog\Handler\TestHandler;
use RuntimeException;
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

    private function failToLogIn(string $email, int $times): void
    {
        foreach (range(1, $times) as $attempt) {
            $this->post('/login', ['email' => $email, 'password' => 'wrong']);
        }
    }

    public function test_admins_get_one_email_after_ten_refused_logins_from_one_ip(): void
    {
        Mail::fake();
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->failToLogIn($user->email, 12);

        Mail::assertSentCount(1);
        Mail::assertSent(RepeatedFailedLogins::class, fn (RepeatedFailedLogins $mail) => $mail->hasTo($admin->email)
            && ! $mail->hasTo($user->email));
    }

    public function test_no_email_is_sent_after_nine_refused_logins(): void
    {
        Mail::fake();
        User::factory()->admin()->create();

        $this->failToLogIn('nobody@example.com', 9);

        Mail::assertNothingOutgoing();
    }

    public function test_alert_email_names_the_ip_and_the_number_of_attempts(): void
    {
        $mail = new RepeatedFailedLogins('203.0.113.7', 10);

        $mail->assertSeeInText('IP adrese: 203.0.113.7');
        $mail->assertSeeInText('10 neveiksmīgi');
    }

    public function test_login_still_answers_when_the_alert_email_cannot_be_sent(): void
    {
        Exceptions::fake();
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('Mail server is down'));
        User::factory()->admin()->create();
        $this->failToLogIn('nobody@example.com', 9);

        $response = $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong']);

        $response->assertRedirect()->assertSessionHasErrors('email');
        Exceptions::assertReported(RuntimeException::class);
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
