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
            <h1>Data Pengguna Granthika</h1>
            <p>Kelola semua data pengguna perpustakaan Granthika disini</p>
        </div>
        
        <div class="koleksi-actions">
            <button type="button" class="btn-export-data" onclick="openFilterPengguna()" style="cursor: pointer; border: none; background-color: #008B45; color: white; padding: 10px 15px; border-radius: 8px;">
                <i class="fa fa-file-pdf"></i> Unduh PDF
            </button>
        </div>
    </header>

    <div class="koleksi-filter">
        <form action="{{ route('petugas.pengguna.index') }}" method="GET" id="filterForm">
            <div class="filter-row-custom">
                <div class="search-input-wrapper">
                    <input type="text" name="search" placeholder="Cari nama, email, atau ID..." value="{{ request('search') }}">
                    <button type="submit" class="inner-search-btn">
                        <i class="fa fa-search"></i>
                    </button>
                </div>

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
                    <th style="width: 120px;">ID Pengguna</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th style="width: 120px;">Role</th>
                    <th style="width: 120px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="user-id-cell">USR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="book-info-wrapper">
                                <span class="book-title" style="font-weight: 600;">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td style="text-align: left !important;">
                            <span class="book-author" style="font-size: 13px; color: #666;">{{ $user->email }}</span>
                        </td>
                        <td class="role-cell">{{ $user->role }}</td>
                        <td>
                            <span class="{{ $user->status ? 'status-available' : 'status-unavailable' }}">
                                {{ $user->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #999;">Data tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Hidden data untuk kebutuhan JS eksternal --}}
    <input type="hidden" id="urlExportPdf" value="{{ route('petugas.pengguna.export.pdf') }}">
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/pengguna.js') }}"></script>
@endpush