<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HoneypotGuard
{
    /**
     * Silently reject automated bot submissions that populate the hidden trap field.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('POST') && $request->filled('_hp_website')) {
            return back()->with('error', 'Permintaan ditolak oleh sistem keamanan.');
        }

        return $next($request);
    }
}
