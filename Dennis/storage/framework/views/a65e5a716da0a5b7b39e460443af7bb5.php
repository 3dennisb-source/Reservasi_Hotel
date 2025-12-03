

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <h6 class="mb-2">Total Rooms</h6>
            <h2><?php echo e($stats['total_rooms']); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <h6 class="mb-2">Available Rooms</h6>
            <h2><?php echo e($stats['available_rooms']); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card secondary">
            <h6 class="mb-2">Total Reservations</h6>
            <h2><?php echo e($stats['total_reservations']); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <h6 class="mb-2">Pending Reservations</h6>
            <h2><?php echo e($stats['pending_reservations']); ?></h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Reservations</h6>
                <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $recent_reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($reservation->user?->name ?? 'N/A'); ?></td>
                                <td><?php echo e($reservation->room?->name ?? 'N/A'); ?></td>
                                <td><?php echo e($reservation->check_in?->format('d M Y') ?? 'N/A'); ?></td>
                                <td><?php echo e($reservation->check_out?->format('d M Y') ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'secondary')); ?>">
                                        <?php echo e(ucfirst($reservation->status ?? 'unknown')); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">No reservations yet</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Upcoming Check-ins</h6>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $upcoming_checkins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="mb-3 pb-3 border-bottom">
                    <strong><?php echo e($reservation->user?->name ?? 'N/A'); ?></strong><br>
                    <small class="text-muted"><?php echo e($reservation->room?->name ?? 'N/A'); ?></small><br>
                    <small><i class="bi bi-calendar"></i> <?php echo e($reservation->check_in?->format('d M Y') ?? 'N/A'); ?></small>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted text-center">No upcoming check-ins</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\WENDI\Downloads\Dennis\resources\views/dashboard.blade.php ENDPATH**/ ?>