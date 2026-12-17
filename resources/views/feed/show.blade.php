@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('feed.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        {{ strtoupper(substr($report->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $report->user->name }}</div>
                        <div class="text-muted small">{{ $report->created_at->format('d M Y, H:i') }} · {{ $report->category->name }}</div>
                    </div>
                </div>
                <span class="badge bg-{{ $report->status == 'selesai' ? 'success' : ($report->status == 'diproses' ? 'warning text-dark' : 'secondary') }}">
                    {{ ucfirst($report->status) }}
                </span>
            </div>

            <h4 class="fw-bold mb-2">{{ $report->title }}</h4>
            <p class="text-muted mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $report->location }}</p>

            <img src="{{ asset('storage/'.$report->photo_path) }}" class="img-fluid rounded-3 border w-100 mb-3" style="max-height: 450px; object-fit: cover;">

            <p style="white-space: pre-line;">{{ $report->description }}</p>

            @if($report->admin_note)
                <div class="alert alert-info rounded-3 mt-3">
                    <strong><i class="bi bi-shield-check me-1"></i> Tanggapan Admin:</strong><br>
                    {{ $report->admin_note }}
                </div>
            @endif

            @if($report->latitude && $report->longitude)
                <hr>
                <h6 class="fw-bold mb-2">Titik Koordinat GPS</h6>
                <div id="publicMap" style="height: 260px;" class="rounded-3 border mb-2"></div>
                <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" target="_blank" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-map me-1"></i> Buka di Google Maps
                </a>
            @endif
        </div>
    </div>
</div>
@endsection

@if($report->latitude && $report->longitude)
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const lat = {{ $report->latitude }};
    const lng = {{ $report->longitude }};
    const map = L.map('publicMap').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);
    L.marker([lat, lng]).addTo(map).bindPopup("{{ $report->title }}").openPopup();
</script>
@endpush
@endif
