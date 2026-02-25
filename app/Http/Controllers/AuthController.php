<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // --- VIEW METHODS ---

    public function showLogin() 
    { 
        return view('auth.login'); 
    }

    public function showAdminLogin() 
    {
        return view('admin.login');
    }

    public function showPetugasLogin() 
    {
        return view('petugas.login');
    }

    public function showRegister() 
    { 
        return view('auth.register'); 
    }

    // --- LOGIC METHODS ---

    public function register(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function login(Request $request) 
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Deteksi Guard berdasarkan URL
        $isAdminPath = $request->is('admin/*');
        $isPetugasPath = $request->is('petugas/*');
        $guard = $isAdminPath ? 'admin' : ($isPetugasPath ? 'petugas' : 'web');

        if (Auth::guard($guard)->attempt($credentials)) {
            $user = Auth::guard($guard)->user();
            $realRole = strtolower($user->getRawOriginal('role'));

            // Proteksi: Pastikan user login di pintu yang benar sesuai role-nya
            if ($isAdminPath && $realRole !== 'admin') {
                $this->logoutProcess($request, $guard);
                return back()->withErrors(['email' => 'Anda tidak memiliki hak akses Administrator.']);
            }

            if ($isPetugasPath && $realRole !== 'petugas') {
                $this->logoutProcess($request, $guard);
                return back()->withErrors(['email' => 'Anda tidak memiliki hak akses Petugas.']);
            }

            $request->session()->regenerate();

            // Pengalihan cerdas setelah login
            return match($realRole) {
                'admin'   => redirect()->route('admin.dashboard'),
                'petugas' => redirect()->route('petugas.dashboard'),
                default   => redirect()->intended(route('dashboard')),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Deteksi guard mana yang sedang aktif untuk logout
        $guard = 'web';
        if (Auth::guard('admin')->check()) $guard = 'admin';
        elseif (Auth::guard('petugas')->check()) $guard = 'petugas';

        $this->logoutProcess($request, $guard);

        // Redirect balik ke halaman login yang sesuai
        if ($guard === 'admin') return redirect()->route('admin.login')->with('success', 'Berhasil keluar.');
        if ($guard === 'petugas') return redirect()->route('petugas.login')->with('success', 'Berhasil keluar.');
        
        return redirect('/')->with('success', 'Berhasil keluar.');
    }

    private function logoutProcess(Request $request, $guard)
    {
        Auth::guard($guard)->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}