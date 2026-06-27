<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pengunjung</title>
    <style>
        body{font-family:Arial,sans-serif;font-size:12px;color:#222}
        h1{font-size:18px;margin-bottom:4px}
        .small{font-size:11px;color:#666;margin-bottom:14px}
        table{width:100%;border-collapse:collapse}
        th,td{border:1px solid #ddd;padding:6px;text-align:left;vertical-align:top}
        th{background:#f1f1f1}
    </style>
</head>
<body>
    <h1>Rekap Pengunjung Perpustakaan</h1>
    <div class="small">Periode: {{ $bulan->translatedFormat('F Y') }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>NIM</th><th>Kelas</th><th>Program Studi</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->anggota->kelas ?? '-' }}</td>
                    <td>{{ $item->program_studi ?: '-' }}</td>
                    <td>{{ optional($item->waktu_absen)->format('d/m/Y') }}</td>
                    <td>{{ optional($item->waktu_absen)->format('H:i') }}</td>
                    <td>{{ $visitCountsAllTime[$item->nim] ?? 1 }} kali</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $item->status_verifikasi)) }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
