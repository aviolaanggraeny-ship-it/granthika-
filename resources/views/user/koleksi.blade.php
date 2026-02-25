@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/koleksi.css') }}">
@endpush

@section('content')
<div class="koleksi-wrapper">
    <div class="search-header">
        <div class="search-bar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" placeholder="Cari buku atau penulis">
        </div>
    </div>

    <div class="koleksi-main">
        <aside class="filter-sidebar">
            <h3 class="filter-title">Filter Pencarian <i class="fa-solid fa-sliders"></i></h3>
            <div class="filter-card">
                <div class="filter-group">
                    <label>Kategori Buku :</label>
                    <select id="categoryFilter">
                        <option value="all">Semua Kategori</option>
                        @foreach($allCats as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label>Urutkan Berdasarkan :</label>
                    <select id="sortFilter">
                        <option value="populer">Terpopuler</option>
                        <option value="terbaru">Terbaru</option>
                    </select>
                </div>
                <button class="btn-apply" id="btnApply">Terapkan Perubahan</button>
            </div>
        </aside>

        <section class="book-grid" id="bookGrid">

@foreach($books as $book) 
    <a href="{{ route('buku.detail', $book->id) }}" class="book-anchor" style="text-decoration: none; color: inherit;">
        <div class="book-card-horizontal" 
             data-category="{{ $book->cat }}" 
             data-title="{{ strtolower($book->title) }}" 
             data-author="{{ strtolower($book->author) }}"
             data-views="{{ $book->views ?? 0 }}"
             data-date="{{ $book->created_at }}">
            
            <div class="book-img">
                <img src="{{ asset('asset/' . $book->img) }}" alt="Cover Buku">
            </div>

            <div class="book-info">
                <div class="tag-row">
                    <span class="category-tag"><i class="fa-solid fa-book-bookmark"></i> {{ $book->cat }}</span>
                </div>
                <h4 class="book-title">{{ $book->title }}</h4>
                <p class="book-author">Penulis: {{ $book->author }}</p>
            
                <div class="rating">
                    {{-- Perbaikan logika rating: Ambil dari attribute object --}}
                    @php $ratingVal = $book->avg_rating ?? 0; @endphp
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fa-{{ $i <= round($ratingVal) ? 'solid' : 'regular' }} fa-star"></i>
                    @endfor
                    <span>{{ number_format($ratingVal, 1) }}</span>
                </div>

                <div class="availability">
                    {{-- Logika ketersediaan berdasarkan stok di DB --}}
                    @if($book->stok > 0)
                        <i class="fa-solid fa-check" style="color: green;"></i> Tersedia
                    @else
                        <i class="fa-solid fa-xmark" style="color: red;"></i> Stok Habis
                    @endif
                </div>
                
                <button class="btn-pinjam" onclick="prosesPinjam(event, '{{ route('buku.detail', $book->id) }}')">
                    Pinjam Buku
                </button>
            </div>
        </div>
    </a>
@endforeach
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/koleksi.js') }}"></script>
@endpush