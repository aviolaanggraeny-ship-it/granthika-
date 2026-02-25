@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/favorit.css') }}">
@endpush

@section('content')
<div class="koleksi-wrapper">
    <div class="search-header">
        <div class="search-bar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" placeholder="Cari buku atau penulis" onkeyup="filterBooks()">
        </div>
    </div>

    <div class="koleksi-main">
        <aside class="filter-sidebar">
            <h3 class="filter-title">Filter Favorit <i class="fa-solid fa-sliders"></i></h3>
            <div class="filter-card">
                <div class="filter-group">
                    <label>Kategori :</label>
                    <select id="categoryFilter" onchange="filterBooks()">
                        <option value="all">Semua</option>
                        {{-- Loop kategori yang didapat dari Controller --}}
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Urutkan Berdasarkan :</label>
                    <select id="sortFilter">
                        {{-- Perbaikan value agar sesuai dengan logika terbaru di Controller --}}
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div>
                <button class="btn-apply" onclick="applyFilters()">Terapkan Perubahan</button>
            </div>
        </aside>

        <section class="book-grid" id="bookGrid">
            @forelse($favorites as $fav)
            <div class="book-anchor" data-id="{{ $fav->id }}">
                <div class="book-card-horizontal" 
                     data-category="{{ $fav->kategori }}" 
                     data-title="{{ strtolower($fav->judul) }}" 
                     data-author="{{ strtolower($fav->penulis) }}">
                    
                    {{-- Klik Cover ke Detail --}}
                    <div class="book-img" style="cursor: pointer;" onclick="window.location.href='{{ route('buku.detail', $fav->book_id) }}'">
                        <img src="{{ asset('asset/' . $fav->cover) }}" alt="Cover">
                    </div>

                    <div class="book-info">
                        <div class="tag-row">
                            <span class="btn-hapus-favorit" onclick="hapusFavorit({{ $fav->id }})">
                                <i class="fa-solid fa-trash-can"></i> Hapus favorit
                            </span>
                            <span class="category-tag"><i class="fa-solid fa-book-bookmark"></i> {{ $fav->kategori }}</span>
                        </div>
                        
                        {{-- Judul bisa diklik juga --}}
                        <h4 class="book-title" style="cursor: pointer;" onclick="window.location.href='{{ route('buku.detail', $fav->book_id) }}'">
                            {{ $fav->judul }}
                        </h4>
                        
                        <p class="book-author">Penulis: {{ $fav->penulis }}</p>
                    
                        <div class="rating">
                            @php $rating = round($fav->avg_rating); @endphp
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $rating ? 'solid' : 'regular' }} fa-star" style="color: #ffcc00;"></i>
                            @endfor
                            <span>{{ number_format($fav->avg_rating, 1) }}</span>
                        </div>
                        <div class="availability"><i class="fa-solid fa-check"></i> Tersedia</div>
                        
                        {{-- Tombol Pinjam ke Detail --}}
                        <button class="btn-pinjam" onclick="window.location.href='{{ route('buku.detail', $fav->book_id) }}'">Pinjam Buku</button>
                    </div>
                </div>
            </div>
            @empty
                <div id="empty-msg" style="grid-column: 1/-1; text-align: center; padding: 50px; color: #888;">
                    <i class="fa-solid fa-heart-crack" style="font-size: 3rem; margin-bottom: 10px;"></i>
                    <p>Belum ada buku favorit.</p>
                </div>
            @endforelse
        </section>
    </div>
</div>
@endsection

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Gunakan asset() agar jalurnya absolut --}}
    <script src="{{ asset('js/detail_buku.js') }}"></script>
@endpush