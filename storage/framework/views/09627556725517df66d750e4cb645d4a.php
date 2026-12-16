<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Réservations','eyebrow' => $prefixe === 'admin' ? 'Administration' : 'Chef de département','subtitle' => $prefixe === 'admin' ? 'Toutes les réservations de l\'université.' : 'Réservations de vos classes et sur les salles de votre département.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('actions', null, []); ?> 
        <a href="<?php echo e(route($prefixe.'.reservations.export', request()->query())); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Exporter en CSV</a>
     <?php $__env->endSlot(); ?>

    <form method="GET" class="card card-pad mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label class="label" for="q">Classe ou responsable</label>
            <input id="q" name="q" value="<?php echo e(request('q')); ?>" class="input" placeholder="Rechercher…">
        </div>
        <div>
            <label class="label" for="statut">Statut</label>
            <select id="statut" name="statut" class="input">
                <option value="">Tous</option>
                <?php $__currentLoopData = ['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'honoree' => 'Honorée', 'annulee' => 'Annulée', 'refusee' => 'Refusée', 'expiree' => 'Expirée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('statut') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="label" for="salle">Salle</label>
            <select id="salle" name="salle" class="input">
                <option value="">Toutes</option>
                <?php $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->id); ?>" <?php if(request('salle') == $s->id): echo 'selected'; endif; ?>><?php echo e($s->nom_complet); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div><label class="label" for="du">Du</label><input id="du" type="date" name="du" value="<?php echo e(request('du')); ?>" class="input"></div>
        <div><label class="label" for="au">Au</label><input id="au" type="date" name="au" value="<?php echo e(request('au')); ?>" class="input"></div>
        <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-6">
            <button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'filter','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'filter','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Filtrer</button>
            <?php if(request()->hasAny(['q', 'statut', 'salle', 'du', 'au'])): ?>
                <a href="<?php echo e(route($prefixe.'.reservations.index')); ?>" class="btn-ghost">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if($reservations->isEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'list','title' => 'Aucune réservation','text' => 'Aucun résultat avec ces filtres.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'list','title' => 'Aucune réservation','text' => 'Aucun résultat avec ces filtres.']); ?>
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
                    <thead><tr><th>Date</th><th>Horaire</th><th>Salle</th><th>Classe</th><th>Objet</th><th>Statut</th><th></th></tr></thead>
                    <tbody>
                    <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="whitespace-nowrap font-semibold text-navy-800"><?php echo e($r->date->format('d/m/Y')); ?></td>
                            <td class="whitespace-nowrap"><?php echo e(substr($r->heure_debut, 0, 5)); ?> – <?php echo e(substr($r->heure_fin, 0, 5)); ?></td>
                            <td class="font-semibold"><?php echo e($r->salle->nom_complet); ?></td>
                            <td><?php echo e($r->user->nom_classe ?: $r->user->name); ?><span class="block text-xs text-slate-400"><?php echo e($r->effectif); ?> pers.</span></td>
                            <td class="text-slate-500"><?php echo e($r->libelleMotif()); ?></td>
                            <td><?php if (isset($component)) { $__componentOriginal1b214cc9ad2f8b92b870d67792207199 = $component; } ?>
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
<?php endif; ?></td>
                            <td class="text-right">
                                <?php if(in_array($r->statut, \App\Models\Reservation::STATUTS_BLOQUANTS) && $r->date->gte(today())): ?>
                                    <?php if (isset($component)) { $__componentOriginald5ef95010bab1b9161871d6deae199ef = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald5ef95010bab1b9161871d6deae199ef = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-form','data' => ['action' => route($prefixe.'.reservations.annuler', $r),'method' => 'DELETE','title' => 'Annuler cette réservation ?','message' => 'Le créneau sera libéré et '.$r->user->name.' sera prévenu par e-mail.','confirm' => 'Annuler la réservation']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route($prefixe.'.reservations.annuler', $r)),'method' => 'DELETE','title' => 'Annuler cette réservation ?','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Le créneau sera libéré et '.$r->user->name.' sera prévenu par e-mail.'),'confirm' => 'Annuler la réservation']); ?>
                                         <?php $__env->slot('trigger', null, []); ?> Annuler <?php $__env->endSlot(); ?>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald5ef95010bab1b9161871d6deae199ef)): ?>
<?php $attributes = $__attributesOriginald5ef95010bab1b9161871d6deae199ef; ?>
<?php unset($__attributesOriginald5ef95010bab1b9161871d6deae199ef); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald5ef95010bab1b9161871d6deae199ef)): ?>
<?php $component = $__componentOriginald5ef95010bab1b9161871d6deae199ef; ?>
<?php unset($__componentOriginald5ef95010bab1b9161871d6deae199ef); ?>
<?php endif; ?>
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
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/gestion/reservations.blade.php ENDPATH**/ ?>