@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
@endpush

@section('content')
<div class="edit-container">
    <div class="back-nav-inline">
        <a href="javascript:history.back()" class="back-link"><i class="fa fa-arrow-left"></i></a>
        <h2>Edit Koleksi Buku</h2>
    </div>

    {{-- KUNCI UTAMA: Pilih route berdasarkan guard yang sedang login --}}
    @php
        $routeUpdate = Auth::guard('admin')->check() 
                       ? route('admin.koleksi.update', $book->id) 
                       : route('petugas.koleksi.update', $book->id);
        
        $routeBatal = Auth::guard('admin')->check() 
                      ? route('admin.koleksi.index') 
                      : route('petugas.koleksi.index');
    @endphp

    <form action="{{ $routeUpdate }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="cover-upload-section">
                <label>SAMPUL BUKU</label>
                <div class="preview-card">
                    <img src="{{ asset('asset/' . ($book->img ?? 'book-default.png')) }}" id="imgPreview" alt="Sampul Buku">
                    <input type="file" name="img" class="file-input" onchange="previewImage(event)">
                </div>

                <div class="input-group">
                    <label>ID BUKU</label>
                    <div class="input-with-icon">
                        <i class="fa fa-book-bookmark"></i>
                        <input type="text" name="kode_buku" value="{{ $book->kode_buku }}" readonly>
                    </div>
                </div>
            </div>

            <div class="form-fields">
                <div class="input-row">
                    <div class="input-group full">
                        <label>JUDUL BUKU</label>
                        <div class="input-with-icon">
                            <i class="fa fa-book"></i>
                            <input type="text" name="title" value="{{ old('title', $book->title) }}" required>
                        </div>
                    </div>
                </div>

                <div class="input-group full">
                    <label>PENULIS</label>
                    <div class="input-with-icon">
                        <i class="fa fa-pen-nib"></i>
                        <input type="text" name="author" value="{{ old('author', $book->author) }}" required>
                    </div>
                </div>

                <div class="input-row split">
                    <div class="input-group">
                        <label>PENERBIT</label>
                        <div class="input-with-icon">
                            <i class="fa fa-building"></i>
                            <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>ISBN</label>
                        <div class="input-with-icon">
                            <i class="fa fa-barcode"></i>
                            <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
                        </div>
                    </div>
                </div>

                <div class="input-row split">
                    <div class="input-group">
                        <label>TAHUN TERBIT</label>
                        <div class="input-with-icon">
                            <i class="fa fa-calendar"></i>
                            <input type="text" name="year" value="{{ old('year', $book->year) }}">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>JUMLAH HALAMAN</label>
                        <div class="input-with-icon">
                            <i class="fa fa-file-lines"></i>
                            <input type="text" name="pages" value="{{ old('pages', $book->pages) }}">
                        </div>
                    </div>
                </div>

                <div class="input-row split">
                    <div class="input-group">
                        <label>KATEGORI</label>
                        <select name="cat">
                            @foreach($allCats as $cat)
                                <option value="{{ $cat }}" {{ old('cat', $book->cat) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <label>BAHASA</label>
                        <select name="language">
                            <option value="Indonesia" {{ old('language', $book->language) == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                            <option value="English" {{ old('language', $book->language) == 'English' ? 'selected' : '' }}>English</option>
                        </select>
                    </div>
                </div>

                <div class="input-group full">
                    <label>DESKRIPSI</label>
                    <div class="input-with-icon align-top">
                        <i class="fa fa-align-left"></i>
                        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                    </div>
                </div>

                <div class="input-row split">
                    <div class="input-group">
                        <label>STOK BUKU</label>
                        <div class="input-with-icon">
                            <i class="fa fa-layer-group"></i>
                            <input type="number" name="stok" value="{{ old('stok', $book->stok) }}">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>LOKASI RAK</label>
                        <div class="input-with-icon">
                            <i class="fa fa-archive"></i>
                            <input type="text" name="rak" value="{{ old('rak', $book->rak) }}">
                        </div>
                    </div>
                </div>

                <div class="input-group full">
                    <label>STATUS BUKU</label>
                    <select name="status">
                        <option value="Tersedia" {{ old('status', $book->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Tidak Tersedia" {{ old('status', $book->status) == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="{{ $routeBatal }}" class="btn-secondary" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/koleksi-edit.js') }}"></script>
@endpush