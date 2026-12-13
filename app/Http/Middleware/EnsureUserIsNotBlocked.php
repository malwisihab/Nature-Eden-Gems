<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsNotBlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isAdmin() && $user->isBlocked() && !$request->routeIs('logout')) {
            $reason = $user->blocked_reason ? ' Alasan: ' . $user->blocked_reason : '';

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda telah diblokir oleh Admin.' . $reason);
        }

        return $next($request);
    }
}