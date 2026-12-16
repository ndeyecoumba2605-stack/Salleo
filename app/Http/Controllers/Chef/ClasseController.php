<?php

namespace App\Http\Controllers\Chef;

use App\Models\Departement;
use App\Models\Reservation;
use App\Services\ExcelExport;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// Les responsables de classe (comptes approuvés) rattachés au département du chef
class ClasseController extends ChefController
{
    public function index(Request $request)
    {
        $dep = $this->departement();

        return view('chef.classes', [
            'departement' => $dep,
            'classes' => $this->requete($request, $dep)->get(),
        ]);
    }

    public function export(Request $request)
    {
        $dep = $this->departement();   // limité au département du chef connecté

        $lignes = $this->requete($request, $dep)->get()->map(fn ($c) => [
            $c->nom_classe ?? '',
            $c->name,
            $c->email,
            $c->effectif,
            $c->a_venir,
            $c->total,
        ]);

        return ExcelExport::telecharger(
            'responsables-'.Str::slug($dep->code ?: $dep->nom).'-'.now()->format('Y-m-d').'.xlsx',
            'Responsables',
            ['Classe', 'Responsable', 'E-mail', 'Effectif', 'Réservations à venir', 'Réservations effectuées'],
            $lignes
        );
    }

    private function requete(Request $request, Departement $dep)
    {
        return $dep->responsables()
            ->withCount([
                'reservations as a_venir' => fn ($q) => $q
                    ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                    ->where('date', '>=', now()->toDateString()),
                'reservations as total' => fn ($q) => $q
                    ->whereIn('statut', [Reservation::CONFIRMEE, Reservation::HONOREE]),
            ])
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$t}%")
                ->orWhere('nom_classe', 'like', "%{$t}%")))
            ->orderBy('nom_classe');
    }
}