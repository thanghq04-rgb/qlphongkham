

<?php $__env->startSection('title', 'Quản lý bác sĩ'); ?>
<?php $__env->startSection('page-title', 'Quản lý bác sĩ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h3>Danh sách bác sĩ</h3>
    <a href="<?php echo e(route('admin.doctors.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm bác sĩ
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>Chuyên khoa</th>
                <th>Phòng khám</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($doctor->id); ?></td>
                <td><?php echo e($doctor->name); ?></td>
                <td><?php echo e($doctor->email); ?></td>
                <td><?php echo e($doctor->specialization); ?></td>
                <td><?php echo e($doctor->clinic->name); ?></td>
                <td>
                    <span class="badge bg-<?php echo e($doctor->status === 'active' ? 'success' : 'secondary'); ?>">
                        <?php echo e($doctor->status === 'active' ? 'Hoạt động' : 'Không hoạt động'); ?>

                    </span>
                </td>
                <td>
                    <a href="<?php echo e(route('admin.doctors.edit', $doctor)); ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="<?php echo e(route('admin.doctors.destroy', $doctor)); ?>" method="POST" class="d-inline">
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
                <td colspan="7" class="text-center">Chưa có bác sĩ nào</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo e($doctors->links()); ?>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/admin/doctors/index.blade.php ENDPATH**/ ?>