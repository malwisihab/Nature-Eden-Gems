<?php

namespace App\Http\Requests;

use App\Rules\IndonesianWhatsapp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim(strip_tags((string) $this->input('name', ''))),
            'whatsapp' => IndonesianWhatsapp::normalize($this->input('whatsapp')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'whatsapp' => ['required', 'string', new IndonesianWhatsapp()],
            'password' => ['required', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.letters' => 'Kata sandi harus mengandung minimal 1 huruf.',
            'password.numbers' => 'Kata sandi harus mengandung minimal 1 angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}