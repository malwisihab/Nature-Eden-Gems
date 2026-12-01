@extends('layouts.app')

@php $isEdit = $post->exists; @endphp

@section('title', $isEdit ? 'Edit Postingan' : 'Postingan Baru')

@section('content')
<div class="container mx-auto px-4 py-10 max-w-2xl">

    <a href="{{ route('admin.posts.index') }}" class="text-[11px] font-extrabold uppercase tracking-widest text-sultan-emerald hover:underline">&lsaquo; Kembali</a>
    <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep mt-2 mb-6">
        {{ $isEdit ? 'Edit Postingan' : 'Postingan Baru' }}
    </h1>

    @if($errors->any())
        <div class="bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl mb-5 font-bold space-y-1">
            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
        </div>
    @endif

    <form action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          method="POST" enctype="multipart/form-data"
          class="bg-white border border-sultan-gold/40 rounded-3xl p-6 md:p-8 shadow-sm space-y-5">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Judul</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required maxlength="150"
                   class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
        </div>

        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Ringkasan (opsional)</label>
            <textarea name="excerpt" rows="2" maxlength="300"
                      class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">{{ old('excerpt', $post->excerpt) }}</textarea>
            <span class="text-[10px] text-zinc-400">Tampil di kartu feed. Kalau kosong, otomatis diambil dari isi.</span>
        </div>

        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Isi Postingan</label>
            <textarea name="body" rows="9"
                      class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">{{ old('body', $post->body) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Foto Cover</label>
            @if($isEdit && $post->cover_url)
                <div class="mb-2 flex items-center gap-3">
                    <img src="{{ $post->cover_url }}" alt="" class="w-24 h-24 object-cover rounded-xl border border-sultan-gold/40">
                    <label class="text-[11px] text-zinc-600 flex items-center gap-2">
                        <input type="checkbox" name="remove_cover" value="1"> Hapus cover ini
                    </label>
                </div>
            @endif
            <input type="file" name="cover" accept="image/jpeg,image/png,image/webp"
                   class="w-full border border-zinc-300 rounded-xl px-3 py-2.5 text-xs bg-white">
            <span class="text-[10px] text-zinc-400">JPG, PNG, WebP, maks. 5 MB. Upload baru akan mengganti cover lama.</span>
        </div>

        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Galeri Foto Tambahan</label>
            @if($isEdit && is_array($post->gallery) && count($post->gallery))
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-3">
                    @foreach($post->gallery as $g)
                        <label class="block text-center">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($g) }}" alt="" class="w-full aspect-square object-cover rounded-xl border border-sultan-gold/40">
                            <span class="text-[10px] text-zinc-600 flex items-center justify-center gap-1 mt-1">
                                <input type="checkbox" name="remove_gallery[]" value="{{ $g }}"> Hapus
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
            <input type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp"
                   class="w-full border border-zinc-300 rounded-xl px-3 py-2.5 text-xs bg-white">
            <span class="text-[10px] text-zinc-400">Boleh pilih beberapa foto (maks. 10 sekali upload, 5 MB per foto). Foto baru ditambahkan ke yang sudah ada.</span>
        </div>

        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Link Video (opsional)</label>
            <input type="url" name="video_url" value="{{ old('video_url', $post->video_url) }}" placeholder="https://www.youtube.com/watch?v=..."
                   class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
            <span class="text-[10px] text-zinc-400">YouTube tampil langsung di halaman. TikTok/Instagram tampil sebagai tombol "Tonton di ...".</span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 items-end">
            <label class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                Terbitkan sekarang
            </label>
            <div>
                <label class="block text-[10px] font-extrabold uppercase tracking-wider text-zinc-500 mb-1">Jadwal tayang (opsional)</label>
                <input type="datetime-local" name="published_at"
                       value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                       class="w-full border border-zinc-300 rounded-xl px-3 py-2.5 text-xs">
            </div>
        </div>
        <p class="text-[10px] text-zinc-400 -mt-2">Tidak dicentang = Draft (hanya admin yang bisa lihat). Jadwal kosong = tayang langsung.</p>

        <button type="submit" class="w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-widest uppercase py-3.5 rounded-xl transition shadow-md">
            {{ $isEdit ? 'SIMPAN PERUBAHAN' : 'TERBITKAN POSTINGAN' }} &rarr;
        </button>
    </form>
</div>
@endsection