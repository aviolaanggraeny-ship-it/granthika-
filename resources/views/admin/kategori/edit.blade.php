@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style3.css') }}">
@endpush

@section('content')
<div class="kategori-container">
    <div class="form-card">
        <h2 style="color: #1E2261; margin-bottom: 5px;">Edit Kategori</h2>
        <p style="color: #718096; font-size: 13px; margin-bottom: 25px;">Ubah nama kategori yang sudah terdaftar.</p>

        <form action="{{ route('admin.kategori.update', urlencode($kategoriNama)) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="input-group">
                <label for="nama" class="input-label">Jenis Kategori</label>
                <div class="input-wrapper">
                    <i class="fa fa-tag"></i>
                    <select name="nama" id="nama" class="input-field" required>
    @foreach($jenisKategori as $jenis)
        <option value="{{ $jenis }}" {{ $kategoriNama == $jenis ? 'selected' : '' }}>
            {{ $jenis }}
        </option>
    @endforeach
</select>
                </div>
            </div>

            <div class="input-group">
    <label for="keterangan" class="input-label">Keterangan Kategori</label>
    <div class="input-wrapper">
        <i class="fa fa-info-circle"></i>
        {{-- Ganti textarea dengan input text --}}
        <input type="text" 
               name="keterangan" 
               id="keterangan" 
               class="input-field" 
               placeholder="Contoh: Kategori untuk buku novel dan cerita rakyat" 
               value="{{ old('keterangan', $keterangan ?? '') }}"
               maxlength="100" 
               required>
    </div>
</div>

            <div class="input-group">
    <label for="jumlah" class="input-label">Jumlah Buku (Otomatis)</label>
    <div class="input-wrapper" style="background-color: #f7fafc; cursor: not-allowed;">
        <i class="fa fa-book"></i>
        <input type="number" 
               id="jumlah" 
               class="input-field" 
               value="{{ $jumlahBuku }}" 
               readonly 
               style="background: transparent; color: #718096;">
    </div>
</div>

            <div class="form-actions">
                <form action="{{ route('admin.kategori.update', urlencode($kategoriNama)) }}" method="POST">
    @csrf
    @method('PUT')
                <button type="submit" class="btn-save-full">Simpan Perubahan</button>
                <a href="{{ route('admin.kategori.index') }}" class="btn-link-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection