

<?php $__env->startSection('content'); ?>
<h2>Reserva de Números de Rifa</h2>
<form action="<?php echo e(route('rifa.reservar')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <label>Número a reservar (1 al 100):</label>
    <input type="number" name="numero" min="1" max="100" required>
    <button type="submit" class="btn">Reservar</button>
</form>

<h3>Números Reservados en Sesión (Persistencia F5):</h3>
<?php if(count($reservados) > 0): ?>
    <p><strong><?php echo e(implode(', ', $reservados)); ?></strong></p>
    <form action="<?php echo e(route('rifa.liberar')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn" style="background:#b91c1c;">Liberar Todos</button>
    </form>
<?php else: ?>
    <p>Aún no has reservado números.</p>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rifa_upla_v12\resources\views/rifa/reservar.blade.php ENDPATH**/ ?>