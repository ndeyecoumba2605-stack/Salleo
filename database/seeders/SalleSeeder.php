<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        $deps = collect([
            ['Informatique', 'INFO'],
            ['Mathématiques', 'MATH'],
            ['Gestion et Économie', 'GEST'],
            ['Droit', 'DROIT'],
        ])->mapWithKeys(fn ($d) => [
            $d[1] => Departement::create(['nom' => $d[0], 'code' => $d[1]]),
        ]);

        // [bâtiment, numéro, type, étage, capacité, département, PMR, validation, équipements]
        $salles = [
            ['A', '101', 'salle', 0, 30, 'INFO', true, false, ['Tableau blanc', 'Climatisation']],
            ['A', '102', 'salle', 1, 60, 'INFO', false, false, ['Vidéoprojecteur', 'Climatisation', 'Prises électriques', 'Wi-Fi']],
            ['A', '201', 'labo', 2, 24, 'INFO', false, true, ['Postes informatiques', 'Vidéoprojecteur', 'Climatisation', 'Wi-Fi']],
            ['B', '101', 'salle', 0, 25, 'MATH', true, false, ['Tableau blanc']],
            ['B', '202', 'salle', 2, 80, 'MATH', false, true, ['Vidéoprojecteur', 'Climatisation', 'Wi-Fi']],
            ['C', '301', 'salle', 3, 40, null, false, false, ['Vidéoprojecteur', 'Tableau blanc', 'Prises électriques']],
            ['C', 'AMPHI 1', 'amphi', 0, 150, null, true, true, ['Vidéoprojecteur', 'Système audio', 'Climatisation']],
        ];

        foreach ($salles as [$bat, $num, $type, $etage, $cap, $dep, $pmr, $valid, $equip]) {
            Salle::create([
                'batiment' => $bat,
                'numero' => $num,
                'type' => $type,
                'etage' => $etage,
                'capacite' => $cap,
                'departement_id' => $dep ? $deps[$dep]->id : null,
                'accessible_pmr' => $pmr,
                'validation_requise' => $valid,
                'equipements' => $equip,
            ]);
        }
    }
}
