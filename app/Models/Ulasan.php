<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
   protected $fillable = [
    'user_id', 
    'book_id', 
    'peminjaman_id', 
    'ulasan', 
    'rating'
];

// Relasi agar kita bisa tahu siapa yang kasih ulasan
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
