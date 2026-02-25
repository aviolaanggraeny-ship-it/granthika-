@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profil.css') }}">
<style>
    .edit-profile-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
        min-height: 80vh;
    }

    .edit-card {
        background: #ffffff;
        width: 100%;
        max-width: 550px;
        border-radius: 30px;
        box-shadow: 0 20px 60px rgba(30, 34, 97, 0.1);
        overflow: hidden;
    }

    .edit-header {
        background: #1E2261;
        padding: 40px;
        color: white;
        text-align: center;
    }

    .edit-header h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
    }

    .edit-header p {
        margin: 5px 0 0;
        font-size: 13px;
        opacity: 0.8;
    }

    /* Form Body Styling */
    .edit-body {
        padding: 40px;
    }

    .upload-section {
        text-align: center;
        margin-bottom: 35px;
        margin-top: -80px; /* Tarik foto ke atas menabrak header biru */
    }

    .photo-preview {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        object-fit: cover;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        background: white;
    }

    .camera-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        background: #1E2261;
        color: white;
        border-radius: 50%;
        margin-left: -35px;
        position: relative;
        cursor: pointer;
        border: 3px solid #fff;
        transition: 0.3s;
    }

    .camera-btn:hover { transform: scale(1.1); }

    /* Input Styling */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        color: #94a3b8;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
    }

    .form-control-custom {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: #1E2261;
        transition: 0.3s;
        background: #f8fafc;
    }

    .form-control-custom:focus {
        outline: none;
        border-color: #1E2261;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(30, 34, 97, 0.05);
    }

    .form-control-disabled {
        background: #edf2f7;
        color: #94a3b8;
        cursor: not-allowed;
    }

    .alert {
        padding: 12px 15px;
        border-radius: 12px;
        font-size: 13px;
        margin-bottom: 20px;
    }
    .alert-danger { background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }
    .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }

    .edit-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-save { background: #1E2261 !important; color: white !important; flex: 2; }
    .btn-back { background: #f1f5f9 !important; color: #64748b !important; flex: 1; }
</style>
@endpush

@section('content')
<div class="edit-profile-container">
    <div class="edit-card">
        <div class="edit-header">
            <h2>Pengaturan Profil</h2>
            <p>Kelola informasi akun dan keamanan password</p>
        </div>

        <div class="edit-body">
            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="upload-section">
                    @if($user->photo)
                        <img id="photoPreview" src="{{ asset($user->photo) }}" class="photo-preview">
                    @else
                        <img id="photoPreview" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1E2261&color=fff&size=120" class="photo-preview">
                    @endif
                    
                    <label for="photoInput" class="camera-btn">
                        <i class="fa-solid fa-camera"></i>
                    </label>
                    <input type="file" name="photo" id="photoInput" hidden accept="image/*">
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">Terdapat kesalahan input. Silakan cek kembali.</div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control-custom" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label>Email (Permanen)</label>
                    <input type="email" class="form-control-custom form-control-disabled" value="{{ $user->email }}" disabled>
                </div>

                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
                    <label style="color: #1E2261; font-weight: 700; font-size: 13px; margin-bottom: 15px; display: block;">Ubah Password</label>
                    
                    <div class="form-group">
                        <label>Password Lama</label>
                        <input type="password" name="current_password" class="form-control-custom" placeholder="Masukkan password saat ini">
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control-custom" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control-custom" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="edit-actions">
                    <a href="{{ route('profil') }}" class="btn-p btn-back">Batal</a>
                    <button type="submit" class="btn-p btn-save">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/profil.js') }}"></script>
<script>
    // Cek session dari Controller
    @if(session('success_toast') || session('password_success') || session('success'))
        Toast.fire({
            icon: 'success',
            title: "{{ session('success_toast') ?? session('password_success') ?? session('success') }}"
        });
    @endif

    // Cet error jika validasi gagal
    @if($errors->any())
        Toast.fire({
            icon: 'error',
            title: 'Terjadi kesalahan. Silakan cek kembali inputan Anda.'
        });
    @endif
</script>
@endpush