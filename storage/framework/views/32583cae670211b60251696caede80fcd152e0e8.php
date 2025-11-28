

<?php $__env->startSection('title', 'Chi tiết bác sĩ'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title"><?php echo e($doctor->name); ?></h2>
                <hr>
                <div class="mb-3">
                    <strong>Chuyên khoa:</strong> <?php echo e($doctor->specialization); ?>

                </div>
                <div class="mb-3">
                    <strong>Phòng khám:</strong> <?php echo e($doctor->clinic->name); ?>

                </div>
                <?php if($doctor->experience): ?>
                <div class="mb-3">
                    <strong>Kinh nghiệm:</strong> <?php echo e($doctor->experience); ?> năm
                </div>
                <?php endif; ?>
                <?php if($doctor->qualification): ?>
                <div class="mb-3">
                    <strong>Bằng cấp:</strong> <?php echo e($doctor->qualification); ?>

                </div>
                <?php endif; ?>
                <div class="mb-3">
                    <strong>Email:</strong> <?php echo e($doctor->email); ?>

                </div>
                <div class="mb-3">
                    <strong>Số điện thoại:</strong> <?php echo e($doctor->phone); ?>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Đặt lịch khám</h5>
                <p class="card-text">Đặt lịch hẹn với bác sĩ <?php echo e($doctor->name); ?></p>
                <a href="<?php echo e(route('appointments.create', ['doctor_id' => $doctor->id])); ?>" class="btn btn-primary w-100">
                    <i class="bi bi-calendar-plus"></i> Đặt lịch ngay
                </a>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">Thông tin phòng khám</h5>
                <p class="card-text">
                    <strong><?php echo e($doctor->clinic->name); ?></strong><br>
                    <?php echo e($doctor->clinic->address); ?><br>
                    <?php if($doctor->clinic->phone): ?>
                        <i class="bi bi-telephone"></i> <?php echo e($doctor->clinic->phone); ?><br>
                    <?php endif; ?>
                    <?php if($doctor->clinic->email): ?>
                        <i class="bi bi-envelope"></i> <?php echo e($doctor->clinic->email); ?>

                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\resources\views/customer/doctors/show.blade.php ENDPATH**/ ?>