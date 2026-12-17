


<?php $__env->startSection('title', 'Data Pemesanan - 268 Trans'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">

    
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Pemesanan Tiket</h3>
            <p class="text-secondary mb-0">
                Kelola dan pantau seluruh transaksi pelanggan 268 Trans.
            </p>
        </div>
        <span class="badge text-bg-primary fs-6 mt-2">
            Total: <?php echo e($bookings->total()); ?> Booking
        </span>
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

    
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('admin.bookings.index')); ?>" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari kode booking, nama pelanggan, atau email..."
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Booking</th>
                            <th>Pelanggan</th>
                            <th>Perjalanan</th>
                            <th>Jadwal</th>
                            <th>Kursi</th>
                            <th>Total</th>
                            <th>Status Booking</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <?php echo e($bookings->firstItem() + $loop->index); ?>

                                </td>

                                <td>
                                    <strong><?php echo e($booking->booking_code); ?></strong>
                                    <div class="small text-secondary">
                                        <?php echo e($booking->booking_date); ?>

                                    </div>
                                </td>

                                <td>
                                    <strong><?php echo e($booking->user->name ?? '-'); ?></strong>
                                    <div class="small text-secondary">
                                        <?php echo e($booking->user->email ?? '-'); ?>

                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo e($booking->schedule->route->originTerminal->city ?? '-'); ?>

                                        <i class="bi bi-arrow-right"></i>
                                        <?php echo e($booking->schedule->route->destinationTerminal->city ?? '-'); ?>

                                    </strong>
                                    <div class="small text-secondary">
                                        <?php echo e($booking->schedule->bus->bus_name ?? '-'); ?>

                                    </div>
                                </td>

                                <td>
                                    <?php if($booking->schedule): ?>
                                        <?php echo e(\Carbon\Carbon::parse($booking->schedule->departure_time)->format('d/m/Y')); ?>

                                        <div class="small text-secondary">
                                            <?php echo e(\Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i')); ?> WIB
                                        </div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php $__empty_2 = true; $__currentLoopData = $booking->bookingSeats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                        <span class="badge text-bg-primary mb-1">
                                            <?php echo e($item->seat->seat_number ?? '-'); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td class="fw-bold text-primary">
                                    Rp <?php echo e(number_format($booking->total_amount, 0, ',', '.')); ?>

                                </td>

                                <td>
                                    <?php if($booking->status === 'confirmed'): ?>
                                        <span class="badge text-bg-success">Confirmed</span>
                                    <?php elseif($booking->status === 'pending'): ?>
                                        <span class="badge text-bg-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">
                                            <?php echo e(ucfirst($booking->status)); ?>

                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php $__empty_2 = true; $__currentLoopData = $booking->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                        <?php if($payment->payment_status === 'paid'): ?>
                                            <span class="badge text-bg-success">Lunas</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-warning">
                                                <?php echo e(ucfirst($payment->payment_status)); ?>

                                            </span>
                                        <?php endif; ?>

                                        <div class="small text-secondary mt-1">
                                            <?php echo e(strtoupper($payment->payment_method)); ?>

                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                        <span class="badge text-bg-secondary">
                                            Belum Dibayar
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                                    <p class="text-secondary mb-0 mt-2">
                                        Belum ada data pemesanan.
                                    </p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mt-3">
                <?php echo e($bookings->links()); ?>

            </div>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\268-trans\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>