@extends('layouts.app')

@push('styles')
<style>
    .notif-container {
        max-width: 700px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .notif-header {
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #1E2261;
        font-weight: 800;
    }

    .notif-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .notif-item {
        background: white;
        padding: 20px;
        border-radius: 12px;
        border-left: 5px solid;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        animation: slideIn 0.4s ease-out forwards;
    }

    .notif-item:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .notif-item.pending { border-left-color: #3b82f6; }
    .notif-item.review  { border-left-color: #f59e0b; }
    .notif-item.active  { border-left-color: #3b82f6; }
    .notif-item.overdue { border-left-color: #dc2626; }
    .notif-item.success { border-left-color: #10b981; }
    .notif-item.rejected { border-left-color: #ef4444; }

    .notif-header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .notif-title {
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #1f2937;
    }

    .notif-time {
        font-size: 12px;
        color: #9ca3af;
        font-weight: 500;
    }

    .notif-message {
        margin: 5px 0 0;
        color: #4b5563;
        font-size: 14px;
        line-height: 1.6;
    }

    .notif-message strong {
        color: #1E2261;
        font-weight: 600;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .notif-empty {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        color: #9ca3af;
    }
</style>
@endpush

@section('content')
<div class="notif-container">
    <h2 class="notif-header">
        <i class="fa-solid fa-bell"></i> Notifikasi Aktivitas
    </h2>

    <div class="notif-list">
    @forelse($notifications as $notif)
        <div class="notif-item {{ $notif['type'] }}">
            <div class="notif-header-top">
                <div class="notif-title">
    <i class="fa-solid {{ $notif['icon'] }}" style="color: {{ $notif['color'] }};"></i>
    <span>
    @switch($notif['status'])
        @case('Menunggu Pengambilan')
            Siap Diambil
            @break
        @case('Menunggu')
            Menunggu Konfirmasi
            @break
        @case('Dalam Peninjauan')
            Sedang Diverifikasi
            @break
        @case('Dipinjam')
            Sedang Dipinjam
            @break
        @case('Terlambat')
            Terlambat!
            @break
        @case('Ditolak')
            Peminjaman Ditolak
            @break
        @case('Dikembalikan')
        @case('Selesai')
            Peminjaman Selesai
            @break
        @default
            Aktivitas Baru
    @endswitch
</span>
</div>
                <small class="notif-time">
                    <i class="fa-regular fa-clock"></i> {{ $notif['time']->diffForHumans() }}
                </small>
            </div>
            <div class="notif-message">
                {!! $notif['message'] !!}
            </div>
        </div>
    @empty
        <div class="notif-empty">
            <i class="fa-solid fa-face-smile"></i>
            <p>Belum ada aktivitas terbaru.</p>
        </div>
    @endforelse
    </div>
</div>
@endsection