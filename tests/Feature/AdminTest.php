<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
