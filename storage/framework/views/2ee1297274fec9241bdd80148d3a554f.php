<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'WaspadaID - Sistem Pelaporan & Cek Rekening Penipuan'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
        }
        .navbar-glass {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(10px);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #0d9488 100%);
            color: #fff;
        }
        .card-modern {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(15, 23, 42, 0.1);
        }
        .btn-primary-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: #fff;
        }
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #fff;
        }
        .badge-soft-danger { background-color: #fee2e2; color: #b91c1c; }
        .badge-soft-warning { background-color: #fef3c7; color: #b45309; }
        .badge-soft-success { background-color: #dcfce7; color: #15803d; }
        .badge-soft-info { background-color: #e0f2fe; color: #0369a1; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-glass sticky-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?php echo e(route('home')); ?>">
                <span class="bg-primary text-white rounded-3 px-2 py-1"><i class="bi bi-shield-lock-fill"></i></span>
                <span>Waspada<span class="text-info">ID</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active fw-semibold text-info' : ''); ?>" href="<?php echo e(route('home')); ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('public.check') ? 'active fw-semibold text-info' : ''); ?>" href="<?php echo e(route('public.check')); ?>">Cek Rekening/Nomor</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('public.scams') ? 'active fw-semibold text-info' : ''); ?>" href="<?php echo e(route('public.scams')); ?>">Daftar Penipuan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('public.education*') ? 'active fw-semibold text-info' : ''); ?>" href="<?php echo e(route('public.education')); ?>">Edukasi & Tips</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('public.terms') ? 'active fw-semibold text-info' : ''); ?>" href="<?php echo e(route('public.terms')); ?>">Terms & Conditions</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->isAdmin()): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-warning btn-sm fw-semibold rounded-pill px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Panel <?php echo e(Auth::user()->isSuperAdmin() ? 'Super Admin' : 'Admin'); ?>

                            </a>
                        <?php endif; ?>
                        <a href="<?php echo e(route('pelapor.dashboard')); ?>" class="btn btn-outline-info btn-sm rounded-pill px-3">
                            <i class="bi bi-person-badge me-1"></i> Area Pelapor
                        </a>
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">Masuk</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-info text-dark fw-semibold btn-sm rounded-pill px-3">Daftar Pelapor</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Alerts -->
    <div class="container mt-3">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <main class="flex-grow-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill text-info me-2"></i>WaspadaID</h5>
                    <p class="text-secondary small mb-0">Platform pelaporan dan database verifikasi nomor rekening/telepon terindikasi penipuan untuk melindungi masyarakat.</p>
                </div>
                <div class="col-md-6 text-md-end small">
                    <a href="<?php echo e(route('public.check')); ?>" class="text-decoration-none text-light me-3">Cek Rekening</a>
                    <a href="<?php echo e(route('public.scams')); ?>" class="text-decoration-none text-light me-3">Blacklist Publik</a>
                    <a href="<?php echo e(route('public.terms')); ?>" class="text-decoration-none text-info">Syarat & Ketentuan</a>
                    <div class="text-secondary mt-1">&copy; <?php echo e(date('Y')); ?> WaspadaID. Dibangun dengan Laravel & Bootstrap 5.</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\sistem_pelaporan_penipuan\resources\views/layouts/app.blade.php ENDPATH**/ ?>