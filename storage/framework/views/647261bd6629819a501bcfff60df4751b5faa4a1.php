

<?php $__env->startSection('title', 'Danh sách bác sĩ'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4">Danh sách bác sĩ</h2>

<div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?php echo e($doctor->name); ?></h5>
                <p class="card-text">
                    <strong>Chuyên khoa:</strong> <?php echo e($doctor->specialization); ?><br>
                    <strong>Phòng khám:</strong> <?php echo e($doctor->clinic->name); ?><br>
                    <?php if($doctor->experience): ?>
                        <strong>Kinh nghiệm:</strong> <?php echo e($doctor->experience); ?> năm<br>
                    <?php endif; ?>
                    <strong>Email:</strong> <?php echo e($doctor->email); ?><br>
                    <strong>SĐT:</strong> <?php echo e($doctor->phone); ?>

                </p>
                <?php if($doctor->qualification): ?>
                    <p class="card-text"><small class="text-muted"><?php echo e($doctor->qualification); ?></small></p>
                <?php endif; ?>
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('doctors.show', $doctor)); ?>" class="btn btn-sm btn-primary">Xem chi tiết</a>
                    <a href="<?php echo e(route('appointments.create', ['doctor_id' => $doctor->id])); ?>" class="btn btn-sm btn-success">
                        <i class="bi bi-calendar-plus"></i> Đặt lịch
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="alert alert-info">Chưa có bác sĩ nào trong hệ thống.</div>
    </div>
    <?php endif; ?>
</div>

<?php echo e($doctors->links()); ?>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/customer/doctors/index.blade.php ENDPATH**/ ?>