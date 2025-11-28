<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Quản trị'); ?> - QL Phòng Khám</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar vh-100 position-fixed">
                <div class="position-sticky pt-3">
                    <div class="text-center text-white mb-4">
                        <h4><i class="bi bi-hospital"></i> Admin Panel</h4>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white <?php echo e(request()->routeIs('admin.dashboard') ? 'active bg-primary' : ''); ?>" 
                               href="<?php echo e(route('admin.dashboard')); ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?php echo e(request()->routeIs('admin.activity-news.*') ? 'active bg-primary' : ''); ?>" 
                               href="<?php echo e(route('admin.activity-news.index')); ?>">
                                <i class="bi bi-newspaper"></i> Tin hoạt động
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?php echo e(request()->routeIs('admin.doctors.*') ? 'active bg-primary' : ''); ?>" 
                               href="<?php echo e(route('admin.doctors.index')); ?>">
                                <i class="bi bi-person-badge"></i> Quản lý bác sĩ
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?php echo e(request()->routeIs('admin.appointments.*') ? 'active bg-primary' : ''); ?>" 
                               href="<?php echo e(route('admin.appointments.index')); ?>">
                                <i class="bi bi-calendar-check"></i> Quản lý lịch hẹn
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white <?php echo e(request()->routeIs('admin.statistics.*') ? 'active bg-primary' : ''); ?>" 
                               href="<?php echo e(route('admin.statistics.index')); ?>">
                                <i class="bi bi-bar-chart"></i> Thống kê
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link text-white" href="<?php echo e(route('home')); ?>">
                                <i class="bi bi-house"></i> Về trang chủ
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="<?php echo e(route('logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="nav-link text-white btn btn-link w-100 text-start">
                                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="margin-left: 16.666667% !important;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                </div>

                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH D:\QLPhongKham\QLPhongKham\resources\views/layouts/admin.blade.php ENDPATH**/ ?>