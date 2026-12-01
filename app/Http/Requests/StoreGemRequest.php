<?php

namespace App\Http\Requests;

class StoreGemRequest extends GemFormRequest
{
    public function rules(): array
    {
        return array_merge($this->baseRules(), [
            'start_price' => ['nullable', 'integer', 'min:10000', 'required_without:open_bid'],
        ]);
    }
}
