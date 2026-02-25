<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards)
{
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
    if (Auth::guard($guard)->check()) {
        // Ambil data mentah dari database agar tidak kena pengaruh Accessor "Anggota" atau "Petugas" (P besar)
        $user = Auth::guard($guard)->user();
        $rawRole = strtolower($user->getRawOriginal('role'));

        if ($rawRole === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($rawRole === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->route('dashboard');
    }
}

    return $next($request);
}
}