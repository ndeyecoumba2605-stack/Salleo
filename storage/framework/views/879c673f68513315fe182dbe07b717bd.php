<?php
    $jour = \Illuminate\Support\Carbon::parse($criteres['date'])->translatedFormat('l j F Y');
    $creneau = $criteres['heure_debut'].' – '.$criteres['heure_fin'];
    $estChef = auth()->user()->isChefDepartement();
?>

<?php if($resultat['salles']->isEmpty()): ?>
    <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'building','title' => 'Aucune salle disponible sur ce créneau','text' => ucfirst($jour).' · '.$creneau.' · '.$criteres['effectif'].' personnes']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'building','title' => 'Aucune salle disponible sur ce créneau','text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(ucfirst($jour).' · '.$creneau.' · '.$criteres['effectif'].' personnes')]); ?>
        <?php if($alt = $resultat['alternative']): ?>
            <div class="mx-auto max-w-md rounded-2xl bg-brand-50 p-5 text-left ring-1 ring-brand-200">
                <p class="eyebrow">Suggestion alternative</p>
                <p class="mt-2 text-sm text-slate-700">
                    <?php if($alt['type'] === 'autre_batiment'): ?>
                        La salle <strong><?php echo e($alt['salle']->nom_complet); ?></strong> (autre bâtiment) est libre sur le même créneau.
                    <?php else: ?>
                        La salle <strong><?php echo e($alt['salle']->nom_complet); ?></strong> est libre de <strong><?php echo e($alt['debut']); ?> à <?php echo e($alt['fin']); ?></strong>.
                    <?php endif; ?>
                </p>
                <div class="mt-4">
                    <?php echo $__env->make('responsable._reserver', ['salle' => $alt['salle'], 'debut' => $alt['debut'], 'fin' => $alt['fin']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        <?php else: ?>
            <p class="text-sm text-slate-500">Essayez un autre jour, un autre créneau ou moins de critères.</p>
        <?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php else: ?>
    <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
        <div>
            <h2 class="text-xl font-extrabold tracking-tight"><?php echo e($resultat['salles']->count()); ?> salle<?php echo e($resultat['salles']->count() > 1 ? 's' : ''); ?> disponible<?php echo e($resultat['salles']->count() > 1 ? 's' : ''); ?></h2>
            <p class="text-sm text-slate-500"><?php echo e(ucfirst($jour)); ?> · <?php echo e($creneau); ?> · <?php echo e($criteres['effectif']); ?> personnes</p>
        </div>
    </div>

    <div class="space-y-3">
        <?php $__currentLoopData = $resultat['salles']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $reco = $resultat['recommandee']?->is($salle);
                $taux = min(100, round($criteres['effectif'] / $salle->capacite * 100));
                $validation = $salle->validation_requise && ! $estChef;
            ?>
            <article class="card flex flex-col gap-5 p-5 sm:flex-row sm:items-center <?php echo e($reco ? 'ring-2 ring-accent-500 shadow-pop' : ''); ?>">
                <span class="grid h-16 min-w-16 shrink-0 self-start place-items-center whitespace-nowrap rounded-2xl px-3 text-base font-extrabold <?php echo e($reco ? 'bg-gradient-to-br from-brand-600 to-accent-500 text-white' : 'bg-slate-100 text-navy-800'); ?>">
                    <?php echo e($salle->nom_complet); ?>

                </span>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-bold">Salle <?php echo e($salle->nom_complet); ?></h3>
                        <?php if($reco): ?><span class="badge-cyan"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'star','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'star','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Recommandée</span><?php endif; ?>
                        <?php if($validation): ?><span class="badge-amber">Sur validation</span><?php endif; ?>
                        <?php if($salle->accessible_pmr): ?><span class="badge-slate">♿ PMR</span><?php endif; ?>
                    </div>
                    <p class="mt-0.5 text-sm text-slate-500">
                        <?php echo e($salle->libelleType()); ?> · <?php echo e($salle->etage == 0 ? 'Rez-de-chaussée' : 'Étage '.$salle->etage); ?>

                        <?php if($salle->departement): ?> · <?php echo e($salle->departement->nom); ?><?php endif; ?>
                    </p>

                    <div class="mt-3 flex items-center gap-3">
                        <div class="h-2 w-40 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full <?php echo e($taux > 90 ? 'bg-amber-400' : 'bg-accent-500'); ?>" style="width: <?php echo e($taux); ?>%"></div>
                        </div>
                        <span class="text-xs font-medium text-slate-500"><?php echo e($criteres['effectif']); ?> / <?php echo e($salle->capacite); ?> places · <?php echo e($taux); ?> %</span>
                    </div>

                    <?php if($salle->equipements): ?>
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <?php $__currentLoopData = $salle->equipements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="badge-slate font-medium"><?php echo e($eq); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="sm:text-right">
                    <?php echo $__env->make('responsable._reserver', ['salle' => $salle, 'debut' => $criteres['heure_debut'], 'fin' => $criteres['heure_fin']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/responsable/_resultats.blade.php ENDPATH**/ ?>