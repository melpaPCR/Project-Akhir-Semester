<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran Kita - Sistem Reservasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Restoran Kita</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/cek-meja') }}">Cek Meja</a></li>

                @auth
                    @if(Auth::user()->role === 'pelanggan')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/reservasi') }}">Reservasi Meja</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/riwayat') }}">Riwayat Saya</a></li>
                    @elseif(Auth::user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/meja') }}">Kelola Meja</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/menu') }}">Kelola Menu</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/reservasi') }}">Data Reservasi</a></li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ url('/login') }}" class="btn btn-warning btn-sm fw-semibold">Login / Daftar</a>
                @else
                    <span class="text-white small me-2">Halo, <strong>{{ Auth::user()->nama }}</strong></span>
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

    @yield('content')
</main>

<footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>&copy; {{ date('Y') }} Restoran Kita. Sistem Reservasi Meja & Pre-Order Menu.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>