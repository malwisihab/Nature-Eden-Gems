<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\User;
use App\Rules\IndonesianWhatsapp;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function requestHelp(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Nomor WhatsApp atau email wajib diisi.',
        ]);

        $loginInput = trim((string) $request->input('login'));
        $isEmail = str_contains($loginInput, '@');

        if ($isEmail) {
            $user = User::where('email', Str::lower($loginInput))->first();
        } else {
            $num = IndonesianWhatsapp::normalize($loginInput);
            $alt = str_starts_with($num, '0') ? '62' . substr($num, 1) : $num;
            $user = $num !== '' ? User::whereIn('whatsapp', [$num, $alt])->first() : null;
        }

        if (!$user) {
            return back()
                ->withErrors(['login' => 'Akun dengan nomor WhatsApp atau email tersebut tidak ditemukan.'])
                ->onlyInput('login');
        }

        $contact = SiteSetting::contact();
        $adminWa = $contact['whatsapp'] ?? '6281212823970';
        $identifier = $user->whatsapp ?: $user->email;

        $text = "Halo Admin Nature Eden, saya lupa kata sandi akun saya.\n"
            . "Nama: {$user->name}\n"
            . "Akun: {$identifier}\n"
            . "Mohon bantu reset kata sandi saya.";

        $waAdminUrl = 'https://wa.me/' . $adminWa . '?text=' . rawurlencode($text);

        return view('auth.forgot-password', [
            'matchedUser' => $user,
            'waAdminUrl'  => $waAdminUrl,
            'identifier'  => $identifier,
        ]);
    }
}