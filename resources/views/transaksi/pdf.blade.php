<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Peralatan Laboratorium</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #2c3e50; padding-bottom: 10px; }
        .header h3 { margin: 0; color: #2c3e50; font-size: 16px; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #555; }
        .info-cetak { margin-bottom: 14px; line-height: 1.6; }
        .info-cetak b { display: inline-block; width: 120px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background-color: #2c3e50; color: #fff; padding: 8px; text-align: center; font-size: 11px; text-transform: uppercase; }
        td { border: 1px solid #ddd; padding: 7px 8px; text-align: left; }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        .text-center { text-align: center; }
        .summary { margin-top: 14px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h3>LAPORAN TRANSAKSI PEMINJAMAN PERALATAN LABORATORIUM</h3>
        <p>Sistem Peminjaman Peralatan Laboratorium &bull; Studi Kasus UAS Pemrograman Web Lanjut</p>
    </div>

    <div class="info-cetak">
        <b>Dicetak Oleh</b>: {{ $user->name }} ({{ strtoupper($user->role) }})<br>
        <b>Waktu Cetak</b>: {{ now()->format('d-m-Y H:i') }} WIB<br>
        <b>Filter Status</b>: {{ $statusFilter ? strtoupper($statusFilter) : 'SEMUA STATUS' }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="10%">Kode Alat</th>
                <th width="22%">Nama Alat</th>
                <th width="20%">Peminjam</th>
                <th width="8%">Jumlah</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="12%">Tgl Kembali</th>
                <th width="11%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $t)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $t->peralatan->kode_alat ?? '-' }}</td>
                    <td>{{ $t->peralatan->nama_alat ?? '-' }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                    <td class="text-center">{{ $t->jumlah }}</td>
                    <td class="text-center">{{ $t->tanggal_pinjam->format('Y-m-d') }}</td>
                    <td class="text-center">{{ $t->tanggal_kembali ? $t->tanggal_kembali->format('Y-m-d') : '-' }}</td>
                    <td class="text-center">{{ $t->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data transaksi peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <b>Total Transaksi:</b> {{ $transaksi->count() }} &nbsp;|&nbsp;
        <b>Dipinjam:</b> {{ $transaksi->where('status', 'dipinjam')->count() }} &nbsp;|&nbsp;
        <b>Dikembalikan:</b> {{ $transaksi->where('status', 'dikembalikan')->count() }} &nbsp;|&nbsp;
        <b>Total Unit Dipinjam:</b> {{ $transaksi->where('status', 'dipinjam')->sum('jumlah') }}
    </div>
</body>
</html>
