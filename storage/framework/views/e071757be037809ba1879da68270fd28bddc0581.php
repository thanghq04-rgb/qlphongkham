

<?php $__env->startSection('title', 'Quản lý tin hoạt động'); ?>
<?php $__env->startSection('page-title', 'Quản lý tin hoạt động'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h3>Danh sách tin hoạt động</h3>
    <a href="<?php echo e(route('admin.activity-news.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm tin mới
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Trạng thái</th>
                <th>Ngày đăng</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($item->id); ?></td>
                <td><?php echo e($item->title); ?></td>
                <td>
                    <span class="badge bg-<?php echo e($item->status === 'published' ? 'success' : 'secondary'); ?>">
                        <?php echo e($item->status === 'published' ? 'Đã đăng' : 'Bản nháp'); ?>

                    </span>
                </td>
                <td><?php echo e($item->published_at ? $item->published_at->format('d/m/Y') : '-'); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.activity-news.show', $item)); ?>" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="<?php echo e(route('admin.activity-news.edit', $item)); ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="<?php echo e(route('admin.activity-news.destroy', $item)); ?>" method="POST" class="d-inline">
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
                <td colspan="5" class="text-center">Chưa có tin hoạt động nào</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo e($news->links()); ?>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/admin/activity-news/index.blade.php ENDPATH**/ ?>