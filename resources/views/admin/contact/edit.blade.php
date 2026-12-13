@extends('layouts.app')

@section('title', 'Kelola Kontak & Operasional - Admin Nature Eden')

@section('content')
<div class="container mx-auto px-4 py-8 md:py-10 max-w-4xl">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-sultan-gold block">Control Panel Admin</span>
            <h1 class="font-serif text-2xl md:text-3xl font-black text-sultan-emerald-deep">Kelola Kontak &amp; Operasional</h1>
            <p class="text-xs text-zinc-500 mt-1">Perubahan di sini langsung tampil di halaman Kontak Kami dan tombol WhatsApp website.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('kontak') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 border border-sultan-emerald/40 text-sultan-emerald-deep hover:bg-sultan-emerald-tint text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
                <span>Lihat Halaman Kontak</span>
                <i class="fa fa-external-link-alt text-[10px]"></i>
            </a>
            <a href="{{ route('admin.index') }}"
               class="inline-flex items-center gap-2 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
                &larr; Panel Admin
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs font-semibold">
            <p class="font-extrabold uppercase tracking-wider mb-1">Periksa kembali isian berikut:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.contact.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 01. HUBUNGI ADMIN -->
        <div class="bg-white border border-sultan-gold/40 rounded-3xl p-6 shadow-sm space-y-4">
            <h2 class="font-serif text-lg font-black text-sultan-emerald-deep uppercase tracking-wide border-b border-zinc-100 pb-3">
                01. Hubungi Admin (WhatsApp &amp; Email)
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1.5 text-sultan-emerald-deep">
                        Nomor WhatsApp (Tujuan Link wa.me) *
                    </label>
                    <input type="text" name="whatsapp" required
                           value="{{ old('whatsapp', $c['whatsapp'] ?? '') }}"
                           placeholder="6281212823970"
                           class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">
                    <span class="text-[11px] text-zinc-400 mt-1 block">Contoh: 6281212823970 atau 081212823970</span>
                </div>

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1.5 text-sultan-emerald-deep">
                        Format Tampilan WhatsApp
                    </label>
                    <input type="text" name="whatsapp_show"
                           value="{{ old('whatsapp_show', $c['whatsapp_show'] ?? '') }}"
                           placeholder="+62 812-1282-3970"
                           class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">
                    <span class="text-[11px] text-zinc-400 mt-1 block">Yang tampil di kartu Kontak (mis. +62 812-1282-3970)</span>
                </div>

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1.5 text-sultan-emerald-deep">
                        Email Admin *
                    </label>
                    <input type="email" name="email" required
                           value="{{ old('email', $c['email'] ?? '') }}"
                           placeholder="halo@natureeden.id"
                           class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">
                </div>

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1.5 text-sultan-emerald-deep">
                        Teks Status Admin
                    </label>
                    <input type="text" name="status"
                           value="{{ old('status', $c['status'] ?? '') }}"
                           placeholder="Admin online · biasanya membalas dalam 15 menit"
                           class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">
                </div>
            </div>

            <div class="text-xs">
                <label class="font-extrabold uppercase tracking-wider block mb-1.5 text-sultan-emerald-deep">
                    Pesan Default Saat Klik WhatsApp *
                </label>
                <textarea name="wa_message" rows="2" required
                          class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">{{ old('wa_message', $c['wa_message'] ?? '') }}</textarea>
            </div>
        </div>

        <!-- 02. IKUTI KAMI (SOSMED) -->
        <div class="bg-white border border-sultan-gold/40 rounded-3xl p-6 shadow-sm space-y-4">
            <div class="border-b border-zinc-100 pb-3">
                <h2 class="font-serif text-lg font-black text-sultan-emerald-deep uppercase tracking-wide">
                    02. Ikuti Kami (Sosial Media)
                </h2>
                <p class="text-[11px] text-zinc-400 mt-0.5">Kosongkan username &amp; URL jika salah satu sosmed ingin disembunyikan.</p>
            </div>

            @php
                $defaultSocials = [
                    ['key' => 'instagram', 'name' => 'Instagram', 'handle' => '', 'url' => ''],
                    ['key' => 'tiktok',    'name' => 'TikTok',    'handle' => '', 'url' => ''],
                    ['key' => 'youtube',   'name' => 'YouTube',   'handle' => '', 'url' => ''],
                ];
                $savedByKey = collect($c['socials'] ?? [])->keyBy('key');
            @endphp

            <div class="space-y-3 text-xs">
                @foreach($defaultSocials as $i => $base)
                    @php $item = $savedByKey->get($base['key'], $base); @endphp
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 p-3.5 rounded-2xl bg-sultan-cream/40 border border-zinc-200">
                        <input type="hidden" name="socials[{{ $i }}][key]" value="{{ $base['key'] }}">
                        <div>
                            <label class="font-extrabold uppercase tracking-wider block mb-1 text-zinc-600">Platform</label>
                            <input type="text" name="socials[{{ $i }}][name]" required
                                   value="{{ old("socials.$i.name", $item['name'] ?? $base['name']) }}"
                                   class="w-full border border-zinc-300 bg-white rounded-xl px-3 py-2 focus:outline-none focus:border-sultan-emerald">
                        </div>
                        <div>
                            <label class="font-extrabold uppercase tracking-wider block mb-1 text-zinc-600">Username / Nama Tampil</label>
                            <input type="text" name="socials[{{ $i }}][handle]"
                                   value="{{ old("socials.$i.handle", $item['handle'] ?? '') }}"
                                   placeholder="@natureeden.id"
                                   class="w-full border border-zinc-300 bg-white rounded-xl px-3 py-2 focus:outline-none focus:border-sultan-emerald">
                        </div>
                        <div>
                            <label class="font-extrabold uppercase tracking-wider block mb-1 text-zinc-600">Link URL</label>
                            <input type="url" name="socials[{{ $i }}][url]"
                                   value="{{ old("socials.$i.url", $item['url'] ?? '') }}"
                                   placeholder="https://..."
                                   class="w-full border border-zinc-300 bg-white rounded-xl px-3 py-2 focus:outline-none focus:border-sultan-emerald">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 03. JAM & LOKASI -->
        <div class="bg-white border border-sultan-gold/40 rounded-3xl p-6 shadow-sm space-y-4">
            <h2 class="font-serif text-lg font-black text-sultan-emerald-deep uppercase tracking-wide border-b border-zinc-100 pb-3">
                03. Jam Operasional &amp; Lokasi
            </h2>

            <div class="space-y-2.5 text-xs">
                <label class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">Jam Operasional *</label>
                @foreach(($c['hours'] ?? []) as $i => $row)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="hours[{{ $i }}][day]" required
                               value="{{ old("hours.$i.day", $row[0] ?? '') }}"
                               placeholder="Senin – Jumat"
                               class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">
                        <input type="text" name="hours[{{ $i }}][time]" required
                               value="{{ old("hours.$i.time", $row[1] ?? '') }}"
                               placeholder="09.00 – 20.00 WIB"
                               class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-2">
                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1.5 text-sultan-emerald-deep">
                        Alamat (1 baris per baris alamat) *
                    </label>
                    <textarea name="address_text" rows="3" required
                              class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">{{ old('address_text', implode("\n", $c['address'] ?? [])) }}</textarea>
                </div>

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1.5 text-sultan-emerald-deep">
                        Catatan Kunjungan
                    </label>
                    <input type="text" name="address_note"
                           value="{{ old('address_note', $c['address_note'] ?? '') }}"
                           placeholder="Kunjungan dengan janji temu"
                           class="w-full border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-sultan-emerald">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest px-8 py-3.5 rounded-xl transition shadow-lg">
                Simpan Perubahan Kontak
            </button>
        </div>
    </form>

</div>
@endsection