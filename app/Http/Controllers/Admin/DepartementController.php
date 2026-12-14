<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartementController extends Controller
{
    public function index()
    {
        $departements = Departement::withCount(['salles', 'responsables', 'chefs'])
            ->with('chefs')->orderBy('nom')->get();

        return view('admin.departements.index', compact('departements'));
    }

    public function create()
    {
        return view('admin.departements.form', ['departement' => new Departement]);
    }

    public function store(Request $request)
    {
        Departement::create($this->valider($request));

        return redirect()->route('admin.departements.index')
            ->with('status', 'Département créé.');
    }

    public function edit(Departement $departement)
    {
        return view('admin.departements.form', compact('departement'));
    }

    public function update(Request $request, Departement $departement)
    {
        $departement->update($this->valider($request, $departement));

        return redirect()->route('admin.departements.index')
            ->with('status', 'Département modifié.');
    }

    public function destroy(Departement $departement)
    {
        // Les utilisateurs et salles sont simplement détachés (nullOnDelete)
        $departement->delete();

        return back()->with('status', 'Département supprimé.');
    }

    private function valider(Request $request, ?Departement $departement = null): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:120',
                Rule::unique('departements', 'nom')->ignore($departement?->id)],
            'code' => ['required', 'string', 'max:10', 'alpha_dash',
                Rule::unique('departements', 'code')->ignore($departement?->id)],
        ]);
    }
}
