@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style3.css') }}">
@endpush

@section('content')
<div class="pengguna-container">
    <div class="form-card">
        <h2 style="color: #1E2261; margin-bottom: 5px;">Tambah Pengguna</h2>
        <p style="color: #718096; font-size: 13px; margin-bottom: 25px;">Daftarkan pengguna atau petugas baru ke sistem Granthika.</p>

        <form action="{{ route('admin.pengguna.store') }}" method="POST">
            @if ($errors->any())
    <div style="background: #FEE2E2; color: #B91C1C; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <ul style="margin: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            @csrf
            
            <div class="input-group">
                <label class="input-label">Nama Lengkap</label>
                <div class="input-wrapper">
                    <i class="fa fa-user"></i>
                    <input type="text" name="name" class="input-field" placeholder="Masukkan nama lengkap" required>
                </div>
            </div>

            <div class="input-group">
                <label class="input-label">Email</label>
                <div class="input-wrapper">
                    <i class="fa fa-envelope"></i>
                    <input type="email" name="email" class="input-field" placeholder="contoh@gmail.com" required>
                </div>
            </div>

            <div class="input-group">
                <label class="input-label">Role</label>
                <div class="input-wrapper" style="position:relative;">
                    <i class="fa fa-user-shield"></i>
                    <select name="role" class="input-field" required style="appearance:none; padding-right:32px;">
                        <option value="Anggota">Anggota</option>
                        <option value="Petugas">Petugas</option>
                        <option value="Admin">Admin</option>
                    </select>
                    <i class="fa fa-chevron-down" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); pointer-events:none; color:#A5B4FC;"></i>
                </div>
            </div>
            <div class="input-group">
                <label class="input-label">Status Akun</label>
                <div class="input-wrapper" style="position:relative;">
                    <i class="fa fa-toggle-on"></i>
                    <select name="status" class="input-field" style="appearance:none; padding-right:32px;">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                    <i class="fa fa-chevron-down" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); pointer-events:none; color:#A5B4FC;"></i>
                </div>
            </div>

            <div class="input-group">
                <label class="input-label">Password</label>
                <div class="input-wrapper">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" class="input-field" placeholder="Minimal 8 karakter" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save-full">Simpan Pengguna</button>
                <a href="{{ route('admin.pengguna.index') }}" class="btn-link-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection