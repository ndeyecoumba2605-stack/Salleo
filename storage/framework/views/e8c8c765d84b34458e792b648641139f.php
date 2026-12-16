<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Historique','eyebrow' => 'Réservation','subtitle' => 'Toutes vos réservations passées et à venir, avec leur statut.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php
        $filtres = ['' => 'Toutes', 'honoree' => 'Honorées', 'annulee' => 'Annulées', 'refusee' => 'Refusées', 'expiree' => 'Expirées', 'confirmee' => 'À venir'];
    ?>

    <div class="mb-5 flex flex-wrap gap-2">
        <?php $__currentLoopData = $filtres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('responsable.historique', $k ? ['statut' => $k] : [])); ?>"
               class="rounded-full border px-4 py-1.5 text-sm font-semibold transition <?php echo e((request('statut', '') === $k) ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-brand-300'); ?>"><?php echo e($l); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($reservations->isEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'archive','title' => 'Rien à afficher','text' => 'Aucune réservation ne correspond à ce filtre.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'archive','title' => 'Rien à afficher','text' => 'Aucune réservation ne correspond à ce filtre.']); ?>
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
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Date</th><th>Horaire</th><th>Salle</th><th>Objet</th><th>Statut</th></tr></thead>
                    <tbody>
                    <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="whitespace-nowrap font-semibold text-navy-800"><?php echo e($r->date->format('d/m/Y')); ?></td>
                            <td class="whitespace-nowrap"><?php echo e(substr($r->heure_debut, 0, 5)); ?> – <?php echo e(substr($r->heure_fin, 0, 5)); ?></td>
                            <td><?php echo e($r->salle->nom_complet); ?></td>
                            <td class="text-slate-500"><?php echo e($r->libelleMotif()); ?></td>
                            <td>
                                <?php if (isset($component)) { $__componentOriginal1b214cc9ad2f8b92b870d67792207199 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b214cc9ad2f8b92b870d67792207199 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge-statut','data' => ['reservation' => $r]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge-statut'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['reservation' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($r)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b214cc9ad2f8b92b870d67792207199)): ?>
<?php $attributes = $__attributesOriginal1b214cc9ad2f8b92b870d67792207199; ?>
<?php unset($__attributesOriginal1b214cc9ad2f8b92b870d67792207199); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b214cc9ad2f8b92b870d67792207199)): ?>
<?php $component = $__componentOriginal1b214cc9ad2f8b92b870d67792207199; ?>
<?php unset($__componentOriginal1b214cc9ad2f8b92b870d67792207199); ?>
<?php endif; ?>
                                <?php if($r->statut === 'refusee' && $r->motif_refus): ?>
                                    <p class="mt-1 max-w-xs text-xs text-slate-500">« <?php echo e($r->motif_refus); ?> »</p>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-5"><?php echo e($reservations->links()); ?></div>
    <?php endif; ?>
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
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/responsable/historique.blade.php ENDPATH**/ ?>