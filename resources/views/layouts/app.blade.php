<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CivicCare - Pelaporan Fasilitas Umum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">CivicCare</a>
        <div class="collapse navbar-collapse">
            @auth
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}">Laporan Saya</a></li>
                @if(auth()->user()->role === 'admin')
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.index') }}">Kelola Admin</a></li>
                @endif
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="d-flex">
                @csrf
                <span class="navbar-text text-white me-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
            @endauth
        </div>
    </div>
</nav>
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>
</html>