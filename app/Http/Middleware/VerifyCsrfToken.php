<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     *
     * @throws \Illuminate\Session\TokenMismatchException
     */
    public function handle($request, Closure $next)
    {
        if ($request->expectsJson()) {
            return $next($request);
        }

        if ($request->input('_token') !== session()->token()) {
            return redirect()
                ->back()
                ->withInput($request->except('password'))
                ->with('error', 'Your form has expired. Please try again.');
        }

        return $next($request);
    }
}
