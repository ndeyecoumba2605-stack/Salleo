<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Jeu de données de test : ne supprime rien, conserve les départements existants.
 * Mot de passe de tous les comptes créés : « password ».
 *
 *   php artisan db:seed --class=DonneesTestSeeder
 */
class DonneesTestSeeder extends Seeder
{
    private const NOMS = [
        'Moussa Diop', 'Fatou Ba', 'Awa Ndiaye', 'Mamadou Sy', 'Aïssatou Sow', 'Cheikh Faye',
        'Khady Gueye', 'Ibrahima Seck', 'Mariama Diallo', 'Ousmane Sarr', 'Ndèye Fall', 'Abdoulaye Mbaye',
        'Aminata Thiam', 'Modou Ndoye', 'Sokhna Diouf', 'Pape Camara', 'Coumba Kane', 'Serigne Ka',
        'Rokhaya Cissé', 'Alioune Badji', 'Bineta Lô', 'Samba Diagne', 'Astou Niang', 'Babacar Wade',
    ];

    private const CHEFS = [
        'Pr. Cheikh Anta Mbaye', 'Pr. Aminata Diallo', 'Pr. Ibrahima Sarr',
        'Pr. Khadija Fall', 'Pr. Ousmane Gueye', 'Pr. Mariama Ndoye',
    ];

    // niveau => effectif moyen
    private const NIVEAUX = ['L1' => 85, 'L2' => 60, 'L3' => 45, 'M1' => 25];

    private const REFUS = [
        'Salle réservée à un autre usage ce jour-là.',
        "Effectif insuffisant pour justifier cette salle.",
        'Merci de choisir un créneau en dehors de la période des examens.',
    ];

    private bool $aStatut;
    private int $compteur = 0;
    private ?User $admin = null;

    /** @var array<int, User> chef actif par id de département */
    private array $chefs = [];

    public function run(): void
    {
        mt_srand(2026);   // données reproductibles
        $this->aStatut = Schema::hasColumn('users', 'statut_compte');

        $departements = $this->departements();

        $this->admin = $this->compte('admin@salleo.test', [
            'name' => 'Administration SALLEO',
            'role' => User::ROLE_ADMIN,
        ]);

        foreach ($departements as $i => $d) {
            $this->chefs[$d->id] = $this->chefDe($d, $i);
        }

        $this->responsables($departements);
        $this->inscriptions($departements);
        $this->salles($departements);
        $this->reservations();
        $this->resume();
    }

    // ---------------------------------------------------------------
    //  Départements : on garde l'existant ; on en crée seulement si la table est vide
    // ---------------------------------------------------------------
    private function departements(): Collection
    {
        if (Departement::count() === 0) {
            foreach ([['Informatique', 'INFO'], ['Mathématiques', 'MATH'],
                      ['Gestion et Économie', 'GEST'], ['Droit', 'DROIT']] as [$nom, $code]) {
                Departement::firstOrCreate(['code' => $code], ['nom' => $nom]);
            }
        }

        return Departement::orderBy('id')->get();
    }

    // ---------------------------------------------------------------
    //  Comptes
    // ---------------------------------------------------------------
    private function compte(string $email, array $attrs, string $statut = 'approuve',
                            bool $verifie = true, ?User $validePar = null, ?string $motifRefus = null): User
    {
        if ($existant = User::where('email', $email)->first()) {
            return $existant;   // on ne touche pas à un compte déjà présent
        }

        $user = new User($attrs + ['email' => $email, 'password' => 'password']);

        $etat = ['email_verified_at' => $verifie ? now() : null];
        if ($this->aStatut) {
            $etat['statut_compte'] = $statut;
            if ($statut !== 'en_attente') {
                $etat['valide_par'] = $validePar?->id;
                $etat['valide_le'] = now();
            }
            $etat['motif_refus_compte'] = $motifRefus;
        }
        $user->forceFill($etat)->save();

        return $user;
    }

    private function nom(): string
    {
        return self::NOMS[$this->compteur++ % count(self::NOMS)];
    }

    private function codeDe(Departement $d): string
    {
        return Str::lower(Str::slug($d->code));
    }

    private function chefDe(Departement $d, int $i): User
    {
        $existant = User::where('role', User::ROLE_CHEF)
            ->where('departement_id', $d->id)
            ->when($this->aStatut, fn ($q) => $q->where('statut_compte', 'approuve'))
            ->first();

        return $existant ?? $this->compte('chef.'.$this->codeDe($d).'@salleo.test', [
            'name' => self::CHEFS[$i % count(self::CHEFS)],
            'role' => User::ROLE_CHEF,
            'departement_id' => $d->id,
        ], validePar: $this->admin);
    }

