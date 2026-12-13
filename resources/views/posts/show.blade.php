@extends('layouts.app')

@section('title', $post->title . ' - Info Permata')

@section('content')
@php
    $videoUrl = $post->video_url;
    $youtubeEmbed = null;
    $videoPlatform = null;

    if ($videoUrl) {
        if (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be')) {
            $videoPlatform = 'YouTube';
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|youtube\.com/shorts/)([^"&?/ ]{11})%i', $videoUrl, $m);
            if (!empty($m[1])) {
                $youtubeEmbed = 'https://www.youtube.com/embed/' . $m[1];
            }
        } elseif (str_contains($videoUrl, 'tiktok.com')) {
            $videoPlatform = 'TikTok';
        } elseif (str_contains($videoUrl, 'instagram.com')) {
            $videoPlatform = 'Instagram';
        } else {
            $videoPlatform = 'Video';
        }
    }

    $toRelativeIfLocal = function ($u) {
        if (! $u) return null;
        $host = parse_url($u, PHP_URL_HOST);
        if (in_array($host, ['127.0.0.1', 'localhost'], true)) {
            return parse_url($u, PHP_URL_PATH) ?: $u;
        }
        return $u;
    };

    $shareUrl = route('posts.show', $post);
    $shareText = rawurlencode($post->title . ' - ' . $shareUrl);
    $media = collect([$post->cover_url])
        ->merge(collect(is_array($post->gallery) ? $post->gallery : [])->map(fn ($g) => \Illuminate\Support\Facades\Storage::disk('public')->url($g)))
        ->map($toRelativeIfLocal)
        ->filter()->values();
@endphp

<div class="container mx-auto px-3 sm:px-4 py-4 lg:py-8 max-w-xl">

    <a href="{{ route('posts.index') }}" class="hidden lg:inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-sultan-emerald hover:underline mb-4">
        <i class="fa fa-arrow-left"></i> Info Permata
    </a>

    @if(! $post->is_published || $post->published_at?->isFuture())
        <div class="mb-4 bg-sultan-gold text-sultan-emerald-deep text-xs font-extrabold px-4 py-2 rounded-xl">
            PREVIEW ADMIN: postingan ini belum tayang untuk publik.
        </div>
    @endif

    <article class="flex flex-col lg:block bg-white border border-sultan-gold/40 rounded-3xl shadow-sm overflow-hidden lg:overflow-visible lg:px-6 lg:pt-5">

        {{-- Author bar: selalu tampil di desktop, atau di mobile hanya jika postingan tanpa foto --}}
        <div class="{{ $media->count() ? 'hidden lg:flex' : 'order-1 flex px-4 pt-3.5' }} lg:px-0 lg:pt-0 items-center gap-3">
            <div class="brand-emblem w-10 h-10 lg:w-11 lg:h-11 rounded-full border border-sultan-gold/60 flex-shrink-0"></div>
            <div class="leading-tight">
                <span class="flex items-center gap-1.5 text-sm font-extrabold text-sultan-emerald-deep">
                    Nature Eden <i class="fa fa-circle-check text-sultan-gold text-xs"></i>
                </span>
                <span class="text-[11px] text-zinc-400">
                    <span class="lg:hidden">{{ optional($post->published_at)->diffForHumans() ?? 'Gems and Jewelry' }}</span>
                    <span class="hidden lg:inline">Gems and Jewelry</span>
                </span>
            </div>
        </div>

        <h1 class="order-5 px-4 pt-2 lg:px-0 lg:pt-0 lg:mt-4 font-serif text-lg sm:text-2xl font-black text-sultan-emerald-deep leading-snug">{{ $post->title }}</h1>

        @if($post->excerpt)
            <p class="order-6 px-4 lg:px-0 mt-1.5 lg:mt-2 text-sm text-zinc-600 font-semibold whitespace-pre-line break-words">{{ $post->excerpt }}</p>
        @endif

        @if($post->body)
            <div class="order-7 px-4 lg:px-0 mt-2 lg:mt-3 text-[15px] text-zinc-800 leading-relaxed whitespace-pre-line break-words">{{ $post->body }}</div>
        @endif

        @if($media->count())
            <div class="order-1 lg:order-none relative lg:mt-4 lg:rounded-2xl overflow-hidden lg:border lg:border-zinc-200">
                @include('posts._media_carousel', ['media' => $media])

                {{-- Contoh 1 (khusus mobile): identik dengan halaman Info --}}
                <div class="lg:hidden pointer-events-none absolute inset-x-0 top-0 z-10 px-4 pt-3.5 pb-10 pr-16 bg-gradient-to-b from-black/70 via-black/35 to-transparent flex items-center gap-2.5">
                    <div class="brand-emblem w-9 h-9 rounded-full border border-sultan-gold/80 shadow-sm flex-shrink-0"></div>
                    <div class="min-w-0 leading-tight">
                        <span class="flex items-center gap-1.5 text-sm font-extrabold text-white drop-shadow-sm truncate">
                            Nature Eden <i class="fa fa-circle-check text-sultan-gold text-xs"></i>
                        </span>
                        <span class="block text-[11px] font-medium text-white/85 drop-shadow-sm">
                            {{ optional($post->published_at)->diffForHumans() ?? 'Gems and Jewelry' }}
                        </span>
                    </div>
                </div>
            </div>
        @endif

        @if($videoUrl)
            <div class="order-2 lg:order-none lg:mt-4">
                @if($youtubeEmbed)
                    <div class="aspect-video lg:rounded-2xl overflow-hidden bg-black">
                        <iframe src="{{ $youtubeEmbed }}" class="w-full h-full" frameborder="0"
                                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen loading="lazy"></iframe>
                    </div>
                @else
                    <div class="px-4 pt-3 lg:px-0 lg:pt-0">
                        <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 bg-sultan-emerald-deep text-sultan-gold font-extrabold text-xs uppercase tracking-widest px-5 py-3 rounded-full hover:bg-sultan-emerald transition shadow">
                            <i class="fa fa-play"></i> Tonton di {{ $videoPlatform }}
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <div class="order-8 px-4 pb-4 pt-2 lg:px-0 lg:pb-0 lg:pt-0 lg:mt-4 text-[11px] text-zinc-400 font-semibold">
            {{ optional($post->published_at)->translatedFormat('H:i · d F Y') }}
        </div>

        <div class="order-4 mx-4 mt-2 pt-2 lg:mx-0 lg:mt-3 lg:py-3 lg:border-y lg:border-zinc-100 text-xs text-zinc-500 flex gap-5">
            <span><strong class="text-sultan-emerald-deep">{{ $post->liked_by_count }}</strong> suka</span>
            <span><strong class="text-sultan-emerald-deep">{{ $post->comments_count }}</strong> komentar</span>
        </div>

        <div class="order-3 px-4 pt-3.5 lg:px-0 lg:py-3 flex items-center gap-2.5 lg:gap-0 lg:justify-around">
            @include('posts._like_button')
            <a href="#komentar"
               class="tap-ripple-host inline-flex items-center gap-2 lg:gap-1.5 min-h-[40px] px-3.5 lg:min-h-0 lg:px-0 rounded-full bg-sultan-cream/90 lg:bg-transparent text-sm lg:text-xs font-extrabold text-zinc-500 hover:text-sultan-emerald active:scale-95 transition"
               title="Lihat komentar">
                <i class="fa-regular fa-comment text-base"></i>
                <span class="lg:hidden">{{ $post->comments_count }}</span>
            </a>
            <a href="https://wa.me/?text={{ $shareText }}" target="_blank" rel="noopener noreferrer"
               class="tap-ripple-host inline-flex items-center justify-center min-h-[40px] w-10 lg:min-h-0 lg:w-auto rounded-full bg-sultan-cream/90 lg:bg-transparent text-zinc-500 hover:text-sultan-emerald active:scale-95 transition text-base"
               title="Bagikan via WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
            <button type="button" onclick="copyPostLink(this)" data-url="{{ $shareUrl }}"
                    class="tap-ripple-host ml-auto lg:ml-0 inline-flex items-center justify-center gap-1.5 min-h-[40px] px-3.5 lg:min-h-0 lg:px-0 rounded-full bg-sultan-cream/90 lg:bg-transparent text-zinc-500 hover:text-sultan-emerald active:scale-95 transition text-base"
                    title="Salin link">
                <i class="fa fa-link text-sm lg:text-base"></i><span class="text-[11px] lg:text-[10px] font-extrabold uppercase"></span>
            </button>
        </div>
    </article>

    {{-- Komentar --}}
    <section id="komentar" class="mt-4 bg-white border border-sultan-gold/40 rounded-3xl shadow-sm overflow-hidden">

        @if(session('success'))
            <div class="bg-sultan-emerald-tint border-b border-sultan-emerald/20 text-sultan-emerald-deep text-xs px-5 py-3 font-bold">{{ session('success') }}</div>
        @endif

        @auth
            <form action="{{ route('posts.comment', $post) }}" method="POST" class="flex gap-3 px-4 sm:px-5 py-4 border-b border-zinc-100">
                @csrf
                <span class="w-9 h-9 rounded-full bg-sultan-emerald text-sultan-gold flex items-center justify-center text-xs font-extrabold flex-shrink-0">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div class="flex-1">
                    <textarea name="body" rows="2" maxlength="500" required placeholder="Tulis balasan Anda..."
                              class="w-full resize-none text-sm placeholder-zinc-400 focus:outline-none">{{ old('body') }}</textarea>
                    @if($errors->has('body'))
                        <p class="text-[11px] text-sultan-ruby font-bold">{{ $errors->first('body') }}</p>
                    @endif
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-[11px] lg:text-[10px] text-zinc-400">Maks. 500 karakter</span>
                        <button type="submit" class="bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream text-xs lg:text-[11px] font-extrabold uppercase tracking-widest px-6 lg:px-5 py-2.5 lg:py-2 rounded-full transition">Balas</button>
                    </div>
                </div>
            </form>
        @else
            <div class="px-5 py-4 border-b border-zinc-100 text-center">
                <p class="text-xs text-zinc-600">Masuk untuk menyukai dan berkomentar.</p>
                <a href="{{ route('login') }}" class="inline-block mt-1.5 text-xs lg:text-[11px] font-extrabold uppercase tracking-widest text-sultan-emerald hover:underline">Masuk Akun &rsaquo;</a>
            </div>
        @endauth

        @forelse($comments as $c)
            <div class="flex gap-3 px-4 sm:px-5 py-4 border-b border-zinc-100 last:border-b-0">
                <span class="w-9 h-9 rounded-full bg-sultan-emerald text-sultan-gold flex items-center justify-center text-xs font-extrabold flex-shrink-0">
                    {{ strtoupper(mb_substr($c->user?->name ?? 'P', 0, 1)) }}
                </span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap text-xs">
                        <span class="font-extrabold text-sultan-emerald-deep">{{ $c->user?->name ?? 'Pengguna' }}</span>
                        @if($c->user?->isAdmin())
                            <span class="text-[9px] font-extrabold uppercase bg-sultan-gold text-sultan-emerald-deep px-2 py-0.5 rounded-full">Admin</span>
                        @endif
                        <span class="text-zinc-400">&middot; {{ $c->created_at->diffForHumans(null, true) }}</span>
                    </div>
                    <p class="text-sm lg:text-[13px] text-zinc-700 mt-1 whitespace-pre-line break-words">{{ $c->body }}</p>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <form action="{{ route('admin.posts.comment.destroy', $c) }}" method="POST"
                                  onsubmit="return confirm('Hapus komentar ini?')" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] lg:text-[10px] font-extrabold uppercase text-sultan-ruby hover:underline">Hapus</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <p class="text-xs text-zinc-400 text-center py-8">Belum ada balasan. Jadilah yang pertama!</p>
        @endforelse

        @if($comments->hasPages())
            <div class="px-5 py-4 border-t border-zinc-100">{{ $comments->links() }}</div>
        @endif
    </section>
</div>

@push('scripts')
@include('posts._like_script')
<script>
    function copyPostLink(btn) {
        const url = btn.dataset.url;
        const label = btn.querySelector('span');
        const done = () => {
            if (label) { label.textContent = 'Tersalin!'; setTimeout(() => label.textContent = '', 1800); }
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(done);
        } else {
            const t = document.createElement('textarea');
            t.value = url; document.body.appendChild(t); t.select();
            document.execCommand('copy'); document.body.removeChild(t); done();
        }
    }
</script>
@endpush
@endsection