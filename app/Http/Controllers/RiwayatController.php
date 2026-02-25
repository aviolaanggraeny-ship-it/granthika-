<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    public function index()
{
    $daftarRiwayat = Peminjaman::where('user_id', auth()->id())
        ->whereIn('status', [
            'Menunggu', 
            'Menunggu Pengambilan', 
            'Dipinjam', 
            'Dikembalikan', 
            'Terlambat', 
            'Dalam Peninjauan',
            'Ditolak'
        ])
        /* Gunakan orderByRaw untuk memaksa 'Dalam Peninjauan' ke atas.
           Status 'Dalam Peninjauan' diberi angka 1 (paling atas), 
           status lainnya diberi angka 2.
        */
        ->orderByRaw("CASE WHEN status = 'Dalam Peninjauan' THEN 1 ELSE 2 END")
        // Setelah dikelompokkan statusnya, urutkan yang terbaru berdasarkan update terakhir
        ->orderBy('updated_at', 'desc')
        ->get();

    return view('user.riwayat', compact('daftarRiwayat'));
}

    public function kembalikan($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            
            $tgl_sekarang = \Carbon\Carbon::now(); 
            $batas_kembali = \Carbon\Carbon::parse($peminjaman->batas_kembali);

            $durasi_terlambat = 0;
            $total_denda = 0;

            if ($tgl_sekarang->greaterThan($batas_kembali)) {
                $durasi_terlambat = $tgl_sekarang->diffInDays($batas_kembali);
                $total_denda = $durasi_terlambat * 1000;
            }

            $peminjaman->status = 'Dalam Peninjauan';
            $peminjaman->tanggal_kembali = $tgl_sekarang; 
            $peminjaman->durasi_terlambat = $durasi_terlambat;
            $peminjaman->total_denda = $total_denda;
            
            $peminjaman->save(); 

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function setujuiKembali($id) 
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        $peminjaman->update([
            'status' => 'Dikembalikan',
            'tanggal_kembali' => $peminjaman->tanggal_kembali ?? now(),
        ]);

        return back()->with('success', 'Buku telah dikembalikan.');
    }
}