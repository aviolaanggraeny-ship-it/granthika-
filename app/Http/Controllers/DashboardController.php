<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Book; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
{
    $user = auth()->user();

    // 1. Ambil Peminjaman Aktif + Relasi Buku
    $peminjamanAktif = Peminjaman::with('book')
        ->where('user_id', $user->id)
        ->whereIn('status', ['Menunggu', 'Dipinjam']) 
        ->latest()
        ->get();

    $peminjamanAktif->map(function ($pinjam) {
        $pinjam->tarikh_tersisa = $pinjam->tarikh_tersisa; 
        return $pinjam;
    });

    // 2. Statistik
    $jumlahPinjamanAktif = $peminjamanAktif->count();
    $jumlahKoleksi = Book::count();
    $jumlahRiwayat = Peminjaman::where('user_id', $user->id)
        ->where('status', 'Dikembalikan')
        ->count();
    
    // 3. Hitung Denda Real-time (DB + Berjalan)
    $totalDenda = Peminjaman::where('user_id', $user->id)
        ->get()
        ->sum(fn($pinjam) => $pinjam->calculateCurrentFine());

    // 4. Buku Terpopuler + RATING FIX
    $bukuPopuler = Book::where('title', 'not like', 'Placeholder %')
        ->withAvg('reviews as avg_rating', 'rating') 
        ->orderBy('views', 'desc')
        ->take(4)
        ->get();

    return view('user.dashboard', compact(
        'user', 'peminjamanAktif', 'jumlahPinjamanAktif', 
        'jumlahKoleksi', 'jumlahRiwayat', 'totalDenda', 'bukuPopuler'
    ));
}
}