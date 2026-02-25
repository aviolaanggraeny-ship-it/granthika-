@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endpush

@section('content')
<div class="profile-wrapper">
    <div class="profile-card">
        
        @php
            // Ambil user dari guard admin atau web
            $currentUser = Auth::guard('admin')->check() 
                           ? Auth::guard('admin')->user() 
                           : Auth::user(); 

            // Paksa ambil role langsung dari object user
            $role = strtolower($currentUser->role ?? 'pembaca'); 
            
            // Inisialisasi default
            $badgeClass = 'pembaca'; 
            $badgeText = 'Pengguna Aktif';
            $roleText = 'Anggota';

            // Logika penentuan menggunakan in_array agar lebih kuat
            if (in_array($role, ['admin', 'administrator'])) {
                $badgeClass = 'admin';
                $badgeText = 'Administrator';
                $roleText = 'Administrator';
            } elseif ($role == 'petugas') {
                $badgeClass = 'petugas';
                $badgeText = 'Petugas';
                $roleText = 'Petugas';
            } elseif ($role == 'super_admin') {
                $badgeClass = 'super-admin';
                $badgeText = 'Super Admin';
                $roleText = 'Super Admin';
            }
        @endphp

        <div class="profile-left">
            @if($currentUser->photo)
                <img src="{{ asset($currentUser->photo) }}" class="avatar" alt="Avatar">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($currentUser->name) }}&background=f8fafc&color=1E2261&size=160" class="avatar" alt="Avatar">
            @endif
            
            <div class="status-badge {{ $badgeClass }}">
                {{ $badgeText }}
            </div>
        </div>

        <div class="profile-right">
            <h1>{{ $currentUser->name }}</h1>
            <span class="email">{{ $currentUser->email }}</span>

            <div class="info-grid">
                <div class="info-item">
                    <label>
                        {{ in_array($role, ['admin', 'petugas', 'super_admin']) ? 'ID Staff' : 'ID Anggota' }}
                    </label>
                    <p>#{{ str_pad($currentUser->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
                
                <div class="info-item">
                    <label>Tanggal Bergabung</label>
                    <p>{{ $currentUser->created_at->format('d M Y') }}</p>
                </div>
                
                <div class="info-item">
                    <label>Role</label>
                    <p>{{ $roleText }}</p>
                </div>
                
                <div class="info-item">
                    <label>Lokasi</label>
                    <p>Indonesia</p>
                </div>
            </div>

            <div class="profile-actions">
                <a href="{{ route('profil.edit') }}" class="btn-p btn-edit">
                    <i class="fa-solid fa-pen"></i> Edit profil
                </a>
                
                <form action="{{ route('logout') }}" method="POST" id="logout-form" style="flex:1">
                    @csrf
                    <button type="button" onclick="confirmLogout()" class="btn-p btn-logout" style="width: 100%;">
                        <i class="fa-solid fa-power-off"></i> Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')   
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/logout.js') }}"></script>

<script>
    // Ini menangkap session dari ProfilController@update
    document.addEventListener('DOMContentLoaded', function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top', // Sesuai request: Muncul dari atas
            showConfirmButton: false,
            timer: 3000,
            showClass: { popup: 'animate__animated animate__fadeInDown' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        });

        @if(session('success_toast') || session('password_success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success_toast') ?? session('password_success') }}"
            });
        @endif
    });
</script>
@endpush