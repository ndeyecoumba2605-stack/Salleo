
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['action', 'method' => 'POST', 'title' => 'Confirmer', 'message' => '', 'confirm' => 'Confirmer',
        'danger' => true, 'triggerClass' => 'btn-ghost btn-sm text-rose-600 hover:bg-rose-50']));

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

foreach (array_filter((['action', 'method' => 'POST', 'title' => 'Confirmer', 'message' => '', 'confirm' => 'Confirmer',
        'danger' => true, 'triggerClass' => 'btn-ghost btn-sm text-rose-600 hover:bg-rose-50']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<span x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" <?php echo e($attributes->merge(['class' => $triggerClass])); ?>>
        <?php echo e($trigger); ?>

    </button>

    <template x-teleport="body">
        <div x-show="open" x-cloak @keydown.escape.window="open = false"
             class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-navy-950/50 backdrop-blur-sm" @click="open = false"></div>
            <div x-show="open" x-transition class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-pop">
                <span class="grid h-12 w-12 place-items-center rounded-2xl <?php echo e($danger ? 'bg-rose-50 text-rose-600' : 'bg-brand-50 text-brand-600'); ?>">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $danger ? 'warning' : 'info','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($danger ? 'warning' : 'info'),'class' => 'h-6 w-6']); ?>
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
                </span>
                <h3 class="mt-4 text-lg font-bold"><?php echo e($title); ?></h3>
                <p class="mt-1.5 text-sm text-slate-500"><?php echo e($message); ?></p>
                <form method="POST" action="<?php echo e($action); ?>" class="mt-6 flex justify-end gap-2">
                    <?php echo csrf_field(); ?>
                    <?php if(strtoupper($method) !== 'POST'): ?> <?php echo method_field($method); ?> <?php endif; ?>
                    <button type="button" @click="open = false" class="btn-secondary">Retour</button>
                    <button type="submit" class="<?php echo e($danger ? 'btn-danger' : 'btn-primary'); ?>"><?php echo e($confirm); ?></button>
                </form>
            </div>
        </div>
    </template>
</span>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/components/confirm-form.blade.php ENDPATH**/ ?>