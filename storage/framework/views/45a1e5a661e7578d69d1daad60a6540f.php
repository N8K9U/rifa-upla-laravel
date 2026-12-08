

<?php $__env->startSection('content'); ?>
<h2>Subir Comprobante</h2>
<form action="<?php echo e(route('subir.post')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <input type="file" name="comprobante" accept=".jpg,.jpeg,.png,.pdf" required><br>
    <button type="submit" class="btn">Subir Archivo</button>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rifa_upla_v12\resources\views/rifa/subir.blade.php ENDPATH**/ ?>