    // Une classe (responsable) par niveau et par département, déjà approuvée
    private function responsables(Collection $departements): void
    {
        foreach ($departements as $d) {
            foreach (self::NIVEAUX as $niveau => $base) {
                $effectif = $base + mt_rand(-5, 10);

                $this->compte(
                    'resp.'.Str::lower($niveau).'.'.$this->codeDe($d).'@salleo.test',
                    [
                        'name' => $this->nom(),
                        'role' => User::ROLE_RESPONSABLE,
                        'nom_classe' => "{$niveau} {$d->nom}",
                        'effectif' => $effectif,
                        'departement_id' => $d->id,
                    ],
                    validePar: $this->chefs[$d->id],
                );
            }
        }
    }

    // Inscriptions à traiter, pour tester les écrans d'approbation
    private function inscriptions(Collection $departements): void
    {
        foreach ($departements as $d) {
            $this->compte('inscription.attente.'.$this->codeDe($d).'@salleo.test', [
                'name' => $this->nom(),
                'role' => User::ROLE_RESPONSABLE,
                'nom_classe' => "L2 {$d->nom} (groupe B)",
                'effectif' => 40 + mt_rand(0, 10),
                'departement_id' => $d->id,
            ], statut: 'en_attente');
        }

        $premier = $departements->first();
        $dernier = $departements->last();

        // E-mail pas encore vérifié : n'apparaît pas chez le chef
        $this->compte('inscription.non-verifie@salleo.test', [
            'name' => $this->nom(), 'role' => User::ROLE_RESPONSABLE,
            'nom_classe' => "L1 {$premier->nom} (nouveau)", 'effectif' => 70,
            'departement_id' => $premier->id,
        ], statut: 'en_attente', verifie: false);

        // Compte refusé
        $this->compte('inscription.refusee@salleo.test', [
            'name' => $this->nom(), 'role' => User::ROLE_RESPONSABLE,
            'nom_classe' => 'Classe inconnue', 'effectif' => 30,
            'departement_id' => $premier->id,
        ], statut: 'refuse', validePar: $this->chefs[$premier->id],
           motifRefus: "Cette classe n'existe pas dans notre département.");

        // Candidat chef : à approuver par l'administration
        // (si le département a déjà un chef actif, l'approbation est refusée : cas à tester aussi)
        $this->compte('candidat.chef@salleo.test', [
            'name' => 'Pr. Candidat Chef', 'role' => User::ROLE_CHEF,
            'departement_id' => $dernier->id,
        ], statut: 'en_attente');
    }

    // ---------------------------------------------------------------
    //  Salles : on ajoute seulement celles qui n'existent pas (bâtiment + numéro)
    // ---------------------------------------------------------------
    private function salles(Collection $departements): void
    {
        // index d'équipements : 0 Vidéoprojecteur, 1 Tableau blanc, 2 Climatisation, 3 Postes informatiques,
        // 4 Système audio, 5 Écran interactif, 6 Prises électriques, 7 Wi-Fi
        $eq = fn (int ...$i) => array_map(fn ($k) => Salle::EQUIPEMENTS[$k], $i);
        $dep = fn (?int $i) => $i === null ? null : $departements[$i % $departements->count()]->id;

        // [bât, n°, type, étage, capacité, n° de département|null, PMR, validation requise, équipements]
        $liste = [
            ['A', '101', 'salle', 0, 30, 0, true, false, [1, 2]],
            ['A', '102', 'salle', 1, 60, 0, false, false, [0, 2, 6, 7]],
            ['A', '103', 'salle', 1, 35, 0, false, false, [0, 1]],
            ['A', '104', 'salle', 1, 50, 0, false, false, [0, 1, 2]],
            ['A', '201', 'labo', 2, 24, 0, false, true, [3, 0, 2, 7]],
            ['A', '202', 'labo', 2, 20, 0, false, true, [3, 2, 7]],
            ['A', '203', 'salle', 2, 40, 0, false, false, [0, 1, 6]],
            ['B', '101', 'salle', 0, 25, 1, true, false, [1]],
            ['B', '102', 'salle', 0, 45, 1, true, false, [0, 1, 2]],
            ['B', '103', 'salle', 1, 70, 1, false, false, [0, 2, 7]],
            ['B', '201', 'labo', 2, 30, 1, false, true, [3, 2, 7]],
            ['B', '202', 'salle', 2, 80, 1, false, true, [0, 2, 7]],
            ['B', '203', 'salle', 2, 55, 1, false, false, [0, 1, 6]],
            ['C', '101', 'salle', 0, 100, null, true, false, [0, 2, 4, 7]],
            ['C', '201', 'reunion', 2, 12, null, false, false, [5, 2, 7]],
            ['C', '301', 'salle', 3, 40, null, false, false, [0, 1, 6]],
            ['C', '302', 'salle', 3, 60, null, false, false, [0, 1, 6, 7]],
            ['C', 'AMPHI 1', 'amphi', 0, 150, null, true, true, [0, 4, 2]],
            ['C', 'AMPHI 2', 'amphi', 0, 200, null, true, true, [0, 4, 2, 7]],
            ['D', '101', 'salle', 0, 40, 2, true, false, [0, 1]],
            ['D', '102', 'salle', 0, 60, 2, true, false, [0, 1, 2]],
            ['D', '201', 'salle', 2, 80, 2, false, false, [0, 2, 7]],
            ['D', '202', 'reunion', 2, 15, 2, false, false, [5, 7]],
            ['D', '301', 'salle', 3, 120, 3, false, true, [0, 4, 2]],
        ];

        foreach ($liste as [$bat, $num, $type, $etage, $cap, $d, $pmr, $valid, $equip]) {
            Salle::firstOrCreate(
                ['batiment' => $bat, 'numero' => $num],
                [
                    'type' => $type, 'etage' => $etage, 'capacite' => $cap,
                    'departement_id' => $dep($d), 'accessible_pmr' => $pmr,
                    'validation_requise' => $valid, 'equipements' => $eq(...$equip),
                ]
            );
        }

        // Une salle hors service, pour tester le filtre « active »
        Salle::firstOrCreate(['batiment' => 'D', 'numero' => '999'], [
            'type' => 'salle', 'etage' => 0, 'capacite' => 50, 'active' => false,
            'departement_id' => null, 'accessible_pmr' => false,
            'validation_requise' => false, 'equipements' => $eq(1),
        ]);
    }

    // ---------------------------------------------------------------
    //  Réservations : historique, planning du jour, agenda à venir, demandes à valider
    // ---------------------------------------------------------------
    private function reservations(): void
    {
        $deja = Reservation::whereHas('user', fn ($q) => $q->where('email', 'like', 'resp.%@salleo.test'))->exists();
        if ($deja) {
            $this->command?->warn('Réservations de test déjà présentes : étape ignorée.');

            return;
        }

        $responsables = User::where('role', User::ROLE_RESPONSABLE)
            ->when($this->aStatut, fn ($q) => $q->where('statut_compte', 'approuve'))
            ->whereNotNull('effectif')->orderBy('id')->get();
        $salles = Salle::active()->orderBy('id')->get();

        // 1. Trois semaines d'historique et deux semaines à venir
        foreach ($responsables as $resp) {
            for ($k = 0; $k < 8; $k++) {
                $this->reserver($resp, $salles, $this->jourOuvre(mt_rand(-21, 14)),
                    mt_rand(8, 16), mt_rand(1, 3));
            }
        }

        // 2. Un planning du jour bien rempli (dashboard admin / chef)
        foreach ($responsables->take(12)->values() as $i => $resp) {
            $this->reserver($resp, $salles, today(), 8 + ($i % 5) * 2, 2, Reservation::CONFIRMEE, false);
        }

        // 3. Des demandes en attente sur les salles à validation (écran « Demandes »)
        foreach ($salles->where('validation_requise', true) as $salle) {
            $eligibles = $responsables->filter(fn ($r) => $r->effectif <= $salle->capacite)->values();
            if ($eligibles->isEmpty()) {
                continue;
            }
            for ($k = 0; $k < 2; $k++) {
                $this->reserver($eligibles[mt_rand(0, $eligibles->count() - 1)], collect([$salle]),
                    $this->jourOuvre(mt_rand(1, 10)), mt_rand(8, 16), 2, Reservation::EN_ATTENTE);
            }
        }
    }

