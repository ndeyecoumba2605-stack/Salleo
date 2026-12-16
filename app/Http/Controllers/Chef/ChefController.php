<?php

namespace App\Http\Controllers\Chef;

use App\Http\Controllers\Controller;
use App\Models\Departement;

abstract class ChefController extends Controller
{
    // Le département dont le chef connecté a la charge
    protected function departement(): Departement
    {
        $dep = auth()->user()->departement;

        abort_unless($dep, 403,
            "Votre compte n'est rattaché à aucun département. Contactez l'administration.");

        return $dep;
    }
}
