@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="row g-4">
    <!-- KOLOM KIRI -->
    <div class="col-lg-3 d-none d-lg-block">
        <div class="sticky-top" style="top: 20px;">
            <!-- Kartu CivicCare Feed -->
            <div class="card p-3 mb-3">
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

            <!-- 1. Cara Melapor (3 Langkah) -->
            <div class="card p-3 mb-3">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-signpost-split-fill text-primary me-1"></i> Cara Melapor (3 Langkah)
                </h6>
                <div class="d-flex flex-column gap-3 small">
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px;">1</span>
                        <div>
                            <div class="fw-semibold">Foto & Tandai GPS</div>
                            <div class="text-muted">Ambil foto fasilitas rusak dan tandai titik lokasi di peta.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px;">2</span>
                        <div>
                            <div class="fw-semibold">Kirim Laporan</div>
                            <div class="text-muted">Tulis deskripsi lengkap & pilih kategori kerusakan.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px;">3</span>
                        <div>
                            <div class="fw-semibold">Pantau Penanganan</div>
                            <div class="text-muted">Pantau proses tindak lanjut hingga selesai diperbaiki.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Layanan Darurat Kota -->
            <div class="card p-3">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-telephone-fill text-danger me-1"></i> Layanan Darurat Kota
                </h6>
                <div class="small d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between align-items-center bg-light rounded-2 px-2 py-1">
                        <span class="text-muted">Darurat / Damkar / Polisi</span>
                        <strong class="text-danger">112</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center bg-light rounded-2 px-2 py-1">
                        <span class="text-muted">Pengaduan Surabaya</span>
                        <strong>(031) 5345689</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM TENGAH (TIMELINE) -->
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

    <!-- KOLOM KANAN -->
    <div class="col-lg-3 d-none d-lg-block">
        <div class="sticky-top" style="top: 20px;">
            <!-- Kategori Laporan -->
            <div class="card p-3 mb-3">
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

            <!-- 3. Peta Sebaran Laporan + Filter Wilayah -->
            <div class="card p-3 mb-3">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Peta Sebaran Laporan
                </h6>

                <select id="regionFilter" class="form-select form-select-sm mb-2">
                    <option value="all">Semua Wilayah</option>
                    <option value="surabaya">Surabaya</option>
                    <option value="sidoarjo">Sidoarjo</option>
                    <option value="gresik">Gresik</option>
                    <option value="madura">Madura</option>
                    <option value="malang">Malang</option>
                </select>

                <div id="miniFeedMap" style="height: 200px;" class="rounded-3 border"></div>
                <div id="mapCountText" class="text-muted mt-2" style="font-size: 0.75rem;">
                    Menampilkan {{ $mapReports->count() }} titik laporan dengan GPS.
                </div>
            </div>

            <!-- 4. Aktivitas Terbaru -->
            <div class="card p-3">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-clock-history text-primary me-1"></i> Aktivitas Terbaru
                </h6>
                <div class="d-flex flex-column gap-2 small">
                    @forelse($recentReports as $recent)
                        <a href="{{ route('feed.show', $recent) }}" class="text-decoration-none text-dark border-bottom pb-2">
                            <div class="fw-semibold text-truncate">{{ $recent->title }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                {{ ucfirst($recent->status) }} · {{ $recent->created_at->diffForHumans() }}
                            </div>
                        </a>
                    @empty
                        <span class="text-muted">Belum ada aktivitas.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const mapReports = @json($mapReports);

    // Koordinat pusat masing-masing wilayah
    const regions = {
        all:      { lat: -7.3113, lng: 112.7289, zoom: 11 },
        surabaya: { lat: -7.2575, lng: 112.7521, zoom: 12 },
        sidoarjo: { lat: -7.4478, lng: 112.7183, zoom: 12 },
        gresik:   { lat: -7.1566, lng: 112.6555, zoom: 12 },
        madura:   { lat: -7.0833, lng: 113.2500, zoom: 10 },
        malang:   { lat: -7.9666, lng: 112.6326, zoom: 12 },
    };

    const miniMap = L.map('miniFeedMap').setView([regions.all.lat, regions.all.lng], regions.all.zoom);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(miniMap);

    let markersLayer = L.layerGroup().addTo(miniMap);

    function renderMarkers(selectedRegion) {
        markersLayer.clearLayers();
        const bounds = [];

        const filtered = mapReports.filter(item => {
            if (selectedRegion === 'all') return true;
            const loc = (item.location || '').toLowerCase();
            const title = (item.title || '').toLowerCase();
            return loc.includes(selectedRegion) || title.includes(selectedRegion);
        });

        filtered.forEach(item => {
            const marker = L.marker([item.latitude, item.longitude]).addTo(markersLayer);
            marker.bindPopup(`<strong>${item.title}</strong><br><small>${item.location} (${item.status})</small><br><a href="/publik/laporan/${item.id}">Lihat Detail</a>`);
            bounds.push([item.latitude, item.longitude]);
        });

        const labelWilayah = selectedRegion === 'all' ? 'semua wilayah' : selectedRegion.charAt(0).toUpperCase() + selectedRegion.slice(1);
        document.getElementById('mapCountText').textContent = `Menampilkan ${filtered.length} titik laporan di ${labelWilayah}.`;

        if (bounds.length > 1) {
            miniMap.fitBounds(bounds, { padding: [20, 20] });
        } else if (bounds.length === 1) {
            miniMap.setView(bounds[0], 14);
        } else if (regions[selectedRegion]) {
            miniMap.setView([regions[selectedRegion].lat, regions[selectedRegion].lng], regions[selectedRegion].zoom);
        }
    }

    renderMarkers('all');

    document.getElementById('regionFilter').addEventListener('change', function () {
        renderMarkers(this.value);
    });
</script>
@endpush
