@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Dashboard CivicCare</h4>
    <a href="{{ route('dashboard.exportPdf') }}" class="btn btn-danger">Export Laporan PDF</a>
</div>
<div class="row mb-4">
    <div class="col-md-4"><div class="card text-bg-secondary p-3"><h5>Menunggu</h5><h2>{{ $menunggu }}</h2></div></div>
    <div class="col-md-4"><div class="card text-bg-warning p-3"><h5>Diproses</h5><h2>{{ $diproses }}</h2></div></div>
    <div class="col-md-4"><div class="card text-bg-success p-3"><h5>Selesai</h5><h2>{{ $selesai }}</h2></div></div>
</div>
<div class="card shadow-sm p-3">
    <h5 class="mb-3">Grafik Status Laporan</h5>
    <canvas id="statusChart" height="90"></canvas>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: ['Menunggu', 'Diproses', 'Selesai'],
        datasets: [{
            label: 'Jumlah Laporan',
            data: [{{ $menunggu }}, {{ $diproses }}, {{ $selesai }}],
            backgroundColor: ['#6c757d', '#ffc107', '#198754']
        }]
    }
});
</script>
@endpush
