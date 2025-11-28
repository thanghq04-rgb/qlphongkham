

<?php $__env->startSection('title', 'Thống kê'); ?>
<?php $__env->startSection('page-title', 'Thống kê'); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('admin.statistics.index')); ?>">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="month" class="form-label">Tháng</label>
                    <select name="month" id="month" class="form-select">
                        <?php for($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo e(str_pad($i, 2, '0', STR_PAD_LEFT)); ?>" 
                                    <?php echo e($month == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : ''); ?>>
                                Tháng <?php echo e($i); ?>

                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Năm</label>
                    <input type="number" name="year" id="year" class="form-control" 
                           value="<?php echo e($year); ?>" min="2020" max="<?php echo e(date('Y') + 1); ?>">
                </div>
                <div class="col-md-3">
                    <label for="clinic_id" class="form-label">Phòng khám</label>
                    <select name="clinic_id" id="clinic_id" class="form-select">
                        <option value="">Tất cả phòng khám</option>
                        <?php $__currentLoopData = $clinics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clinic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($clinic->id); ?>" <?php echo e($clinicId == $clinic->id ? 'selected' : ''); ?>>
                                <?php echo e($clinic->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Xem thống kê</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <?php $__currentLoopData = $clinicStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clinic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?php echo e($clinic->name); ?></h5>
                <h3 class="text-primary"><?php echo e($clinic->appointments_count); ?></h3>
                <p class="text-muted mb-0">Lịch hẹn trong tháng</p>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Thống kê chi tiết theo ngày</h4>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Tổng</th>
                        <th>Chờ xác nhận</th>
                        <th>Đã xác nhận</th>
                        <th>Hoàn thành</th>
                        <th>Đã hủy</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $statistics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e(\Carbon\Carbon::parse($stat->date)->format('d/m/Y')); ?></td>
                        <td><strong><?php echo e($stat->total); ?></strong></td>
                        <td><?php echo e($stat->pending); ?></td>
                        <td><?php echo e($stat->confirmed); ?></td>
                        <td><?php echo e($stat->completed); ?></td>
                        <td><?php echo e($stat->cancelled); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center">Không có dữ liệu thống kê</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/admin/statistics/index.blade.php ENDPATH**/ ?>