@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/detail_peminjaman.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@endpush

@section('content')

<div class="detail-pinjam-wrapper">
    {{-- Navigasi Atas --}}
    <div class="top-nav" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            @php
                $ulasan = \App\Models\Ulasan::where('book_id', $item->book_id)
                            ->where('user_id', $item->user_id)
                            ->first();
                $statusRaw = $item->status; 
                $statusLower = strtolower(trim($item->status));
            @endphp

            @if(Auth::guard('admin')->check())
                <a href="/admin/peminjaman-buku" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            @elseif(Auth::guard('petugas')->check())
                <a href="/petugas/peminjaman" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            @else
                <a href="/peminjaman" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            @endif
            
            <h1 class="page-title" style="margin: 0;">Detail Peminjaman</h1>
        </div>

        {{-- Tombol Cetak (Hanya muncul jika status bukan ditolak/menunggu) --}}
        @if(!in_array($statusLower, ['menunggu', 'ditolak', 'menunggu pengambilan']))
            <a href="{{ route('peminjaman.cetak_detail', $item->id) }}" class="btn-cetak" target="_blank">
                <i class="fa-solid fa-print"></i> <span>Cetak Bukti</span>
            </a>
        @endif
    </div>

    <div class="detail-main-grid">
        {{-- Panel Samping --}}
        <aside class="side-panel">
    <div class="book-sticky-card">
        <div class="image-box">
            <img src="{{ asset('asset/' . ($item->cover ?? 'book-default.png')) }}" alt="Cover Buku">
        </div>
        
        <div class="status-badge-container" style="margin-top: 15px; text-align: center;">
    @php $s = strtolower(trim($item->status)); @endphp

    @if($s == 'menunggu' || $s == 'menunggu pengambilan')
        <div class="status-tag waiting">Menunggu Pengambilan</div>
    @elseif($s == 'terlambat')
        <div class="status-tag danger">Terlambat</div>
    @elseif($s == 'dalam peninjauan')
        <div class="status-tag-main">Dalam Peninjauan</div>
    @elseif($s == 'ditolak')
        <div class="status-tag danger">Peminjaman Ditolak</div>
    @elseif($s == 'dikembalikan') {{-- TAMBAHKAN INI --}}
        <div class="status-tag success">Sudah Dikembalikan</div>
    @else
        <div class="status-tag active">Sedang Dipinjam</div>
    @endif
</div>

        <h2 class="book-title-main" style="margin-top: 15px;">{{ $item->judul }}</h2>
        <p class="book-author-main">{{ $item->penulis }}</p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

        @if($item->status == 'Dikembalikan')
    <div style="margin-top: 15px; text-align: center; border-top: 1px dashed #e2e8f0; padding-top: 15px;">
        @if($ulasan)
            <button type="button" 
                class="btn-lihat-ulasan"
                onclick="showUlasanModal(this)" 
                data-rating="{{ $ulasan->rating }}"
                data-ulasan="{{ $ulasan->ulasan }}"
                data-tanggal="{{ $ulasan->created_at->format('d M Y') }}"
                style="background-color: #1E2261; color: white; border: none; padding: 10px 16px; border-radius: 10px; cursor: pointer; font-weight: 500; width: 100%; font-size: 12px; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 6px;">
                <i class="fa-solid fa-message"></i> Lihat Ulasan
            </button>
        @else
            <span style="font-size: 11px; color: #94a3b8; font-style: italic;">
                <i class="fa-regular fa-comment-dots"></i> Belum ada ulasan
            </span>
        @endif
    </div>
@endif
    </div>
</aside>
        <main class="info-panel">

            {{-- 1. Kode Peminjaman --}}
            <div class="info-card kode-peminjaman-card">
                <div class="kode-header">
                    <i class="fa-solid fa-barcode"></i>
                    <span>Kode Peminjaman</span>
                </div>
                <div class="kode-display">
                    {{ $item->kode_peminjaman ?? 'PJ-' . str_pad($item->id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>

            {{-- 2. Data Peminjam --}}
            <div class="info-card">
                <div class="section-header">
                    <i class="fa-solid fa-user-gear"></i> Data Peminjam
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Nama Lengkap</label>
                        <p>{{ $item->user->name ?? 'User Tidak Ditemukan' }}</p>
                    </div>
                    <div class="info-item">
                        <label>ID Anggota</label>
                        <p>USR-{{ str_pad($item->user_id, 3, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <p>{{ $item->user->email ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Total Denda</label>
                        <p class="{{ ($item->total_denda ?? 0) > 0 ? 'text-danger' : '' }}" style="font-weight: 700;">
                            Rp {{ number_format($item->total_denda ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- 3. Waktu Peminjaman --}}
            <div class="info-card">
                <div class="section-header">
                    <i class="fa-solid fa-calendar-days"></i> Waktu Peminjaman
                </div>
                <div class="status-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                    <div class="status-item">
                        <label>Tanggal Pinjam</label>
                        <p>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</p>
                    </div>
                    <div class="status-item">
                        <label>Batas Kembali</label>
                        <p class="text-warning" style="font-weight: 600;">{{ \Carbon\Carbon::parse($item->batas_kembali)->format('d M Y') }}</p>
                    </div>
                    <div class="status-item">
                    <label>Tanggal Kembali</label>
                    @if($item->status == 'Dalam Peninjauan')
                        <p style="color: #d97706; font-weight: 700; font-style: italic;">
                            <i class="fa-solid fa-clock-rotate-left"></i> Proses Pengecekan
                        </p>
                    @elseif($item->tanggal_kembali)
                        @php
                            $tglKembali = \Carbon\Carbon::parse($item->tanggal_kembali);
                            $tglTenggat = \Carbon\Carbon::parse($item->batas_kembali);
                            $color = $tglKembali->gt($tglTenggat) ? '#dc2626' : '#16a34a';
                        @endphp
                        <p style="color: {{ $color }}; font-weight: 700;">{{ $tglKembali->format('d M Y') }}</p>
                    @else
                        <p class="text-muted" style="font-style: italic;">-</p>
                    @endif
                </div>
                </div>
            </div>

            {{-- 4. TOMBOL AKSI --}}
            <div style="margin-top: 25px;">
                @php $statusLower = strtolower($statusRaw); @endphp

                @if($statusLower == 'menunggu' || $statusLower == 'menunggu pengambilan')
                    @php
                        $routeAction = Auth::guard('admin')->check() ? route('admin.peminjaman.konfirmasi', $item->id) : route('petugas.peminjaman.konfirmasi', $item->id);
                    @endphp
                    <form action="{{ $routeAction }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-confirm" style="background-color: #22c55e; color: white; border: none; padding: 15px; border-radius: 10px; cursor: pointer; font-weight: 600; width: 100%; font-size: 16px;">
                            <i class="fa fa-check"></i> Konfirmasi Peminjaman
                        </button>
                    </form>

                @elseif($statusLower == 'dalam peninjauan')
                    @php
                        $routeReturn = Auth::guard('admin')->check() ? route('admin.peminjaman.konfirmasiSelesai', $item->id) : route('petugas.peminjaman.konfirmasiSelesai', $item->id);
                    @endphp
                    <form action="{{ $routeReturn }}" method="POST">
                        @csrf
                        <div class="floating-action">
                        <button type="submit" class="btn-kembali-floating">
                            <i class="fa-solid fa-rotate-left"></i> Konfirmasi Pengembalian Selesai
                        </button>
                        </div>
                    </form>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/show.js') }}"></script>
@endpush