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
            <h1>Data Petugas Granthika</h1>
            <p>Kelola semua data petugas perpustakaan Granthika disini</p>
        </div>
        
        <div class="koleksi-actions">
            <button type="button" class="btn-export-data" onclick="openFilterPengguna()" style="cursor: pointer; border: none; background-color: #008B45;">
                <i class="fa fa-file-pdf"></i> Unduh PDF
            </button>
            <a href="{{ route('admin.pengguna.create') }}" class="btn-small-header" style="background-color: #1E2261;">
                <i class="fa fa-plus"></i> Tambah Petugas
            </a>
        </div>
    </header>

    <div class="koleksi-filter">
        <form action="{{ route('admin.pengguna.index') }}" method="GET" id="filterForm">
            <div class="filter-row-custom" style="display: flex; gap: 12px; align-items: center;">
                {{-- Search Input --}}
                <div class="search-input-wrapper" style="flex: 1;">
                    <input type="text" name="search" placeholder="Cari nama, email, atau ID petugas..." value="{{ request('search') }}">
                    <button type="submit" class="inner-search-btn">
                        <i class="fa fa-search"></i>
                    </button>
                </div>

                {{-- Tombol Navigasi ke Anggota --}}
                <a href="{{ route('admin.anggota.index') }}" class="btn-filter-nav">
                    <i class="fa fa-users" style="margin-right: 8px; color: #1E2261;"></i> Data Anggota
                </a>

                {{-- Filter Status --}}
                <select name="status" class="select-filter-custom" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
        </form>
    </div>

    <div class="koleksi-table-container">
        <table class="koleksi-table">
            <thead>
                <tr>
                    <th>ID Petugas</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="user-id-cell">PTG-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="book-info-wrapper">
                                <span class="book-title">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td style="text-align: left !important; padding-left: 15px;">
                            <span class="book-author" style="font-size: 13px;">{{ $user->email }}</span>
                        </td>
                        <td>
                            <span class="{{ $user->status ? 'status-available' : 'status-unavailable' }}">
                                {{ $user->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="action-buttons" style="justify-content: center;">
                                {{-- Hanya tombol hapus, tombol edit sudah dibuang --}}
                                <button type="button" class="btn-icon btn-delete" 
                                        onclick="openDeleteUserModal('{{ $user->id }}', '{{ addslashes($user->name) }}')"
                                        title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px;">Data petugas tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Hidden data untuk kebutuhan JS eksternal --}}
    <input type="hidden" id="urlExportPdf" value="{{ route('admin.pengguna.export.pdf') }}">
    <input type="hidden" id="urlDeletePattern" value="{{ route('admin.pengguna.destroy', ':id') }}">
</div>

{{-- MODAL HAPUS --}}
<div id="deleteUserModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Konfirmasi Hapus Petugas</h2>
            <button type="button" class="close-modal" onclick="closeDeleteUserModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p>Apakah Anda yakin ingin menghapus petugas "<span id="deleteUserNameDisplay" style="font-weight: bold; color: #1E2261;"></span>"?</p>
            <p style="color: #ef4444; font-size: 12px; margin-top: 5px;">Data login dan riwayat petugas ini akan dihapus permanen.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeDeleteUserModal()">Batal</button>
            <form id="deleteUserForm" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-confirm" style="background-color: #EF4444; color: white; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px;">Hapus Petugas</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/pengguna.js') }}"></script>
@endpush