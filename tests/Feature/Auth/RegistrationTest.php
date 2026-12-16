<?php

namespace Tests\Feature\Auth;

use App\Models\Departement;
use App\Models\User;
use App\Notifications\VerifierEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function donnees(array $surcharge = []): array
    {
        return array_merge([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $surcharge);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertStatus(200);
    }

    public function test_responsable_registers_pending_and_receives_verification_email(): void
    {
        Notification::fake();
        $dep = Departement::create(['nom' => 'Informatique', 'code' => 'INFO']);

        $response = $this->post('/register', $this->donnees([
            'role' => User::ROLE_RESPONSABLE,
            'nom_classe' => 'L3 Informatique',
            'effectif' => 40,
            'departement_id' => $dep->id,
        ]));

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice', absolute: false));
        $this->assertSame(User::ROLE_RESPONSABLE, $user->role);
        $this->assertTrue($user->estEnAttente());
        $this->assertFalse($user->hasVerifiedEmail());
        Notification::assertSentTo($user, VerifierEmailNotification::class);
    }

    public function test_chef_registers_pending(): void
    {
        Notification::fake();
        $dep = Departement::create(['nom' => 'Mathématiques', 'code' => 'MATH']);

        $this->post('/register', $this->donnees([
            'role' => User::ROLE_CHEF,
            'departement_id' => $dep->id,
        ]))->assertRedirect(route('verification.notice', absolute: false));

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CHEF, $user->role);
        $this->assertSame($dep->id, $user->departement_id);
        $this->assertTrue($user->estEnAttente());
    }

    public function test_chef_cannot_register_for_a_department_that_already_has_one(): void
    {
        $dep = Departement::create(['nom' => 'Informatique', 'code' => 'INFO']);
        User::factory()->create(['role' => User::ROLE_CHEF, 'departement_id' => $dep->id]);

        $this->post('/register', $this->donnees([
            'role' => User::ROLE_CHEF,
            'departement_id' => $dep->id,
        ]))->assertSessionHasErrors('departement_id');

        $this->assertGuest();
    }

    public function test_nobody_can_register_as_admin(): void
    {
        $this->post('/register', $this->donnees(['role' => User::ROLE_ADMIN]))
            ->assertSessionHasErrors('role');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
