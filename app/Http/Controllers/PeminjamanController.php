<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman; 
use Barryvdh\DomPDF\PDF;
use App\Models\Book;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{ 
    /* |--------------------------------------------------------------------------
    | 1. AKSES USER (WEB GUARD)
    |--------------------------------------------------------------------------
    */

    public function simpan(Request $request) 
    {
        try {
            $buku = Book::findOrFail($request->book_id);

            if ($buku->stok <= 0) {
                return response()->json(['status' => 'error', 'message' => 'Stok buku habis!'], 400);
            }

            $pinjam = new Peminjaman();
            $pinjam->user_id = auth()->id();
            $pinjam->kode_peminjaman = 'PJ-' . strtoupper(uniqid()); 
            $pinjam->book_id = $buku->id;
            $pinjam->judul = $buku->title;
            $pinjam->penulis = $buku->author;
            $pinjam->cover = $buku->img;
            $pinjam->kategori = $buku->cat;
            $pinjam->status = 'Menunggu';
            $pinjam->tanggal_pinjam = now();
            $pinjam->batas_kembali = now()->addDays(7);
            $pinjam->total_denda = 0;

            $pinjam->save();
            $buku->decrement('stok'); 

            return response()->json([
                'status' => 'success',
                'id' => $pinjam->id,
                'message' => 'Peminjaman berhasil diproses!'
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $item = Peminjaman::with(['user', 'book'])->findOrFail($id);
        return view('user.detail_peminjaman', compact('item'));
    }

    public function ajukanPengembalian($id)
    {
        $item = Peminjaman::where('id', $id)
                          ->where('user_id', auth()->id())
                          ->firstOrFail();

        $item->update(['status' => 'Dalam Peninjauan']);
        return redirect()->back()->with('success', 'Permintaan pengembalian dikirim. Segera serahkan buku ke petugas.');
    }

    public function cetakDetail($id)
{
    // Ambil data peminjaman
    $item = Peminjaman::with(['user', 'book'])->findOrFail($id);
    
    // 1. Cek siapa yang sedang login (Cek semua guard)
    $isAdmin = auth()->guard('admin')->check();
    $isPetugas = auth()->guard('petugas')->check();
    $userBiasa = auth()->user();

    // 2. Logika Keamanan
    if (!$isAdmin && !$isPetugas) {
        if (!$userBiasa || $item->user_id !== $userBiasa->id) {
            abort(403, 'Kamu tidak punya akses untuk mencetak ini.');
        }
    }

    $pdf = \PDF::loadView('user.cetak_detail_peminjaman', compact('item'))
                  ->setPaper('a5', 'portrait')
                  ->setOptions([
                      'isRemoteEnabled' => true,
                      'isHtml5ParserEnabled' => true,
                      'defaultFont' => 'sans-serif'
                  ]);

    return $pdf->stream('Bukti_Pinjam_'.$item->id.'.pdf');
}

    /* |--------------------------------------------------------------------------
    | 2. AKSES ADMIN & PETUGAS
    |--------------------------------------------------------------------------
    */

    public function adminIndex(Request $request) { return $this->peminjamanIndex('admin', $request); }
    public function petugasIndex(Request $request) { return $this->peminjamanIndex('petugas', $request); }

    private function peminjamanIndex($role, Request $request)
{
    $query = Peminjaman::with(['user', 'book']);

    // 1. Logika Pencarian (Search)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('kode_peminjaman', 'like', "%$search%")
              ->orWhereHas('user', function($u) use ($search) {
                  $u->where('name', 'like', "%$search%");
              })
              ->orWhereHas('book', function($b) use ($search) {
                  $b->where('title', 'like', "%$search%");
              });
        });
    }

    // 2. Logika Filter Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $allPinjaman = $query->orderBy('updated_at', 'desc')->get(); 
    
    return view("$role.peminjaman.index", compact('allPinjaman'));
}

    // --- VIEW DETAIL ---
    public function adminShow($id) { return $this->peminjamanShow('admin', $id); }
    public function petugasShow($id) { return $this->peminjamanShow('petugas', $id); }

    private function peminjamanShow($role, $id)
    {
        $item = Peminjaman::with(['user', 'book'])->findOrFail($id);
        $ulasan = Ulasan::where('book_id', $item->book_id)
                        ->where('user_id', $item->user_id)
                        ->first();
        return view("$role.peminjaman.show", compact('item', 'ulasan'));
    }

    // --- KONFIRMASI PEMINJAMAN (MENUNGGU -> DIPINJAM) ---
    public function konfirmasi($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->status = 'Dipinjam';
        $pinjam->tanggal_pinjam = now();
        $pinjam->batas_kembali = now()->addDays(7);
        $pinjam->save();

        $route = Auth::guard('admin')->check() ? 'admin.peminjaman.index' : 'petugas.peminjaman.index';
        return redirect()->route($route)->with('success', 'Buku resmi dipinjam.');
    }

    // --- TOLAK PEMINJAMAN ---
public function tolak($id)
{
    $pinjam = Peminjaman::findOrFail($id);
    
    // Kembalikan stok jika ditolak saat masih menunggu
    if($pinjam->status == 'Menunggu' || $pinjam->status == 'Menunggu Pengambilan'){
        if ($pinjam->book) {
            $pinjam->book->increment('stok');
        }
    }

    $pinjam->update(['status' => 'Ditolak']);

    // Redirect dinamis
    $route = Auth::guard('admin')->check() ? 'admin.peminjaman.index' : 'petugas.peminjaman.index';
    return redirect()->route($route)->with('success', 'Peminjaman berhasil ditolak.');
}

// --- KONFIRMASI SELESAI (DALAM PENINJAUAN -> DIKEMBALIKAN) ---
public function konfirmasiSelesai($id)
{
    $item = Peminjaman::findOrFail($id);
    
    $item->status = 'Dikembalikan';
    $item->tanggal_kembali = now();

    $batas = \Carbon\Carbon::parse($item->batas_kembali);
    $kembali = now();
    
    if ($kembali->gt($batas)) {

        $hariTerlambat = $kembali->diffInDays($batas);
        $item->total_denda = $hariTerlambat * 3000; 
    } else {
        $item->total_denda = 0; 
    }

    $item->save();

    if ($item->book) {
        $item->book->increment('stok');
    }

    $route = Auth::guard('admin')->check() ? 'admin.peminjaman.index' : 'petugas.peminjaman.index';
    
    return redirect()->route($route)->with('success', 'Buku telah dikembalikan dan stok diperbarui!');
}

    /* |--------------------------------------------------------------------------
    | 3. NOTIFIKASI SYSTEM
    |--------------------------------------------------------------------------
    */

    public function notif()
{
    $isAdmin = auth()->guard('admin')->check();
    $isPetugas = auth()->guard('petugas')->check();

    $query = Peminjaman::with(['user', 'book'])->orderBy('updated_at', 'desc');

    if ($isAdmin || $isPetugas) {
        $activities = $query->limit(50)->get();
    } else {
        $activities = $query->where('user_id', auth()->id())->limit(20)->get();
    }

    $notifications = $activities->map(function ($item) use ($isAdmin, $isPetugas) {
        
        $status = strtolower(trim($item->status));
        $judul = $item->judul ?? ($item->book->title ?? 'Buku');
        $namaUser = $item->user->name ?? 'Anggota';

            return match(true) {
                $status == 'menunggu' => [
                    'type'    => 'pending',
                    'icon'    => 'fa-clock',
                    'color'   => '#3b82f6',
                    'title'   => 'Permintaan Baru',
                    'message' => ($isAdmin || $isPetugas) 
                                 ? "<strong>{$namaUser}</strong> mengajukan pinjaman <strong>{$judul}</strong>."
                                 : "Permintaan pinjam <strong>{$judul}</strong> sedang menunggu persetujuan.",
                    'time'    => $item->updated_at
                ],
                $status == 'dipinjam' => [
                    'type'    => 'active',
                    'icon'    => 'fa-book-reader',
                    'color'   => '#3b82f6',
                    'title'   => ($isAdmin || $isPetugas) ? 'Buku Keluar' : 'Pinjaman Disetujui',
                    'message' => ($isAdmin || $isPetugas)
                                 ? "Buku <strong>{$judul}</strong> resmi dipinjam oleh <strong>{$namaUser}</strong>."
                                 : "Buku <strong>{$judul}</strong> berhasil disetujui! Silakan ambil di perpustakaan.",
                    'time'    => $item->updated_at
                ],
                $status == 'dalam peninjauan' => [
                'type'    => 'review',
                'icon'    => 'fa-magnifying-glass',
                'color'   => '#f59e0b',
                'title'   => 'Perlu Verifikasi',
                'message' => ($isAdmin || $isPetugas)
                             ? "<strong>{$namaUser}</strong> mengembalikan <strong>{$judul}</strong>. Cek kondisi buku!"
                             : "Buku <strong>{$judul}</strong> sedang dicek petugas.",
                'time'    => $item->updated_at
            ],
                in_array($status, ['dikembalikan']) => [
                    'type'    => 'success',
                    'icon'    => 'fa-circle-check',
                    'color'   => '#10b981',
                    'title'   => 'Transaksi Selesai',
                    'message' => "Peminjaman <strong>{$judul}</strong> oleh <strong>{$namaUser}</strong> sudah selesai.",
                    'time'    => $item->updated_at
                ],
                default => null
            };
        })->filter();

        if ($isAdmin) return view('admin.notif', compact('notifications'));
        if ($isPetugas) return view('petugas.notif', compact('notifications'));
        
        return view('user.notif', compact('notifications'));
    }
}