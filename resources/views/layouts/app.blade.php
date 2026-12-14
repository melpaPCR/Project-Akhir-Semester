<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navbar Atas -->
<nav class="navbar navbar-expand-lg navbar-figma py-3">
    <div class="container">
        <span class="navbar-brand d-flex align-items-center gap-2 fw-bold mb-0">
        <span class="badge d-flex align-items-center justify-content-center"
          style="background-color: #5C4033; width: 32px; height: 32px; border-radius: 6px; font-size: 1rem;">R</span>
        <span style="color: #2B2118;">Restoran Kita</span>
        </span>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            @if(!Auth::check() || Auth::user()->role === 'pelanggan')
                <ul class="navbar-nav ms-auto me-3 gap-2">
                    <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'fw-bold text-dark' : '' }}" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('menu') ? 'fw-bold text-dark' : '' }}" href="{{ url('/menu') }}">Menu</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('cek-meja') ? 'fw-bold text-dark' : '' }}" href="{{ url('/cek-meja') }}">Cek Meja</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link {{ request()->is('reservasi*') ? 'fw-bold text-dark' : '' }}" href="{{ url('/reservasi') }}">Reservasi</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('riwayat') ? 'fw-bold text-dark' : '' }}" href="{{ url('/riwayat') }}">Riwayat</a></li>
                    @endauth
                </ul>
            @else
                <span class="ms-auto me-3 text-muted small">Panel Admin</span>
            @endif

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ url('/login') }}" class="btn btn-brown btn-sm px-3">Login</a>
                @else
                    <span class="small fw-semibold me-2">{{ Auth::user()->nama }}</span>
                    <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<!-- Konten Utama -->
<main class="container my-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(Auth::check() && Auth::user()->role === 'admin' && request()->is('admin*'))
        <!-- Layout Sidebar Admin Sesuai Figma -->
        <div class="row g-4">
            <div class="col-md-3">
                <div class="admin-sidebar">
                    <nav class="nav flex-column">
                         <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ url('/admin/dashboard') }}">
                             <i class="bi bi-grid me-2"></i> Dashboard
                        </a>
                        <a class="nav-link {{ request()->is('admin/meja*') ? 'active' : '' }}" href="{{ url('/admin/meja') }}">
                            <i class="bi bi-layout-wtf me-2"></i> Meja
                        </a>
                         <a class="nav-link {{ request()->is('admin/menu*') ? 'active' : '' }}" href="{{ url('/admin/menu') }}">
                            <i class="bi bi-book me-2"></i> Menu
                         </a>
                        <a class="nav-link {{ request()->is('admin/reservasi*') ? 'active' : '' }}" href="{{ url('/admin/reservasi') }}">
                            <i class="bi bi-calendar-check me-2"></i> Reservasi
                        </a>
                        <a class="nav-link {{ request()->is('admin/pesanan*') ? 'active' : '' }}" href="{{ url('/admin/pesanan') }}">
                           <i class="bi bi-bag-check me-2"></i> Pesanan
                        </a>
                    </nav>
                </div>
            </div>
            <div class="col-md-9">
                @yield('content')
            </div>
        </div>
    @else
        @yield('content')
    @endif
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex justify-content-between text-muted small">
        <span>&copy; {{ date('Y') }} Restoran Kita</span>
        <span>Reservasi Meja &bull; Pesan Menu</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>