<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Book; 

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count(); 
        $totalUser = User::count();

        $totalPeminjaman = Peminjaman::whereIn('status', ['Dipinjam', 'Terlambat'])->count();

        $totalDenda = Peminjaman::sum('total_denda') ?? 0;
        
        $peminjamanTerbaru = Peminjaman::with(['user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalBuku',
            'totalUser',
            'totalPeminjaman',
            'totalDenda',
            'peminjamanTerbaru'
        ));
    }
}