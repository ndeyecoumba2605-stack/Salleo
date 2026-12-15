<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve(['title' => $user->estRefuse() ? 'Inscription refusée' : 'Compte en attente d\'approbation','subtitle' => $user->estRefuse()
        ? 'Votre demande n\'a pas été retenue.'
        : 'Votre adresse e-mail est confirmée. Il ne reste plus qu\'à faire approuver votre compte.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <?php if($user->estRefuse()): ?>
        <div class="rounded-2xl bg-rose-50 p-4 text-sm text-rose-800 ring-1 ring-rose-200">
            <p class="font-semibold">Votre inscription a été refusée.</p>
            <?php if($user->motif_refus_compte): ?>
                <p class="mt-1">Motif : <?php echo e($user->motif_refus_compte); ?></p>
            <?php endif; ?>
            <p class="mt-2 text-rose-700">Rapprochez-vous de l'administration pour en savoir plus.</p>
        </div>
    <?php else: ?>
        <div class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
            <p class="font-semibold">En attente de <?php echo e($user->libelleValidateur()); ?>.</p>
            <p class="mt-1 text-amber-800">Vous recevrez un e-mail dès que la décision sera prise. Vous pourrez alors vous connecter et utiliser SALLEO.</p>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-6">
        <?php echo csrf_field(); ?>
        <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Se déconnecter</button>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/auth/en-attente.blade.php ENDPATH**/ ?>