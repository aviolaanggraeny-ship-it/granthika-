<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * NOTIFIKASI UNTUK USER (ANGGOTA)
     */
    public function index()
    {
        $user = Auth::user();

        $notifications = Peminjaman::where('user_id', $user->id)
            ->with('book')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($pinjam) {
                return [
                    'id'      => $pinjam->id,
                    'judul'   => $pinjam->judul ?? ($pinjam->book->title ?? 'Buku'),
                    'status'  => $pinjam->status,
                    'type'    => $this->getNotificationType($pinjam),
                    'message' => $this->getNotificationMessage($pinjam),
                    'color'   => $this->getNotificationColor($pinjam),
                    'icon'    => $this->getNotificationIcon($pinjam),
                    'time'    => $pinjam->updated_at,
                ];
            });

        return view('user.notif', compact('notifications'));
    }

    /**
     * NOTIFIKASI UNTUK ADMIN / PETUGAS
     */
    public function notif()
    {
        $activities = Peminjaman::with(['user', 'book'])
            ->orderBy('updated_at', 'desc')
            ->limit(20)
            ->get();

        $notifications = $activities->map(function ($item) {
            $status = strtolower(trim($item->status));
            $user   = $item->user->name ?? 'Anggota';
            $judul  = $item->book->title ?? $item->judul ?? 'Buku';

            return match(true) {
                $status == 'menunggu' || $status == 'menunggu pengambilan' => [
                    'type'    => 'pending',
                    'icon'    => 'fa-bell-concierge',
                    'color'   => '#3b82f6',
                    'title'   => 'Permintaan Baru',
                    'message' => "<strong>{$user}</strong> mengajukan pinjaman buku <strong>{$judul}</strong>.",
                    'time'    => $item->updated_at
                ],
                $status == 'ditolak' => [ // TAMBAHAN UNTUK ADMIN/PETUGAS
                    'type'    => 'rejected',
                    'icon'    => 'fa-circle-xmark',
                    'color'   => '#ef4444',
                    'title'   => 'Peminjaman Ditolak',
                    'message' => "Peminjaman buku <strong>{$judul}</strong> oleh <strong>{$user}</strong> telah ditolak.",
                    'time'    => $item->updated_at
                ],
                $status == 'dalam peninjauan' => [
                    'type'    => 'review', 
                    'icon'    => 'fa-magnifying-glass',
                    'color'   => '#f59e0b',
                    'title'   => 'Perlu Verifikasi',
                    'message' => "<strong>{$user}</strong> mengembalikan <strong>{$judul}</strong>. Silakan cek kondisi buku.",
                    'time'    => $item->updated_at
                ],
                $status == 'dipinjam' => [
                    'type'    => 'active',
                    'icon'    => 'fa-book-reader',
                    'color'   => '#3b82f6',
                    'title'   => 'Buku Keluar',
                    'message' => "Buku <strong>{$judul}</strong> sedang dibawa oleh <strong>{$user}</strong>.",
                    'time'    => $item->updated_at
                ],
                in_array($status, ['dikembalikan']) => [
                    'type'    => 'success',
                    'icon'    => 'fa-clipboard-check',
                    'color'   => '#10b981',
                    'title'   => 'Selesai',
                    'message' => "Peminjaman <strong>{$judul}</strong> oleh <strong>{$user}</strong> dinyatakan selesai.",
                    'time'    => $item->updated_at
                ],
                $status == 'terlambat' => [
                    'type'    => 'overdue',
                    'icon'    => 'fa-triangle-exclamation',
                    'color'   => '#dc2626',
                    'title'   => 'Terlambat',
                    'message' => "<strong>{$user}</strong> terlambat mengembalikan buku <strong>{$judul}</strong>.",
                    'time'    => $item->updated_at
                ],
                default => null
            };
        })->filter();

        if (Auth::guard('admin')->check()) {
            return view('admin.notif', compact('notifications'));
        } 
        
        if (Auth::guard('petugas')->check()) {
            return view('petugas.notif', compact('notifications'));
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }

    /* --- HELPER METHODS --- */

    private function getNotificationType($pinjam) {
        $status = $pinjam->status;
        if ($status === 'Ditolak') return 'rejected'; 
        if ($status === 'Menunggu Pengambilan') return 'pending';
        if ($status === 'Dalam Peninjauan') return 'active';
        if ($status === 'Dipinjam') return $pinjam->isOverdue() ? 'overdue' : 'active';
        if (in_array($status, ['Dikembalikan'])) return 'success';
        return 'info';
    }

    private function getNotificationMessage($pinjam)
    {
        $judul = $pinjam->judul ?? ($pinjam->book->title ?? 'Buku');
        
        switch ($pinjam->status) {
            case 'Ditolak': 
                return "Maaf, permintaan pinjam buku <strong>\"$judul\"</strong> ditolak.";

            case 'Menunggu Pengambilan':
            case 'Menunggu':
                return "Permintaan pinjam buku <strong>\"$judul\"</strong> telah disetujui. Silakan ambil di perpustakaan.";
            
            case 'Dalam Peninjauan':
                return "Buku <strong>\"$judul\"</strong> sedang dalam proses pengecekan oleh petugas. Mohon tunggu verifikasi selesai.";

            case 'Dipinjam':
                if ($pinjam->isOverdue()) {
                    return "Buku <strong>\"$judul\"</strong> telah melewati batas kembali. Segera kembalikan!";
                }
                return "Buku <strong>\"$judul\"</strong> sedang Anda pinjam. Jangan lupa kembalikan tepat waktu.";

            case 'Dikembalikan':
            case 'Kembali':
            case 'Selesai':
                return "Peminjaman buku <strong>\"$judul\"</strong> telah dinyatakan selesai. Terima kasih!";

            case 'Terlambat':
                return "Peminjaman buku <strong>\"$judul\"</strong> telah berakhir (Terlambat). Silakan cek denda Anda.";
            
            default:
                return "Aktivitas terbaru pada buku <strong>\"$judul\"</strong>.";
        }
    }

    private function getNotificationColor($pinjam) {
        return match($pinjam->status) {
            'Ditolak'               => '#ef4444', // Merah
            'Menunggu Pengambilan'  => '#3b82f6',
            'Dalam Peninjauan'      => '#f59e0b',
            'Dikembalikan', 'Kembali' => '#10b981',
            default                 => '#6b7280',
        };
    }

    private function getNotificationIcon($pinjam) {
        return match($pinjam->status) {
            'Ditolak'               => 'fa-circle-xmark', // Ikon silang
            'Menunggu Pengambilan'  => 'fa-hourglass-end',
            'Dalam Peninjauan'      => 'fa-clock-rotate-left',
            'Dikembalikan', 'Kembali' => 'fa-check-circle',
            default                 => 'fa-bell',
        };
    }
}