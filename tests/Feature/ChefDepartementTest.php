<?php

namespace Tests\Feature;

use App\Models\Departement;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ChefDepartementTest extends TestCase
{
    use RefreshDatabase;

    private Departement $info;
    private Departement $math;
    private User $chef;
    private User $chefMath;
    private User $admin;
    private User $resp;
    private Salle $salleInfo;
    private Salle $salleMath;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();

        $this->info = Departement::create(['nom' => 'Informatique', 'code' => 'INFO']);
        $this->math = Departement::create(['nom' => 'Mathématiques', 'code' => 'MATH']);

        $this->chef = User::factory()->create(['role' => 'chef_departement', 'departement_id' => $this->info->id]);
        $this->chefMath = User::factory()->create(['role' => 'chef_departement', 'departement_id' => $this->math->id]);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->resp = User::factory()->create([
            'role' => 'responsable', 'departement_id' => $this->info->id,
            'nom_classe' => 'L3 Info', 'effectif' => 30,
        ]);

        $this->salleInfo = Salle::create([
            'batiment' => 'A', 'numero' => '101', 'capacite' => 50,
            'validation_requise' => true, 'departement_id' => $this->info->id,
        ]);
        $this->salleMath = Salle::create([
            'batiment' => 'B', 'numero' => '101', 'capacite' => 50,
            'validation_requise' => true, 'departement_id' => $this->math->id,
        ]);
    }

    private function demande(Salle $salle, ?User $user = null, int $jours = 5): Reservation
    {
        return app(ReservationService::class)->reserver($user ?? $this->resp, [
            'salle_id' => $salle->id,
            'date' => now()->addDays($jours)->toDateString(),
            'heure_debut' => '10:00', 'heure_fin' => '12:00', 'effectif' => 30,
        ]);
    }

    public function test_connexion_redirige_vers_espace_chef(): void
    {
        $this->actingAs($this->chef)->get('/dashboard')->assertRedirect(route('chef.dashboard'));
    }

    public function test_cloisonnement_des_roles(): void
    {
        $this->actingAs($this->chef)->get(route('chef.dashboard'))->assertOk();
        $this->actingAs($this->chef)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->chef)->get(route('admin.utilisateurs.index'))->assertForbidden();
        $this->actingAs($this->resp)->get(route('chef.dashboard'))->assertForbidden();
        $this->actingAs($this->admin)->get(route('chef.dashboard'))->assertForbidden();
        $this->actingAs($this->admin)->get(route('responsable.recherche'))->assertForbidden();
    }

    public function test_chef_peut_rechercher_et_reserver(): void
    {
        $this->actingAs($this->chef)->get(route('responsable.recherche'))->assertOk();
        $this->actingAs($this->chef)->get(route('responsable.reservations.index'))->assertOk();
    }

    public function test_reservation_du_chef_sans_validation(): void
    {
        $r = $this->demande($this->salleInfo, $this->chef);

        $this->assertSame(Reservation::CONFIRMEE, $r->statut);
    }

    public function test_demande_responsable_en_attente_et_chef_prevenu(): void
    {
        $r = $this->demande($this->salleInfo);

        $this->assertSame(Reservation::EN_ATTENTE, $r->statut);
        Notification::assertSentTo($this->chef, \App\Notifications\NouvelleDemandeNotification::class);
        Notification::assertNotSentTo($this->chefMath, \App\Notifications\NouvelleDemandeNotification::class);
    }

    public function test_chef_valide_sur_ses_salles_seulement(): void
    {
        $mine = $this->demande($this->salleInfo);
        $autre = $this->demande($this->salleMath);

        $this->actingAs($this->chef)->post(route('chef.demandes.approuver', $mine))->assertRedirect();
        $this->assertSame(Reservation::CONFIRMEE, $mine->fresh()->statut);
        $this->assertSame($this->chef->id, $mine->fresh()->traitee_par);

        $this->actingAs($this->chef)->post(route('chef.demandes.approuver', $autre))->assertForbidden();
        $this->assertSame(Reservation::EN_ATTENTE, $autre->fresh()->statut);
    }

    public function test_chef_refuse_avec_motif(): void
    {
        $r = $this->demande($this->salleInfo);

        $this->actingAs($this->chef)
            ->post(route('chef.demandes.refuser', $r), ['motif_refus' => 'Soutenance ce jour-là'])
            ->assertRedirect();

        $this->assertSame(Reservation::REFUSEE, $r->fresh()->statut);
        $this->assertSame('Soutenance ce jour-là', $r->fresh()->motif_refus);
    }

    public function test_admin_valide_aussi_les_salles_communes(): void
    {
        $commune = Salle::create(['batiment' => 'C', 'numero' => '1', 'capacite' => 80, 'validation_requise' => true]);
        $r = $this->demande($commune);

        $this->actingAs($this->chef)->post(route('chef.demandes.approuver', $r))->assertForbidden();
        $this->actingAs($this->admin)->post(route('admin.demandes.approuver', $r))->assertRedirect();
        $this->assertSame(Reservation::CONFIRMEE, $r->fresh()->statut);
    }

    public function test_page_demandes_filtree_par_departement(): void
    {
        $this->demande($this->salleInfo);
        $this->demande($this->salleMath);

        $this->actingAs($this->chef)->get(route('chef.demandes'))
            ->assertOk()->assertSee('A-101')->assertDontSee('B-101');
    }

    public function test_chef_annule_sans_delai_et_responsable_prevenu(): void
    {
        $salle = Salle::create(['batiment' => 'A', 'numero' => '102', 'capacite' => 50, 'departement_id' => $this->info->id]);
        // Créneau dans 1 h : l'annulation par le propriétaire serait refusée (délai)
        $r = Reservation::create([
            'user_id' => $this->resp->id, 'salle_id' => $salle->id,
            'date' => now()->toDateString(), 'heure_debut' => now()->addHour()->format('H:i:s'),
            'heure_fin' => now()->addHours(2)->format('H:i:s'), 'effectif' => 20,
            'statut' => Reservation::CONFIRMEE,
        ]);

        $this->actingAs($this->chef)->delete(route('chef.reservations.annuler', $r))->assertRedirect();

        $this->assertSame(Reservation::ANNULEE, $r->fresh()->statut);
        Notification::assertSentTo($this->resp, \App\Notifications\ReservationNotification::class);
    }

    public function test_chef_ne_peut_pas_annuler_hors_de_son_departement(): void
    {
        $autre = User::factory()->create(['role' => 'responsable', 'departement_id' => $this->math->id]);
        $salleLibre = Salle::create(['batiment' => 'Z', 'numero' => '9', 'capacite' => 50]);
        $r = $this->demande($salleLibre, $autre);

        $this->actingAs($this->chef)->delete(route('chef.reservations.annuler', $r))->assertForbidden();
    }

    public function test_pages_chef_et_export(): void
    {
        $this->demande($this->salleInfo);

        foreach (['chef.dashboard', 'chef.demandes', 'chef.reservations.index', 'chef.classes', 'chef.statistiques'] as $route) {
            $this->actingAs($this->chef)->get(route($route))->assertOk();
        }

        $csv = $this->actingAs($this->chef)->get(route('chef.reservations.export'));
        $csv->assertOk();
        $this->assertStringContainsString('L3 Info', $csv->streamedContent());
    }

    public function test_chef_sans_departement_est_bloque_proprement(): void
    {
        $orphelin = User::factory()->create(['role' => 'chef_departement']);

        $this->actingAs($orphelin)->get(route('chef.dashboard'))->assertForbidden();
    }

    public function test_pages_admin_nouvelles(): void
    {
        foreach (['admin.dashboard', 'admin.demandes', 'admin.reservations.index', 'admin.statistiques',
            'admin.salles.index', 'admin.salles.create', 'admin.departements.index',
            'admin.departements.create', 'admin.utilisateurs.index', 'admin.utilisateurs.create'] as $route) {
            $this->actingAs($this->admin)->get(route($route))->assertOk();
        }
        $this->actingAs($this->admin)->get(route('admin.salles.edit', $this->salleInfo))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.utilisateurs.edit', $this->chef))->assertOk();
    }

    public function test_admin_cree_un_chef_et_un_seul_par_departement(): void
    {
        $dep = Departement::create(['nom' => 'Droit', 'code' => 'DROIT']);
        $data = [
            'name' => 'Pr. Test', 'email' => 'chef.droit@salleo.test', 'role' => 'chef_departement',
            'departement_id' => $dep->id, 'password' => 'MotDePasse-2026',
        ];

        $this->actingAs($this->admin)->post(route('admin.utilisateurs.store'), $data)
            ->assertRedirect(route('admin.utilisateurs.index'));
        $this->assertDatabaseHas('users', ['email' => 'chef.droit@salleo.test', 'role' => 'chef_departement']);

        $this->actingAs($this->admin)
            ->post(route('admin.utilisateurs.store'), [...$data, 'email' => 'autre@salleo.test'])
            ->assertSessionHasErrors('departement_id');
    }

    public function test_chef_sans_departement_refuse_a_la_creation(): void
    {
        $this->actingAs($this->admin)->post(route('admin.utilisateurs.store'), [
            'name' => 'X', 'email' => 'x@salleo.test', 'role' => 'chef_departement', 'password' => 'MotDePasse-2026',
        ])->assertSessionHasErrors('departement_id');
    }

    public function test_admin_cree_salles_de_meme_numero_dans_deux_batiments(): void
    {
        $base = ['type' => 'salle', 'etage' => 0, 'capacite' => 30];

        $this->actingAs($this->admin)->post(route('admin.salles.store'), [...$base, 'batiment' => 'D', 'numero' => '101'])
            ->assertRedirect(route('admin.salles.index'));
        $this->actingAs($this->admin)->post(route('admin.salles.store'), [...$base, 'batiment' => 'E', 'numero' => '101'])
            ->assertRedirect(route('admin.salles.index'));
        $this->actingAs($this->admin)->post(route('admin.salles.store'), [...$base, 'batiment' => 'E', 'numero' => '101'])
            ->assertSessionHasErrors('numero');

        $this->assertDatabaseHas('salles', ['batiment' => 'D', 'numero' => '101', 'active' => true]);
    }

    public function test_inscription_demande_le_departement_quand_il_en_existe(): void
    {
        $this->post('/register', [
            'name' => 'Nouvelle', 'email' => 'nouvelle@salleo.test', 'nom_classe' => 'L1', 'effectif' => 20,
            'password' => 'MotDePasse-2026', 'password_confirmation' => 'MotDePasse-2026',
        ])->assertSessionHasErrors('departement_id');

        $this->post('/register', [
            'name' => 'Nouvelle', 'email' => 'nouvelle@salleo.test', 'nom_classe' => 'L1', 'effectif' => 20,
            'departement_id' => $this->info->id,
            'password' => 'MotDePasse-2026', 'password_confirmation' => 'MotDePasse-2026',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'nouvelle@salleo.test', 'role' => 'responsable', 'departement_id' => $this->info->id,
        ]);
    }

    public function test_pages_responsable_et_accueil(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->actingAs($this->resp)->get(route('responsable.historique'))->assertOk();
        $this->actingAs($this->resp)->get(route('profile.edit'))->assertOk();
        $this->actingAs($this->resp)->get(route('responsable.recherche', [
            'date' => now()->addDay()->toDateString(), 'heure_debut' => '10:00',
            'heure_fin' => '12:00', 'effectif' => 20,
        ]))->assertOk()->assertSee('salle');
    }
}
