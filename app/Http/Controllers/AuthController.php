<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Rules\IndonesianWhatsapp;
use App\Services\WhatsappOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Throwable;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request, WhatsappOtpService $otpService)
    {
        $loginInput = trim((string) $request->input('login'));
        $isEmail = str_contains($loginInput, '@');
        $normalizedKey = $isEmail ? Str::lower($loginInput) : IndonesianWhatsapp::normalize($loginInput);

        $throttleKey = Str::transliterate($normalizedKey . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'login' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
            ])->onlyInput('login');
        }

        $password = (string) $request->input('password');
        $remember = $request->boolean('remember');

        if ($isEmail) {
            $authenticated = Auth::attempt(['email' => $normalizedKey, 'password' => $password], $remember);
        } else {
            $authenticated = Auth::attempt(['whatsapp' => $normalizedKey, 'password' => $password], $remember);
            if (!$authenticated && str_starts_with($normalizedKey, '0')) {
                $authenticated = Auth::attempt([
                    'whatsapp' => '62' . substr($normalizedKey, 1),
                    'password' => $password,
                ], $remember);
            }
        }

        if ($authenticated) {
            $user = Auth::user();
             if (!$user->isAdmin() && $user->isBlocked()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $reason = $user->blocked_reason ? ' Alasan: ' . $user->blocked_reason : '';
                return back()->withErrors([
                    'login' => 'Akun Anda sedang diblokir oleh Admin.' . $reason,
                ])->onlyInput('login');
            }

            // Jika akun manual belum verifikasi OTP WhatsApp, tahan login dan kirim OTP
             if (config('services.fonnte.otp_enabled', false)
                && !$user->isAdmin()
                && empty($user->google_id)
                && !$user->hasVerifiedWhatsapp()) {

                try {
                    $this->issueAndSendOtp($user, $otpService);
                } catch (Throwable $e) {
                    return back()->withErrors(['login' => $e->getMessage()])->onlyInput('login');
                }

                $request->session()->put('otp_user_id', $user->id);

                return redirect()->route('otp.notice')
                    ->with('error', 'Nomor WhatsApp Anda belum diverifikasi. Masukkan kode OTP yang baru dikirim.');
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->route('admin.index')
                    ->with('success', 'Selamat datang di Control Panel Admin, ' . $user->name . '!');
            }

            return redirect()->intended(route('gems.index'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => 'Nomor WhatsApp/email atau kata sandi tidak sesuai.',
        ])->onlyInput('login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request, WhatsappOtpService $otpService)
    {
        if (!config('services.fonnte.otp_enabled', false)) {
            $user = User::create([
                'name'     => $request->input('name'),
                'email'    => null,
                'password' => Hash::make($request->input('password')),
                'whatsapp' => $request->input('whatsapp'),
            ]);
            $user->forceFill(['whatsapp_verified_at' => now()])->save();

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->route('gems.index')
                ->with('success', 'Pendaftaran berhasil! Selamat datang, ' . $user->name . '.');
        }

        try {
            $user = DB::transaction(function () use ($request, $otpService) {
                $created = User::create([
                    'name' => $request->input('name'),
                    'email' => null,
                    'password' => Hash::make($request->input('password')),
                    'whatsapp' => $request->input('whatsapp'),
                ]);

                $this->issueAndSendOtp($created, $otpService);

                return $created;
            });
        } catch (Throwable $e) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['whatsapp' => $e->getMessage() ?: 'Gagal mengirim OTP WhatsApp. Pastikan nomor aktif.']);
        }

        $request->session()->put('otp_user_id', $user->id);

        return redirect()->route('otp.notice')
            ->with('success', 'Kode OTP 6 digit telah dikirim ke WhatsApp ' . $user->whatsapp . '.');
    }

    public function showOtpForm(Request $request)
    {
        $user = User::find($request->session()->get('otp_user_id'));
        if (!$user || $user->hasVerifiedWhatsapp()) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp', ['whatsapp' => $user->whatsapp]);
    }

    public function verifyOtp(Request $request)
    {
        $user = User::find($request->session()->get('otp_user_id'));
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Sesi verifikasi berakhir. Silakan masuk atau daftar ulang.');
        }

        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan 6 digit kode OTP.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $throttleKey = 'otp-verify:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $user->forceFill(['otp_code' => null, 'otp_expires_at' => null])->save();
            return back()->withErrors([
                'otp' => 'Terlalu banyak percobaan salah. Silakan klik Kirim Ulang OTP.',
            ]);
        }

        if (!$user->otp_code || !$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan klik Kirim Ulang OTP.',
            ]);
        }

        if (!Hash::check($request->input('otp'), $user->otp_code)) {
            RateLimiter::hit($throttleKey, 300);
            return back()->withErrors(['otp' => 'Kode OTP tidak sesuai.']);
        }

        RateLimiter::clear($throttleKey);

        $user->forceFill([
            'whatsapp_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ])->save();

        $request->session()->forget('otp_user_id');
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('gems.index')
            ->with('success', 'Nomor WhatsApp berhasil diverifikasi! Selamat datang, ' . $user->name . '.');
    }

    public function resendOtp(Request $request, WhatsappOtpService $otpService)
    {
        $user = User::find($request->session()->get('otp_user_id'));
        if (!$user) {
            return redirect()->route('login');
        }

        try {
            $this->issueAndSendOtp($user, $otpService);
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Kode OTP baru sudah dikirim ke WhatsApp ' . $user->whatsapp . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }

    private function issueAndSendOtp(User $user, WhatsappOtpService $otpService): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->forceFill([
            'otp_code' => Hash::make($code),
            'otp_expires_at' => now()->addMinutes(10),
        ])->save();

        $otpService->send((string) $user->whatsapp, $code);
    }
}