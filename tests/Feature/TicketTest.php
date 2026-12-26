<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    private array $form = [
        'email' => 'anna@example.com',
        'phone' => '+371 20000000',
        'subject' => 'Printeris nedrukā',
        'priority' => 'high',
        'message' => 'Slepens ziņojums',
    ];

    public function test_user_can_create_view_edit_and_delete_own_ticket(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tickets', $this->form)->assertRedirect();
        $ticket = Ticket::sole();
        $this->assertSame($user->id, $ticket->user_id);

        $this->get("/tickets/{$ticket->id}")->assertOk()->assertSee('Slepens ziņojums');
        $this->put("/tickets/{$ticket->id}", [...$this->form, 'subject' => 'Cits temats'])->assertSessionHasNoErrors();
        $this->assertSame('Cits temats', $ticket->fresh()->subject);

        $this->delete("/tickets/{$ticket->id}")->assertRedirect('/tickets');
        $this->assertModelMissing($ticket);
    }

    public function test_search_ignores_letter_case_also_for_latvian_letters(): void
    {
        $user = User::factory()->create();
        Ticket::factory()->for($user)->create(['subject' => 'Āra apgaismojums']);

        $this->actingAs($user)->get('/tickets?q='.urlencode('āra APG'))->assertSee('Āra apgaismojums');
    }

    public function test_long_list_is_split_into_pages(): void
    {
        $user = User::factory()->create();
        Ticket::factory()->for($user)->create(['subject' => 'Vecākais pieteikums']);
        Ticket::factory()->for($user)->count(10)->create();

        $this->actingAs($user)->get('/tickets')->assertSee('Nākamā')->assertDontSee('Vecākais pieteikums');
        $this->get('/tickets?page=2')->assertSee('Vecākais pieteikums')->assertSee('Iepriekšējā');
    }

    public function test_other_users_ticket_is_not_accessible(): void
    {
        $ticket = Ticket::factory()->create(['subject' => 'Svešs temats']);

        $this->actingAs(User::factory()->create());
        $this->get('/tickets')->assertOk()->assertDontSee('Svešs temats');
        $this->get("/tickets/{$ticket->id}")->assertNotFound();
        $this->get("/tickets/{$ticket->id}/edit")->assertNotFound();
        $this->put("/tickets/{$ticket->id}", $this->form)->assertNotFound();
        $this->delete("/tickets/{$ticket->id}")->assertNotFound();

        $this->assertSame('Svešs temats', $ticket->fresh()->subject);
    }

    public function test_owner_and_status_cannot_be_mass_assigned(): void
    {
        // Strict mode would throw on unknown fields; validation must drop them before that.
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->post('/tickets', [...$this->form, 'user_id' => $other->id, 'status' => 'done']);

        $ticket = Ticket::sole();
        $this->assertSame($user->id, $ticket->user_id);
        $this->assertSame('new', $ticket->status->value);
    }

    public function test_sensitive_fields_are_encrypted_in_the_database(): void
    {
        $this->actingAs(User::factory()->create())->post('/tickets', $this->form);

        $row = DB::table('tickets')->first();
        $this->assertStringNotContainsString('Slepens', $row->message);
        $this->assertStringNotContainsString('20000000', $row->phone);
        $this->assertStringNotContainsString('anna@', $row->email);
    }

    public function test_html_is_escaped_and_search_resists_sql_injection(): void
    {
        $user = User::factory()->create();
        Ticket::factory()->for($user)->create(['subject' => '<script>alert(1)</script>']);
        Ticket::factory()->create(['subject' => 'Svešs temats']);

        $this->actingAs($user)->get('/tickets')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);

        $this->get('/tickets?q='.urlencode("' OR 1=1 --"))
            ->assertOk()->assertSee('Nekas netika atrasts.')->assertDontSee('Svešs temats');
    }
}
