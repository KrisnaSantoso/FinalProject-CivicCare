@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Riwayat Laporan Saya</h4>
    <a href="{{ route('reports.create') }}" class="btn btn-primary">+ Buat Laporan</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $r)
                <tr>
                    <td><img src="{{ asset('storage/'.$r->photo_path) }}" width="80" class="rounded"></td>
                    <td>{{ $r->title }}</td>
                    <td>{{ $r->category->name }}</td>
                    <td>{{ $r->location }}</td>
                    <td>
                        <span class="badge bg-{{ $r->status == 'selesai' ? 'success' : ($r->status == 'diproses' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($r->status) }}
                        </span>
                    </td>
                    <td><a href="{{ route('reports.show', $r) }}" class="btn btn-sm btn-info text-white">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection