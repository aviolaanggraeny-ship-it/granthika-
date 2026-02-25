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
            <a href="{{ route('petugas.koleksi.index') }}" style="text-decoration:none; color:#718096; font-size:12px; margin-bottom:10px; display:block;">
                <i class="fa fa-arrow-left"></i> KEMBALI KE KOLEKSI
            </a>
            <h1>Kategori Buku</h1>
            <p>Kelola kategori buku perpustakaan dengan mudah</p>
        </div>
        
        <div class="koleksi-actions">
            <a href="{{ route('petugas.kategori.create') }}" class="btn-small-header">
                <i class="fa fa-plus"></i> Tambah Kategori
            </a>
        </div>
    </header>

    <div class="table-container">
        <table class="koleksi-table">
            <thead>
                <tr>
                    <th style="width: 50px;">NO</th>
                    <th style="width: 250px;">JENIS KATEGORI</th>
                    <th>KETERANGAN</th>
                    <th style="width: 150px; text-align: center;">JUMLAH BUKU</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    {{-- Nama Kategori --}}
                    <td><strong>{{ $category->cat }}</strong></td>
                    
                    {{-- Keterangan --}}
                    <td>{{ Str::limit($category->keterangan ?? 'Tidak ada keterangan', 70) }}</td>
                    
                    {{-- Jumlah Buku --}}
                    <td style="text-align: center;">{{ $category->total_buku ?? 0 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/kategori.js') }}"></script>
@endpush