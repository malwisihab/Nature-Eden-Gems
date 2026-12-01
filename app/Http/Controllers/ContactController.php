<?php

namespace App\Http\Controllers;

class ContactController extends Controller
{
    public function index()
    {
        $c = config('contact');

        // Perhatikan tanda "?" sebelum text, dan pakai rawurlencode supaya spasi jadi %20
        $waUrl = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['wa_message']);

        return view('kontak', compact('c', 'waUrl'));
    }
}