

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h3 class="mb-4">Tambah Rute Perjalanan</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?php echo e(route('admin.routes.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('admin.routes._form', ['buttonText' => 'Simpan Rute'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\268-trans\resources\views/admin/routes/create.blade.php ENDPATH**/ ?>