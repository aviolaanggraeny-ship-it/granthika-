<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi secara massal
    protected $fillable = [
        'user_id',
        'action',
        'message'
    ];

    // Relasi ke User (agar bisa menampilkan nama admin yang beraksi)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}