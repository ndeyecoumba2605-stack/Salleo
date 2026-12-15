<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\DecisionInscriptionNotification;
use Illuminate\Http\Request;
use Throwable;

// Approbation des inscriptions : partagée entre l'administration
// (chefs de département) et les chefs de département (responsables de classe).
class InscriptionController extends Controller
{
    public function index(Request $request)
    {
        $inscriptions = User::inscriptionsAValiderPar($request->user())
            ->with('departement')
            ->orderBy('created_at')
            ->get();

        return view('gestion.inscriptions', [
            'inscriptions' => $inscriptions,
            'prefixe' => $request->user()->isAdmin() ? 'admin' : 'chef',
        ]);
    }

    public function approuver(Request $request, User $utilisateur)
    {
        $this->autoriser($request, $utilisateur);

        if ($utilisateur->isChefDepartement()) {
            $dejaUnChef = User::where('role', User::ROLE_CHEF)
                ->where('statut_compte', User::STATUT_APPROUVE)
                ->where('departement_id', $utilisateur->departement_id)
                ->exists();

            if ($dejaUnChef) {
                return back()->with('error', 'Ce département a déjà un chef de département actif.');
            }
        }

        $utilisateur->forceFill([
            'statut_compte' => User::STATUT_APPROUVE,
            'valide_par' => $request->user()->id,
            'valide_le' => now(),
            'motif_refus_compte' => null,
        ])->save();

        $this->prevenir($utilisateur, new DecisionInscriptionNotification(true));

        return back()->with('status', 'Compte approuvé : '.$utilisateur->name.' peut se connecter.');
    }

    public function refuser(Request $request, User $utilisateur)
    {
        $this->autoriser($request, $utilisateur);

        $data = $request->validate(['motif_refus' => ['nullable', 'string', 'max:300']]);

        $utilisateur->forceFill([
            'statut_compte' => User::STATUT_REFUSE,
            'valide_par' => $request->user()->id,
            'valide_le' => now(),
            'motif_refus_compte' => $data['motif_refus'] ?? null,
        ])->save();

        $this->prevenir($utilisateur,
            new DecisionInscriptionNotification(false, $data['motif_refus'] ?? null));

        return back()->with('status', 'Inscription refusée.');
    }

    // On ne peut décider que des inscriptions qui nous concernent
    private function autoriser(Request $request, User $utilisateur): void
    {
        abort_unless(
            User::inscriptionsAValiderPar($request->user())->whereKey($utilisateur->getKey())->exists(),
            403
        );
    }

    private function prevenir(User $utilisateur, DecisionInscriptionNotification $notification): void
    {
        try {
            $utilisateur->notify($notification);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
