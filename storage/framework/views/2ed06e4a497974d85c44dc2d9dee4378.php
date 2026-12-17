


<?php $__env->startSection('title', 'Riwayat Pemesanan - 268 Trans'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Riwayat Pemesanan</h3>
            <p class="text-secondary mb-0">
                Daftar tiket yang pernah Anda pesan.
            </p>
        </div>

        <a href="<?php echo e(route('user.schedules.index')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Pesan Tiket
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php if($bookings->count() > 0): ?>

        <div class="row g-4">
            <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                                <div>
                                    <small class="text-secondary">Kode Booking</small>
                                    <h5 class="fw-bold text-primary mb-0">
                                        <?php echo e($booking->booking_code); ?>

                                    </h5>
                                </div>

                                <?php
                                    $statusClass = match($booking->status) {
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'cancelled' => 'danger',
                                        'completed' => 'primary',
                                        default => 'secondary',
                                    };
                                ?>

                                <span class="badge text-bg-<?php echo e($statusClass); ?> align-self-start">
                                    <?php echo e(ucfirst($booking->status)); ?>

                                </span>
                            </div>

                            <hr>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-secondary">Rute Perjalanan</small>

                                    <h5 class="fw-semibold">
                                        <?php echo e($booking->schedule->route->originTerminal->city); ?>

                                        <i class="bi bi-arrow-right text-primary"></i>
                                        <?php echo e($booking->schedule->route->destinationTerminal->city); ?>

                                    </h5>

                                    <p class="mb-1">
                                        <strong>Bus:</strong>
                                        <?php echo e($booking->schedule->bus->bus_name); ?>

                                    </p>

                                    <p class="mb-1">
                                        <strong>Jadwal:</strong>
                                        <?php echo e(\Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y, H:i')); ?>

                                    </p>

                                    <p class="mb-0">
                                        <strong>Tanggal Booking:</strong>
                                        <?php echo e(\Carbon\Carbon::parse($booking->booking_date)->format('d M Y')); ?>

                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-secondary">Informasi Penumpang</small>

                                    <?php $__empty_1 = true; $__currentLoopData = $booking->bookingSeats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bookingSeat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <p class="mb-1">
                                            <strong><?php echo e($bookingSeat->passenger_name); ?></strong>
                                            <span class="badge text-bg-light">
                                                Kursi <?php echo e($bookingSeat->seat->seat_number); ?>

                                            </span>
                                        </p>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <p class="text-secondary">Belum ada kursi.</p>
                                    <?php endif; ?>

                                    <hr>

                                    <div class="d-flex justify-content-between">
                                        <strong>Total Pembayaran</strong>
                                        <strong class="text-primary">
                                            Rp <?php echo e(number_format($booking->total_amount, 0, ',', '.')); ?>

                                        </strong>
                                    </div>

                                    <?php if($booking->status === 'pending'): ?>
                                        <a href="<?php echo e(route('user.payments.create', $booking->id)); ?>"
                                            class="btn btn-success btn-sm mt-3">
                                            <i class="bi bi-credit-card me-1"></i>
                                            Bayar Sekarang
                                        </a>

                                    <?php elseif($booking->status === 'confirmed'): ?>
                                        <span class="badge text-bg-success mt-3">
                                            <i class="bi bi-check-circle"></i>
                                            Pembayaran Lunas
                                        </span>
                                    <?php endif; ?>

                                    <?php if($booking->payments->isNotEmpty()): ?>
                                        <div class="mt-3 small text-secondary">
                                            <p class="mb-1">
                                                <strong>Metode Pembayaran:</strong>
                                                <?php echo e(ucfirst(str_replace('_', ' ', $booking->payments->first()->payment_method))); ?>

                                            </p>

                                            <p class="mb-0">
                                                <strong>Status Pembayaran:</strong>
                                                <?php echo e(ucfirst($booking->payments->first()->payment_status)); ?>

                                            </p>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-4">
            <?php echo e($bookings->links()); ?>

        </div>

    <?php else: ?>
        <div class="card border-0 shadow-sm text-center p-5">
            <i class="bi bi-ticket-perforated display-3 text-secondary"></i>

            <h5 class="mt-3">Belum Ada Pemesanan</h5>

            <p class="text-secondary">
                Anda belum memiliki riwayat pemesanan tiket.
            </p>

            <a href="<?php echo e(route('user.schedules.index')); ?>"
                class="btn btn-primary mx-auto">
                Cari Jadwal Bus
            </a>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\268-trans\resources\views/user/bookings/index.blade.php ENDPATH**/ ?>