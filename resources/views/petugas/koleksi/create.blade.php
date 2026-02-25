@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
@endpush

@section('content')
<div class="edit-container">
    <div class="back-nav-inline">
        <a href="{{ route('petugas.koleksi.index') }}"><i class="fa fa-arrow-left"></i></a>
        <h2>Tambah Koleksi Buku</h2>
    </div>
    @if ($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
            <ul style="margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('petugas.koleksi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="cover-upload-section">
                <label>SAMPUL BUKU</label>
                <div class="preview-card empty-preview" id="drop-zone">
                    <div class="upload-placeholder" id="placeholder-content">
                        <i class="fa fa-cloud-upload-alt"></i>
                        <p>Upload Foto</p>
                    </div>
                    <img src="/asset" id="image-preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                    <input type="file" name="img" class="file-input" id="file-input-field" accept="image/*">
                </div>
                
                <div class="input-group">
                    <label>ID BUKU (OTOMATIS)</label>
                    <div class="input-with-icon">
                        <i class="fa fa-book-bookmark"></i>
                        <input type="text" placeholder="bk-xxx" readonly style="background: #f1f5f9; cursor: not-allowed;">
                    </div>
                </div>
            </div>

            <div class="form-fields">
                <div class="input-group full">
                    <label>JUDUL BUKU</label>
                    <div class="input-with-icon">
                        <i class="fa fa-book"></i>
                        <input type="text" name="title" placeholder="Masukkan judul buku" value="{{ old('title') }}" required>
                    </div>
                </div>

                <div class="input-group full">
                    <label>PENULIS</label>
                    <div class="input-with-icon">
                        <i class="fa fa-pen-nib"></i>
                        <input type="text" name="author" placeholder="Nama penulis" value="{{ old('author') }}" required>
                    </div>
                </div>

                {{-- Baris Split: Penerbit & ISBN --}}
<div class="input-row split">
    <div class="input-group">
        <label>PENERBIT</label>
        <div class="input-with-icon">
            <i class="fa fa-building"></i>
            <input type="text" name="publisher" placeholder="Nama penerbit" value="{{ old('publisher') }}" required>
        </div>
    </div>
    <div class="input-group">
        <label>ISBN</label>
        <div class="input-with-icon">
            <i class="fa fa-barcode"></i>
            <input type="text" name="isbn" placeholder="ISBN" maxlength="13" value="{{ old('isbn') }}" required>
        </div>
    </div>
</div>

                <div class="input-row split">
                    <div class="input-group">
                        <label>TAHUN TERBIT</label>
                        <div class="input-with-icon">
                            <i class="fa fa-calendar"></i>
                            <input type="number" name="year" placeholder="Contoh: 2024" value="{{ old('year') }}">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>JUMLAH HALAMAN</label>
                        <div class="input-with-icon">
                            <i class="fa fa-file-lines"></i>
                            <input type="text" name="pages" placeholder="0 halaman" value="{{ old('pages') }}">
                        </div>
                    </div>
                </div>

                <div class="input-row split">
                    <div class="input-group">
                        <label>KATEGORI</label>
                        <select name="cat" required>
                            <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('cat') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach   
                        </select>
                    </div>
                    <div class="input-group">
                        <label>BAHASA</label>
                        <select name="language">
                            <option value="Indonesia" {{ old('language') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                            <option value="English" {{ old('language') == 'English' ? 'selected' : '' }}>English</option>
                        </select>
                    </div>
                </div>

                <div class="input-group full">
                    <label>DESKRIPSI</label>
                    <div class="input-with-icon align-top">
                        <i class="fa fa-align-left"></i>
                        <textarea name="deskripsi" rows="4" placeholder="Tulis deskripsi buku disini...">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="input-row split">
                    <div class="input-group">
                        <label>STOK BUKU</label>
                        <div class="input-with-icon">
                            <i class="fa fa-layer-group"></i>
                            <input type="number" name="stok" placeholder="0" value="{{ old('stok') }}">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>LOKASI RAK</label>
                        <div class="input-with-icon">
                            <i class="fa fa-archive"></i>
                            <input type="text" name="rak" placeholder="Contoh: Rak-A1" value="{{ old('rak') }}">
                        </div>
                    </div>
                </div>

                <div class="input-group full">
                    <label>STATUS BUKU</label>
                    <select name="status">
                        <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Dipinjam" {{ old('status') == 'Dipinjam' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="{{ route('petugas.koleksi.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary btn-dark-blue">Tambah Buku</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/koleksi-create.js') }}"></script>
@endpush