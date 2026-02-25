<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ulasan;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    /**
     * Menampilkan form ulasan
     */
    public function create($id)
    {
        // Mencari data peminjaman agar kita tahu buku apa yang diulas
        $peminjaman = Peminjaman::findOrFail($id);
        return view('user.ulasan', compact('peminjaman'));
    }

    /**
     * Menyimpan ulasan ke database
     */
    public function store(Request $request, $id)
    {
        // 1. Validasi Input
        $request->validate([
            'ulasan' => 'required|string|min:5',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // 2. Cari Data Peminjaman (untuk mendapatkan book_id dan peminjaman_id)
        $peminjaman = Peminjaman::find($id);
        
        // Antisipasi jika $id adalah ID Peminjaman atau langsung ID Buku
        $bookId = $peminjaman ? $peminjaman->book_id : $request->book_id;

        // 3. Simpan Data ke Tabel Ulasans
        Ulasan::create([
            'user_id'       => Auth::id(),
            'book_id'       => $bookId,
            'peminjaman_id' => $peminjaman ? $peminjaman->id : null,
            'ulasan'        => $request->ulasan,
            'rating'        => $request->rating,
        ]);

        // 4. Respon JSON jika dari AJAX
        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Ulasan berhasil dikirim!']);
        }

        // 5. Redirect ke halaman detail buku (bukan back() lagi)
        return redirect()->route('buku.detail', $bookId)
                         ->with('success', 'Terima kasih atas ulasan Anda!');
    }

    /**
     * Menghapus ulasan (Hanya Admin & Petugas)
     */
    public function destroy($id)
{
    // Pastikan yang akses bukan user biasa
    if (!Auth::guard('admin')->check() && !Auth::guard('petugas')->check()) {
        return back()->with('error', 'Anda tidak memiliki akses untuk menghapus ulasan.');
    }

    $ulasan = Ulasan::findOrFail($id);
    $ulasan->delete();

    return back()->with('success', 'Ulasan berhasil dimoderasi (dihapus).');
}
}