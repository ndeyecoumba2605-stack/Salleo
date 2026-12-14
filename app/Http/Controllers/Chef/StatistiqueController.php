<?php

namespace App\Http\Controllers\Chef;

use App\Services\StatistiqueService;
use Illuminate\Http\Request;

class StatistiqueController extends ChefController
{
    public function index(Request $request, StatistiqueService $stats)
    {
        $dep = $this->departement();
        $du = $request->query('du', now()->subDays(30)->toDateString());
        $au = $request->query('au', now()->toDateString());

        return view('statistiques', [
            'du' => $du,
            'au' => $au,
            'stats' => $stats->calculer($du, $au, $dep),
            'departement' => $dep,
            'action' => route('chef.statistiques'),
        ]);
    }
}
