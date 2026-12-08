

<?php $__env->startSection('content'); ?>
<h2>Acceso Plataforma Web - Rifa UPLA</h2>
<form action="<?php echo e(route('login.post')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div>
        <label>Usuario:</label><br>
        <input type="text" name="usuario" value="<?php echo e(old('usuario')); ?>" required>
    </div>
    <div>
        <label>Contraseña:</label><br>
        <input type="password" name="clave" required>
    </div>
    <div>
        <label>CAPTCHA: ¿Cuánto es <strong><?php echo e($num1); ?> + <?php echo e($num2); ?></strong>?</label><br>
        <input type="number" name="captcha" required>
    </div>
    <button type="submit" class="btn">Ingresar</button>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rifa_upla_v12\resources\views/auth/login.blade.php ENDPATH**/ ?>