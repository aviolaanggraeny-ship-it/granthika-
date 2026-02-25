@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<div class="container">

    <header class="welcome-section" style="display: block !important; text-align: left !important; margin-bottom: 30px !important;">
        <h1 style="margin: 0 !important; display: block !important; text-align: left !important; color: #1E2261 !important;">
            Halo, {{ Auth::guard('petugas')->user()->name ?? 'Petugas' }}!
        </h1>
        <p style="margin: 5px 0 0 0 !important; display: block !important; text-align: left !important; color: #718096 !important; font-size: 14px !important; width: 100% !important;">
            Pantau aktivitas dan kelola aset perpustakaan Anda dengan mudah.
        </p>
    </header>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="fa-solid fa-book"></i>
            </div>
            <div class="stat-content">
                <h4>Total Buku</h4>
                <p>{{ $totalBuku }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-content">
                <h4>Total Pengguna</h4>
                <p>{{ $totalUser }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-orange">
                <i class="fa-solid fa-exchange-alt"></i>
            </div>
            <div class="stat-content">
                <h4>Peminjaman Aktif</h4>
                <p>{{ $totalPeminjaman }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-red">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="stat-content">
                <h4>Tagihan Denda</h4>
                <p class="currency">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Tabel Section di Dashboard --}}
    <div class="koleksi-table-container" style="margin-top: 30px;">
        <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; padding: 20px;">
            <h3 style="color: #1E2261; margin: 0; font-weight: 700;">Peminjaman Terbaru</h3>
            <a href="{{ route('petugas.peminjaman.index') }}" class="btn-view-all">Lihat Semua</a>
        </div>

        <table class="koleksi-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Kode Peminjaman</th>
                    <th>Peminjam</th>
                    <th>Judul Buku & Penulis</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanTerbaru as $pinjam)
                @php 
                    // Mengubah TRX menjadi PJ
                    $pjCode = $pinjam->kode_peminjaman ?? 'PJ-' . str_pad($pinjam->id, 4, '0', STR_PAD_LEFT); 
                    $statusDb = strtolower(trim($pinjam->status));

                    $badgeClass = match($statusDb) {
                        'dipinjam'  => 'status-blue',
                        'menunggu'  => 'status-yellow',
                        'terlambat' => 'status-red',
                        'dikembalikan' => 'status-green',
                        'ditolak'   => 'status-danger',
                        default     => 'status-gray',
                    };
                @endphp
                <tr>
                    {{-- 1. Kode Pinjam --}}
                    <td class="user-id-cell"><strong>{{ $pjCode }}</strong></td>
                    
                    {{-- 2. Peminjam --}}
                    <td>
                        <div class="book-info-wrapper">
                            <span class="book-title">{{ $pinjam->user->name }}</span>
                            <span class="book-author">ID: USR-{{ str_pad($pinjam->user_id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </td>

                    {{-- 3. Judul Buku & Penulis --}}
                    <td>
                        <div class="book-info-wrapper">
                            <span class="book-title">{{ $pinjam->book->title ?? 'Buku Dihapus' }}</span>
                            <span class="book-author">{{ $pinjam->book->author ?? 'N/A' }}</span>
                        </div>
                    </td>

                    {{-- 4. Tanggal Pinjam --}}
                    <td class="text-center">
                        <span class="tanggal-text">
                            {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                        </span>
                    </td>

                    {{-- 5. Status --}}
                    <td>
                        <span class="status-badge-custom {{ $badgeClass }}">
                            {{ ucfirst($pinjam->status) }}
                        </span>
                    </td>

                    {{-- 6. Aksi --}}
                    <td class="text-center">
                        <div class="action-buttons">
                            @if($statusDb == 'menunggu')
                                <form action="{{ route('admin.peminjaman.konfirmasi', $pinjam->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-icon btn-approve" title="Setujui">
                                        <i class="fa fa-check-circle"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.peminjaman.tolak', $pinjam->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-icon btn-reject" title="Tolak">
                                        <i class="fa fa-times-circle"></i>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.peminjaman.show', $pinjam->id) }}" class="btn-icon btn-detail" title="Detail">
                                    <i class="fa-regular fa-file-lines"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: #718096;">
                        <i class="fa fa-folder-open" style="font-size: 24px; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                        Belum ada data peminjaman terbaru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection