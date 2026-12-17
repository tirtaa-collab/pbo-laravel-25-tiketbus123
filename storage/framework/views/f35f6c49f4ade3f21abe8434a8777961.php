

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Rute Perjalanan</h3>
            <p class="text-muted">Kelola rute perjalanan 268 Trans.</p>
        </div>
        <a href="<?php echo e(route('admin.routes.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Rute
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <form method="GET" action="<?php echo e(route('admin.routes.index')); ?>" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                placeholder="Cari kode atau terminal..."
                value="<?php echo e(request('search')); ?>">
            <button class="btn btn-outline-primary">Cari</button>
            <a href="<?php echo e(route('admin.routes.index')); ?>" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Rute</th>
                        <th>Terminal Asal</th>
                        <th>Terminal Tujuan</th>
                        <th>Jarak</th>
                        <th>Durasi</th>
                        <th>Harga Dasar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($routes->firstItem() + $loop->index); ?></td>
                        <td><?php echo e($route->route_code); ?></td>
                        <td><?php echo e($route->originTerminal->terminal_name); ?></td>
                        <td><?php echo e($route->destinationTerminal->terminal_name); ?></td>
                        <td><?php echo e($route->distance_km); ?> km</td>
                        <td><?php echo e($route->estimated_duration); ?></td>
                        <td>Rp <?php echo e(number_format((float) $route->base_price, 0, ',', '.')); ?></td>
                        <td>
                            <?php if($route->status === 'active'): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('admin.routes.edit', $route->id)); ?>"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="<?php echo e(route('admin.routes.destroy', $route->id)); ?>"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus rute ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            Belum ada data rute.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <?php echo e($routes->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\268-trans\resources\views/admin/routes/index.blade.php ENDPATH**/ ?>