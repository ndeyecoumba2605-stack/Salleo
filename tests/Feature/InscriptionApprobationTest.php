<?php

namespace Tests\Feature;

use App\Models\Departement;
use App\Models\User;
use App\Notifications\DecisionInscriptionNotification;
use App\Notifications\NouvelleInscriptionNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InscriptionApprobationTest extends TestCase
{
    use RefreshDatabase;

    private Departement $info;
    private Departement $math;

    protected function setUp(): void
    {
        parent::setUp();
        $this->info = Departement::create(['nom' => 'Informatique', 'code' => 'INFO']);
        $this->math = Departement::create(['nom' => 'Mathématiques', 'code' => 'MATH']);
    }

    private function chef(Departement $d): User
    {
        return User::factory()->create(['role' => User::ROLE_CHEF, 'departement_id' => $d->id]);
    }

    private function enAttente(string $role, Departement $d): User
    {
        return User::factory()->create([
            'role' => $role,
            'departement_id' => $d->id,
            'statut_compte' => User::STATUT_EN_ATTENTE,
        ]);
    }

    public function test_chef_approves_a_responsable_of_his_department(): void
    {
        Notification::fake();
        $chef = $this->chef($this->info);
        $resp = $this->enAttente(User::ROLE_RESPONSABLE, $this->info);

        $this->actingAs($chef)->post(route('chef.inscriptions.approuver', $resp))->assertRedirect();

        $this->assertTrue($resp->fresh()->estApprouve());
        Notification::assertSentTo($resp, DecisionInscriptionNotification::class);
    }

    public function test_chef_cannot_decide_for_another_department_or_for_a_chef(): void
    {
        $chef = $this->chef($this->info);
        $autre = $this->enAttente(User::ROLE_RESPONSABLE, $this->math);
        $futurChef = $this->enAttente(User::ROLE_CHEF, $this->math);

        $this->actingAs($chef)->post(route('chef.inscriptions.approuver', $autre))->assertForbidden();
        $this->actingAs($chef)->post(route('chef.inscriptions.approuver', $futurChef))->assertForbidden();
        $this->assertTrue($autre->fresh()->estEnAttente());
    }

    public function test_admin_approves_a_chef_and_can_refuse_with_reason(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $a = $this->enAttente(User::ROLE_CHEF, $this->info);
        $b = $this->enAttente(User::ROLE_CHEF, $this->math);

        $this->actingAs($admin)->post(route('admin.inscriptions.approuver', $a));
        $this->actingAs($admin)->post(route('admin.inscriptions.refuser', $b), ['motif_refus' => 'Non reconnu']);

        $this->assertTrue($a->fresh()->estApprouve());
        $this->assertTrue($b->fresh()->estRefuse());
        $this->assertSame('Non reconnu', $b->fresh()->motif_refus_compte);
    }

    public function test_pending_account_is_sent_to_the_waiting_page(): void
    {
        $resp = $this->enAttente(User::ROLE_RESPONSABLE, $this->info);

        $this->actingAs($resp)->get(route('responsable.recherche'))
            ->assertRedirect(route('compte.attente'));
        $this->actingAs($resp)->get(route('compte.attente'))->assertOk();
    }

    public function test_unverified_email_is_sent_to_the_verification_page(): void
    {
        $resp = User::factory()->unverified()->create(['departement_id' => $this->info->id]);

        $this->actingAs($resp)->get(route('responsable.recherche'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_chef_is_notified_once_the_responsable_verified_their_email(): void
    {
        Notification::fake();
        $chef = $this->chef($this->info);
        $resp = $this->enAttente(User::ROLE_RESPONSABLE, $this->info);

        event(new Verified($resp));

        Notification::assertSentTo($chef, NouvelleInscriptionNotification::class);
    }
}
