<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_password_is_hashed_with_argon2id(): void
    {
        $this->post('/register', [
            'username' => 'anna',
            'email' => 'Anna@Example.com',
            'password' => 'Correct-Horse-42',
            'password_confirmation' => 'Correct-Horse-42',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $user = User::sole();
        $this->assertSame('anna@example.com', $user->email);
        $this->assertStringStartsWith('$argon2id$', $user->password);
    }

    public function test_weak_password_is_rejected(): void
    {
        $this->post('/register', [
            'username' => 'anna',
            'email' => 'anna@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_login_is_locked_after_five_failed_attempts(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        // Even the correct password is refused while locked.
        $this->post('/login', ['email' => $user->email, 'password' => 'Test-Password-123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_cannot_open_profile(): void
    {
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_user_can_change_username_and_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile/username', ['username' => 'jaunais'])->assertSessionHasNoErrors();
        $this->put('/profile/password', [
            'current_password' => 'Test-Password-123',
            'password' => 'Another-Secret-77',
            'password_confirmation' => 'Another-Secret-77',
        ])->assertSessionHasNoErrors();

        $this->assertSame('jaunais', $user->fresh()->username);
        $this->assertTrue(password_verify('Another-Secret-77', $user->fresh()->password));
    }

    public function test_account_deletion_requires_the_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->delete('/profile', ['delete_password' => 'wrong'])
            ->assertSessionHasErrorsIn('delete', 'delete_password');
        $this->assertModelExists($user);

        $this->delete('/profile', ['delete_password' => 'Test-Password-123'])->assertRedirect('/');
        $this->assertModelMissing($user);
        $this->assertGuest();
    }
}
