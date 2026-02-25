@extends('layouts.app')

@push('styles')
<style>
    .notif-container { max-width: 700px; margin: 40px auto; padding: 0 20px; }
    .notif-header { margin-bottom: 25px; display: flex; align-items: center; gap: 10px; color: #1E2261; }
    .notif-list { display: flex; flex-direction: column; gap: 12px; }
    .notif-item { background: white; padding: 18px; border-radius: 12px; border-left: 5px solid; box-shadow: 0 2px 8px rgba(0,0,0,0.08); animation: slideIn 0.4s ease-out; }
    
    /* Border Colors */
    .notif-item.pending { border-left-color: #3b82f6; }
    .notif-item.active { border-left-color: #3b82f6; } 
    .notif-item.review { border-left-color: #f59e0b; } 
    .notif-item.overdue { border-left-color: #dc2626; }
    .notif-item.success { border-left-color: #10b981; }
    .notif-item.rejected { border-left-color: #ef4444; } 

    .notif-header-top { display: flex; justify-content: space-between; align-items: center; }
    .notif-title { font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; }
    .notif-time { font-size: 11px; color: #9ca3af; }
    .notif-message { margin: 8px 0 0; color: #4b5563; font-size: 14px; line-height: 1.5; }
    
    @keyframes slideIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
</style>
@endpush

@section('content')
<div class="notif-container">
    <h2 class="notif-header">
        <i class="fa-solid fa-bell-concierge"></i> Notifikasi Aktivitas Admin
    </h2>

    <div class="notif-list">
        @forelse($notifications as $n)
            <div class="notif-item {{ $n['type'] }}">
                <div class="notif-header-top">
                    <div class="notif-title">
    <i class="fa-solid {{ $n['icon'] }}" style="color: {{ $n['color'] }};"></i>
    <span>
        @if($n['type'] === 'pending')
            Menunggu Konfirmasi
        @elseif($n['type'] === 'active')
            Sedang Dipinjam
        @elseif($n['type'] === 'review')
            Perlu Verifikasi (Kembali)
        @elseif($n['type'] === 'overdue')
            Terlambat!
        @elseif($n['type'] === 'success')
            Selesai
        @elseif($n['type'] === 'rejected') 
            Peminjaman Ditolak
        @else
            Aktivitas Peminjaman
        @endif
    </span>
</div>
                    <small class="notif-time">
                        <i class="fa-regular fa-clock"></i> {{ $n['time']->diffForHumans() }}
                    </small>
                </div>
                <p class="notif-message">
                    {!! $n['message'] !!}
                </p>
            </div>
        @empty
            <div class="notif-empty" style="text-align:center; padding: 50px; color: #9ca3af;">
                <i class="fa-solid fa-inbox" style="font-size: 40px; margin-bottom: 10px;"></i>
                <p>Belum ada aktivitas masuk.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection