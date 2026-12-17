@extends('layouts.app')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4>{{ $report->title }}</h4>
        <p class="text-muted">{{ $report->category->name }} | Lokasi: {{ $report->location }}</p>
        <img src="{{ asset('storage/'.$report->photo_path) }}" class="img-fluid rounded mb-3" style="max-height: 350px;">
        <p><strong>Deskripsi:</strong><br>{{ $report->description }}</p>
        <p><strong>Status:</strong> <span class="badge bg-primary">{{ ucfirst($report->status) }}</span></p>
        @if($report->admin_note)
            <div class="alert alert-info"><strong>Catatan Admin:</strong> {{ $report->admin_note }}</div>
        @endif
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection