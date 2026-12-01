<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaceBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('bid_amount')) {
            $digits = preg_replace('/[^\d]/', '', (string) $this->input('bid_amount'));
            $this->merge([
                'bid_amount' => $digits === '' ? null : (int) $digits,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'bid_amount' => ['required', 'integer', 'min:1000', 'max:100000000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'bid_amount.required' => 'Nominal BID wajib diisi.',
            'bid_amount.integer' => 'Nominal BID harus berupa angka bulat yang valid.',
            'bid_amount.min' => 'Nominal BID minimal Rp 1.000.',
            'bid_amount.max' => 'Nominal BID melebihi batas maksimal sistem.',
        ];
    }
}
