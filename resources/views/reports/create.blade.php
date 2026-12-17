@extends('layouts.app')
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
                <label>Lokasi Kejadian</label>
                <input type="text" name="location" class="form-control" required>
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