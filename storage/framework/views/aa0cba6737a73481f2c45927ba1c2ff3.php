<?php
    $max = fn ($c, $k = 'total') => max(1, (int) collect($c)->max($k));
    $statutsLib = ['confirmee' => 'Confirmées', 'honoree' => 'Honorées', 'en_attente' => 'En attente', 'annulee' => 'Annulées', 'refusee' => 'Refusées', 'expiree' => 'Expirées'];
    $statutsCol = ['confirmee' => 'bg-emerald-500', 'honoree' => 'bg-brand-600', 'en_attente' => 'bg-amber-400', 'annulee' => 'bg-slate-400', 'refusee' => 'bg-rose-500', 'expiree' => 'bg-slate-300'];
    $totalStatuts = max(1, $stats['parStatut']->sum());
?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Statistiques','eyebrow' => $departement ? 'Département '.$departement->nom : 'Administration','subtitle' => 'Indicateurs d\'usage des salles sur la période choisie.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <form method="GET" action="<?php echo e($action); ?>" class="mb-6 flex flex-wrap items-end gap-3">
        <div><label class="label" for="du">Du</label><input id="du" type="date" name="du" value="<?php echo e($du); ?>" class="input"></div>
        <div><label class="label" for="au">Au</label><input id="au" type="date" name="au" value="<?php echo e($au); ?>" class="input"></div>
        <button class="btn-primary">Afficher</button>
    </form>

    
    <div class="grid gap-4 lg:grid-cols-4">
        <div class="card card-pad lg:col-span-2">
            <p class="text-sm font-medium text-slate-500">Taux d'occupation des salles</p>
            <p class="mt-1 text-5xl font-extrabold tracking-tight text-brand-600"><?php echo e($stats['taux']); ?><span class="text-2xl text-slate-400"> %</span></p>
            <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-gradient-to-r from-brand-600 to-accent-500" style="width: <?php echo e(min($stats['taux'], 100)); ?>%"></div>
            </div>
            <p class="mt-2 text-xs text-slate-400">Sur <?php echo e($stats['nbSalles']); ?> salle<?php echo e($stats['nbSalles'] > 1 ? 's' : ''); ?> active<?php echo e($stats['nbSalles'] > 1 ? 's' : ''); ?>, de <?php echo e(config('salleo.heure_ouverture')); ?> à <?php echo e(config('salleo.heure_fermeture')); ?>.</p>
        </div>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Réservations effectives','value' => $stats['totalReservations'],'icon' => 'calendar','tone' => 'cyan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Réservations effectives','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['totalReservations']),'icon' => 'calendar','tone' => 'cyan']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Heures réservées','value' => $stats['heuresReservees'].' h','icon' => 'clock','tone' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Heures réservées','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['heuresReservees'].' h'),'icon' => 'clock','tone' => 'green']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <?php $__currentLoopData = [
            ['Salles les plus demandées', $stats['topSalles'], fn ($s) => $s->nom_complet, fn ($s) => $s->total, 'bg-brand-600'],
            ['Classes les plus actives', $stats['topClasses'], fn ($c) => $c->classe, fn ($c) => $c->total, 'bg-accent-500'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$titre, $lignes, $nom, $val, $couleur]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $m = max(1, (int) $lignes->map($val)->max()); ?>
            <div class="card card-pad">
                <h3 class="font-bold"><?php echo e($titre); ?></h3>
                <div class="mt-4 space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div>
                            <div class="mb-1 flex justify-between text-sm"><span class="font-medium"><?php echo e($nom($l)); ?></span><span class="font-bold text-navy-800"><?php echo e($val($l)); ?></span></div>
                            <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full <?php echo e($couleur); ?>" style="width: <?php echo e($val($l) / $m * 100); ?>%"></div></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-slate-400">Pas encore de données sur cette période.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="card card-pad">
            <h3 class="font-bold">Créneaux les plus chargés</h3>
            <?php $m = $max($stats['topCreneaux']); ?>
            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $stats['topCreneaux']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div>
                        <div class="mb-1 flex justify-between text-sm"><span class="font-medium">À partir de <?php echo e(substr($c->heure_debut, 0, 5)); ?></span><span class="font-bold text-navy-800"><?php echo e($c->total); ?></span></div>
                        <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-emerald-500" style="width: <?php echo e($c->total / $m * 100); ?>%"></div></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-400">Pas encore de données sur cette période.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card card-pad">
            <h3 class="font-bold">Objet des réservations</h3>
            <div class="mt-4 space-y-3">
                <?php $mm = max(1, (int) $stats['parMotif']->max()); ?>
                <?php $__empty_1 = true; $__currentLoopData = $stats['parMotif']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div>
                        <div class="mb-1 flex justify-between text-sm"><span class="font-medium"><?php echo e(\App\Models\Reservation::MOTIFS[$k] ?? $k); ?></span><span class="font-bold text-navy-800"><?php echo e($n); ?></span></div>
                        <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-amber-400" style="width: <?php echo e($n / $mm * 100); ?>%"></div></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-400">Pas encore de données sur cette période.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="card card-pad mt-6">
        <h3 class="font-bold">Devenir des demandes</h3>
        <?php if($stats['parStatut']->isEmpty()): ?>
            <p class="mt-3 text-sm text-slate-400">Pas encore de données sur cette période.</p>
        <?php else: ?>
            <div class="mt-4 flex h-4 overflow-hidden rounded-full bg-slate-100">
                <?php $__currentLoopData = $statutsLib; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($n = $stats['parStatut'][$k] ?? 0): ?>
                        <div class="<?php echo e($statutsCol[$k]); ?>" style="width: <?php echo e($n / $totalStatuts * 100); ?>%" title="<?php echo e($l); ?> : <?php echo e($n); ?>"></div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <?php $__currentLoopData = $statutsLib; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($n = $stats['parStatut'][$k] ?? 0): ?>
                        <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded <?php echo e($statutsCol[$k]); ?>"></span><?php echo e($l); ?> <strong class="text-navy-800"><?php echo e($n); ?></strong></span>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/statistiques.blade.php ENDPATH**/ ?>