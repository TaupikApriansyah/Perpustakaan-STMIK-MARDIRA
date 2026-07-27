<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengunjung Bulanan</title>
    <style>
        body{font-family:Arial,sans-serif;font-size:11px;color:#222;margin:24px}
        h1{font-size:20px;margin:0 0 4px 0;text-align:center}
        h2{font-size:14px;margin:18px 0 8px 0}
        .meta{text-align:center;color:#555;margin-bottom:16px}
        .summary{width:100%;border-collapse:collapse;margin-bottom:14px}
        .summary td{border:1px solid #222;padding:8px;text-align:center}
        .summary .label{font-size:10px;color:#555;text-transform:uppercase;font-weight:bold}
        .summary .value{font-size:18px;font-weight:bold;margin-top:4px}
        table{width:100%;border-collapse:collapse;margin-top:8px}
        th,td{border:1px solid #222;padding:6px;text-align:left;vertical-align:top}
        th{background:#f2f2f2;font-weight:bold}
        .center{text-align:center}
        .small{font-size:10px;color:#555}
        .page-break{page-break-before:always}
    </style>
</head>
<body>
    <h1>Laporan Pengunjung Bulanan Perpustakaan</h1>
    <div class="meta">Periode: {{ $bulan->translatedFormat('F Y') }} | Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</div>

    <table class="summary">
        <tr>
            <td><div class="label">Total Kunjungan</div><div class="value">{{ $totalPengunjung }}</div></td>
            <td><div class="label">Pengunjung Unik</div><div class="value">{{ $pengunjungUnik }}</div></td>
            <td><div class="label">Jumlah Program Studi</div><div class="value">{{ $rekapProdi->count() }}</div></td>
        </tr>
    </table>

    <h2>Rekap per Program Studi</h2>
    <table>
        <thead>
            <tr>
                <th style="width:40px" class="center">No</th>
                <th>Program Studi</th>
                <th style="width:120px" class="center">Jumlah Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapProdi as $prodi => $jumlah)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $prodi }}</td>
                    <td class="center">{{ $jumlah }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rekap Harian</h2>
    <table>
        <thead>
            <tr>
                <th style="width:40px" class="center">No</th>
                <th>Tanggal</th>
                <th style="width:120px" class="center">Total Kunjungan</th>
                <th style="width:120px" class="center">Pengunjung Unik</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapTanggal as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item['label'] }}</td>
                    <td class="center">{{ $item['total'] }}</td>
                    <td class="center">{{ $item['pengunjung_unik'] }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rekap Kunjungan per Mahasiswa</h2>
    <table>
        <thead>
            <tr>
                <th style="width:40px" class="center">No</th>
                <th>Nama</th>
                <th style="width:110px">NIM</th>
                <th>Program Studi</th>
                <th style="width:100px" class="center">Total Kunjungan</th>
                <th style="width:120px">Terakhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapMahasiswa as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['nim'] }}</td>
                    <td>{{ $row['program_studi'] }}</td>
                    <td class="center">{{ $row['total_kunjungan'] }}</td>
                    <td>{{ $row['kunjungan_terakhir'] }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>
    <h2>Detail Kunjungan Mahasiswa</h2>
    <table>
        <thead>
            <tr>
                <th style="width:35px" class="center">No</th>
                <th>Nama</th>
                <th style="width:95px">NIM</th>
                <th>Program Studi</th>
                <th style="width:105px">Tanggal/Waktu</th>
                <th style="width:90px">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $attendance->nama }}</td>
                    <td>{{ $attendance->nim }}</td>
                    <td>{{ $attendance->program_studi ?: '-' }}</td>
                    <td>{{ optional($attendance->waktu_absen)->format('d/m/Y H:i') }}</td>
                    <td>{{ strtoupper(str_replace('_',' ', $attendance->status_verifikasi)) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Tidak ada kunjungan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
