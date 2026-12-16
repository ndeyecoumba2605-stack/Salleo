<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Salle;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ExportController extends Controller
{
    // Même filtres (date, bâtiment) que le planning du tableau de bord
    public function planningPdf(Request $request)
    {
        $data = $request->validate([
            'date' => ['nullable', 'date'],
            'batiment' => ['nullable', 'string', 'max:20'],
        ]);
        $date = Carbon::parse($data['date'] ?? now())->toDateString();
        $batiment = $data['batiment'] ?? null;

        $salles = Salle::active()
            ->when($batiment, fn ($q) => $q->where('batiment', $batiment))
            ->with(['reservations' => fn ($q) => $q
                ->whereDate('date', $date)
                ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                ->with('user')
                ->orderBy('heure_debut')])
            ->orderBy('batiment')->orderBy('numero')
            ->get();

        $html = view('exports.planning-pdf', compact('salles', 'date', 'batiment'))->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');   // gère les accents
        $options->set('isRemoteEnabled', false);

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="planning-'.$date.'.pdf"',
        ]);
    }
}