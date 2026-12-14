<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatistiqueService;
use Illuminate\Http\Request;

class StatistiqueController extends Controller
{
    public function index(Request $request, StatistiqueService $stats)
    {
        $du = $request->query('du', now()->subDays(30)->toDateString());
        $au = $request->query('au', now()->toDateString());

        return view('statistiques', [
            'du' => $du,
            'au' => $au,
            'stats' => $stats->calculer($du, $au),
            'departement' => null,
            'action' => route('admin.statistiques'),
        ]);
    }
}
