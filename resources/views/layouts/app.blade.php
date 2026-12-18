<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CivicCare - Pelaporan Fasilitas Umum</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
        }
        .navbar-civic {
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.12);
            padding: 0.85rem 0;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-link {
            font-weight: 500;
            border-radius: 8px;
            padding: 0.45rem 0.9rem !important;
            transition: all 0.2s ease;
        }
        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.05);
        }
        .btn {
            border-radius: 10px;
            font-weight: 600;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
        }
        .badge {
            padding: 0.45em 0.8em;
            border-radius: 999px;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-civic mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('feed.index') }}">
            <i class="bi bi-building-check fs-4 text-warning"></i>
            CivicCare
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('feed.*') ? 'active text-white' : 'text-white-50' }}" href="{{ route('feed.index') }}">
                        <i class="bi bi-globe me-1"></i> Beranda Publik
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active text-white' : 'text-white-50' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active text-white' : 'text-white-50' }}" href="{{ route('reports.index') }}">
                            <i class="bi bi-file-earmark-text me-1"></i> Laporan Saya
                        </a>
                    </li>
                    @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active text-white' : 'text-white-50' }}" href="{{ route('admin.reports.index') }}">
                            <i class="bi bi-shield-check me-1"></i> Kelola Admin
                        </a>
                    </li>
                    @endif
                @endauth
            </ul>

            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                    @csrf
                    <span class="text-white small">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name }}
                        <span class="badge bg-light text-dark ms-1">{{ ucfirst(auth()->user()->role) }}</span>
                    </span>
                    <button class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            @else
                <div class="d-flex gap-2 mt-2 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-warning btn-sm text-dark">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>
</html>
