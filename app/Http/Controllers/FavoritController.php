<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorit; 
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    public function index(Request $request)
{
    // Ambil favorit user yang login
    $query = Favorit::where('user_id', Auth::id());

    if ($request->sort == 'terbaru') {
        $query->latest(); 
    } elseif ($request->sort == 'terlama') {
        $query->oldest();
    }

    $favorites = $query->get();

    // Mengambil semua nama kategori yang unik dari daftar favorit user
    $categories = $favorites->pluck('kategori')->unique()->sort();

    foreach ($favorites as $fav) {
        $book = Book::with('reviews')->where('title', $fav->judul)->first();
        
        if ($book) {
            $fav->avg_rating = $book->reviews->avg('rating') ?? 0;
            $fav->book_id = $book->id; 
        } else {
            $fav->avg_rating = 0;
            $fav->book_id = 0;
        }
    }

    return view('user.favorit', compact('favorites', 'categories'));
}

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'Login dulu ya!']);
        }

        $exists = Favorit::where('user_id', Auth::id())->where('judul', $request->judul)->exists();
        if ($exists) {
            return response()->json(['status' => 'info', 'message' => 'Sudah ada di favorit!']);
        }

        Favorit::create([
            'user_id'  => Auth::id(),
            'judul'    => $request->judul,
            'penulis'  => $request->penulis,
            'cover'    => $request->cover,
            'kategori' => $request->kategori,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Berhasil ditambah!']);
    }

    public function destroy($id)
    {
        $favorit = Favorit::where('id', $id)->where('user_id', Auth::id())->first();
        if ($favorit) {
            $favorit->delete();
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error'], 404);
    }


public function checkStatus($bookTitle)
{
    $isFavorited = false;
    if (Auth::check()) {
        $isFavorited = Favorit::where('user_id', Auth::id())
            ->where('judul', urldecode($bookTitle))
            ->exists();
    }

    return response()->json(['isFavorited' => $isFavorited]);
}
}