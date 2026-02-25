<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title', 
        'author', 
        'publisher', 
        'img', 
        'isbn', 
        'language', 
        'cat', 
        'pages', 
        'deskripsi', 
        'year', 
        'stok', 
        'rak', 
        'status', 
        'date',
        'kode_buku'
    ];

public function reviews()
{
    // Pastikan ini hasMany ke model Ulasan
    return $this->hasMany(Ulasan::class, 'book_id');
}
}
