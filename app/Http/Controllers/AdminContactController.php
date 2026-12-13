<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function edit()
    {
        $c = SiteSetting::contact(false);

        return view('admin.contact.edit', compact('c'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'whatsapp'            => ['required', 'string', 'max:30'],
            'whatsapp_show'       => ['nullable', 'string', 'max:40'],
            'wa_message'          => ['required', 'string', 'max:300'],
            'email'               => ['required', 'email', 'max:120'],
            'status'              => ['nullable', 'string', 'max:150'],

            'socials'             => ['nullable', 'array'],
            'socials.*.key'       => ['required', 'in:instagram,tiktok,youtube'],
            'socials.*.name'      => ['required', 'string', 'max:50'],
            'socials.*.handle'    => ['nullable', 'string', 'max:100'],
            'socials.*.url'       => ['nullable', 'url:http,https', 'max:255'],

            'hours'               => ['required', 'array', 'min:1'],
            'hours.*.day'         => ['required', 'string', 'max:60'],
            'hours.*.time'        => ['required', 'string', 'max:60'],

            'address_text'        => ['required', 'string', 'max:400'],
            'address_note'        => ['nullable', 'string', 'max:150'],
        ], [
            'socials.*.url.url' => 'URL sosmed harus diawali https:// atau http://',
        ]);

        // Normalisasi nomor WA ke format 628... (tanpa + atau 0 di depan)
        $waDigits = preg_replace('/\D/', '', $validated['whatsapp']);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }

        $waShow = trim((string) ($validated['whatsapp_show'] ?? ''));
        if ($waShow === '') {
            $waShow = '+' . $waDigits;
        }

        $socials = collect($validated['socials'] ?? [])
            ->map(fn ($item) => [
                'key'    => $item['key'],
                'name'   => trim($item['name']),
                'handle' => trim((string) ($item['handle'] ?? '')),
                'url'    => trim((string) ($item['url'] ?? '')),
            ])
            ->values()
            ->all();

        $hours = collect($validated['hours'])
            ->map(fn ($row) => [trim($row['day']), trim($row['time'])])
            ->values()
            ->all();

        $addressLines = collect(preg_split('/\r\n|\r|\n/', $validated['address_text']) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        SiteSetting::putContact([
            'whatsapp'      => $waDigits,
            'whatsapp_show' => $waShow,
            'wa_message'    => trim($validated['wa_message']),
            'email'         => trim($validated['email']),
            'status'        => trim((string) ($validated['status'] ?? '')),
            'socials'       => $socials,
            'hours'         => $hours,
            'address'       => $addressLines,
            'address_note'  => trim((string) ($validated['address_note'] ?? '')),
        ]);

        return redirect()
            ->route('admin.contact.edit')
            ->with('success', 'Pengaturan halaman Kontak berhasil diperbarui!');
    }
}