    private function reserver(User $resp, Collection $salles, Carbon $jour, int $heure, int $duree,
                              ?string $statutImpose = null, ?bool $validation = null): bool
    {
        $debut = sprintf('%02d:00:00', $heure);
        $fin = sprintf('%02d:00:00', min(19, $heure + $duree));
        if ($fin <= $debut) {
            return false;
        }

        $date = $jour->toDateString();
        $passe = $jour->lt(today());
        $effectif = (int) $resp->effectif;

        // Une classe ne peut pas être dans deux salles en même temps
        if ($this->occupe('user_id', $resp->id, $date, $debut, $fin)) {
            return false;
        }

        // Salles assez grandes, les mieux adaptées d'abord (avec un peu de hasard)
        $candidates = $salles
            ->filter(fn (Salle $s) => $s->capacite >= $effectif)
            ->when($validation !== null,
                fn (Collection $c) => $c->filter(fn (Salle $s) => $s->validation_requise === $validation))
            ->sortBy(fn (Salle $s) => $s->capacite + mt_rand(0, 60))
            ->values();

        foreach ($candidates as $salle) {
            if ($this->occupe('salle_id', $salle->id, $date, $debut, $fin)) {
                continue;
            }

            $statut = $statutImpose ?? $this->statutPour($salle, $passe);
            $traitee = $salle->validation_requise
                && in_array($statut, [Reservation::CONFIRMEE, Reservation::HONOREE, Reservation::REFUSEE]);
            $validateur = $this->chefs[$salle->departement_id] ?? $this->admin;

            Reservation::create([
                'user_id' => $resp->id,
                'salle_id' => $salle->id,
                'date' => $date,
                'heure_debut' => $debut,
                'heure_fin' => $fin,
                'effectif' => max(1, $effectif - mt_rand(0, 4)),
                'motif' => $this->tirer(['cours' => 50, 'revision' => 20, 'reunion' => 15,
                                         'association' => 10, 'autre' => 5]),
                'statut' => $statut,
                'motif_refus' => $statut === Reservation::REFUSEE
                    ? self::REFUS[mt_rand(0, count(self::REFUS) - 1)] : null,
                'traitee_par' => $traitee ? $validateur->id : null,
                'traitee_le' => $traitee ? ($passe ? $jour->copy()->subDay()->setTime(16, 0) : now()) : null,
            ]);

            return true;
        }

        return false;
    }

    private function statutPour(Salle $salle, bool $passe): string
    {
        if ($passe) {
            return $this->tirer([Reservation::HONOREE => 75, Reservation::ANNULEE => 15, Reservation::EXPIREE => 10]);
        }
        if ($salle->validation_requise) {
            return $this->tirer([Reservation::EN_ATTENTE => 55, Reservation::CONFIRMEE => 25, Reservation::REFUSEE => 20]);
        }

        return $this->tirer([Reservation::CONFIRMEE => 85, Reservation::ANNULEE => 15]);
    }

    // La salle (ou la classe) a-t-elle déjà quelque chose sur ce créneau ?
    private function occupe(string $colonne, int $id, string $date, string $debut, string $fin): bool
    {
        return Reservation::where($colonne, $id)
            ->whereDate('date', $date)
            ->whereIn('statut', [Reservation::EN_ATTENTE, Reservation::CONFIRMEE, Reservation::HONOREE])
            ->where('heure_debut', '<', $fin)
            ->where('heure_fin', '>', $debut)
            ->exists();
    }

    // Tirage pondéré : ['cle' => poids, ...]
    private function tirer(array $poids): string
    {
        $t = mt_rand(1, array_sum($poids));
        foreach ($poids as $cle => $p) {
            if (($t -= $p) <= 0) {
                return (string) $cle;
            }
        }

        return (string) array_key_first($poids);
    }

    // Du lundi au vendredi uniquement
    private function jourOuvre(int $decalage): Carbon
    {
        $jour = today()->addDays($decalage);
        while ($jour->isWeekend()) {
            $jour->addDay();
        }

        return $jour;
    }

    private function resume(): void
    {
        $c = $this->command;
        if (! $c) {
            return;
        }

        $c->info('Données de test prêtes (mot de passe de tous les comptes : password).');
        $c->table(['Élément', 'Nombre'], [
            ['Départements', Departement::count()],
            ['Chefs de département', User::where('role', User::ROLE_CHEF)->count()],
            ['Responsables de classe', User::where('role', User::ROLE_RESPONSABLE)->count()],
            ['Salles', Salle::count()],
            ['Réservations', Reservation::count()],
        ]);
        $c->table(['Statut', 'Réservations'],
            Reservation::selectRaw('statut, count(*) as n')->groupBy('statut')->get()
                ->map(fn ($r) => [$r->statut, $r->n])->all());
    }
}