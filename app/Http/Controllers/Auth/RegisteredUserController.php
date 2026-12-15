<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register', [
            'departements' => Departement::orderBy('nom')->get(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * Deux types de comptes peuvent s'inscrire (jamais l'administration) :
     *  - responsable de classe : approuvé par le chef de son département ;
     *  - chef de département  : approuvé par l'administration.
     * Dans les deux cas l'adresse e-mail doit aussi être vérifiée.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role', User::ROLE_RESPONSABLE);
        $estResponsable = $role === User::ROLE_RESPONSABLE;
        $estChef = $role === User::ROLE_CHEF;

        $request->validate([
            'role' => ['nullable', Rule::in([User::ROLE_RESPONSABLE, User::ROLE_CHEF])],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255',
                        'unique:'.User::class],
            'nom_classe' => [Rule::requiredIf($estResponsable), 'nullable', 'string', 'max:100'],
            'effectif' => [Rule::requiredIf($estResponsable), 'nullable', 'integer', 'min:1', 'max:500'],
            'departement_id' => [Rule::requiredIf($estChef || Departement::exists()),
                                 'nullable', 'integer', 'exists:departements,id'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'nom_classe.required' => 'Indiquez le nom de votre classe.',
            'effectif.required' => "Indiquez l'effectif de votre classe.",
            'departement_id.required' => 'Choisissez un département.',
        ]);

        // Un seul chef actif par département
        if ($estChef) {
            $dejaUnChef = User::where('role', User::ROLE_CHEF)
                ->where('statut_compte', User::STATUT_APPROUVE)
                ->where('departement_id', $request->departement_id)
                ->exists();

            if ($dejaUnChef) {
                throw ValidationException::withMessages([
                    'departement_id' => 'Ce département a déjà un chef de département. Contactez l\'administration.',
                ]);
            }
        }

        $user = new User([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $estChef ? User::ROLE_CHEF : User::ROLE_RESPONSABLE,   // jamais admin
            'nom_classe' => $estResponsable ? $request->nom_classe : null,
            'effectif' => $estResponsable ? $request->effectif : null,
            'departement_id' => $request->departement_id,
            'password' => $request->password,
        ]);
        $user->forceFill(['statut_compte' => User::STATUT_EN_ATTENTE])->save();

        // Envoie l'e-mail de vérification
        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
