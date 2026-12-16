<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['reservation']));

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

foreach (array_filter((['reservation']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $classe = match ($reservation->statut) {
        'confirmee' => 'badge-green',
        'en_attente' => 'badge-amber',
        'refusee' => 'badge-red',
        'annulee' => 'badge-slate',
        'honoree' => 'badge-blue',
        'expiree' => 'badge-slate',
        default => 'badge-slate',
    };
?>
<span <?php echo e($attributes->merge(['class' => $classe])); ?>>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span><?php echo e($reservation->libelleStatut()); ?>

</span>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/components/badge-statut.blade.php ENDPATH**/ ?>