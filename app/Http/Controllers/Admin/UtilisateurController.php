<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Services\ExcelExport;

// Gestion des comptes : c'est ici que l'administration crée les chefs de département
class UtilisateurController extends Controller
{
    private function requete(Request $request)
    {
        return User::with('departement')
            ->when($request->query('role'), fn ($q, $r) => $q->where('role', $r))
            ->when($request->query('statut'), fn ($q, $s) => $q->where('statut_compte', $s))
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$t}%")
                ->orWhere('email', 'like', "%{$t}%")
                ->orWhere('nom_classe', 'like', "%{$t}%")))
            ->orderBy('role')->orderBy('name');
    }
    public function index(Request $request)
    {
        return view('admin.utilisateurs.index', [
            'utilisateurs' => $this->requete($request)->paginate(15)->withQueryString(),
            'roles' => User::ROLES,
            'statuts' => User::STATUTS,
        ]);
    }

    public function export(Request $request)
    {
        $lignes = $this->requete($request)->get()->map(fn (User $u) => [
            $u->name,
            $u->email,
            $u->libelleRole(),
            $u->libelleStatut(),
            $u->departement?->nom ?? '',
            $u->nom_classe ?? '',
            $u->effectif,
            $u->hasVerifiedEmail() ? 'Oui' : 'Non',
            $u->created_at?->format('d/m/Y H:i') ?? '',
        ]);

        return ExcelExport::telecharger(
            'utilisateurs-salleo-'.now()->format('Y-m-d').'.xlsx',
            'Utilisateurs',
            ['Nom', 'E-mail', 'Rôle', 'Statut', 'Département', 'Classe', 'Effectif', 'E-mail vérifié', 'Inscrit le'],
            $lignes
        );
    }

    public function create()
    {
        return view('admin.utilisateurs.form', [
            'utilisateur' => new User(['role' => User::ROLE_CHEF]),
            'departements' => Departement::orderBy('nom')->get(),
            'roles' => User::ROLES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->valider($request);
        $data['password'] = $request->validate([
            'password' => ['required', Password::defaults()],
        ])['password'];

        // Compte créé par l'administration : e-mail considéré comme vérifié, compte actif d'emblée
        (new User($data))->forceFill([
            'email_verified_at' => now(),
            'statut_compte' => User::STATUT_APPROUVE,
        ])->save();

        return redirect()->route('admin.utilisateurs.index')
            ->with('status', 'Compte créé.');
    }

    public function edit(User $utilisateur)
    {
        return view('admin.utilisateurs.form', [
            'utilisateur' => $utilisateur,
            'departements' => Departement::orderBy('nom')->get(),
            'roles' => User::ROLES,
        ]);
    }

    public function update(Request $request, User $utilisateur)
    {
        $data = $this->valider($request, $utilisateur);

        // On ne retire pas son propre rôle d'administrateur par erreur
        if ($utilisateur->is($request->user()) && $data['role'] !== User::ROLE_ADMIN) {
            return back()->withInput()->with('error',
                'Vous ne pouvez pas retirer votre propre rôle administrateur.');
        }

        if ($request->filled('password')) {
            $data['password'] = $request->validate([
                'password' => [Password::defaults()],
            ])['password'];
        }

        $utilisateur->update($data);

        return redirect()->route('admin.utilisateurs.index')
            ->with('status', 'Compte modifié.');
    }

    public function destroy(Request $request, User $utilisateur)
    {
        if ($utilisateur->is($request->user())) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte ici.');
        }

        $utilisateur->delete();

        return back()->with('status', 'Compte supprimé.');
    }

    private function valider(Request $request, ?User $utilisateur = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'lowercase', 'max:255',
                Rule::unique('users', 'email')->ignore($utilisateur?->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'departement_id' => [
                Rule::requiredIf(in_array($request->input('role'),
                    [User::ROLE_CHEF], true)),
                'nullable', 'integer', 'exists:departements,id',
            ],
            'nom_classe' => ['nullable', 'string', 'max:100'],
            'effectif' => ['nullable', 'integer', 'min:1', 'max:500'],
        ], [
            'departement_id.required' => 'Un chef de département doit être rattaché à un département.',
        ]);

        // Un seul chef par département : évite deux validateurs en conflit
        if ($data['role'] === User::ROLE_CHEF) {
            $existe = User::where('role', User::ROLE_CHEF)
                ->where('statut_compte', User::STATUT_APPROUVE)
                ->where('departement_id', $data['departement_id'])
                ->when($utilisateur, fn ($q) => $q->whereKeyNot($utilisateur->id))
                ->exists();
            if ($existe) {
                abort(back()->withInput()->withErrors([
                    'departement_id' => 'Ce département a déjà un chef de département.',
                ]));
            }
        }

        return $data;
    }
}
