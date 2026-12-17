<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Laporan CivicCare</title>
</head>
<body>
    <h2 style="text-align:center;">Rekap Laporan Kerusakan Fasilitas Umum - CivicCare</h2>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Pelapor</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r->user->name }}</td>
                <td>{{ $r->category->name }}</td>
                <td>{{ $r->title }}</td>
                <td>{{ $r->location }}</td>
                <td>{{ ucfirst($r->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
