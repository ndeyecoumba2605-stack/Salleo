<form method="POST" action="<?php echo e(route('responsable.reservations.store')); ?>" x-data="{ envoi: false }" @submit="envoi = true">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="salle_id" value="<?php echo e($salle->id); ?>">
    <input type="hidden" name="date" value="<?php echo e($criteres['date'] ?? request('date')); ?>">
    <input type="hidden" name="heure_debut" value="<?php echo e($debut); ?>">
    <input type="hidden" name="heure_fin" value="<?php echo e($fin); ?>">
    <input type="hidden" name="effectif" value="<?php echo e($criteres['effectif'] ?? request('effectif')); ?>">
    <input type="hidden" name="motif" value="<?php echo e($criteres['motif'] ?? request('motif', 'cours')); ?>">
    <button class="btn-primary w-full sm:w-auto" :disabled="envoi">
        <span x-text="envoi ? 'Réservation…' : 'Réserver'">Réserver</span>
    </button>
</form>
<?php /**PATH C:\Users\coumb\Desktop\salleo-v2\resources\views/responsable/_reserver.blade.php ENDPATH**/ ?>