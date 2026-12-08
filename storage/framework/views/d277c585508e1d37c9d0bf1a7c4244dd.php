

<?php $__env->startSection('content'); ?>
<h2>Búsqueda de Participantes (Método GET)</h2>
<form action="<?php echo e(route('buscar')); ?>" method="GET">
    <input type="text" name="q" value="<?php echo e($termino); ?>" placeholder="Ej: Universidad, Valparaiso...">
    <button type="submit" class="btn">Buscar</button>
</form>

<?php if($termino !== ''): ?>
    <h3>Resultados para "<?php echo e($termino); ?>":</h3>
    <?php if(count($resultados) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Ciudad</th>
                    <th>Categoría</th>
                    <th>N° Rifa</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $resultados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($p->id); ?></td>
                    <td><?php echo e($p->nombre); ?></td>
                    <td><?php echo e($p->apellido); ?></td>
                    <td><?php echo e($p->ciudad); ?></td>
                    <td><?php echo e($p->categoria); ?></td>
                    <td><?php echo e($p->numero_rifa); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No se encontraron participantes con ese criterio.</p>
    <?php endif; ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rifa_upla_v12\resources\views/rifa/buscar.blade.php ENDPATH**/ ?>