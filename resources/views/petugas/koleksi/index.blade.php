@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
@if(session('success'))
    <div class="alert-success-custom">
        <i class="fa fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="container">
    <header class="header-wrapper">
        <div class="header-section">
            <h1>Koleksi Buku Granthika</h1>
            <p>Kelola koleksi buku perpustakaan dengan mudah</p>
        </div>
        
        <div class="koleksi-actions">
            <button type="button" class="btn-export-data" id="btnExportPdf"
                data-url="{{ route('petugas.koleksi.export.pdf') }}"
                data-cats='@json($allCats)'
                style="cursor: pointer; border: none;" onclick="openFilterKoleksi()">
                <i class="fa fa-file-pdf"></i> Unduh PDF
            </button>
            
            <a href="{{ route('petugas.koleksi.create') }}" class="btn-small-header">
                <i class="fa fa-plus"></i> Tambah Buku
            </a>
        </div>
    </header>

    <div class="koleksi-filter">
        <form action="{{ route('petugas.koleksi.search') }}" method="GET">
            @csrf
            <div class="filter-row-custom" style="display: flex; align-items: center; gap: 10px;">
                <div class="search-input-wrapper" style="flex: 1;">
                    <input type="text" name="search" placeholder="Cari buku, penulis, atau kode..." value="{{ request('search') }}">
                    <button type="submit" class="inner-search-btn">
                        <i class="fa fa-search"></i>
                    </button>
                </div>

                <select name="cat" class="select-filter-custom" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($allCats as $cat)
                        <option value="{{ $cat }}" {{ request('cat') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <select name="status" class="select-filter-custom" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Tidak Tersedia" {{ request('status') == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>

                <a href="{{ route('petugas.kategori.index') }}" class="btn-manage-category" style="background-color: #64748b; white-space: nowrap;">
                    <i class="fa fa-folder"></i> Kelola Kategori
                </a>
            </div>
        </form>
    </div>

    <div class="koleksi-table-container">
        <table class="koleksi-table">
            <thead>
                <tr>
                    <th>ID Buku</th>
                    <th>Judul & Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $displayBooks = $filtered ?? $books ?? []; @endphp
                @forelse($displayBooks as $book)
                    <tr>
                        <td>
                            <div class="book-cover-wrapper">
                                <div class="book-cover">
                                    @if(!empty(data_get($book, 'img')))
                                        <img src="{{ asset('asset/' . data_get($book, 'img')) }}" alt="Cover">
                                    @else
                                        <i class="fa fa-image book-cover-placeholder"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="book-code">{{ data_get($book, 'kode_buku', 'N/A') }}</div>
                                    <div class="book-rack">{{ data_get($book, 'rak', '-') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="book-title">{{ data_get($book, 'title', 'N/A') }}</div>
                            <div class="book-author">{{ data_get($book, 'author', 'N/A') }}</div>
                        </td>
                        <td>{{ data_get($book, 'cat', 'N/A') }}</td>
                        <td>{{ data_get($book, 'stok', 0) }}</td>
                        <td>
                            <span class="{{ (data_get($book, 'stok', 0) > 0) ? 'status-available' : 'status-unavailable' }}">
                                {{ (data_get($book, 'stok', 0) > 0) ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="{{ route('buku.detail', data_get($book, 'id')) }}" class="btn-icon btn-detail" title="Detail & Ulasan">
                                    <i class="fa-regular fa-file-lines"></i>
                                </a>
                                <a href="{{ route('petugas.koleksi.edit', data_get($book, 'id')) }}" class="btn-icon btn-edit" title="Edit Buku">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button type="button" class="btn-icon btn-delete" 
                                    onclick="openDeleteModal('{{ data_get($book, 'id') }}', '{{ addslashes(data_get($book, 'title', '')) }}')" title="Hapus Buku">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Hidden Pattern untuk JS --}}
<input type="hidden" id="urlDeletePattern" value="{{ route('admin.koleksi.destroy', ':id') }}">

{{-- MODAL DELETE --}}
<div id="deleteModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Konfirmasi Hapus</h2>
            <button type="button" class="close-modal" onclick="closeDeleteModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p>Apakah Anda yakin ingin menghapus buku "<span id="deleteItemTitle" style="font-weight: bold; color: #1E2261;"></span>"?</p>
            <p style="color: #ef4444; font-size: 12px; margin-top: 5px;">Tindakan ini tidak bisa dibatalkan.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <form id="deleteForm" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-confirm" style="background-color: #ef4444; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-weight: 600;">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/koleksi-admin.js') }}"></script>
@endpush