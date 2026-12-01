<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ], [
            'email.required' => 'Mohon masukkan alamat email Anda.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        Log::info('Newsletter subscription received', [
            'email' => strtolower(trim($validated['email'])),
        ]);

        return back()->with('success', 'Terima kasih! Email Anda telah terdaftar untuk info kurasi lelang mingguan.');
    }
}
