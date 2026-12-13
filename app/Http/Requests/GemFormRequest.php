<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class GemFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $cleanString = fn (string $key): ?string => $this->filled($key)
            ? trim(strip_tags((string) $this->input($key)))
            : null;

        $caratRaw = str_replace(',', '.', (string) $this->input('carat', ''));
        $caratNumeric = preg_replace('/[^0-9.]/', '', $caratRaw);

        $this->merge([
            'title' => $cleanString('title'),
            'store_name' => $cleanString('store_name'),
            'treatment' => $cleanString('treatment'),
            'carat' => $caratNumeric !== '' ? $caratNumeric : null,
            'dimensions' => $cleanString('dimensions'),
            'origin' => $cleanString('origin'),
            'certificate' => $cleanString('certificate'),
            'description' => $cleanString('description'),
            'image_url' => $cleanString('image_url'),
            'video_url' => $cleanString('video_url'),
        ]);
    }

    protected function isZamrudCategory(): bool
    {
        $catId = (int) $this->input('category_id');
        if (!$catId) {
            return false;
        }

        $category = Category::find($catId);
        if (!$category) {
            return false;
        }

        $haystack = strtolower(($category->slug ?? '') . ' ' . ($category->name ?? ''));

        return preg_match('/zamrud|emerald/', $haystack) === 1;
    }

    protected function allowedTreatments(): array
    {
        $configured = collect(config('gems.treatments', []))
            ->flatMap(fn ($group) => array_keys($group))
            ->all();

        return array_values(array_unique(array_merge($configured, [
            'none',
            'natural',
            'non_oil',
            'oil',
            'no_heat',
            'heated',
        ])));
    }

    protected function baseRules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'store_name' => ['nullable', 'string', 'max:120'],
            'item_type' => ['required', Rule::in(['loose', 'ring'])],
            'treatment' => $this->isZamrudCategory()
                ? ['nullable', 'string', 'max:120']
                : ['required', 'string', Rule::in($this->allowedTreatments())],
            'carat' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'origin' => ['nullable', 'string', 'max:120'],
            'certificate' => ['nullable', 'string', 'max:160'],
            'open_bid' => ['nullable', 'integer', 'min:10000', 'max:100000000000'],
            'bid_increment' => ['nullable', 'integer', 'min:5000', 'max:1000000000'],
            'bid_increments' => ['nullable', 'string', 'max:255'],
            'buy_now_price' => ['nullable', 'integer', 'min:10000', 'max:100000000000'],
            'silver_purity' => ['nullable', 'required_if:item_type,ring', Rule::in(array_keys(config('gems.silver', [])))],
            'side_stone' => ['nullable', 'required_if:item_type,ring', Rule::in(array_keys(config('gems.side_stones', [])))],
            'is_free_resize' => ['nullable', 'boolean'],
            'end_time' => ['required', 'date'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_url' => ['nullable', 'url:http,https', 'max:500'],
            'gallery_files' => ['nullable', 'array', 'max:10'],
            'gallery_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'gallery_text_links' => ['nullable', 'string', 'max:2000'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:51200'],
            'video_url' => ['nullable', 'url:http,https', 'max:500'],
            'description' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul permata wajib diisi.',
            'category_id.required' => 'Kategori batu wajib dipilih.',
            'category_id.exists' => 'Kategori batu tidak ditemukan.',
            'carat.required' => 'Berat karat wajib diisi.',
            'carat.numeric' => 'Berat karat harus berupa angka (contoh: 3.45).',
            'treatment.in' => 'Jenis treatment yang dipilih tidak valid.',
            'silver_purity.required_if' => 'Kadar silver wajib dipilih untuk Ring + Stone.',
            'side_stone.required_if' => 'Batu pendamping wajib dipilih untuk Ring + Stone.',
            'image_file.image' => 'Foto utama harus berupa file gambar (JPG, PNG, atau WebP).',
            'image_file.mimes' => 'Format foto utama harus JPG, JPEG, PNG, atau WebP.',
            'gallery_files.*.image' => 'Semua file galeri harus berupa gambar yang valid.',
            'video_file.mimes' => 'Format video harus MP4, MOV, atau WebM.',
            'image_url.url' => 'Link foto utama harus berupa URL http/https yang valid.',
            'video_url.url' => 'Link video harus berupa URL http/https yang valid.',
        ];
    }
}