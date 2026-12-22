<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureActiveAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user?->isActiveAdmin() || $request->session()->get('admin_auth_version') !== $user->auth_version) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Sesi berakhir atau akses akun telah berubah. Silakan masuk kembali.']);
        }

        return $next($request);
    }
}
