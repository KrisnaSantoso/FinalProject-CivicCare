@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4>{{ $report->title }}</h4>
        <p class="text-muted">{{ $report->category->name }} | Lokasi: {{ $report->location }}</p>
        <img src="{{ asset('storage/'.$report->photo_path) }}" class="img-fluid rounded mb-3" style="max-height: 350px;">
        <p><strong>Deskripsi:</strong><br>{{ $report->description }}</p>
        <p><strong>Status:</strong> <span class="badge bg-primary">{{ ucfirst($report->status) }}</span></p>

        @if($report->latitude && $report->longitude)
            <hr>
            <h6>Titik Lokasi GPS ({{ $report->latitude }}, {{ $report->longitude }})</h6>
            <div id="detailMap" style="height: 260px;" class="rounded border mb-3"></div>
            <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" target="_blank" class="btn btn-sm btn-outline-success mb-3">
                Buka di Google Maps
            </a>
        @endif

        @if($report->admin_note)
            <div class="alert alert-info"><strong>Catatan Admin:</strong> {{ $report->admin_note }}</div>
        @endif
        <div>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">Kembali</a>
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
    const map = L.map('detailMap').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);
    L.marker([lat, lng]).addTo(map).bindPopup("{{ $report->title }}").openPopup();
</script>
@endpush
@endif
