<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Allow access only to authenticated users with an explicit admin flag.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses terlarang! Halaman ini hanya dapat diakses oleh Administrator Nature Eden Gems.');
        }

        return $next($request);
    }
}
