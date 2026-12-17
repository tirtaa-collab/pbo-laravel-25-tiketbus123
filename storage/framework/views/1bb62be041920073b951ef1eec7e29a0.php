


<?php $__env->startSection('content'); ?>
<div class="container py-4">

    <h3 class="mb-2">Cari Tiket Bus</h3>
    <p class="text-muted">Pilih jadwal perjalanan yang tersedia.</p>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="row g-3">

        <?php $__empty_1 = true; $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <strong><?php echo e($schedule->schedule_code); ?></strong>
                            <span class="badge bg-success">Tersedia</span>
                        </div>

                        <h5>
                            <?php echo e($schedule->route->originTerminal->city); ?>

                            <i class="bi bi-arrow-right"></i>
                            <?php echo e($schedule->route->destinationTerminal->city); ?>

                        </h5>

                        <p class="mb-1">
                            <i class="bi bi-bus-front"></i>
                            <?php echo e($schedule->bus->bus_name); ?>

                        </p>

                        <p class="mb-1">
                            <i class="bi bi-calendar"></i>
                            <?php echo e(\Carbon\Carbon::parse($schedule->departure_time)->format('d M Y H:i')); ?>

                        </p>

                        <p class="mb-3">
                            <i class="bi bi-clock"></i>
                            Tiba:
                            <?php echo e(\Carbon\Carbon::parse($schedule->arrival_time)->format('d M Y H:i')); ?>

                        </p>

                        <h5 class="text-primary mb-3">
                            Rp <?php echo e(number_format($schedule->ticket_price, 0, ',', '.')); ?>

                        </h5>

                        <a href="<?php echo e(route('user.bookings.create', $schedule->id)); ?>"
                           class="btn btn-primary w-100">
                            <i class="bi bi-ticket-perforated"></i>
                            Pesan Tiket
                        </a>

                    </div>
                </div>
            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada jadwal perjalanan yang tersedia.
                </div>
            </div>

        <?php endif; ?>

    </div>

    <div class="mt-4">
        <?php echo e($schedules->links()); ?>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\268-trans\resources\views/user/schedules/index.blade.php ENDPATH**/ ?>