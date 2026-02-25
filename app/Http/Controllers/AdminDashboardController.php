<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Book; // 1. WAJIB IMPORT MODEL BOOK

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 2. GANTI ANGKA 24 JADI COUNT()
        $totalBuku = Book::count(); 
        
        $totalUser = User::count();
        $totalPeminjaman = Peminjaman::where('status', 'Dipinjam')->count();
        $totalDenda = Peminjaman::sum('total_denda') ?? 0;

        // 3. TAMBAHKAN WITH(['user', 'book']) SUPAYA DATA DI TABEL NGGAK ERROR
        $peminjamanTerbaru = Peminjaman::with(['user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalUser',
            'totalPeminjaman',
            'totalDenda',
            'peminjamanTerbaru'
        ));
    }
}