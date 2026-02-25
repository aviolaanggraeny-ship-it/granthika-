<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Peminjaman - {{ $item->kode_peminjaman }}</title>
    <style>
        /* Menggunakan font sistem jika Poppins gagal load di PDF generator */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

        @page { 
            size: a5 portrait; 
            margin: 0; 
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            font-size: 10px; 
            line-height: 1.4;
            color: #334155;
            margin: 0;
            padding: 1.5cm; /* Padding standar agar tidak terpotong saat cetak */
            background: #fff;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #1E2261;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .header h1 {
            color: #1E2261;
            font-size: 18px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header p {
            color: #64748b;
            font-size: 8px;
            margin: 2px 0 0 0;
            letter-spacing: 0.5px;
        }

        .main-info {
            text-align: center;
            background: #f8fafc;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
        }

        .kode-label {
            font-size: 8px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .kode-peminjaman {
            display: block;
            color: #1E2261;
            font-family: monospace;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        /* Status Colors */
        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-dipinjam { background: #dbeafe; color: #1e40af; }
        .status-terlambat { background: #fee2e2; color: #991b1b; }
        .status-dikembalikan { background: #dcfce7; color: #166534; }
        .status-ditolak { background: #fee2e2; color: #991b1b; }

        .section-title {
            font-size: 9px;
            font-weight: bold;
            color: #1E2261;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 8px;
            padding-bottom: 3px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        td { padding: 3px 0; vertical-align: top; }
        .label { color: #64748b; width: 40%; }
        .value { color: #1e293b; font-weight: bold; text-align: right; }

        .book-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .denda-box {
            background: #fff1f2;
            border: 1px solid #fda4af;
            color: #be123c;
            padding: 8px;
            text-align: center;
            border-radius: 6px;
            margin-top: 5px;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px dashed #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Granthika</h1>
        <p>E-Library Management System</p>
    </div>
    
    <div class="main-info">
        <div class="kode-label">Kode Peminjaman</div>
        <div class="kode-peminjaman">{{ $item->kode_peminjaman ?? 'PJ-' . str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</div>
        <div class="status-badge status-{{ strtolower(str_replace(' ', '-', $item->status)) }}">
            {{ $item->status }}
        </div>
    </div>
    
    <div class="section-title">Detail Peminjam</div>
    <table>
        <tr>
            <td class="label">Nama Lengkap</td>
            <td class="value">{{ $item->user->name }}</td>
        </tr>
        <tr>
            <td class="label">ID Anggota</td>
            <td class="value">USR-{{ str_pad($item->user_id, 3, '0', STR_PAD_LEFT) }}</td>
        </tr>
    </table>

    <div class="section-title">Informasi Buku</div>
    <div class="book-card">
        <div style="font-weight: bold; color: #1e293b; font-size: 11px;">{{ $item->judul }}</div>
        <div style="font-size: 9px; color: #64748b;">{{ $item->penulis }}</div>
    </div>

    <div class="section-title">Waktu & Transaksi</div>
    <table>
        <tr>
            <td class="label">Tanggal Pinjam</td>
            <td class="value">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Batas Kembali</td>
            <td class="value" style="color: #dc2626;">{{ \Carbon\Carbon::parse($item->batas_kembali)->format('d/m/Y') }}</td>
        </tr>
        @if($item->tanggal_kembali)
        <tr>
            <td class="label">Tanggal Kembali</td>
            <td class="value">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
        </tr>
        @endif
    </table>

    @if($item->total_denda > 0)
    <div class="denda-box">
        <div style="font-size: 7px; text-transform: uppercase;">Total Denda</div>
        <div style="font-size: 12px; font-weight: bold;">Rp {{ number_format($item->total_denda, 0, ',', '.') }}</div>
    </div>
    @endif

    <div class="footer">
        <p>Dokumen ini dihasilkan secara otomatis oleh sistem Granthika.</p>
        <p>
            Dicetak oleh: 
            <strong>
                @if(Auth::guard('admin')->check())
                    {{ Auth::guard('admin')->user()->name }} (Admin)
                @elseif(Auth::guard('petugas')->check())
                    {{ Auth::guard('petugas')->user()->name }} (Petugas)
                @else
                    {{ Auth::user()->name }}
                @endif
            </strong> 
            | {{ date('d/m/Y H:i') }}
        </p>
        <p style="margin-top: 5px; font-weight: bold; color: #1E2261;">Terima kasih telah menggunakan layanan kami!</p>
    </div>
</body>
</html>