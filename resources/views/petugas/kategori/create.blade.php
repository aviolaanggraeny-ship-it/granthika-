@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style3.css') }}">
@endpush

@section('content')
<div class="kategori-container">
    <div class="form-card">
        <h2 style="color: #1E2261; margin-bottom: 5px;">Tambah Kategori</h2>
        <p style="color: #718096; font-size: 13px; margin-bottom: 25px;">Masukkan nama kategori baru untuk koleksi buku.</p>

        <form action="{{ route('petugas.kategori.store') }}" method="POST">
            @csrf
            <div class="input-group">
                <label for="nama" class="input-label">Nama Kategori</label>
                <div class="input-wrapper">
                    <i class="fa fa-tag"></i>
                    <input type="text" name="nama" id="nama" class="input-field" placeholder="Contoh: Fiksi, Sejarah, Sains" required autofocus>
                </div>
            </div>

            <div class="input-group">
    <label for="keterangan" class="input-label">Keterangan Kategori</label>
    <div class="input-wrapper">
        <i class="fa fa-info-circle"></i>
        <input type="text" 
               name="keterangan" 
               id="keterangan" 
               class="input-field" 
               placeholder="Contoh: Kategori untuk buku novel dan cerita rakyat"
               maxlength="100"
               required>
    </div>
</div>

            <div class="input-group">
                <label for="jumlah" class="input-label">Jumlah Buku (Otomatis)</label>
                <div class="input-wrapper" style="background-color: #f7fafc; cursor: not-allowed;">
                    <i class="fa fa-book"></i>
                    <input type="number" name="jumlah" id="jumlah" class="input-field" value="0" readonly style="background: transparent; color: #718096;">
                </div>
                <small style="color: #a0aec0; font-size: 11px;">*Kategori baru akan dimulai dengan 0 buku.</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save-full">Tambah Kategori</button>
                <a href="{{ route('petugas.kategori.index') }}" class="btn-link-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection