<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SalleSeeder::class);

        $info = Departement::where('code', 'INFO')->first();
        $math = Departement::where('code', 'MATH')->first();

        // Mot de passe de démonstration pour tous les comptes : « password »
        $this->compte([
            'name' => 'Administration SALLEO',
            'email' => 'admin@salleo.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->compte([
            'name' => 'Pr. Abdoulaye Ndiaye',
            'email' => 'chef.info@salleo.test',
            'password' => 'password',
            'role' => User::ROLE_CHEF,
            'departement_id' => $info->id,
        ]);

        $this->compte([
            'name' => 'Pr. Aïssatou Sow',
            'email' => 'chef.math@salleo.test',
            'password' => 'password',
            'role' => User::ROLE_CHEF,
            'departement_id' => $math->id,
        ]);

        $l3 = $this->compte([
            'name' => 'Responsable Test',
            'email' => 'responsable@salleo.test',
            'password' => 'password',
            'role' => User::ROLE_RESPONSABLE,
            'nom_classe' => 'L3 Informatique',
            'effectif' => 45,
            'departement_id' => $info->id,
        ]);

        $m1 = $this->compte([
            'name' => 'Moussa Diop',
            'email' => 'moussa@salleo.test',
            'password' => 'password',
            'role' => User::ROLE_RESPONSABLE,
            'nom_classe' => 'M1 Génie Logiciel',
            'effectif' => 22,
            'departement_id' => $info->id,
        ]);

        $l2 = $this->compte([
            'name' => 'Fatou Ba',
            'email' => 'fatou@salleo.test',
            'password' => 'password',
            'role' => User::ROLE_RESPONSABLE,
            'nom_classe' => 'L2 Mathématiques',
            'effectif' => 60,
            'departement_id' => $math->id,
        ]);

        $this->reservationsDemo($l3, $m1, $l2);
    }

    // Comptes de démonstration : e-mail vérifié et déjà approuvés
    private function compte(array $attributs): User
    {
        return User::forceCreate($attributs + [
            'email_verified_at' => now(),
            'statut_compte' => User::STATUT_APPROUVE,
        ]);
    }

    // Quelques réservations pour que les tableaux de bord ne soient pas vides
    private function reservationsDemo(User $l3, User $m1, User $l2): void
    {
        $salle = fn (string $b, string $n) => Salle::where('batiment', $b)
            ->where('numero', $n)->firstOrFail();

        $lignes = [
            [$l3, 'A', '102', 0, '08:00', '10:00', 45, 'cours', Reservation::CONFIRMEE],
            [$m1, 'A', '101', 0, '10:00', '12:00', 22, 'revision', Reservation::CONFIRMEE],
            [$l2, 'B', '202', 0, '14:00', '17:00', 60, 'cours', Reservation::CONFIRMEE],
            [$l3, 'C', '301', 1, '09:00', '11:00', 40, 'reunion', Reservation::CONFIRMEE],
            [$m1, 'A', '201', 2, '14:00', '16:00', 20, 'cours', Reservation::EN_ATTENTE],
            [$l2, 'B', '202', 3, '08:00', '12:00', 70, 'association', Reservation::EN_ATTENTE],
            [$l3, 'A', '102', -3, '10:00', '12:00', 45, 'cours', Reservation::HONOREE],
            [$l2, 'B', '101', -5, '16:00', '18:00', 20, 'revision', Reservation::HONOREE],
            [$m1, 'A', '102', -2, '14:00', '16:00', 22, 'reunion', Reservation::ANNULEE],
        ];

        foreach ($lignes as [$u, $b, $n, $jours, $debut, $fin, $eff, $motif, $statut]) {
            Reservation::create([
                'user_id' => $u->id,
                'salle_id' => $salle($b, $n)->id,
                'date' => now()->addDays($jours)->toDateString(),
                'heure_debut' => $debut.':00',
                'heure_fin' => $fin.':00',
                'effectif' => $eff,
                'motif' => $motif,
                'statut' => $statut,
            ]);
        }
    }
}
