<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,700;1,400&display=swap');

        @page { margin: 1cm; }
        body { font-family: 'Poppins', sans-serif; font-size: 10px; margin: 0; color: #333; }
        .header { border-bottom: 2px solid #1E2261; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #1E2261; margin: 0; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1E2261; color: white; padding: 8px 5px; text-align: left; font-size: 9px; }
        td { padding: 8px 5px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .status-badge { padding: 2px 5px; border-radius: 3px; font-weight: bold; font-size: 8px; }
        .tersedia { background: #dcfce7; color: #166534; }
        .kosong { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
    <h1>Laporan Koleksi Buku</h1>
    <p style="font-size: 11px; color: #444;">
        Kategori: <strong>{{ $labelKategori }}</strong> | 
        Status: <strong>{{ $labelStatus }}</strong> | 
        Dicetak pada: <strong>{{ date('d/m/Y H:i') }}</strong>
    </p>
</div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">ID Buku</th>
                <th width="35%">Judul & Penulis</th>
                <th width="15%">Kategori</th>
                <th width="10%">Tahun</th>
                <th width="10%">Stok</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $index => $book)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td style="font-weight: bold; color: #1E2261;">{{ $book->kode_buku }}</td>
                    <td>
                        <div style="font-weight: bold;">{{ $book->title }}</div>
                        <div style="color: #666; font-size: 9px;">{{ $book->author }}</div>
                    </td>
                    <td>{{ $book->cat }}</td>
                    <td style="text-align: center;">{{ $book->year ?? '-' }}</td>
                    <td style="text-align: center;">{{ $book->stok }}</td>
                    <td style="text-align: center;">
                        @if($book->stok > 0)
                            <span class="status-badge tersedia">Tersedia</span>
                        @else
                            <span class="status-badge kosong">Tidak Tersedia</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">Data Kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>