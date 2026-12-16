<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WhatsappOtpService
{
    public function send(string $whatsapp, string $code): void
    {
        $digits = preg_replace('/\D/', '', $whatsapp);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $message = "*Nature Eden Gems*\n"
            . "Kode verifikasi OTP Anda: *{$code}*\n\n"
            . "Berlaku selama 10 menit. Jangan berikan kode ini kepada siapa pun.";

        $token = config('services.fonnte.token');
        
        if (empty($token)) {
            if (app()->environment('local')) {
                Log::info("[OTP WHATSAPP LOKAL] Tujuan: {$digits} | Kode OTP: {$code}");
                return;
            }

            Log::error('Fonnte token belum diset, OTP tidak terkirim.');
            throw new RuntimeException('Layanan OTP belum dikonfigurasi.');
        }

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->timeout(15)->post('https://api.fonnte.com/send', [
            'target' => $digits,
            'message' => $message,
            'countryCode' => '62',
        ]);

        if (!$response->successful() || ($response->json('status') === false)) {
            Log::error('Fonnte OTP gagal', ['status' => $response->status(), 'body' => $response->body()]);
            $reason = $response->json('reason') ?: ('HTTP ' . $response->status());
            $msg = 'Gagal mengirim kode OTP ke WhatsApp.';
            if (app()->isLocal()) {
                $msg .= ' (' . $reason . ')';
            }
            throw new RuntimeException($msg);
        }
    }
}