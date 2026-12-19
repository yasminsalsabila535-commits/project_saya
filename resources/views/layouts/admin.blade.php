<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - WaspadaID')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        .sidebar {
            min-height: 100vh;
            background: #0f172a;
            color: #cbd5e1;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 4px;
            font-weight: 500;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #1e293b;
            color: #38bdf8;
        }
        .card-admin {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-md-3 col-lg-2 sidebar p-3 d-flex flex-column">
            <a href="{{ route('home') }}" class="text-white text-decoration-none fs-5 fw-bold mb-4 d-flex align-items-center gap-2 px-2">
                <i class="bi bi-shield-lock-fill text-info"></i> WaspadaID
            </a>

            <div class="px-2 mb-3">
                <span class="badge {{ Auth::user()->isSuperAdmin() ? 'bg-danger' : 'bg-primary' }} w-100 py-2">
                    <i class="bi bi-person-check-fill me-1"></i>
                    {{ Auth::user()->isSuperAdmin() ? 'SUPER ADMIN' : 'ADMIN VERIFIKATOR' }}
                </span>
            </div>

            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check-fill me-2"></i> Verifikasi Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill me-2"></i> Kelola Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.blacklist.index') }}" class="nav-link {{ request()->routeIs('admin.blacklist.*') ? 'active' : '' }}">
                        <i class="bi bi-ban-fill me-2"></i> Blacklist & Ekspor
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.educations.index') }}" class="nav-link {{ request()->routeIs('admin.educations.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-richtext me-2"></i> Edukasi & Tips
                    </a>
                </li>

                @if(Auth::user()->isSuperAdmin())
                <li class="nav-item mt-3 pt-2 border-top border-secondary">
                    <small class="text-uppercase text-secondary px-2" style="font-size: 0.7rem;">Akses Super Admin</small>
                    <a href="{{ route('admin.users.index') }}" class="nav-link mt-1 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill me-2"></i> Kelola Pengguna & Admin
                    </a>
                </li>
                @endif
            </ul>

            <div class="pt-3 border-top border-secondary">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm w-100 mb-2">
                    <i class="bi bi-globe me-1"></i> Lihat Web Publik
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Content Area -->
        <main class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 shadow-sm">
                <div>
                    <h4 class="fw-bold mb-0">@yield('page_title', 'Dashboard Admin')</h4>
                    <small class="text-muted">Halo, {{ Auth::user()->name }} ({{ Auth::user()->email }})</small>
                </div>
                <a href="{{ route('pelapor.reports.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-plus-lg me-1"></i> Input Laporan Baru
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@stack('scripts')
</body>
</html>
