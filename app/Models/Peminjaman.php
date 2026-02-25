<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans'; 

    protected $fillable = [
        'user_id', 
        'book_id', 
        'kode_peminjaman',
        'judul', 
        'penulis', 
        'cover', 
        'kategori', 
        'status', 
        'tanggal_pinjam', 
        'batas_kembali', 
        'tanggal_kembali', 
        'total_denda',
        'durasi_terlambat'
    ];

    protected $casts = [
    'tanggal_pinjam' => 'datetime',
    'batas_kembali' => 'datetime',
    'tanggal_kembali' => 'datetime', 
];

    /**
     * Relasi ke Buku. 
     */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ulasan()
{
    // Mengecek ulasan berdasarkan user_id dan book_id saja
    return $this->hasOne(Ulasan::class, 'book_id', 'book_id')
                ->where('user_id', $this->user_id);
}

    /**
     * Menghitung sisa hari atau hari keterlambatan
     */
    public function getTarikhTersisaAttribute()
    {
        if ($this->status !== 'Dipinjam' && $this->status !== 'Menunggu') {
            return 0;
        }
        
        $batas = Carbon::parse($this->batas_kembali);
        $sekarang = Carbon::now();
        
        if ($sekarang->greaterThan($batas)) {
            return -$sekarang->diffInDays($batas); 
        }
        
        return $batas->diffInDays($sekarang);
    }

    /**
     * Hitung denda berjalan (hanya jika masih dipinjam)
     */
    public function calculateCurrentFine()
    {
        if ($this->status !== 'Dipinjam') {
            return $this->total_denda; 
        }

        $sekarang = Carbon::now();
        $batas = Carbon::parse($this->batas_kembali);
        
        if ($sekarang->greaterThan($batas)) {
            $daysLate = $sekarang->diffInDays($batas);
            return $daysLate * 1000; 
        }
        
        return 0;
    }

    public function isOverdue()
    {
        if ($this->status !== 'Dipinjam') {
            return false;
        }
        
        return Carbon::now()->greaterThan(Carbon::parse($this->batas_kembali));
    }

    /**
     * Badge Class untuk CSS
     */
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'Dikembalikan' => 'badge-returned',
            'Terlambat'               => 'badge-late',
            'Dipinjam'                => $this->isOverdue() ? 'badge-late' : 'badge-active',
            'Menunggu'                => 'badge-waiting',
            default                   => 'badge-secondary'
        };
    }
}