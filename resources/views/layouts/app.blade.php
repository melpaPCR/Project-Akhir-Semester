<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran Kita - Sistem Reservasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f6f7f9;
            color: #1f2937;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #18181b 0%, #27272a 100%);
        }
        .card {
            border: none;
            border-radius: 14px;
        }
        .card-header {
            border-top-left-radius: 14px !important;
            border-top-right-radius: 14px !important;
        }
        .btn {
            border-radius: 8px;
            font-weight: 600;
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm sticky-top">
    <div class="container py-1">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
            <i class="bi bi-shop text-warning fs-4"></i>
            <span>Restoran Kita</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('menu') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/menu') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('cek-meja') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/cek-meja') }}">Cek Meja</a></li>

                @auth
                    @if(Auth::user()->role === 'pelanggan')
                        <li class="nav-item"><a class="nav-link {{ request()->is('reservasi*') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/reservasi') }}">Reservasi Meja</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('riwayat') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/riwayat') }}">Riwayat Saya</a></li>
                    @elseif(Auth::user()->role === 'admin')
                        @php
                            $jumlahPending = \App\Models\Reservasi::where('status_reservasi', 'menunggu_konfirmasi')->count();
                        @endphp
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/dashboard') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/meja*') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/admin/meja') }}">Kelola Meja</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/menu*') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/admin/menu') }}">Kelola Menu</a></li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/reservasi*') ? 'active fw-semibold text-warning' : '' }}" href="{{ url('/admin/reservasi') }}">
                                Data Reservasi
                                @if($jumlahPending > 0)
                                    <span class="badge rounded-pill bg-danger ms-1">{{ $jumlahPending }}</span>
                                @endif
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ url('/login') }}" class="btn btn-warning btn-sm px-3">Login / Daftar</a>
                @else
                    <span class="text-white small me-2"><i class="bi bi-person-circle text-warning me-1"></i> <strong>{{ Auth::user()->nama }}</strong></span>
                    <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="navbar-custom text-white text-center py-3 mt-auto">
    <small class="opacity-75">&copy; {{ date('Y') }} Restoran Kita. Sistem Reservasi Meja & Pre-Order Menu.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>