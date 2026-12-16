<?php
    $u = Auth::user();
    $aValider = ($u->isAdmin() || $u->isChefDepartement())
        ? \App\Models\Reservation::aValiderPar($u)->count() : 0;
    $inscriptions = ($u->isAdmin() || $u->isChefDepartement())
        ? \App\Models\User::inscriptionsAValiderPar($u)->count() : 0;

    // [libellé, route, motif d'activation, icône, pastille]
    $groupes = [];
    if ($u->isAdmin()) {
        $groupes = [
            'Supervision' => [
                ['Tableau de bord', 'admin.dashboard', 'admin.dashboard', 'grid', null],
                ['Demandes', 'admin.demandes', 'admin.demandes*', 'inbox', $aValider],
                ['Inscriptions', 'admin.inscriptions', 'admin.inscriptions*', 'users', $inscriptions],
                ['Réservations', 'admin.reservations.index', 'admin.reservations.*', 'list', null],
                ['Statistiques', 'admin.statistiques', 'admin.statistiques', 'chart', null],
            ],
            'Référentiel' => [
                ['Salles', 'admin.salles.index', 'admin.salles.*', 'building', null],
                ['Départements', 'admin.departements.index', 'admin.departements.*', 'academic', null],
                ['Utilisateurs', 'admin.utilisateurs.index', 'admin.utilisateurs.*', 'users', null],
            ],
        ];
    } elseif ($u->isChefDepartement()) {
        $groupes = [
            'Mon département' => [
                ['Tableau de bord', 'chef.dashboard', 'chef.dashboard', 'grid', null],
                ['Demandes à valider', 'chef.demandes', 'chef.demandes*', 'inbox', $aValider],
                ['Inscriptions', 'chef.inscriptions', 'chef.inscriptions*', 'users', $inscriptions],
                ['Réservations', 'chef.reservations.index', 'chef.reservations.*', 'list', null],
                ['Mes classes', 'chef.classes', 'chef.classes', 'users', null],
                ['Statistiques', 'chef.statistiques', 'chef.statistiques', 'chart', null],
            ],
            'Mes salles' => [
                ['Rechercher une salle', 'responsable.recherche', 'responsable.recherche', 'search', null],
                ['Mes réservations', 'responsable.reservations.index', 'responsable.reservations.*', 'calendar', null],
                ['Historique', 'responsable.historique', 'responsable.historique', 'archive', null],
            ],
        ];
    } else {
        $groupes = [
            'Réservation' => [
                ['Rechercher une salle', 'responsable.recherche', 'responsable.recherche', 'search', null],
                ['Mes réservations', 'responsable.reservations.index', 'responsable.reservations.*', 'calendar', null],
                ['Historique', 'responsable.historique', 'responsable.historique', 'archive', null],
            ],
        ];
    }
?>

<div class="flex h-full flex-col bg-gradient-to-b from-navy-800 via-navy-900 to-navy-950 text-white">
    <a href="<?php echo e(route('dashboard')); ?>" class="px-5 pb-2 pt-6"><?php if (isset($component)) { $__componentOriginal987d96ec78ed1cf75b349e2e5981978f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal987d96ec78ed1cf75b349e2e5981978f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.logo','data' => ['light' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['light' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal987d96ec78ed1cf75b349e2e5981978f)): ?>
<?php $attributes = $__attributesOriginal987d96ec78ed1cf75b349e2e5981978f; ?>
<?php unset($__attributesOriginal987d96ec78ed1cf75b349e2e5981978f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal987d96ec78ed1cf75b349e2e5981978f)): ?>
<?php $component = $__componentOriginal987d96ec78ed1cf75b349e2e5981978f; ?>
<?php unset($__componentOriginal987d96ec78ed1cf75b349e2e5981978f); ?>
<?php endif; ?></a>

    <nav class="flex-1 overflow-y-auto px-3 pb-4" aria-label="Navigation principale">
        <?php $__currentLoopData = $groupes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $titre => $liens): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p class="nav-group"><?php echo e($titre); ?></p>
            <div class="space-y-1">
                <?php $__currentLoopData = $liens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$libelle, $route, $actif, $icone, $pastille]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($route)); ?>" class="nav-item <?php echo e(request()->routeIs($actif) ? 'nav-item-active' : ''); ?>"
                       <?php if(request()->routeIs($actif)): ?> aria-current="page" <?php endif; ?>>
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icone,'class' => 'h-5 w-5 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icone),'class' => 'h-5 w-5 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                        <span class="flex-1"><?php echo e($libelle); ?></span>
                        <?php if($pastille): ?>
                            <span class="grid h-5 min-w-5 place-items-center rounded-full bg-amber-400 px-1.5 text-[11px] font-bold text-navy-900"><?php echo e($pastille); ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <div class="border-t border-white/10 p-3">
        <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/10">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-accent-500 text-sm font-bold"><?php echo e($u->initiales()); ?></span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-semibold"><?php echo e($u->name); ?></span>
                <span class="block truncate text-xs text-blue-200/70"><?php echo e($u->libelleRole()); ?><?php if($u->departement): ?> · <?php echo e($u->departement->code); ?><?php endif; ?></span>
            </span>
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-1">
            <?php echo csrf_field(); ?>
            <button class="nav-item w-full"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'logout','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'logout','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Se déconnecter</button>
        </form>
    </div>
</div>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>