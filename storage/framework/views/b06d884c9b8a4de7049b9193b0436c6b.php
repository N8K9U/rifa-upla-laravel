

<?php $__env->startSection('content'); ?>
<h2>Panel Principal - Sistema Rifa UPLA</h2>
<p>Bienvenido, <strong><?php echo e(Auth::user()->name); ?></strong>. Has iniciado sesión correctamente utilizando el sistema de autenticación nativo de Laravel.</p>
<ul>
    <li><a href="<?php echo e(route('rifa')); ?>">Reservar Números de Rifa</a></li>
    <li><a href="<?php echo e(route('buscar')); ?>">Buscar Participantes</a></li>
    <li><a href="<?php echo e(route('subir')); ?>">Subir Comprobante de Pago</a></li>
    <li><a href="<?php echo e(route('archivos')); ?>">Ver Comprobantes Subidos</a></li>
</ul>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rifa_upla_v12\resources\views/rifa/panel.blade.php ENDPATH**/ ?>