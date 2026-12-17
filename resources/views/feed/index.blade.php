@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Sidebar Kiri -->
    <div class="col-lg-3 d-none d-lg-block">
        <div class="card p-3 sticky-top" style="top: 20px;">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-megaphone-fill text-primary me-1"></i> CivicCare Feed
            </h5>
            <p class="text-muted small mb-3">Mode publik aktif. Tamu dapat memantau laporan kerusakan secara transparan.</p>

            <div class="d-flex justify-content-between bg-light rounded-3 p-2 mb-3 text-center">
                <div class="flex-fill">
                    <div class="fw-bold fs-5">{{ $totalLaporan }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Laporan</div>
                </div>
                <div class="border-start"></div>
                <div class="flex-fill">
                    <div class="fw-bold fs-5 text-success">{{ $totalSelesai }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Selesai</div>
                </div>
            </div>

            <div class="d-grid gap-2">
                @auth
                    <a href="{{ route('reports.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Melapor
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">
                        Daftar Akun Warga
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Timeline Tengah -->
    <div class="col-lg-6">
        @guest
            <div class="alert alert-primary border-0 shadow-sm rounded-3 d-flex justify-content-between align-items-center mb-3">
                <div class="small">
                    <i class="bi bi-eye-fill me-1"></i>
                    Anda menjelajah sebagai <strong>Tamu</strong> (hanya lihat). Login untuk membuat laporan baru.
                </div>
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary ms-2 text-nowrap">Login</a>
            </div>
        @endguest

        <!-- Search & Filter -->
        <div class="card p-3 mb-3">
            <form action="{{ route('feed.index') }}" method="GET" class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari jalan, lokasi, laporan...">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Status</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>

        @forelse($reports as $r)
            <div class="card mb-3 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                            {{ strtoupper(substr($r->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold lh-sm">{{ $r->user->name }}</div>
                            <div class="text-muted small">
                                {{ $r->created_at->diffForHumans() }} ·
                                <span class="text-primary fw-medium">{{ $r->category->name }}</span>
                            </div>
                        </div>
                    </div>
                    <span class="badge bg-{{ $r->status == 'selesai' ? 'success' : ($r->status == 'diproses' ? 'warning text-dark' : 'secondary') }}">
                        {{ ucfirst($r->status) }}
                    </span>
                </div>

                <h6 class="fw-bold mb-1">{{ $r->title }}</h6>
                <p class="mb-2 text-secondary" style="white-space: pre-line;">{{ Str::limit($r->description, 220) }}</p>

                <a href="{{ route('feed.show', $r) }}">
                    <img src="{{ asset('storage/'.$r->photo_path) }}" class="img-fluid rounded-3 border w-100 mb-2" style="max-height: 360px; object-fit: cover;">
                </a>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                    <span class="text-muted">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $r->location }}
                    </span>
                    <div class="d-flex gap-2">
                        @if($r->latitude && $r->longitude)
                            <a href="https://www.google.com/maps?q={{ $r->latitude }},{{ $r->longitude }}" target="_blank" class="btn btn-sm btn-outline-success py-1 px-2">
                                <i class="bi bi-map"></i> Maps
                            </a>
                        @endif
                        <a href="{{ route('feed.show', $r) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                            Detail <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1 mb-2"></i>
                <p class="mb-0">Belum ada laporan publik yang cocok.</p>
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-3">
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- Sidebar Kanan -->
    <div class="col-lg-3 d-none d-lg-block">
        <div class="card p-3 sticky-top" style="top: 20px;">
            <h6 class="fw-bold mb-3"><i class="bi bi-tags-fill text-warning me-1"></i> Kategori Laporan</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('feed.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-dark' : 'btn-outline-secondary' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('feed.index', ['category' => $cat->id]) }}" class="btn btn-sm {{ request('category') == $cat->id ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
