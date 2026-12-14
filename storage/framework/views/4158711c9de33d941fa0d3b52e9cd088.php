
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['salles', 'date']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['salles', 'date']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $debutH = (int) explode(':', config('salleo.heure_ouverture'))[0];
    $finH = (int) explode(':', config('salleo.heure_fermeture'))[0];
    $total = ($finH - $debutH) * 60;
    $minutes = fn ($t) => ((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2) - $debutH * 60;
    $heures = range($debutH, $finH);
    $estAujourdhui = \Illuminate\Support\Carbon::parse($date)->isToday();
    $maintenant = now()->hour * 60 + now()->minute - $debutH * 60;
?>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <div class="min-w-[820px]">
            
            <div class="flex border-b border-slate-100 bg-slate-50">
                <div class="w-44 shrink-0 px-4 py-2.5 text-xs font-semibold uppercase tracking-wide text-slate-500">Salle</div>
                <div class="relative h-9 flex-1">
                    <?php $__currentLoopData = $heures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="absolute top-2.5 text-xs font-medium text-slate-400 <?php echo e($h === $debutH ? 'translate-x-1' : ($h === $finH ? '-translate-x-full pr-1' : '-translate-x-1/2')); ?>"
                              style="left: <?php echo e(($h - $debutH) * 60 / $total * 100); ?>%"><?php echo e($h); ?>h</span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex border-b border-slate-100 last:border-0">
                    <div class="w-44 shrink-0 px-4 py-3">
                        <p class="text-sm font-bold text-navy-800"><?php echo e($salle->nom_complet); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($salle->capacite); ?> places · <?php echo e($salle->libelleType()); ?></p>
                    </div>
                    <div class="tl-grid relative h-16 flex-1"
                         style="background-size: <?php echo e(60 / $total * 100); ?>% 100%">
                        <?php if($estAujourdhui && $maintenant > 0 && $maintenant < $total): ?>
                            <span class="absolute inset-y-0 z-10 w-px bg-rose-500" style="left: <?php echo e($maintenant / $total * 100); ?>%"></span>
                        <?php endif; ?>
                        <?php $__currentLoopData = $salle->reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $g = max(0, $minutes($r->heure_debut));
                                $d = min($total, $minutes($r->heure_fin));
                                $titre = substr($r->heure_debut, 0, 5).' - '.substr($r->heure_fin, 0, 5)
                                    .' · '.($r->user->nom_classe ?: $r->user->name)
                                    .' · '.$r->libelleMotif().' · '.$r->libelleStatut();
                            ?>
                            <?php if($d > $g): ?>
                                <div class="tl-block <?php echo e($r->statut === 'en_attente' ? 'tl-attente' : 'tl-confirmee'); ?>"
                                     style="left: <?php echo e($g / $total * 100); ?>%; width: <?php echo e(($d - $g) / $total * 100); ?>%"
                                     title="<?php echo e($titre); ?>">
                                    <span class="block truncate"><?php echo e($r->user->nom_classe ?: $r->user->name); ?></span>
                                    <span class="block truncate font-medium opacity-80"><?php echo e(substr($r->heure_debut, 0, 5)); ?>-<?php echo e(substr($r->heure_fin, 0, 5)); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="px-4 py-10 text-center text-sm text-slate-500">Aucune salle à afficher.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 border-t border-slate-100 bg-slate-50 px-4 py-2.5 text-xs text-slate-500">
        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-brand-600"></span>Confirmée</span>
        <span class="inline-flex items-center gap-1.5"><span class="tl-attente relative h-3 w-3 rounded"></span>En attente de validation</span>
        <?php if($estAujourdhui): ?><span class="inline-flex items-center gap-1.5"><span class="h-3 w-px bg-rose-500"></span>Maintenant</span><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/components/timeline.blade.php ENDPATH**/ ?>