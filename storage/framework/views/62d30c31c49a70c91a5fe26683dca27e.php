

<?php $__env->startSection('title', 'Dashboard Admin - 268 Trans'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Admin</h2>
        <p class="text-secondary">
            Selamat datang, <?php echo e(auth()->user()->name); ?>!
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <i class="bi bi-bus-front fs-1 text-warning"></i>
                <h5 class="mt-3 fw-bold">Manajemen Bus</h5>
                <p class="text-secondary">Kelola armada bus 268 Trans.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <i class="bi bi-calendar-week fs-1 text-primary"></i>
                <h5 class="mt-3 fw-bold">Manajemen Jadwal</h5>
                <p class="text-secondary">Kelola jadwal keberangkatan.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <i class="bi bi-ticket-perforated fs-1 text-success"></i>
                <h5 class="mt-3 fw-bold">Data Pemesanan</h5>
                <p class="text-secondary">Pantau transaksi pemesanan tiket.</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\268-trans\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>