@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Form Laporan Kerusakan Fasilitas Umum</h4>
        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Kategori Kerusakan</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Judul Laporan</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat / Patokan Lokasi</label>
                <input type="text" name="location" class="form-control" placeholder="Contoh: Depan Gerbang Telkom University Surabaya" required>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="mb-0">Titik GPS (Klik peta atau pakai tombol)</label>
                    <button type="button" id="btnGps" class="btn btn-sm btn-success">
                        Ambil Lokasi Saya (GPS)
                    </button>
                </div>
                <div id="map" style="height: 280px;" class="rounded border mb-2"></div>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="latitude" id="latitude" class="form-control form-control-sm" placeholder="Latitude" readonly>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="longitude" id="longitude" class="form-control form-control-sm" placeholder="Longitude" readonly>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label>Foto Bukti (JPG/PNG, max 2MB)</label>
                <input type="file" name="photo" class="form-control" accept="image/*" required>
            </div>
            <button class="btn btn-primary">Kirim Laporan</button>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const defaultLat = -7.3114;
    const defaultLng = 112.7289;

    const map = L.map('map').setView([defaultLat, defaultLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    function setCoords(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);
        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], 16);
    }

    marker.on('dragend', function () {
        const pos = marker.getLatLng();
        setCoords(pos.lat, pos.lng);
    });

    map.on('click', function (e) {
        setCoords(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('btnGps').addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Browser tidak mendukung GPS.');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            function (position) {
                setCoords(position.coords.latitude, position.coords.longitude);
            },
            function () {
                alert('Gagal mengambil lokasi. Pastikan izin lokasi (Location) di browser diaktifkan.');
            },
            { enableHighAccuracy: true }
        );
    });
</script>
@endpush
