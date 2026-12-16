<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SalleRequest;
use App\Models\Departement;
use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index(Request $request)
    {
        $salles = Salle::with('departement')
            ->withCount(['reservations as a_venir' => fn ($q) => $q
                ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                ->where('date', '>=', now()->toDateString())])
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('batiment', 'like', "%{$term}%")
                ->orWhere('numero', 'like', "%{$term}%")))
            ->when($request->query('batiment'), fn ($q, $b) => $q->where('batiment', $b))
            ->orderBy('batiment')->orderBy('numero')
            ->paginate(12)->withQueryString();

        return view('admin.salles.index', [
            'salles' => $salles,
            'batiments' => Salle::distinct()->orderBy('batiment')->pluck('batiment'),
        ]);
    }

    public function create()
    {
        return view('admin.salles.create', [
            'salle' => new Salle(['active' => true, 'type' => 'salle', 'etage' => 0]),
            'departements' => Departement::orderBy('nom')->get(),
        ]);
    }

    public function store(SalleRequest $request)
    {
        Salle::create($this->donnees($request));

        return redirect()->route('admin.salles.index')->with('status', 'Salle ajoutée.');
    }

    public function edit(Salle $salle)
    {
        return view('admin.salles.edit', [
            'salle' => $salle,
            'departements' => Departement::orderBy('nom')->get(),
        ]);
    }

    public function update(SalleRequest $request, Salle $salle)
    {
        $data = $this->donnees($request);

        // On ne désactive pas une salle qui a encore des réservations à venir
        if (! $data['active'] && $salle->reservations()
            ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
            ->where('date', '>=', now()->toDateString())->exists()) {
            return back()
                ->withErrors(['active' => 'Cette salle a des réservations à venir : annulez-les avant de la désactiver.'])
                ->withInput();
        }

        $salle->update($data);

        return redirect()->route('admin.salles.index')->with('status', 'Salle modifiée.');
    }

    public function destroy(Salle $salle)
    {
        if ($salle->reservations()->exists()) {
            $salle->update(['active' => false]);

            return back()->with('status', 'Salle désactivée : elle a un historique de réservations.');
        }

        $salle->delete();

        return back()->with('status', 'Salle supprimée.');
    }

    private function donnees(SalleRequest $request): array
    {
        return [
            ...$request->validated(),
            'equipements' => $request->input('equipements', []),
            'active' => $request->boolean('active', ! $request->routeIs('admin.salles.update')),
            'validation_requise' => $request->boolean('validation_requise'),
            'accessible_pmr' => $request->boolean('accessible_pmr'),
        ];
    }
}
