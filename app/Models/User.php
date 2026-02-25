<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'photo', 'role', 'status',
    ];

    /**
     * 1. BOOT METHOD (Paling Ampuh)
     * Otomatis paksa role jadi 'Anggota' saat user baru daftar
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Jika role kosong atau isinya 'user', paksa jadi 'Anggota'
            if (empty($user->role) || strtolower($user->role) === 'user') {
                $user->role = 'Anggota';
            }
        });
    }

    /**
     * 2. MUTATOR
     * Menjamin tidak akan ada kata 'user' yang masuk ke database
     */
    public function setRoleAttribute($value)
    {
        $this->attributes['role'] = (strtolower($value) === 'user') ? 'Anggota' : $value;
    }

    /**
     * 3. ACCESSOR (TETAP PERTAHANKAN INI)
     * Untuk memastikan tampilan di blade selalu rapi
     */
    public function getRoleLabelAttribute()
    {
        $role = $this->attributes['role'] ?? 'Anggota';
        return (strtolower($role) === 'user') ? 'Anggota' : ucfirst($role);
    }

    
public function getStatusLabelAttribute()
{
    return $this->status ? 'Aktif' : 'Nonaktif';
}

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship: User has many Peminjaman (loans)
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Get active loans (not yet returned)
     */
    public function peminjamanAktif()
    {
        return $this->peminjamans()->whereIn('status', ['Menunggu Pengambilan', 'Dipinjam']);
    }

    /**
     * Get completed loans (returned or late)
     */
    public function riwayat()
    {
        return $this->peminjamans()->whereIn('status', ['Dikembalikan', 'Terlambat']);
    }

    /**
     * Get total fines owed
     */
    public function totalDenda()
    {
        return $this->peminjamans()->sum('total_denda');
    }
}
