<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman; 
use App\Models\Book; 
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon; 

class BookController extends Controller
{
    // =========================================================================
    // SECTION 1: MANAJEMEN KOLEKSI (ADMIN & PETUGAS)
    // =========================================================================

    public function adminIndex(Request $request)
{
    $query = Book::where('title', 'not like', 'Placeholder %');

    // 1. Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('isbn', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%")
              ->orWhere('kode_buku', 'like', "%{$search}%"); // Tambahkan kode_buku jika ada
        });
    }

    // 2. Filter Kategori
    if ($request->filled('cat')) { 
        $query->where('cat', $request->cat); 
    }

    // 3. Filter Status berdasarkan STOK (Agar sinkron dengan Blade)
    if ($request->filled('status')) { 
        if ($request->status == 'Tersedia') {
            $query->where('stok', '>', 0);
        } else {
            $query->where('stok', '<=', 0);
        }
    }

    $books = $query->latest()->get();
    $allCats = Book::distinct()->whereNotNull('cat')->pluck('cat');

    $view = Auth::guard('admin')->check() ? 'admin.koleksi.index' : 'petugas.koleksi.index';
    return view($view, compact('books', 'allCats'));
}

    public function create()
    {
        $categories = Book::distinct()->pluck('cat');
        $view = Auth::guard('admin')->check() ? 'admin.koleksi.create' : 'petugas.koleksi.create';
        return view($view, compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'isbn'     => 'required|string|unique:books,isbn',
            'stok'     => 'required|integer',
            'cat'      => 'required',
            'img'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = 'book-default.png';
        if ($request->hasFile('img')) {
            $imageName = time() . '.' . $request->img->extension();
            $request->img->move(public_path('asset'), $imageName);
        }

        $book = Book::create([
            'title'     => $request->title,
            'author'    => $request->author,
            'deskripsi' => $request->deskripsi,
            'publisher' => $request->publisher ?? 'Gramedia',
            'img'       => $imageName,
            'isbn'      => $request->isbn,
            'language'  => $request->language ?? 'Indonesia',
            'cat'       => $request->cat,
            'pages'     => (int) preg_replace('/[^0-9]/', '', $request->pages ?? 0),
            'year'      => $request->year ?? date('Y'),
            'stok'      => $request->stok,
            'rak'       => $request->rak ?? 'Rak A1',
            'status'    => $request->stok > 0 ? 'Tersedia' : 'Tidak Tersedia',
        ]);

        $book->kode_buku = 'BK-' . str_pad($book->id, 3, '0', STR_PAD_LEFT);
        $book->save();

        $route = Auth::guard('admin')->check() ? 'admin.koleksi.index' : 'petugas.koleksi.index';
        return redirect()->route($route)->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $allCats = Book::distinct()->whereNotNull('cat')->pluck('cat');
        
        $view = Auth::guard('admin')->check() ? 'admin.koleksi.edit' : 'petugas.koleksi.edit';
        return view($view, compact('book', 'allCats'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'  => 'required',
            'author' => 'required',
            'isbn'   => 'required|unique:books,isbn,' . $id, 
            'stok'   => 'required|integer',
        ]);

        $book = Book::findOrFail($id);
        $book->fill($request->only(['title', 'author', 'isbn', 'cat', 'stok', 'deskripsi']));
        $book->status = $request->stok > 0 ? 'Tersedia' : 'Tidak Tersedia';

        if ($request->hasFile('img')) {
            if ($book->img && $book->img !== 'book-default.png' && file_exists(public_path('asset/' . $book->img))) {
                @unlink(public_path('asset/' . $book->img));
            }
            $imageName = time() . '.' . $request->img->extension();
            $request->img->move(public_path('asset'), $imageName);
            $book->img = $imageName;
        }

        $book->save();

        // Redirect Cerdas agar tidak mental ke login
        $route = Auth::guard('admin')->check() ? 'admin.koleksi.index' : 'petugas.koleksi.index';
        return redirect()->route($route)->with('success', 'Buku diperbarui!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        if ($book->img && $book->img !== 'book-default.png') {
            $imagePath = public_path('asset/' . $book->img);
            if (file_exists($imagePath)) @unlink($imagePath);
        }
        $book->delete();

        $route = Auth::guard('admin')->check() ? 'admin.koleksi.index' : 'petugas.koleksi.index';
        return redirect()->route($route)->with('success', 'Buku berhasil dihapus!');
    }

    // =========================================================================
    // SECTION 2: KATEGORI (ADMIN & PETUGAS)
    // =========================================================================

    public function kategoriIndex()
    {
        $categories = Book::select('cat')->whereNotNull('cat')->distinct()->get();
        foreach ($categories as $category) {
            $category->total_buku = Book::where('cat', $category->cat)->where('title', 'not like', 'Placeholder %')->sum('stok');
            $placeholder = Book::where('cat', $category->cat)->where('title', 'like', 'Placeholder %')->first();
            $category->keterangan = $placeholder ? $placeholder->deskripsi : '';
        }

        $view = Auth::guard('admin')->check() ? 'admin.kategori.index' : 'petugas.kategori.index';
        return view($view, compact('categories'));
    }

    public function kategoriStore(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255', 'keterangan' => 'nullable|string|max:100']);
        $namaKategori = trim($request->nama);

        Book::create([
            'title' => 'Placeholder ' . $namaKategori,
            'cat' => $namaKategori,
            'deskripsi' => $request->keterangan,
            'author' => 'System',
            'publisher' => 'System',
            'isbn' => 'PL-' . time(),
            'stok' => 0,
            'status' => 'Tidak Tersedia',
            'kode_buku' => 'K-' . strtoupper(substr($namaKategori, 0, 3)) . '-' . rand(100, 999)
        ]);

        $route = Auth::guard('admin')->check() ? 'admin.kategori.index' : 'petugas.kategori.index';
        return redirect()->route($route)->with('success', 'Kategori baru ditambahkan!');
    }

    public function kategoriCreate()
{
    // Tentukan view berdasarkan siapa yang login
    $view = Auth::guard('admin')->check() ? 'admin.kategori.create' : 'petugas.kategori.create';
    return view($view);
}

    // =========================================================================
// SECTION: KATEGORI EDIT (ADMIN)
// =========================================================================

public function kategoriEdit($nama)
{
    // Proteksi: Jika bukan admin, tolak akses (403 Forbidden)
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('petugas.kategori.index')->with('error', 'Hanya Admin yang dapat mengedit kategori.');
    }

    $kategoriNama = urldecode($nama);

    // 1. Ambil data placeholder (untuk deskripsi)
    $placeholder = Book::where('cat', $kategoriNama)
        ->where('title', 'like', 'Placeholder %')
        ->first();

    $keterangan = $placeholder ? $placeholder->deskripsi : '';

    // 2. Ambil semua kategori unik untuk dropdown jika diperlukan
    $jenisKategori = Book::whereNotNull('cat')
        ->where('cat', '!=', '')
        ->distinct()
        ->pluck('cat');

    // 3. Hitung jumlah buku asli (bukan placeholder)
    $jumlahBuku = Book::where('cat', $kategoriNama)
        ->where('title', 'not like', 'Placeholder %')
        ->sum('stok');

    return view('admin.kategori.edit', compact('kategoriNama', 'keterangan', 'jumlahBuku', 'jenisKategori'));
}

