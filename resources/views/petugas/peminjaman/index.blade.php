@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<div class="container">
    {{-- Header Section --}}
    <header class="header-wrapper">
        <div class="header-section">
            <h1>Data Peminjaman Granthika</h1>
            <p>Pantau semua transaksi peminjaman buku secara real-time</p>
        </div>
        
        <div class="koleksi-actions">
            <button type="button" class="btn-export-data" onclick="openFilterPeminjaman()" style="cursor: pointer; border: none; background-color: #008B45;">
                <i class="fa fa-file-pdf"></i> Unduh PDF
            </button>
        </div>
    </header>

    {{-- Filter & Search Section --}}
    <div class="koleksi-filter">
        <form action="{{ route('petugas.peminjaman.index') }}" method="GET" id="filterFormPeminjaman">
            <div class="filter-row-custom">
                <div class="search-input-wrapper">
                    <input type="text" name="search" placeholder="Cari nama peminjam atau buku..." value="{{ request('search') }}">
                    <button type="submit" class="inner-search-btn">
                        <i class="fa fa-search"></i>
                    </button>
                </div>

                <select name="status" class="select-filter-custom" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Terlambat" {{ request('status') == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Dalam Peninjauan" {{ request('status') == 'Dalam Peninjauan' ? 'selected' : '' }}>Dalam Peninjauan</option>
                    <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
        </form>
    </div>

    {{-- Tabel Section --}}
    <div class="koleksi-table-container">
        <table class="koleksi-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Kode Peminjaman</th>
                    <th>Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allPinjaman as $pinjam)
                @php 
                    $trxCode = $pinjam->kode_peminjaman ?? 'PJ-' . str_pad($pinjam->id, 4, '0', STR_PAD_LEFT); 
                    $statusClean = strtolower(trim($pinjam->status));
                    
                    $badgeClass = match($statusClean) {
                        'dipinjam'  => 'status-blue',
                        'menunggu'  => 'status-yellow',
                        'terlambat' => 'status-red',
                        'kembali', 'dikembalikan' => 'status-green',
                        'ditolak' => 'status-danger',
                        default     => 'status-gray',
                    };
                @endphp
                <tr>
                    <td class="user-id-cell"><strong>{{ $trxCode }}</strong></td>
                    <td>
                        <div class="book-info-wrapper">
                            <span class="book-title">{{ $pinjam->user->name }}</span>
                            <span class="book-author">ID: USR-{{ str_pad($pinjam->user_id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="book-info-wrapper">
                            <span class="book-title">{{ $pinjam->book->title ?? 'Buku Dihapus' }}</span>
                            <span class="book-author">{{ $pinjam->book->author ?? 'N/A' }}</span>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="tanggal-text">
                            {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge-custom {{ $badgeClass }}">
                            {{ ucfirst($pinjam->status) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-buttons">
                            @if($statusClean == 'menunggu')
                                <form id="approve-form-{{ $pinjam->id }}" action="{{ route('petugas.peminjaman.konfirmasi', $pinjam->id) }}" method="POST" style="display:none;">@csrf</form>
                                <button type="button" class="btn-icon btn-approve" title="Setujui" 
                                    onclick="confirmAction('approve', {{ $pinjam->id }}, '{{ $trxCode }}')">
                                    <i class="fa fa-check-circle"></i>
                                </button>

                                <form id="reject-form-{{ $pinjam->id }}" action="{{ route('petugas.peminjaman.tolak', $pinjam->id) }}" method="POST" style="display:none;">@csrf</form>
                                <button type="button" class="btn-icon btn-reject" title="Tolak" 
                                    onclick="confirmAction('reject', {{ $pinjam->id }}, '{{ $trxCode }}')">
                                    <i class="fa fa-times-circle"></i>
                                </button>
                            @elseif($statusClean == 'dalam peninjauan')
                                <form id="return-form-{{ $pinjam->id }}" action="{{ route('petugas.peminjaman.konfirmasiSelesai', $pinjam->id) }}" method="POST" style="display:none;">@csrf</form>
                                <button type="button" class="btn-icon" style="color: #4338ca;" title="Konfirmasi Pengembalian" 
                                    onclick="confirmAction('return', {{ $pinjam->id }}, '{{ $trxCode }}')">
                                    <i class="fa-solid fa-rotate-left"></i>
                                </button>
                                <a href="{{ route('petugas.peminjaman.show', $pinjam->id) }}" class="btn-icon btn-detail" title="Detail">
                                    <i class="fa-regular fa-file-lines"></i>
                                </a>
                            @else
                                <a href="{{ route('petugas.peminjaman.show', $pinjam->id) }}" class="btn-icon btn-detail" title="Detail">
                                    <i class="fa-regular fa-file-lines"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 50px; color: #718096;">
                        <i class="fa fa-folder-open" style="font-size: 24px; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                        Belum ada data peminjaman yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <input type="hidden" id="urlExportPdfPeminjaman" value="{{ route('petugas.peminjaman.export.pdf') }}">
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/peminjaman.js') }}"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            timer: 3000,
            showConfirmButton: false,
            customClass: {
                popup: 'app-swal-popup-round'
            }
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            title: 'Gagal!',
            text: "{{ session('error') }}",
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    </script>
    @endif
@endpush