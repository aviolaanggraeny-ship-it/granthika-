<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,700;1,400&display=swap');

        @page { margin: 1cm; size: landscape; }
        body { font-family: 'Poppins', sans-serif; font-size: 10px; margin: 0; color: #333; }
        .header { border-bottom: 2px solid #1E2261; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #1E2261; margin: 0; font-size: 18px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #1E2261; color: white; padding: 8px 5px; text-align: left; font-size: 9px; }
        td { padding: 8px 5px; border-bottom: 1px solid #eee; vertical-align: middle; }
        
        /* Badge Status Konsisten dengan Koleksi & Pengguna */
        .status-badge { padding: 2px 5px; border-radius: 3px; font-weight: bold; font-size: 8px; text-transform: uppercase; }
        .menunggu { background: #fef3c7; color: #92400e; } /* Kuning */
        .dipinjam { background: #dbeafe; color: #1e40af; } /* Biru */
        .dikembalikan { background: #dcfce7; color: #166534; }  /* Hijau */
        .terlambat { background: #fee2e2; color: #991b1b; } /* Merah */
        .ditolak { background: #fee2e2; color: #991b1b; } /* Merah */
        .dalam-peninjauan { background: #fef3c7; color: #92400e; } /* Merah */
        
        .trx-id { font-weight: bold; color: #1E2261; }
        .amount { font-family: 'Courier New', Courier, monospace; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
    <h1>Laporan Peminjaman Buku</h1>
    <p style="font-size: 11px; color: #444;">
        Periode: <strong>{{ $labelPeriode }}</strong> | 
        Status: <strong>{{ $labelStatus }}</strong> | 
        Dicetak pada: <strong>{{ date('d/m/Y H:i') }}</strong>
    </p>
</div>

    <table>
        <thead>
            <tr>
                <th width="3%" style="text-align: center;">No</th>
                <th width="10%">Kode Pinjam</th>
                <th width="15%">Nama Peminjam</th>
                <th width="22%">Judul Buku</th>
                <th width="10%">Tgl Pinjam</th>
                <th width="10%">Batas Kembali</th>
                <th width="10%">Tgl Kembali</th>
                <th width="10%" style="text-align: center;">Status</th>
                <th width="10%" style="text-align: right;">Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $index => $pinjam)
                @php $status = strtolower($pinjam->status); @endphp
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td class="trx-id">{{ $pinjam->kode_peminjaman ?? 'TRX-'.str_pad($pinjam->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td style="font-weight: bold;">{{ $pinjam->user->name }}</td>
                    <td>{{ $pinjam->judul ?? $pinjam->book->title ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($pinjam->batas_kembali)->format('d/m/Y') }}</td>
                    <td>{{ $pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
                    <td style="text-align: center;">
                        @if(Str::contains($status, 'menunggu'))
                            <span class="status-badge menunggu">Menunggu</span>
                        @elseif(Str::contains($status, 'dipinjam'))
                            <span class="status-badge dipinjam">Dipinjam</span>
                        @elseif(Str::contains($status, 'dikembalikan'))
                            <span class="status-badge dikembalikan">Dikembalikan</span>
                        @elseif(Str::contains($status, 'terlambat'))
                            <span class="status-badge terlambat">Terlambat</span>
                        @elseif(Str::contains($status, 'ditolak'))
                            <span class="status-badge ditolak">Ditolak</span>
                        @elseif(Str::contains($status, 'dalam peninjauan'))
                            <span class="status-badge dalam-peninjauan">Dalam Peninjauan</span>
                        @else
                            <span class="status-badge">{{ $pinjam->status }}</span>
                        @endif
                    </td>
                    <td style="text-align: right;" class="amount">
                        {{ $pinjam->total_denda > 0 ? 'Rp '.number_format($pinjam->total_denda, 0, ',', '.') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">Tidak ada data peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>