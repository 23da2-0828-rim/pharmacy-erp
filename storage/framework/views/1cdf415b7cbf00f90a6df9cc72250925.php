<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> | Pharmacy ERP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            overflow-x: hidden;
        }

       
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #14213d;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1050;
            padding: 1rem;
        }

        .sidebar .brand {
            color: #fff;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 1.5rem;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            font-weight: 500;
            border-radius: .5rem;
            transition: .3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.08);
        }

        

        .sidebar::-webkit-scrollbar {
            width: 7px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.25);
            border-radius: 10px;
        }

        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        

        .navbar-top {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        
        main {
            flex: 1;
            padding: 25px;
        }

        .stat-card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }

        .badge-role {
            text-transform: capitalize;
        }

        .table thead th {
            white-space: nowrap;
        }

        

        @media (max-width: 991.98px) {

            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-sidebar {
                background: #14213d;
            }

            .mobile-sidebar .nav-link {
                color: #cbd5e1;
                border-radius: .5rem;
            }

            .mobile-sidebar .nav-link:hover,
            .mobile-sidebar .nav-link.active {
                background: rgba(255,255,255,.08);
                color: #fff;
            }

            .mobile-sidebar .brand {
                color: #fff;
                font-weight: bold;
            }

        }
    </style>
</head>
<body>



<nav class="sidebar">

    <div class="brand fs-5 d-flex align-items-center gap-2">
        <i class="bi bi-capsule-pill"></i>
        Pharmacy ERP
    </div>

    <ul class="nav nav-pills flex-column gap-2">

        <li class="nav-item">
            <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
                href="<?php echo e(route('dashboard')); ?>">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        <?php if(auth()->guard()->check()): ?>

            <?php if(auth()->user()->hasRole(['admin','manager','storekeeper'])): ?>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('medicines.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('medicines.index')); ?>">
                        <i class="bi bi-capsule me-2"></i>
                        Medicines
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('suppliers.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('suppliers.index')); ?>">
                        <i class="bi bi-truck me-2"></i>
                        Suppliers
                    </a>
                </li>

            <?php endif; ?>

            <?php if(auth()->user()->hasRole(['admin','manager','cashier'])): ?>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('sales.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('sales.index')); ?>">
                        <i class="bi bi-cart-check me-2"></i>
                        Sales
                    </a>
                </li>

            <?php endif; ?>

            <?php if(auth()->user()->hasRole(['admin','manager'])): ?>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('reports.index')); ?>">
                        <i class="bi bi-graph-up me-2"></i>
                        Reports
                    </a>
                </li>

            <?php endif; ?>

            <?php if(auth()->user()->isAdmin()): ?>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('users.index')); ?>">
                        <i class="bi bi-people me-2"></i>
                        Users
                    </a>
                </li>

            <?php endif; ?>

        <?php endif; ?>

    </ul>

</nav>



<div class="offcanvas offcanvas-start mobile-sidebar" tabindex="-1" id="mobileSidebar">

    <div class="offcanvas-header">
        <h5 class="brand">
            <i class="bi bi-capsule-pill"></i>
            Pharmacy ERP
        </h5>

        <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

        <ul class="nav nav-pills flex-column gap-2">

            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
                    href="<?php echo e(route('dashboard')); ?>">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>

            <?php if(auth()->guard()->check()): ?>

                <?php if(auth()->user()->hasRole(['admin','manager','storekeeper'])): ?>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('medicines.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('medicines.index')); ?>">
                            <i class="bi bi-capsule me-2"></i>
                            Medicines
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('suppliers.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('suppliers.index')); ?>">
                            <i class="bi bi-truck me-2"></i>
                            Suppliers
                        </a>
                    </li>

                <?php endif; ?>

                <?php if(auth()->user()->hasRole(['admin','manager','cashier'])): ?>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('sales.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('sales.index')); ?>">
                            <i class="bi bi-cart-check me-2"></i>
                            Sales
                        </a>
                    </li>

                <?php endif; ?>

                <?php if(auth()->user()->hasRole(['admin','manager'])): ?>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('reports.index')); ?>">
                            <i class="bi bi-graph-up me-2"></i>
                            Reports
                        </a>
                    </li>

                <?php endif; ?>

                <?php if(auth()->user()->isAdmin()): ?>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('users.index')); ?>">
                            <i class="bi bi-people me-2"></i>
                            Users
                        </a>
                    </li>

                <?php endif; ?>

            <?php endif; ?>

        </ul>

    </div>

</div>



<div class="main-content">

    <nav class="navbar navbar-expand-lg navbar-top px-3">

        <button class="btn btn-outline-secondary d-lg-none"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar">
            <i class="bi bi-list"></i>
        </button>

        <span class="ms-3 fw-semibold d-none d-md-block">
            <?php echo $__env->yieldContent('title', 'Dashboard'); ?>
        </span>

        <div class="ms-auto d-flex align-items-center gap-3">

            <?php if(auth()->guard()->check()): ?>

                <span class="badge bg-primary-subtle text-primary badge-role">
                    <?php echo e(auth()->user()->role); ?>

                </span>

                <span class="text-secondary d-none d-md-inline">
                    <?php echo e(auth()->user()->full_name); ?>

                </span>

                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            <?php endif; ?>

        </div>

    </nav>

    <main>

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo e(session('success')); ?>

                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo e(session('error')); ?>

                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php echo $__env->yieldContent('scripts'); ?>

</body>
</html><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/layouts/app.blade.php ENDPATH**/ ?>