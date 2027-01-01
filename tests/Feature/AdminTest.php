<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_use_admin_pages(): void
    {
        $ticket = Ticket::factory()->create();

        $this->actingAs(User::factory()->create());
        $this->get('/admin/tickets')->assertForbidden();
        $this->get("/admin/tickets/{$ticket->id}")->assertForbidden();
        $this->put("/admin/tickets/{$ticket->id}", ['status' => 'done'])->assertForbidden();

        $this->assertSame('new', $ticket->fresh()->status->value);
    }

    public function test_regular_user_cannot_make_themselves_an_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $this->get('/admin/administrators')->assertForbidden();
        $this->post('/admin/administrators', ['email' => $user->email, 'current_password' => 'Test-Password-123'])
            ->assertForbidden();

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_guest_is_sent_to_login_when_adding_an_admin(): void
    {
        $user = User::factory()->create();

        $this->post('/admin/administrators', ['email' => $user->email])->assertRedirect('/login');

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_admin_makes_another_user_an_admin_after_confirming_the_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/administrators', ['email' => strtoupper($user->email), 'current_password' => 'Test-Password-123']);

        $response->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->is_admin);
        $this->assertTrue(Log::channel('security')->getLogger()->getHandlers()[0]->hasWarningThatContains('Admin role changed'));
    }

    public function test_admin_role_is_not_granted_with_a_wrong_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/administrators', ['email' => $user->email, 'current_password' => 'wrong']);

        $response->assertSessionHasErrors(['current_password' => 'Nepareiza parole.']);
        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_admin_removes_another_admins_role_after_confirming_the_password(): void
    {
        $other = User::factory()->admin()->create();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->delete("/admin/administrators/{$other->id}", ['current_password' => 'Test-Password-123']);

        $response->assertSessionHasNoErrors();
        $this->assertFalse($other->fresh()->is_admin);
        $this->assertTrue(Log::channel('security')->getLogger()->getHandlers()[0]->hasWarningThatContains('Admin role changed'));
    }

    public function test_admin_role_is_not_removed_with_a_wrong_password(): void
    {
        $other = User::factory()->admin()->create();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->delete("/admin/administrators/{$other->id}", ['current_password' => 'wrong']);

        $response->assertSessionHasErrorsIn("remove{$other->id}", ['current_password']);
        $this->assertTrue($other->fresh()->is_admin);
    }

    public function test_admin_cannot_remove_their_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->delete("/admin/administrators/{$admin->id}", ['current_password' => 'Test-Password-123']);

        $response->assertForbidden();
        $this->assertTrue($admin->fresh()->is_admin);
    }

    public function test_regular_user_cannot_remove_an_admins_role(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs(User::factory()->create())
            ->delete("/admin/administrators/{$admin->id}", ['current_password' => 'Test-Password-123']);

        $response->assertForbidden();
        $this->assertTrue($admin->fresh()->is_admin);
    }

    public function test_adding_an_unregistered_email_as_admin_is_rejected(): void
    {
        $response = $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/administrators', ['email' => 'nobody@example.com', 'current_password' => 'Test-Password-123']);

        $response->assertSessionHasErrors(['email' => 'Lietotājs ar šādu e-pastu nav reģistrēts.']);
    }

    public function test_admin_sees_all_tickets_and_changes_status(): void
    {
        $ticket = Ticket::factory()->create(['subject' => 'Svešs temats']);
        $admin = User::factory()->create();

        $this->artisan('app:make-admin', ['email' => $admin->email])->assertSuccessful();

        $this->actingAs($admin->fresh())->get('/admin/tickets')->assertOk()->assertSee('Svešs temats');
        $this->put("/admin/tickets/{$ticket->id}", ['status' => 'done'])->assertSessionHasNoErrors();
        $this->assertSame('done', $ticket->fresh()->status->value);
    }

    public function test_admin_role_cannot_be_set_through_registration(): void
    {
        $this->post('/register', [
            'username' => 'hakeris',
            'email' => 'h@example.com',
            'password' => 'Correct-Horse-42',
            'password_confirmation' => 'Correct-Horse-42',
            'is_admin' => 1,
        ]);

        $this->assertFalse(User::sole()->is_admin);
    }
}
