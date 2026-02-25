@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/detail_buku.css') }}">
@endpush

@section('content')
<div class="book-detail-page">
    <a href="javascript:history.back()" class="back-link"><i class="fa fa-arrow-left"></i> Kembali ke halaman sebelumnya</a>

    <section class="book-main-content">
        <div class="book-visual">
            <div class="book-cover-wrapper">
                <img src="{{ asset('asset/' . $book['img']) }}" alt="{{ $book['title'] }}" class="book-cover-img">
            </div>
            <div class="action-buttons">
                {{-- Perbaikan: Tambahkan data-url dan data-redirect agar JS eksternal bisa membacanya --}}
                <button class="btn-favorit" id="btnTambahFavorit" 
                    data-book-id="{{ $book->id }}" 
                    data-title="{{ $book->title }}"
                    data-author="{{ $book->author }}"
                    data-img="{{ $book->img }}"
                    data-cat="{{ $book->kategori ?? $book->cat ?? 'Umum' }}" 
                    data-url-store="{{ route('favorit.store') }}"
                    data-url-view="{{ route('favorit') }}"
                    data-favorited="{{ $book->is_favorited ? 'true' : 'false' }}">
    
    {{-- Ikon akan berubah antara 'solid' (isi) dan 'regular' (garis) --}}
    <i class="{{ $book->is_favorited ? 'fa-solid' : 'fa-regular' }} fa-heart"></i> 
    Favorit
</button>

                @if(($book['stok'] ?? 0) > 0)
                    @if(Auth::guard('admin')->check() || Auth::guard('petugas')->check())
                        <button class="btn-pinjam" style="cursor: default; opacity: 0.8;">Pinjam Buku</button>
                    @else
                        <button class="btn-pinjam" onclick="toggleModal(true, {{ $isAlreadyBorrowed ? 'true' : 'false' }})">
                            Pinjam Buku
                        </button>
                    @endif
                @else
                    <button class="btn-pinjam" disabled style="background-color: #ccc; cursor: not-allowed;">Stok Habis</button>
                @endif
            </div>
        </div>

        <div class="book-details">
            <h1 class="book-title">{{ $book['title'] }}</h1>
            <div class="rating-row">
                @php $ratingVal = $book->avg_rating; @endphp
                <span class="stars-small">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fa-{{ $i <= round($ratingVal) ? 'solid' : 'regular' }} fa-star" style="color: #fbbf24;"></i>
                    @endfor
                </span>
                <span class="rating-num">{{ number_format($ratingVal, 1) }}</span>
                <span class="review-total">({{ $book->total_reviews }} ulasan)</span>
            </div>

            <div class="metadata">
                <div class="meta-item"><span>Penulis</span> : {{ $book['author'] ?? '-' }}</div>
                <div class="meta-item"><span>Penerbit</span> : {{ $book['publisher'] ?? '-' }}</div>
                <div class="meta-item"><span>Tahun terbit</span> : {{ $book['year'] ?? '-' }}</div>
                <div class="meta-item"><span>Jumlah</span> : {{ $book['pages'] ?? '-' }} halaman</div>
                <div class="meta-item"><span>Bahasa</span> : {{ $book['language'] ?? '-' }}</div>
                <div class="meta-item"><span>ISBN</span> : {{ $book['isbn'] ?? '-' }}</div>
                <div class="meta-item">
                    <span>Status</span> : 
                    <span class="{{ ($book['stok'] ?? 0) > 0 ? 'status-available' : 'status-unavailable' }}">
                        {{ ($book['stok'] ?? 0) > 0 ? 'Tersedia' : 'Tidak Tersedia' }}
                    </span>
                </div>

                <div class="deskripsi-section">
                    <h3>Deskripsi:</h3>
                    <p>{{ $book['deskripsi'] ?? 'Deskripsi belum tersedia untuk buku ini.' }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="reader-reviews">
        <h2>Ulasan Pembaca ({{ count($book->reviews ?? []) }})</h2>
        <div id="review-container">
            @if(isset($book->reviews) && count($book->reviews) > 0)
                @foreach($book->reviews as $review)
                    <div class="review-item" style="position: relative; display: flex; gap: 15px; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
                        <div class="avatar-placeholder" style="width: 50px; height: 50px; flex-shrink: 0;">
                            @if($review->user->foto)
                                <img src="{{ asset('storage/profile/' . $review->user->foto) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #e2e8f0; border-radius: 50%; color: #64748b; font-weight: bold;">
                                    {{ strtoupper(substr($review->user->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="review-body" style="flex: 1;">
                            <div class="review-header" style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong>{{ $review->user->name ?? 'Anonim' }}</strong>
                                    <span class="stars-small" style="margin-left: 10px;">
                                        @for ($j = 1; $j <= 5; $j++)
                                            <i class="fa-{{ $j <= $review->rating ? 'solid' : 'regular' }} fa-star" style="color: #fbbf24;"></i>
                                        @endfor
                                    </span>
                                </div>

                                @if(Auth::guard('admin')->check() || Auth::guard('petugas')->check())
                                    <button onclick="confirmDelete('{{ $review->id }}')" style="background: none; border: none; color: rgb(219, 56, 56); cursor: pointer; font-size: 16px;">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                    <form id="delete-form-{{ $review->id }}" action="{{ route('ulasan.delete', $review->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                            </div>
                            <small style="color: #94a3b8;">{{ $review->created_at->diffForHumans() }}</small>
                            <p style="margin-top: 8px; color: #475569;">{{ $review->ulasan }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="no-review">Belum ada ulasan untuk buku ini. Jadilah yang pertama!</p>
            @endif
        </div>
    </section>
</div>

{{-- MODAL --}}
<div id="modalPinjam" class="modal-pinjam-overlay">
    <div class="modal-pinjam-content">
        <div class="modal-pinjam-header">
            <h2>Konfirmasi Peminjaman</h2>
            <button type="button" class="close-modal-btn" onclick="toggleModal(false)">&times;</button>
        </div>

        {{-- Perbaikan: Tambahkan data-url untuk proses simpan dan redirect --}}
        <form id="formPinjamBuku" 
            data-url-store="{{ route('pinjam.simpan') }}" 
            data-url-detail="{{ route('peminjaman.detail', ['id' => ':id']) }}">
            @csrf
            <input type="hidden" id="book_id" name="book_id" value="{{ $book->id }}">
            <div class="modal-pinjam-body">
                <div class="mini-book-info">
                    <img src="{{ asset('asset/' . $book['img']) }}" alt="Cover">
                    <div class="mini-info-text">
                        <h4>{{ $book['title'] }}</h4>
                        <p>{{ $book['author'] }}</p>
                    </div>
                </div>
                <hr class="modal-divider">
                <div class="input-group">
                    <label>Nama Peminjam</label>
                    <input id="pinjam_name" name="nama_peminjam" type="text" value="{{ Auth::user()->name ?? 'Anonim' }}" readonly class="readonly-input">
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input id="pinjam_email" name="email_peminjam" type="email" value="{{ Auth::user()->email ?? '-' }}" readonly class="readonly-input">
                </div>
                <div class="date-row">
                    <div class="input-group">
                        <label>Tanggal Pinjam</label>
                        <input type="date" id="tgl_pinjam" name="tanggal_pinjam" readonly class="readonly-input">
                    </div>
                    <div class="input-group">
                        <label>Tenggat Kembali</label>
                        <input type="date" id="tgl_kembali" readonly class="readonly-input">
                    </div>
                </div>
                <div class="terms-section">
                    <p class="terms-text">
                        <strong>Kebijakan Peminjaman: </strong>Peminjaman berlaku selama 7 hari. Keterlambatan dikenakan denda Rp 3.000 per hari.
                    </p>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="agree_terms" name="agree_terms" required>
                    <label for="agree_terms">Saya setuju dengan ketentuan peminjaman</label>
                </div>
            </div>
            <div class="modal-pinjam-footer">
                <button type="button" onclick="toggleModal(false)" class="btn-batal">Batal</button>
                <button type="submit" class="btn-konfirmasi-pinjam">Konfirmasi Pinjam</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/detail_buku.js') }}"></script>
@endpush