<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;

class ContactController extends Controller
{
    public function index()
    {
        $c = SiteSetting::contact();

        $waUrl = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['wa_message']);

        return view('kontak', compact('c', 'waUrl'));
    }
}