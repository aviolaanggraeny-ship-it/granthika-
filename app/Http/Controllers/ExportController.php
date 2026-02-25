<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    private $pdfOptions = [
        'isRemoteEnabled' => true,
        'isHtml5ParserEnabled' => true,
        'defaultFont' => 'sans-serif'
    ];

    /**
     * 1. Export Koleksi Buku
     */
    public function bukuPdf(Request $request)
    {
        $query = Book::where('title', 'not like', 'Placeholder %');
        
        if ($request->filled('kategori')) { 
            $query->where('cat', $request->kategori); 
        }
        
        if ($request->filled('status')) { 
            $query->where('status', $request->status); 
        }

        $books = $query->orderBy('title')->get();
        
        $labelKategori = $request->kategori ?: 'Semua Kategori';
        $labelStatus = $request->status ?: 'Semua Status';

        $pdf = Pdf::loadView('exports.buku', compact('books', 'labelKategori', 'labelStatus'))
                  ->setPaper('a4', 'landscape')
                  ->setOptions($this->pdfOptions);

        return $pdf->stream('laporan-buku.pdf');
    }

    /**
     * 2. Export Pengguna (Petugas/Anggota)
     * SUDAH DIPERBAIKI: Variabel $labelRole diubah menjadi $role agar sinkron dengan Blade
     */
    public function penggunaPdf(Request $request)
    {
        $query = User::query();

        // Ambil input role (Petugas/Anggota)
        $roleInput = $request->role;

        if ($request->filled('role') && !in_array($roleInput, ['Semua', 'Semua Peran'])) {
            $query->where('role', $roleInput);
        }

        if ($request->filled('status')) {
            $query->where('status', (int)$request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->orderBy('name', 'asc')->get();

        // Variabel ini harus bernama $role karena di Blade kamu panggil {{ $role }}
        $role = ($roleInput && $roleInput !== 'Semua') ? $roleInput : 'Pengguna';
        
        // Label Status untuk Header
        $labelStatus = 'Semua Status';
        if ($request->status === '1') $labelStatus = 'Aktif';
        if ($request->status === '0') $labelStatus = 'Nonaktif';

        // Load View dengan variabel yang tepat
        $pdf = Pdf::loadView('exports.pengguna', compact('users', 'role', 'labelStatus'))
                    ->setPaper('a4', 'portrait')
                    ->setOptions($this->pdfOptions);

        return $pdf->stream('laporan-data-' . strtolower($role) . '.pdf');
    }

    /**
     * 3. Export Peminjaman
     */
    public function peminjamanPdf(Request $request)
    {
        $query = Peminjaman::with(['user', 'book']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_pinjam', [
                $request->start_date . ' 00:00:00', 
                $request->end_date . ' 23:59:59'
            ]);
        }
        
        if ($request->filled('status')) { 
            $query->where('status', $request->status); 
        }

        $peminjaman = $query->latest()->get();

        $labelPeriode = ($request->filled('start_date')) 
                        ? $request->start_date . ' s/d ' . $request->end_date 
                        : 'Semua Waktu';
                        
        $labelStatus = $request->status ?: 'Semua Status';

        $pdf = Pdf::loadView('exports.peminjaman', compact('peminjaman', 'labelPeriode', 'labelStatus'))
                  ->setPaper('a4', 'landscape')
                  ->setOptions($this->pdfOptions);

        return $pdf->stream('laporan-peminjaman.pdf');
    }
}