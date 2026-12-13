<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::error('Google OAuth Error: ' . get_class($e) . ' - ' . $e->getMessage());

            $msg = 'Gagal masuk dengan Google. Silakan coba lagi.';
            if (app()->isLocal()) {
                $msg .= ' (' . class_basename($e) . ': ' . $e->getMessage() . ')';
            }

            return redirect()->route('login')->with('error', $msg);
        }

        $rawEmail = $googleUser->getEmail();
        $email = $rawEmail ? strtolower(trim($rawEmail)) : '';
        if ($email === '') {
            return redirect()->route('login')
                ->with('error', 'Akun Google tidak memiliki alamat email yang dapat digunakan.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if (!$user->isAdmin() && $user->isBlocked()) {
                $reason = $user->blocked_reason ? ' Alasan: ' . $user->blocked_reason : '';

                return redirect()->route('login')
                    ->with('error', 'Akun Anda sedang diblokir oleh Admin.' . $reason);
            }

            $user->forceFill([
                'google_id'         => $user->google_id ?: $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar() ?: $user->avatar,
                'email_verified_at' => $user->email_verified_at ?: now(),
            ])->save();
        } else {
            $user = User::create([
                'name'      => $googleUser->getName() ?: explode('@', $email)[0],
                'email'     => $email,
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.index')
                ->with('success', 'Selamat datang di Control Panel Admin, ' . $user->name . '!');
        }

        if (empty($user->whatsapp)) {
            return redirect()->to(route('account.index') . '#edit-profil')
                ->with('success', 'Berhasil masuk dengan Google! Silakan lengkapi nomor WhatsApp Anda di Edit Profil.');
        }

        return redirect()->intended(route('gems.index'))
            ->with('success', 'Berhasil masuk dengan akun Google!');
    }
}