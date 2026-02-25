@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
@endpush

@section('content')
<div class="peminjaman-wrapper">
    <div class="peminjaman-header">
        <h2>Riwayat Peminjaman Buku</h2>
        <p>Daftar buku yang telah Anda baca dan kembalikan ke Granthika Library.</p>
    </div>

    @if($daftarRiwayat->isEmpty())
        <div class="empty-state">
            <i class="fa-solid fa-inbox"></i>
            <p style="font-size: 16px; font-weight: 500;">Belum ada riwayat peminjaman</p>
            <p style="font-size: 14px; margin-top: 5px;">Mulai pinjam buku sekarang untuk melihat riwayat peminjaman!</p>
        </div>
    @else
        <div class="peminjaman-grid">
            @foreach($daftarRiwayat as $item)
            @php $status = strtolower($item->status); @endphp
            <div class="pinjam-card">
                <div class="pinjam-content">
                    <div class="book-cover">
                        <img src="{{ asset('asset/' . $item->cover) }}" alt="Cover">
                    </div>
                    <div class="book-details">
                        <div class="status-row">
    @if($status == 'menunggu')
        <span class="badge-waiting">Menunggu Pengambilan</span>
    @elseif($status == 'ditolak') 
        <span class="badge-rejected">Peminjaman Ditolak</span>
    @elseif($status == 'dipinjam')
        <span class="badge-active">Sedang Dipinjam</span>
    @elseif($status == 'dalam peninjauan')
        <span class="badge-waiting-deep">Dalam Peninjauan</span>
    @elseif(in_array($status, ['dikembalikan']))
        <span class="badge-returned">Sudah Dikembalikan</span>
    @elseif($status == 'terlambat')
        <span class="badge-late">Terlambat Kembali</span>
    @endif
    <span class="id-peminjaman">{{ $item->kode_peminjaman ?? 'PJ-' . str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</span>
</div>

<h3 class="book-title">{{ $item->judul }}</h3>
<p class="book-author">Penulis: {{ $item->penulis }}</p>

<div class="date-info">
    <div class="date-item">
        <small>Tanggal Pinjam</small>
        <p>{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-' }}</p>
    </div>
    <div class="date-item">
        <small>Tanggal Kembali</small>
        <p>
            @if(in_array($status, ['dikembalikan', 'terlambat']))
                @php
                    $tglKembali = \Carbon\Carbon::parse($item->tanggal_kembali);
                    $tglTenggat = \Carbon\Carbon::parse($item->batas_kembali);
                    $warnaTgl = $tglKembali->gt($tglTenggat) ? '#dc2626' : '#059669';
                @endphp
                <span style="color: {{ $warnaTgl }}; font-weight: 600;">
                    {{ $tglKembali->format('d M Y') }}
                </span>
            @elseif($status == 'dalam peninjauan')
                <span style="color: #D97706; font-weight: 600; font-style: italic;">
                    Proses Pengecekan...
                </span>
            @elseif($status == 'ditolak') 
                <span style="color: #dc2626; font-weight: 600;">
                    -
                </span>
            @else
                <span style="color: #94a3b8; font-weight: 500;">Belum Kembali</span>
            @endif
        </p>
    </div>
</div>

                        {{-- BOX DENDA --}}
                        @if($item->total_denda > 0)
                            <div style="margin-top: 15px; padding: 10px 15px; background: #fff5f5; border-left: 4px solid #feb2b2; border-radius: 8px;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 11px; color: #c53030; font-weight: 700;">
                                        <i class="fa-solid fa-triangle-exclamation"></i> 
                                        {{ in_array($status, ['dikembalikan']) ? 'Denda Dibayar' : 'Denda Terlambat' }}
                                    </span>
                                    <span style="font-size: 13px; color: #c53030; font-weight: 700;">
                                        Rp {{ number_format($item->total_denda, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pinjam-footer">
    <div class="button-group">
        <a href="{{ route('peminjaman.detail', $item->id) }}" class="btn-detail">
            Lihat Detail
        </a>

        {{-- Cek agar status bukan 'ditolak' sebelum menampilkan tombol ulasan --}}
        @if(in_array($status, ['dikembalikan', 'terlambat']))
            @if($item->ulasan) 
                <a href="{{ route('buku.detail', $item->book_id) }}#review-container" class="btn-ulasan">
                    Lihat Ulasan
                </a>
            @else
                <a href="{{ route('ulasan.create', $item->id) }}" class="btn-ulasan">
                    Beri Ulasan
                </a>
            @endif
        @endif
    </div>
</div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection