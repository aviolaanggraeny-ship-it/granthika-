@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/detail_peminjaman.css') }}">
@endpush

@section('content')
<div class="detail-pinjam-wrapper">
    <div class="top-nav" style="display: flex; justify-content: space-between; align-items: center;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('riwayat') }}" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Detail Peminjaman Buku</h1>
    </div>
    <a href="{{ route('peminjaman.cetak_detail', $item->id) }}" class="btn-cetak" target="_blank">
        <i class="fa-solid fa-print"></i> Cetak Bukti
    </a>
</div>

    <div class="detail-main-grid">
        {{-- PANEL KIRI: Info Buku --}}
        <aside class="side-panel">
            <div class="book-sticky-card">
                <div class="image-box">
                    <img src="{{ asset('asset/' . $item->cover) }}" alt="Cover Buku">
                </div>
                
                {{-- Badge Status --}}
<div class="status-badge-container" style="margin-top: 15px; text-align: center;">
    @if($item->status == 'Menunggu' || $item->status == 'Menunggu Pengambilan')
        <div class="status-tag waiting">Menunggu Pengambilan</div>
    @elseif($item->status == 'Ditolak') 
        <div class="status-tag danger">Peminjaman Ditolak</div>
    @elseif($item->status == 'Dikembalikan' || $item->status == 'Dikembalikan')
        <div class="status-tag success">Dikembalikan</div>
    @elseif($item->status == 'Terlambat')
        <div class="status-tag danger">Terlambat</div>
    @elseif($item->status == 'Dalam Peninjauan')
        <div class="status-tag-main">Dalam Peninjauan</div>
    @else
        <div class="status-tag active">Sedang Dipinjam</div>
    @endif
</div>

                <h2 class="book-title-main" style="margin-top: 15px;">{{ $item->judul }}</h2>
                <p class="book-author-main">{{ $item->penulis }}</p>
            </div>
        </aside>

        {{-- PANEL KANAN: Detail Transaksi --}}
        <main class="info-panel">
            {{-- Card 1: Barcode/ID --}}
            <div class="info-card kode-peminjaman-card">
                <div class="kode-header">
                    <i class="fa-solid fa-barcode"></i>
                    <span>Kode Peminjaman</span>
                </div>
                <div class="kode-display">
                    {{ $item->kode_peminjaman ?? 'PJ-' . str_pad($item->id, 5, '0', STR_PAD_LEFT) }}
                </div>
                <p class="kode-instruction">Tunjukkan kode ini ke petugas untuk verifikasi buku.</p>
            </div>

            {{-- Card 2: Informasi Peminjam --}}
            <div class="info-card">
                <div class="section-header">
                    <i class="fa-solid fa-user-tag"></i> Informasi Peminjam
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Nama Lengkap</label>
                        <p>{{ $item->user->name ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>ID Anggota</label>
                        <p>USR-{{ str_pad($item->user_id, 3, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <p>{{ $item->user->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- Card 3: Status Waktu --}}
<div class="info-card">
    <div class="section-header">
        <i class="fa-solid fa-calendar-days"></i> Status Waktu
    </div>
    <div class="status-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
        <div class="status-item">
            <label>Tanggal Pinjam</label>
            <p>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</p>
        </div>
        
        <div class="status-item">
            <label>Batas Kembali</label>
            <p class="{{ !$item->tanggal_kembali && now() > $item->batas_kembali ? 'text-danger' : 'text-warning' }}" style="font-weight: 600;">
                {{ \Carbon\Carbon::parse($item->batas_kembali)->format('d M Y') }}
            </p>
        </div>

        <div class="status-item">
    <label>Tanggal Kembali</label>
    @if($item->status == 'Dalam Peninjauan')
        <p style="font-weight: 700; color: #d97706; font-style: italic;">
            <i class="fa-solid fa-spinner fa-spin-fast" style="margin-right: 4px;"></i> Proses Pengecekan
        </p>
    @elseif($item->status == 'Ditolak') 
        <p style="font-weight: 700; color: #dc2626;">
            -
        </p>
    @elseif($item->tanggal_kembali)
        <p style="font-weight: 700; color: #16a34a;">
            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
        </p>
    @else
        <p class="text-muted" style="font-weight: 400;">-</p>
    @endif
</div>
    </div>
</div>
            {{-- Card 4: Denda (Hanya muncul jika ada) --}}
            @if($item->total_denda > 0)
            <div class="info-card denda-card" style="border-left: 5px solid #dc2626; background: #fff5f5; padding: 20px; border-radius: 12px;">
                <div class="section-header" style="color: #dc2626; margin-bottom: 15px;">
                    <i class="fa-solid fa-circle-exclamation"></i> Informasi Denda
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Total Denda</label>
                        <p class="text-danger" style="font-size: 20px; font-weight: 800;">
                            Rp {{ number_format($item->total_denda, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="info-item">
                        <label>Status Pembayaran</label>
                        <p style="font-weight: 600;">
                            {{ in_array($item->status, ['Kembali', 'Dikembalikan']) ? '✅ Lunas' : '⏳ Menunggu Pembayaran' }}
                        </p>
                    </div>
                </div>
            </div>
            @endif
        </main>
    </div>
</div>
@endsection

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">
@if(in_array($item->status, ['Dipinjam', 'Terlambat']) && !$item->tanggal_kembali && $item->status != 'Dalam Peninjauan')
    <div class="floating-action">
        <button type="button" class="btn-kembali-floating" id="btnKembalikan" 
                data-route="{{ route('peminjaman.kembalikan', $item->id) }}" 
                data-riwayat="{{ route('riwayat') }}">
            <i class="fa-solid fa-rotate-left"></i>
            Kembalikan Buku
        </button>
    </div>
@endif
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/detail-peminjaman.js') }}"></script>
@endpush