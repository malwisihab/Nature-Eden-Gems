<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IndonesianWhatsapp implements ValidationRule
{
    public function __construct(private readonly ?int $ignoreUserId = null)
    {
    }

    public static function normalize(?string $value): string
    {
        $digits = preg_replace('/\D/', '', (string) $value);
        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '0' . $digits;
        }
        return $digits;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $num = self::normalize((string) $value);

        // Harus awalan 081..089, panjang 10-14 digit
        if (!preg_match('/^08[1-9][0-9]{7,11}$/', $num)) {
            $fail('Masukkan nomor WhatsApp Indonesia yang valid (contoh: 0812xxxxxxxx, 10–14 digit).');
            return;
        }

        // Tolak pola percobaan jelas (tetap loloskan nomor cantik asli)
        $fakePatterns = [
            '0812345678',
            '08123456789',
            '081234567890',
            '08987654321',
            '089876543210',
        ];
        if (in_array($num, $fakePatterns, true) || preg_match('/^08(\d)\1{8,}$/', $num) || preg_match('/(\d)\1{8,}/', $num)) {
            $fail('Nomor WhatsApp tidak valid atau terlihat seperti nomor percobaan.');
            return;
        }

        $alt = '62' . substr($num, 1);
        $exists = User::whereIn('whatsapp', [$num, $alt])
            ->when($this->ignoreUserId, fn ($q) => $q->where('id', '!=', $this->ignoreUserId))
            ->exists();

        if ($exists) {
            $fail('Nomor WhatsApp tersebut sudah terdaftar pada akun lain.');
        }
    }
}