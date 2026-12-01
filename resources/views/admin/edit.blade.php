@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="max-w-2xl mx-auto">
        <nav class="text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-4 flex items-center space-x-2">
            <a href="{{ route('admin.index') }}" class="hover:text-sultan-emerald transition">&larr; KEMBALI KE ADMIN PANEL</a>
        </nav>

        <div class="gsap-reveal border border-sultan-gold/50 rounded-3xl p-6 md:p-8 bg-white shadow-md">
            <div class="flex items-center space-x-3 border-b border-zinc-200 pb-4 mb-6">
                <div class="w-10 h-10 rounded-xl bg-sultan-emerald text-sultan-gold flex items-center justify-center">
                    <i class="fa fa-pen"></i>
                </div>
                <div>
                    <h1 class="font-serif text-xl font-black uppercase tracking-wider text-sultan-emerald-deep">Edit Koleksi Lelang</h1>
                    <p class="text-xs text-zinc-500">Kelola spesifikasi, harga aturan lelang, foto galeri, dan video kilau batu.</p>
                </div>
            </div>

            @if($errors->any())
                <div class="bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl mb-5 font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            @php
                $savedGallery = $gem->galleryList();
            @endphp

            <form action="{{ route('admin.gem.update', $gem->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Judul Permata / Akik *</label>
                    <input type="text" name="title" value="{{ old('title', $gem->title) }}" required
                        class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                </div>

                @include('partials.gem_specs', ['gem' => $gem, 'categories' => $categories])

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Berat Karat (Angka) *</label>
                    <input type="text" name="carat" value="{{ old('carat', $gem->carat) }}" required
                        class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Dimensi Ukuran</label>
                        <input type="text" name="dimensions" value="{{ old('dimensions', $gem->displayDimensions()) }}"
                            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                    </div>
                    <div>
                        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Asal / Origin</label>
                        <input type="text" name="origin" value="{{ old('origin', $gem->origin) }}"
                            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                    </div>
                </div>

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Sertifikat / Memo Lab</label>
                    <input type="text" name="certificate" value="{{ old('certificate', $gem->certificate) }}"
                        class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                </div>

                <div class="flex items-center space-x-2 pt-1 pb-1">
                    <input type="checkbox" id="free_resize" name="is_free_resize" value="1" {{ old('is_free_resize', $gem->is_free_resize) ? 'checked' : '' }} class="rounded border-zinc-300 accent-sultan-emerald">
                    <label for="free_resize" class="font-bold text-zinc-700 cursor-pointer">Sediakan Layanan Free Resize Cincin</label>
                </div>

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Waktu Penutupan Lelang *</label>
                    <input type="datetime-local" name="end_time" value="{{ old('end_time', $gem->end_time ? $gem->end_time->format('Y-m-d\TH:i') : '') }}" required
                        class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                </div>

                <!-- PREVIEW FOTO UTAMA -->
                <div class="bg-sultan-cream/60 border border-zinc-200 rounded-2xl p-4 space-y-2">
                    <label class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">Foto Utama Saat Ini</label>
                    <div class="flex items-center space-x-4">
                        <img id="edit_main_preview" src="{{ $gem->image_url }}" alt="Foto Utama"
                             onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                             class="w-16 h-16 object-cover rounded-xl border border-sultan-gold/50 shadow-sm">
                        <div class="flex-grow">
                            <label class="text-[10px] text-zinc-500 font-bold block mb-1">Ganti dengan file baru (Opsional):</label>
                            <input type="file" name="image_file" id="edit_main_img_input" accept="image/jpeg,image/png,image/webp"
                                class="w-full border border-zinc-200 rounded-xl p-1.5 text-xs bg-white file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[9px] file:font-extrabold file:uppercase file:bg-sultan-emerald file:text-white cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- GALERI FOTO -->
                <div class="bg-sultan-cream/60 border border-zinc-200 rounded-2xl p-4 space-y-3">
                    <div>
                        <label class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">Galeri Foto Tambahan</label>
                        <span class="text-[10px] text-zinc-500">Centang "Hapus" pada foto yang ingin dihapus:</span>
                    </div>

                    @if(count($savedGallery) > 0)
                        <div class="flex flex-wrap gap-3 p-3 bg-white rounded-xl border border-zinc-200">
                            @foreach($savedGallery as $gImg)
                                <label class="relative group cursor-pointer flex flex-col items-center gap-1">
                                    <img src="{{ $gImg }}" alt="Galeri" class="w-16 h-16 object-cover rounded-lg border border-zinc-200 shadow-sm">
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-sultan-ruby">
                                        <input type="checkbox" name="remove_gallery[]" value="{{ $gImg }}" class="accent-sultan-ruby">
                                        Hapus
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <span class="text-[10px] text-sultan-emerald font-bold block">&check; {{ count($savedGallery) }} foto galeri tersimpan</span>
                    @else
                        <div class="p-3 bg-white rounded-xl border border-dashed border-zinc-300 text-center text-zinc-400 text-xs">
                            Belum ada foto galeri tambahan yang tersimpan.
                        </div>
                    @endif

                    <div>
                        <label class="text-[10px] text-sultan-emerald-deep font-extrabold uppercase tracking-wider block mb-1">
                            Upload Foto Galeri Tambahan Baru:
                        </label>
                        <input type="file" name="gallery_files[]" multiple accept="image/jpeg,image/png,image/webp"
                            class="w-full border border-zinc-200 rounded-xl p-2 text-xs bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-extrabold file:uppercase file:bg-sultan-emerald file:text-white cursor-pointer">
                    </div>
                </div>

                <!-- VIDEO -->
                <div class="bg-sultan-cream/60 border border-zinc-200 rounded-2xl p-4 space-y-2">
                    <label class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">Video Kilau Permata / 360&deg;</label>

                    @if($gem->video_url)
                        <div class="p-2.5 bg-white rounded-xl border border-zinc-200 flex items-center justify-between">
                            <span class="text-[10px] font-bold text-sultan-emerald-deep flex items-center space-x-1.5">
                                <span class="text-sultan-emerald">&check; Video Terpasang:</span>
                                <span class="text-zinc-500 font-mono text-[9px]">{{ Str::limit($gem->video_url, 40) }}</span>
                            </span>
                        </div>
                    @else
                        <div class="p-2.5 bg-white rounded-xl border border-dashed border-zinc-300 text-center text-zinc-400 text-xs">
                            Belum ada video yang terpasang pada batu ini.
                        </div>
                    @endif

                    <div>
                        <label class="text-[10px] text-sultan-emerald-deep font-extrabold uppercase tracking-wider block mb-1">
                            Upload File Video Baru (Format MP4 / MOV / WebM):
                        </label>
                        <input type="file" name="video_file" accept="video/mp4,video/quicktime,video/webm"
                            class="w-full border border-zinc-200 rounded-xl p-2 text-xs bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-extrabold file:uppercase file:bg-sultan-emerald file:text-white cursor-pointer">
                    </div>

                    <div>
                        <label class="text-[10px] text-zinc-500 block mb-1">Atau masukkan Link Video YouTube (Opsional):</label>
                        <input type="url" name="video_url" value="{{ old('video_url', Str::startsWith((string)$gem->video_url, 'http') ? $gem->video_url : '') }}" placeholder="https://www.youtube.com/watch?v=..."
                            class="w-full border border-zinc-200 rounded-xl p-2 text-xs bg-white focus:outline-none focus:border-sultan-emerald">
                    </div>
                </div>

                <div>
                    <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Deskripsi Singkat</label>
                    <textarea name="description" rows="3"
                        class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">{{ old('description', $gem->description) }}</textarea>
                </div>

                <div class="flex items-center space-x-3 pt-3">
                    <button type="submit" class="motion-btn flex-1 bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest py-3.5 rounded-xl shadow transition">
                        SIMPAN PERUBAHAN
                    </button>
                    <a href="{{ route('admin.index') }}" class="px-5 py-3.5 border border-zinc-300 hover:border-sultan-emerald text-sultan-emerald-deep font-extrabold text-xs uppercase tracking-widest rounded-xl transition">
                        BATAL
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.getElementById('edit_main_img_input')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const preview = document.getElementById('edit_main_preview');
        if (!file || !preview) return;
        preview.src = URL.createObjectURL(file);
    });
</script>
@endpush
@endsection