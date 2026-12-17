@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush
@section('content')
<h4 class="mb-3">Kelola Seluruh Laporan (Admin)</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <table id="adminTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Pelapor</th>
                    <th>Judul & Lokasi</th>
                    <th>Kategori</th>
                    <th>Update Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $r)
                <tr>
                    <td>{{ $r->user->name }}</td>
                    <td><strong>{{ $r->title }}</strong><br><small>{{ $r->location }}</small></td>
                    <td>{{ $r->category->name }}</td>
                    <td>
                        <form action="{{ route('admin.reports.updateStatus', $r) }}" method="POST" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                                <option value="menunggu" {{ $r->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diproses" {{ $r->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $r->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <button class="btn btn-sm btn-success">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.reports.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>$(document).ready(() => { $('#adminTable').DataTable(); });</script>

@endpush
