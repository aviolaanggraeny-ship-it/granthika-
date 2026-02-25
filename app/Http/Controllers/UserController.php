<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Tampilkan Daftar Petugas (Hanya untuk Admin)
     */
    public function index(Request $request)
    {
        // Admin melihat Petugas, Petugas melihat Anggota
        $roleTarget = Auth::guard('admin')->check() ? 'Petugas' : 'Anggota';
        
        $query = User::where('role', $roleTarget);

        // Search logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->get();

        $view = Auth::guard('admin')->check() ? 'admin.pengguna.index' : 'petugas.pengguna.index';
        
        return view($view, compact('users'));
    }

    /**
     * Tampilkan Daftar Anggota (Khusus Admin via tombol Navigasi)
     */
    public function anggotaIndex(Request $request)
    {
        $query = User::where('role', 'Anggota');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->get();

        return view('admin.pengguna.anggota', compact('users'));
    }

    /**
     * Form Tambah Petugas/Anggota
     */
    public function create()
    {
        $view = Auth::guard('admin')->check() ? 'admin.pengguna.create' : 'petugas.pengguna.create';
        return view($view);
    }

    /**
     * Simpan Pengguna Baru
     */
    public function store(Request $request)
    {
        $isAdmin = Auth::guard('admin')->check();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $isAdmin ? ($request->role ?? 'Petugas') : 'Anggota',
            'status'   => $request->status ?? 1,
        ]);

        $route = $isAdmin ? 'admin.pengguna.index' : 'petugas.pengguna.index';
        
        return redirect()->route($route)->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Update Data (Admin Only)
     */
    public function update(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) abort(403);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'status'=> 'required'
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = $request->status;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        $route = $user->role == 'Anggota' ? 'admin.anggota.index' : 'admin.pengguna.index';
        return redirect()->route($route)->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Hapus Pengguna (Hanya Admin)
     */
    public function destroy($id)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403);
        }

        $user = User::findOrFail($id);
        $role = $user->role;
        $user->delete();

        $route = $role == 'Anggota' ? 'admin.anggota.index' : 'admin.pengguna.index';
        return redirect()->route($route)->with('success', 'Data berhasil dihapus');
    }
}