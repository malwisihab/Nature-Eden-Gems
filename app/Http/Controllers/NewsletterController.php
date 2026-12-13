<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ], [
            'email.required' => 'Mohon masukkan alamat email Anda.',
            'email.email'    => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => $email],
            ['ip_address' => $request->ip()]
        );

        if (!$subscriber->wasRecentlyCreated) {
            return back()->with('success', 'Email Anda sudah terdaftar di daftar newsletter kami.');
        }

        return back()->with('success', 'Terima kasih! Email Anda telah terdaftar untuk info kurasi lelang mingguan.');
    }
}