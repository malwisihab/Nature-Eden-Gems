@extends('layouts.app')

@section('title', 'Info Permata - Nature Eden Gems')

@section('content')
<div class="container mx-auto px-3 sm:px-4 py-4 lg:py-8 max-w-6xl">
    <div class="lg:grid lg:grid-cols-[250px_minmax(0,1fr)_300px] lg:gap-8 items-start">

        {{-- Sisi kiri (desktop saja) --}}
        <aside class="hidden lg:block sticky top-24 space-y-4">
            <div class="bg-white border border-sultan-gold/40 rounded-3xl p-5 shadow-sm text-center">
                <div class="brand-emblem w-16 h-16 rounded-full border-2 border-sultan-gold/70 mx-auto"></div>
                <h2 class="mt-3 font-serif font-black text-sm uppercase tracking-wider text-sultan-emerald-deep flex items-center justify-center gap-1.5">
                    Nature Eden <i class="fa fa-circle-check text-sultan-gold text-xs"></i>
                </h2>
                <p class="text-[11px] text-zinc-500 mt-1 leading-relaxed">Informasi, tips, dan cerita seputar batu permata pilihan.</p>
                <a href="{{ route('gems.index') }}" class="mt-4 block bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream text-[11px] font-extrabold uppercase tracking-widest py-2.5 rounded-full transition">Lihat Katalog Lelang</a>
                <a href="https://wa.me/6281212823970?text={{ rawurlencode('Halo Nature Eden Gems and Jewelry, saya ingin konsultasi batu permata') }}" target="_blank" rel="noopener noreferrer"
                   class="mt-2 block border border-sultan-emerald text-sultan-emerald hover:bg-sultan-emerald-tint text-[11px] font-extrabold uppercase tracking-widest py-2.5 rounded-full transition">
                    <i class="fa-brands fa-whatsapp mr-1"></i> Konsultasi Gratis
                </a>
            </div>
        </aside>

        {{-- Feed tengah --}}
        <div class="w-full max-w-[600px] mx-auto min-w-0">
            <div class="mb-4 px-1 lg:hidden">
                <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep">Info Permata</h1>
                <p class="text-xs text-zinc-500 mt-1">Informasi, tips, dan cerita seputar batu permata.</p>
            </div>
            <h1 class="hidden lg:block font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep mb-4 px-1">Info Permata</h1>

            <div id="feed" class="space-y-5">
                @if($posts->count())
                    @include('posts._items')
                @else
                    <div class="bg-white border border-sultan-gold/40 rounded-3xl p-10 text-center shadow-sm">
                        <p class="text-sm font-bold text-sultan-emerald-deep">Belum ada postingan.</p>
                        <p class="text-xs text-zinc-500 mt-1">Nantikan informasi seputar batu permata di sini.</p>
                    </div>
                @endif
            </div>

            <div id="feed-sentinel" class="h-12 text-center text-[11px] text-zinc-400 font-bold uppercase pt-4" data-next="{{ $posts->nextPageUrl() }}"></div>
        </div>

        {{-- Sisi kanan (desktop saja) --}}
        <aside class="hidden lg:block sticky top-24 space-y-4">
            <div class="bg-white border border-sultan-gold/40 rounded-3xl p-5 shadow-sm">
                <h3 class="font-serif font-black text-xs uppercase tracking-wider text-sultan-emerald-deep mb-3">Terpopuler</h3>
                <div class="space-y-3">
                    @forelse($popular as $p)
                        <a href="{{ route('posts.show', $p) }}" class="block group">
                            <p class="text-xs font-extrabold text-sultan-emerald-deep leading-snug group-hover:text-sultan-emerald line-clamp-2">{{ $p->title }}</p>
                            <span class="text-[10px] text-zinc-400 font-bold">
                                <i class="fa-regular fa-heart"></i> {{ $p->liked_by_count }}
                                &nbsp;<i class="fa-regular fa-comment"></i> {{ $p->comments_count }}
                            </span>
                        </a>
                    @empty
                        <p class="text-[11px] text-zinc-400">Belum ada data.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>

@push('scripts')
@include('posts._like_script')
<script>
    (function () {
        const feed = document.getElementById('feed');
        const sentinel = document.getElementById('feed-sentinel');
        if (!feed || !sentinel) return;

        let next = sentinel.dataset.next || null;
        let loading = false;

        async function loadMore() {
            if (!next || loading) return;
            loading = true;
            sentinel.textContent = 'Memuat...';
            try {
                const res = await fetch(next, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                const data = await res.json();
                feed.insertAdjacentHTML('beforeend', data.html);
                next = data.next;
                sentinel.textContent = next ? '' : 'Anda sudah sampai di akhir.';
            } catch (e) {
                sentinel.textContent = 'Gagal memuat. Coba scroll lagi.';
            }
            loading = false;
        }

        if (!next) { sentinel.textContent = ''; return; }

        new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) loadMore();
        }, { rootMargin: '400px' }).observe(sentinel);
    })();
</script>
@endpush
@endsection