public function kategoriUpdate(Request $request, $oldNama)
{
    if (!Auth::guard('admin')->check()) {
        abort(403);
    }

    $request->validate([
        'nama' => 'required|string|max:255',
        'keterangan' => 'required|string|max:100'
    ]);

    $oldNama = urldecode($oldNama);
    $newNama = trim($request->nama);

    DB::transaction(function () use ($oldNama, $newNama, $request) {
        
        // 1. Update semua buku yang kategorinya sama (termasuk placeholder jika ada)
        Book::where('cat', $oldNama)->update([
            'cat' => $newNama
        ]);

        // 2. Cari baris Placeholder (baik yang judulnya lama atau judul baru)
        $placeholder = Book::where('cat', $newNama)
            ->where(function($q) use ($oldNama, $newNama) {
                $q->where('title', 'Placeholder ' . $oldNama)
                  ->orWhere('title', 'Placeholder ' . $newNama);
            })
            ->first();

        if ($placeholder) {
            // Jika ketemu, update data yang ada
            $placeholder->update([
                'title' => 'Placeholder ' . $newNama,
                'deskripsi' => $request->keterangan
            ]);
        } else {
            // JIKA TIDAK KETEMU (Penyebab Keterangan Kosong Gak Bisa Diedit):
            // Buat baris Placeholder baru agar keterangan tersimpan
            Book::create([
                'title' => 'Placeholder ' . $newNama,
                'cat' => $newNama,
                'deskripsi' => $request->keterangan,
                'author' => 'System',
                'publisher' => 'System',
                'isbn' => 'PL-' . time(),
                'stok' => 0,
                'status' => 'Tidak Tersedia',
                'kode_buku' => 'K-' . strtoupper(substr($newNama, 0, 3)) . '-' . rand(100, 999)
            ]);
        }
    });

    return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
}

