

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Tổng lịch hẹn</h5>
                <h2 class="mb-0"><?php echo e($stats['total_appointments']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Lịch hẹn chờ</h5>
                <h2 class="mb-0"><?php echo e($stats['pending_appointments']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Tổng bác sĩ</h5>
                <h2 class="mb-0"><?php echo e($stats['total_doctors']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Tổng khách hàng</h5>
                <h2 class="mb-0"><?php echo e($stats['total_customers']); ?></h2>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>