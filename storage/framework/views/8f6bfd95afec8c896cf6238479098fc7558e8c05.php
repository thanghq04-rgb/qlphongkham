

<?php $__env->startSection('title', 'Quản lý lịch hẹn'); ?>
<?php $__env->startSection('page-title', 'Quản lý lịch hẹn'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('admin.appointments.index')); ?>" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tìm kiếm..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>Chờ xác nhận</option>
                        <option value="confirmed" <?php echo e(request('status') === 'confirmed' ? 'selected' : ''); ?>>Đã xác nhận</option>
                        <option value="completed" <?php echo e(request('status') === 'completed' ? 'selected' : ''); ?>>Hoàn thành</option>
                        <option value="cancelled" <?php echo e(request('status') === 'cancelled' ? 'selected' : ''); ?>>Đã hủy</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" value="<?php echo e(request('date')); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bệnh nhân</th>
                        <th>Bác sĩ</th>
                        <th>Ngày giờ</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($appointment->id); ?></td>
                        <td>
                            <?php echo e($appointment->patient_name); ?><br>
                            <small class="text-muted"><?php echo e($appointment->patient_phone); ?></small>
                        </td>
                        <td><?php echo e($appointment->doctor->name); ?></td>
                        <td>
                            <?php echo e($appointment->appointment_date->format('d/m/Y')); ?><br>
                            <small class="text-muted"><?php echo e($appointment->appointment_time); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo e($appointment->status === 'confirmed' ? 'success' : 
                                ($appointment->status === 'pending' ? 'warning' : 
                                ($appointment->status === 'completed' ? 'info' : 'danger'))); ?>">
                                <?php if($appointment->status === 'pending'): ?> Chờ xác nhận
                                <?php elseif($appointment->status === 'confirmed'): ?> Đã xác nhận
                                <?php elseif($appointment->status === 'completed'): ?> Hoàn thành
                                <?php else: ?> Đã hủy
                                <?php endif; ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.appointments.edit', $appointment)); ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('admin.appointments.destroy', $appointment)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center">Không có lịch hẹn nào</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php echo e($appointments->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/admin/appointments/index.blade.php ENDPATH**/ ?>