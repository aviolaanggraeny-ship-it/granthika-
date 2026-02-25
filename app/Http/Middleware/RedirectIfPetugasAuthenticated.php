<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfPetugasAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('petugas')->check()) {
            return redirect()->route('petugas.dashboard');
        }

        return $next($request);
    }
}
