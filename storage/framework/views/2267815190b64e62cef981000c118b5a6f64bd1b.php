

<?php $__env->startSection('title', 'Trang chủ'); ?>

<?php $__env->startSection('content'); ?>
<div class="hero-section bg-primary text-white text-center py-5 mb-5 rounded">
    <div class="container">
        <h1 class="display-4 mb-3">Chào mừng đến với QL Phòng Khám</h1>
        <p class="lead">Dịch vụ chăm sóc sức khỏe chuyên nghiệp và tận tâm</p>
        <a href="<?php echo e(route('appointments.create')); ?>" class="btn btn-light btn-lg mt-3">
            <i class="bi bi-calendar-plus"></i> Đặt lịch khám ngay
        </a>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <i class="bi bi-person-badge display-1 text-primary"></i>
                <h3 class="card-title mt-3">Bác sĩ chuyên nghiệp</h3>
                <p class="card-text">Đội ngũ bác sĩ giàu kinh nghiệm và tận tâm</p>
                <a href="<?php echo e(route('doctors.index')); ?>" class="btn btn-primary">Xem danh sách</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <i class="bi bi-calendar-check display-1 text-success"></i>
                <h3 class="card-title mt-3">Đặt lịch dễ dàng</h3>
                <p class="card-text">Đặt lịch khám nhanh chóng và tiện lợi</p>
                <a href="<?php echo e(route('appointments.create')); ?>" class="btn btn-success">Đặt lịch ngay</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <i class="bi bi-heart-pulse display-1 text-danger"></i>
                <h3 class="card-title mt-3">Chăm sóc tận tâm</h3>
                <p class="card-text">Dịch vụ chăm sóc sức khỏe chất lượng cao</p>
            </div>
        </div>
    </div>
</div>

<?php if($news && $news->count() > 0): ?>
<section class="mb-5">
    <h2 class="mb-4">Tin hoạt động</h2>
    <div class="row">
        <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if($item->image): ?>
                <img src="<?php echo e(asset('storage/' . $item->image)); ?>" class="card-img-top" alt="<?php echo e($item->title); ?>">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($item->title); ?></h5>
                    <p class="card-text"><?php echo e(mb_substr($item->content ?? '', 0, 100)); ?><?php echo e(strlen($item->content ?? '') > 100 ? '...' : ''); ?></p>
                    <?php if($item->published_at): ?>
                    <small class="text-muted"><?php echo e($item->published_at->format('d/m/Y')); ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>

<?php if($doctors && $doctors->count() > 0): ?>
<section>
    <h2 class="mb-4">Bác sĩ nổi bật</h2>
    <div class="row">
        <?php $__currentLoopData = $doctors->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($doctor->name); ?></h5>
                    <p class="card-text">
                        <strong>Chuyên khoa:</strong> <?php echo e($doctor->specialization); ?><br>
                        <?php if($doctor->clinic): ?>
                        <strong>Phòng khám:</strong> <?php echo e($doctor->clinic->name); ?>

                        <?php endif; ?>
                    </p>
                    <a href="<?php echo e(route('doctors.show', $doctor)); ?>" class="btn btn-sm btn-primary">Xem chi tiết</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="text-center mt-4">
        <a href="<?php echo e(route('doctors.index')); ?>" class="btn btn-outline-primary">Xem tất cả bác sĩ</a>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/home.blade.php ENDPATH**/ ?>