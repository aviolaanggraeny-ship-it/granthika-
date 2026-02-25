@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert-success-custom">
            <i class="fa fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <header class="welcome-section">
        <div class="header-section">
            <a href="{{ route('admin.koleksi.index') }}" style="text-decoration:none; color:#718096; font-size:12px; margin-bottom:10px; display:block;">
                <i class="fa fa-arrow-left"></i> KEMBALI KE KOLEKSI
            </a>
            <h1>Kategori Buku</h1>
            <p>Kelola kategori buku perpustakaan dengan mudah</p>
        </div>
        
        <div class="koleksi-actions">
            <a href="{{ route('admin.kategori.create') }}" class="btn-small-header">
                <i class="fa fa-plus"></i> Tambah Kategori
            </a>
        </div>
    </header>

    <div class="table-container">
        <table class="koleksi-table">
            <thead>
                <tr>
                    <th style="width: 50px;">NO</th>
                    <th style="width: 200px;">JENIS KATEGORI</th>
                    <th style="width: 200px">KETERANGAN</th> {{-- KOLOM BARU --}}
                    <th style="width: 150px;">JUMLAH BUKU</th>
                    <th style="width: 120px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
<tr>
    <td>{{ $loop->iteration }}</td>
    {{-- Nama Kategori --}}
    <td><strong>{{ $category->cat }}</strong></td>
    
    {{-- Keterangan diambil dari properti 'keterangan' yang kita buat di loop Controller --}}
    <td>{{ Str::limit($category->keterangan ?? 'Tidak ada keterangan', 50) }}</td>
    
    {{-- Jumlah Buku (pastikan nama variabelnya 'total_buku' sesuai Controller) --}}
    <td style="text-align: center;">{{ $category->total_buku ?? 0 }} </td>
    
    <td style="display: flex; gap: 15px; align-items: center; justify-content: center;">
        <a href="{{ route('admin.kategori.edit', urlencode($category->cat)) }}" class="btn-icon btn-edit">
            <i class="fa fa-edit"></i>
        </a>
        
                <button type="button" class="btn-icon btn-delete" 
            onclick="openDeleteKategoriModal('{{ route('admin.kategori.destroy', urlencode($category->cat)) }}', '{{ addslashes($category->cat) }}')">
            <i class="fa fa-trash"></i>
        </button>
    </td>
</tr>
@endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL DELETE --}}
<div id="deleteKategoriModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Konfirmasi Hapus</h2>
            <button type="button" class="close-modal" onclick="closeDeleteKategoriModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p style="color: #4a5568;">Apakah Anda yakin ingin menghapus kategori <strong>"<span id="deleteKategoriTitle"></span>"</strong>?</p>
            <p style="color: #ef4444; font-size: 12px; margin-top: 8px;">Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeDeleteKategoriModal()">Batal</button>
            <form id="deleteKategoriForm" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-confirm">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/kategori.js') }}"></script>
    </script>
@endpush