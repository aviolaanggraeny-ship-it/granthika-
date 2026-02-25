<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Granthika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <nav>
        <div class="logo">
            <img src="{{ asset('asset/logo.png')}}" alt="logo"> 
            <span>Granthika</span>
        </div>

        <div class="nav-links">

            {{-- Navigasi User --}}
            @if(Auth::guard('web')->check())
                <a href="{{ route('dashboard') }}" class="{{ Route::is('dashboard') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('koleksi') }}" class="{{ Route::is('koleksi*') || Route::is('buku.detail') ? 'active' : '' }}">Koleksi Buku</a>
                <a href="{{ route('favorit') }}" class="{{ Route::is('favorit') ? 'active' : '' }}">Favorit</a>
                <a href="{{ route('riwayat') }}" class="{{ Route::is('riwayat') ? 'active' : '' }}">Riwayat</a>

            {{-- Navigasi Admin --}}
            @elseif(Auth::guard('admin')->check())
                <a href="{{ route('admin.dashboard') }}" class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('admin.koleksi.index') }}" class="{{ Route::is('admin.koleksi*') ? 'active' : '' }}">Koleksi Buku</a>
                <a href="{{ route('admin.pengguna.index') }}" class="{{ Route::is('admin.pengguna*') ? 'active' : '' }}">Pengguna</a>
                <a href="{{ route('admin.peminjaman.index') }}" class="{{ Route::is('admin.peminjaman*') ? 'active' : '' }}">Peminjaman</a>

            {{-- Navigasi Petugas --}}
            @elseif(Auth::guard('petugas')->check())
                <a href="{{ route('petugas.dashboard') }}" class="{{ Route::is('petugas.dashboard') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('petugas.koleksi.index') }}" class="{{ Route::is('petugas.koleksi*') ? 'active' : '' }}">Koleksi Buku</a>
                <a href="{{ route('petugas.pengguna.index') }}" class="{{ Route::is('petugas.pengguna*') ? 'active' : '' }}">Pengguna</a>
                <a href="{{ route('petugas.peminjaman.index') }}" class="{{ Route::is('petugas.peminjaman*') ? 'active' : '' }}">Peminjaman</a>
            @endif
        </div>

        <div class="user-icons">
            @php
    // Cek Route Notifikasi berdasarkan Guard
    if (Auth::guard('admin')->check()) {
        $notifRoute = route('admin.notif');
    } elseif (Auth::guard('petugas')->check()) {
        $notifRoute = route('petugas.notif');
    } else {
        $notifRoute = route('notif');
    }
    
    // Profil tetap universal
    $profilRoute = route('profil'); 
    
    $notifActive = (Route::is('notif') || Route::is('admin.notif') || Route::is('petugas.notif')) ? 'active-icon' : '';
    $profilActive = (Route::is('profil') || Route::is('profil.edit')) ? 'active-icon' : '';
@endphp

            <a href="{{ $notifRoute }}" class="icon-link {{ $notifActive }}">
                <i class="fa-regular fa-bell"></i>
            </a>

            <a href="{{ $profilRoute }}" class="icon-link {{ $profilActive }}">
                <i class="fa-regular fa-user"></i>
            </a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>