public function kategoriDestroy($nama)
{
    // 1. Proteksi Admin
    if (!Auth::guard('admin')->check()) {
        abort(403, 'Hanya Admin yang dapat menghapus kategori.');
    }

    $kategoriNama = urldecode($nama);

    // 2. Gunakan Transaction agar penghapusan bersih
    DB::transaction(function () use ($kategoriNama) {
        // Hapus semua buku yang berada di bawah kategori ini
        // Termasuk baris Placeholder-nya
        Book::where('cat', $kategoriNama)->delete();
    });

    return redirect()->route('admin.kategori.index')->with('success', "Kategori '$kategoriNama' berhasil dihapus.");
}

    // =========================================================================
    // SECTION 3: USER & DETAIL
    // =========================================================================

    
    public function index() 
{
    // 1. Ambil data buku beserta rating-nya
    $books = Book::where('title', 'not like', 'Placeholder %')->with('reviews')->get(); 
    
    foreach ($books as $book) { 
        $book->avg_rating = $book->reviews->avg('rating') ?? 0;
        $book->total_reviews = $book->reviews->count();
    }

    // 2. AMBIL KATEGORI DARI DATABASE (Tambahkan baris ini)
    $allCats = Book::distinct()
                   ->whereNotNull('cat')
                   ->where('cat', '!=', '') // Menghindari kategori kosong
                   ->pluck('cat');

    return view('user.koleksi', compact('books', 'allCats'));
}

    public function detail($id)
{
    // Tambahkan query sorting latest() pada relasi reviews
    $book = Book::with(['reviews' => function($query) {
        $query->latest(); // Ini akan mengurutkan ulasan terbaru ke paling atas
    }, 'reviews.user'])->findOrFail($id);

    $book->increment('views'); 

    $book->avg_rating = $book->reviews->avg('rating') ?? 0;
    $book->total_reviews = $book->reviews->count();

    // CEK STATUS PEMINJAMAN USER
    $isAlreadyBorrowed = false;
    if (Auth::check()) {
        $isAlreadyBorrowed = Peminjaman::where('user_id', Auth::id())
            ->where('book_id', $id)
            ->whereIn('status', ['Menunggu', 'Dipinjam', 'Terlambat']) 
            ->exists();
    }

    return view('user.detail_buku', compact('book', 'isAlreadyBorrowed'));
}

public function deleteReview($id)
{
    $review = \App\Models\Ulasan::findOrFail($id);
    $review->delete();

    return back()->with('success', 'Ulasan berhasil dihapus!');
}

    public function pinjamBuku(Request $request)
{
    $request->validate([
        'book_id' => 'required|exists:books,id', 
        'tanggal_pinjam' => 'required|date'
    ]);

    $book = Book::findOrFail($request->book_id);

    // 1. Cek Stok
    if ($book->stok <= 0) {
        return response()->json(['status' => 'error', 'message' => 'Stok buku sudah habis.'], 400);
    }

    // 2. Cek apakah user sudah meminjam buku ini sebelumnya
    $existingBorrow = Peminjaman::where('user_id', auth()->id())
        ->where('book_id', $request->book_id)
        ->whereIn('status', ['Menunggu', 'Dipinjam', 'Terlambat'])
        ->exists();

    if ($existingBorrow) {
        return response()->json([
            'status' => 'error', 
            'message' => 'Anda sudah meminjam buku ini dan belum dikembalikan.'
        ], 400);
    }

    // 3. Proses Simpan
    $peminjaman = Peminjaman::create([
        'user_id' => auth()->id(),
        'book_id' => $request->book_id,
        'status' => 'Menunggu',
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'batas_kembali' => Carbon::parse($request->tanggal_pinjam)->addDays(7)->format('Y-m-d'),
        'total_denda' => 0,
    ]);

    $book->decrement('stok');
    $book->update(['status' => $book->stok > 0 ? 'Tersedia' : 'Tidak Tersedia']);

    return response()->json([
        'status' => 'success', 
        'message' => 'Peminjaman berhasil diajukan!',
        'id' => $peminjaman->id // Sertakan ID untuk redirect di JS
    ]);
}
}