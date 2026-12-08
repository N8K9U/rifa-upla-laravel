

<?php $__env->startSection('content'); ?>
<h2>Comprobantes Almacenados</h2>
<?php if(count($archivos) > 0): ?>
    <ul>
        <?php $__currentLoopData = $archivos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $archivo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li>
                <a href="<?php echo e(asset('storage/' . $archivo)); ?>" target="_blank"><?php echo e(basename($archivo)); ?></a>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
<?php else: ?>
    <p>No hay comprobantes subidos todavía.</p>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rifa_upla_v12\resources\views/rifa/archivos.blade.php ENDPATH**/ ?>