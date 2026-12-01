<?php

namespace App\Http\Requests;

class UpdateGemRequest extends GemFormRequest
{
    public function rules(): array
    {
        return array_merge($this->baseRules(), [
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['string', 'max:500'],
        ]);
    }
}
