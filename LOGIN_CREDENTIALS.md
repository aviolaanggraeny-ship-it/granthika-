# 📚 Granthika - Login Credentials & Guide

## 🔐 Admin Login

**URL:** `http://127.0.0.1:8000/admin/login`

**Credentials:**
```
Email:    admin@granthika.com
Password: password123
```

---

## 👔 Petugas Login

**URL:** `http://127.0.0.1:8000/petugas/login`

**Credentials:**
```
Email:    petugas@granthika.com
Password: password123
```

---

## 👤 User Login

**URL:** `http://127.0.0.1:8000/login`

**Credentials:**
```
Email:    admin@gmail.com
Password: password
```

---

## 📋 Features

### Admin Dashboard
- Lihat total buku, pengguna, peminjaman aktif, dan tagihan denda
- Pantau peminjaman terbaru
- Kelola koleksi buku
- Kelola pengguna
- Kelola peminjaman
- Pengaturan sistem

### Technical Details

**Database Structure:**
- `users` - Tabel user regular
- `admins` - Tabel admin
- `petugas` - Tabel petugas
- `peminjamans` - Tabel peminjaman dengan tracking status
- `favorits` - Tabel favorit pengguna

**Authentication Guards:**
- `web` - Guard standard untuk user biasa
- `admin` - Guard khusus untuk admin
- `petugas` - Guard khusus untuk petugas

**Key Models:**
- `User` - User model dengan relationships ke Peminjaman
- `Admin` - Admin model untuk admin portal
- `Petugas` - Petugas model untuk petugas portal
- `Peminjaman` - Model peminjaman dengan status tracking

---

## 🚀 Quick Start

1. **Run Migration & Seed:**
   ```bash
   php artisan migrate:fresh --seed
   ```

2. **Start Development Server:**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

3. **Access Sites:**
   - Admin: http://127.0.0.1:8000/admin/login
   - Petugas: http://127.0.0.1:8000/petugas/login
   - User: http://127.0.0.1:8000/login

---

## ✅ Fixed Issues

✅ **Perbaikan Halaman Login Admin**
- Halaman login admin sudah dapat diakses di `/admin/login`
- Form login sudah terwiring dengan benar

✅ **Perbaikan Dashboard Admin**
- Dashboard admin sudah dapat diakses di `/admin-dashboard` (setelah login)
- Menampilkan data dynamic dari database:
  - Total Buku
  - Total Pengguna
  - Peminjaman Aktif
  - Total Denda
  - Peminjaman Terbaru (5 data)

✅ **Database & Authentication**
- Admin model dan admin guard sudah configured
- DatabaseSeeder sudah membuat sample admin account
- Migration untuk admins & petugas table sudah berhasil

✅ **Layout & UI**
- Admin layout baru dengan sidebar navigation
- Dashboard dengan card statistics
- Table peminjaman terbaru dengan status badge
- Responsive design

---

## 📝 Notes

- Password hash menggunakan Laravel's Hash facade
- Session authentication menggunakan Laravel's session driver
- CSRF protection sudah aktif di semua forms
- Material icons & Poppins font sudah integrated

