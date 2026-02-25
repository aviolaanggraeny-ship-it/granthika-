@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
<div class="container">

    <header class="welcome-section" style="display: block !important; text-align: left !important; margin-bottom: 30px !important;">
        <h1 style="margin: 0 !important; display: block !important; text-align: left !important; color: #1E2261 !important;">Halo, {{ $user->name }}!</h1>
        <p style="margin: 5px 0 0 0 !important; display: block !important; text-align: left !important; color: #718096 !important; font-size: 14px !important; width: 100% !important;">Kelola peminjaman buku dan temukan koleksi bacaan favoritmu dengan mudah di sini.</p>
    </header>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <div class="stat-content">
                <h4>Pinjaman Aktif</h4>
                <p>{{ $jumlahPinjamanAktif }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div class="stat-content">
                <h4>Koleksi Tersedia</h4>
                <p>{{ $jumlahKoleksi }}+</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-orange">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div class="stat-content">
                <h4>Riwayat Terakhir</h4>
                <p>{{ $jumlahRiwayat }}</p>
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

    <main class="main-content">
        <section>
            <h3 class="section-title">
                <i class="fa-solid fa-bookmark"></i> Peminjaman Aktif
            </h3>

            @if($peminjamanAktif->isEmpty())
                <div class="empty-state">
                    <p>0 Peminjaman Aktif</p>
                </div>
            @else
                @foreach($peminjamanAktif as $pinjam)
                    <div class="book-loan-card">
                        <img src="{{ asset('asset/' . ($pinjam->cover ?? 'book1.png')) }}" 
                             class="loan-book-img" alt="Cover Buku">
                        <div class="loan-book-details">
                            <h4 class="loan-book-title">{{ $pinjam->judul }}</h4>
                            <p class="loan-book-author">{{ $pinjam->penulis }}</p>
                        </div>
                        <div class="loan-actions">
                            @if($pinjam->status === 'Menunggu')
                                <button class="btn-loan-action btn-waiting">Menunggu Pengambilan</button>
                            @elseif($pinjam->isOverdue())
                                <button class="btn-loan-action btn-overdue">
                                    Terlambat {{ intval(abs($pinjam->tarikh_tersisa)) }} hari
                                </button>
                            @else
                                <button class="btn-loan-action">
                                    Tenggat: {{ intval($pinjam->tarikh_tersisa) }} hari lagi
                                </button>
                            @endif
                            <a href="{{ route('peminjaman.detail', $pinjam->id) }}" class="btn-detail-link">Detail</a>
                        </div>
                    </div>
                @endforeach
            @endif
        </section>

        <section class="popular-section">
            <h3 class="section-title">
                <i class="fa-solid fa-fire"></i> Buku Terpopuler
            </h3>
            
            <div class="popular-books-grid">
                @foreach($bukuPopuler as $buku)
                    <a href="{{ route('buku.detail', $buku->id) }}" class="book-anchor" style="text-decoration: none; color: inherit;">
                        <div class="book-card-horizontal">
                            <div class="book-img">
                                <img src="{{ asset('asset/' . $buku->img) }}" alt="Cover Buku">
                            </div>

                            <div class="book-info">
                                <div class="tag-row">
                                    <span class="category-tag"><i class="fa-solid fa-book-bookmark"></i> {{ $buku->cat }}</span>
                                </div>
                                <h4 class="book-title">{{ $buku->title }}</h4>
                                <p class="book-author">Penulis: {{ $buku->author }}</p>
                            
                                <div class="rating">
                                    @php 
                                        // Paksa menjadi float agar perbandingan loop bintang akurat
                                        $ratingVal = (float) ($buku->avg_rating ?? 0); 
                                    @endphp
                                    
                                    @for ($i = 1; $i <= 5; $i++)
                                        {{-- Menggunakan round agar 4.5 ke atas jadi 5 bintang, atau floor jika ingin tegas --}}
                                        <i class="fa-{{ $i <= round($ratingVal) ? 'solid' : 'regular' }} fa-star" style="color: #ffcc00;"></i>
                                    @endfor
                                    <span style="margin-left: 5px; color: #718096;">{{ number_format($ratingVal, 1) }}</span>
                                </div>

                                <div class="availability">
                                    @if($buku->stok > 0)
                                        <i class="fa-solid fa-check"></i> Tersedia
                                    @else
                                        <i class="fa-solid fa-xmark" style="color: red;"></i> Stok Habis
                                    @endif
                                </div>
                                
                                <button class="btn-pinjam" onclick="prosesPinjam(event, '{{ route('buku.detail', $buku->id) }}')">
                                    Pinjam Buku
                                </button>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="view-all-container">
                <a href="{{ route('koleksi') }}" class="btn-view-all">Lihat Selengkapnya</a>
            </div>
        </section>
    </main>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
