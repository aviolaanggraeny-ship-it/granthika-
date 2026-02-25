@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/ulasan.css') }}">
@endpush

@section('content')
<div class="ulasan-wrapper">
    <div class="ulasan-container">
        <a href="{{ route('riwayat') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>

        <h3>Beri Ulasan</h3>

        <div class="book-info-card">
            <img src="{{ asset('asset/' . $peminjaman->cover) }}" alt="Cover">
            <div>
                <h4>{{ $peminjaman->judul }}</h4>
                <p>{{ $peminjaman->penulis }}</p>
            </div>
        </div>

<form action="{{ route('ulasan.store', $peminjaman->id) }}" method="POST">
    @csrf
    
    {{-- Tambahkan ini agar controller tahu harus redirect ke mana --}}
    <input type="hidden" name="book_id" value="{{ $peminjaman->book_id }}">

    <div class="rating-input">
        <input type="radio" name="rating" value="5" id="star5" required><label for="star5">★</label>
        <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
        <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
        <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
        <input type="radio" name="rating" value="1" id="star1"><label for="star1">★</label>
    </div>

    <div class="form-group">
        <label for="ulasan">Pengalaman membaca</label>
        <textarea name="ulasan" id="ulasan" rows="3" class="form-control" placeholder="Apa pendapatmu tentang buku ini?" required></textarea>
    </div>

    <button type="submit" class="btn-submit-ulasan">
        Kirim Ulasan
    </button>
</form>
    </div>
</div>
@endsection