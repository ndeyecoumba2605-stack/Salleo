@php
    $debut = (int) explode(':', config('salleo.heure_ouverture'))[0];
    $fin = (int) explode(':', config('salleo.heure_fermeture'))[0];
    $nb = ($fin - $debut) * 2;                       // une colonne = 30 min
    $pos = fn ($t) => (((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2) - $debut * 60) / 30;
    $nbResas = $salles->sum(fn ($s) => $s->reservations->count());
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 28px 30px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1e293b; }
    h1 { font-size: 16px; margin: 0; color: #142d4e; }
    .sub { color: #64748b; margin: 2px 0 12px; }
    table { border-collapse: collapse; width: 100%; }
    .grille { table-layout: fixed; }
    .grille th, .grille td { border: 1px solid #e2e8f0; height: 24px; padding: 0; }
    .grille th { background: #f1f5f9; font-size: 8px; color: #475569; }
    .salle { width: 95px; padding: 3px 5px; text-align: left; background: #f8fafc; }
    .occ { padding: 2px 3px; font-size: 7px; color: #fff; background: #1e4d8c; }
    .att { background: #fcd34d; color: #78350f; }
    .liste { margin-top: 16px; }
    .liste th { background: #142d4e; color: #fff; text-align: left; padding: 5px 6px; font-size: 8px; }
    .liste td { border-bottom: 1px solid #e2e8f0; padding: 4px 6px; }
    .legende span { display: inline-block; width: 9px; height: 9px; margin: 0 3px 0 10px; }
</style>
</head>
<body>
    <h1>SALLEO · Planning des salles</h1>
    <p class="sub">
        {{ ucfirst(\Illuminate\Support\Carbon::parse($date)->translatedFormat('l j F Y')) }}
        @if ($batiment) · Bâtiment {{ $batiment }} @endif
        · {{ $salles->count() }} salle(s) · {{ $nbResas }} réservation(s)
        · Édité le {{ now()->format('d/m/Y à H:i') }}
    </p>

    <table class="grille">
        <thead>
            <tr>
                <th class="salle">Salle</th>
                @for ($h = $debut; $h < $fin; $h++)<th colspan="2">{{ $h }}h</th>@endfor
            </tr>
        </thead>
        <tbody>
        @forelse ($salles as $salle)
            @php
                $cellules = []; $i = 0;
                foreach ($salle->reservations->sortBy('heure_debut') as $r) {
                    $g = max($i, (int) floor($pos($r->heure_debut)));
                    $d = min($nb, (int) ceil($pos($r->heure_fin)));
                    if ($d <= $g) continue;
                    if ($g > $i) $cellules[] = [null, $g - $i];
                    $cellules[] = [$r, $d - $g];
                    $i = $d;
                }
                if ($i < $nb) $cellules[] = [null, $nb - $i];
            @endphp
            <tr>
                <td class="salle"><strong>{{ $salle->nom_complet }}</strong><br>{{ $salle->capacite }} places</td>
                @foreach ($cellules as [$r, $span])
                    @if ($r)
                        <td colspan="{{ $span }}" class="occ {{ $r->statut === 'en_attente' ? 'att' : '' }}">
                            {{ \Illuminate\Support\Str::limit($r->user->nom_classe ?: $r->user->name, $span * 7, '…') }}
                        </td>
                    @else
                        <td colspan="{{ $span }}"></td>
                    @endif
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ $nb + 1 }}" style="padding:14px;text-align:center">Aucune salle à afficher.</td></tr>
        @endforelse
        </tbody>
    </table>

    <p class="legende">
        <span style="background:#1e4d8c"></span>Confirmée
        <span style="background:#fcd34d"></span>En attente de validation
    </p>

    @if ($nbResas)
        <table class="liste">
            <thead><tr><th>Salle</th><th>Horaire</th><th>Classe</th><th>Responsable</th><th>Motif</th><th>Statut</th></tr></thead>
            <tbody>
            @foreach ($salles as $salle)
                @foreach ($salle->reservations as $r)
                    <tr>
                        <td>{{ $salle->nom_complet }}</td>
                        <td>{{ substr($r->heure_debut, 0, 5) }} - {{ substr($r->heure_fin, 0, 5) }}</td>
                        <td>{{ $r->user->nom_classe ?: '—' }}</td>
                        <td>{{ $r->user->name }}</td>
                        <td>{{ $r->libelleMotif() }}</td>
                        <td>{{ $r->libelleStatut() }}</td>
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>