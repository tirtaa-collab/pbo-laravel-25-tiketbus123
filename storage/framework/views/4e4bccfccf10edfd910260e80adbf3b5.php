

<?php $__env->startSection('title', 'Dashboard User - 268 Trans'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
        <h2 class="fw-bold">
            Halo, <?php echo e(auth()->user()->name); ?>!
        </h2>

        <p class="text-secondary">
            Selamat datang di Dashboard 268 Trans.
            Siap untuk perjalanan berikutnya?
        </p>

        <div class="mt-3">
            <a href="<?php echo e(route('home')); ?>#jadwal"
                class="btn btn-orange px-4">
                <i class="bi bi-search me-2"></i>
                Cari Tiket Bus
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\268-trans\resources\views/user/dashboard.blade.php ENDPATH**/ ?>