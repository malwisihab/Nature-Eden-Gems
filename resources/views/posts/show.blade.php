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

    $shareUrl = route('posts.show', $post);
    $shareText = rawurlencode($post->title . ' - ' . $shareUrl);
    $media = collect([$post->cover_url])
        ->merge(collect(is_array($post->gallery) ? $post->gallery : [])->map(fn ($g) => \Illuminate\Support\Facades\Storage::disk('public')->url($g)))
        ->filter()->values();
@endphp

<div class="container mx-auto px-4 py-8 max-w-xl">

    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-sultan-emerald hover:underline mb-4">
        <i class="fa fa-arrow-left"></i> Info Permata
    </a>

    @if(! $post->is_published || $post->published_at?->isFuture())
        <div class="mb-4 bg-sultan-gold text-sultan-emerald-deep text-xs font-extrabold px-4 py-2 rounded-xl">
            PREVIEW ADMIN: postingan ini belum tayang untuk publik.
        </div>
    @endif

    <article class="bg-white border border-sultan-gold/40 rounded-3xl shadow-sm px-5 sm:px-6 pt-5">

        <div class="flex items-center gap-3">
            <div class="brand-emblem w-11 h-11 rounded-full border border-sultan-gold/60 flex-shrink-0"></div>
            <div class="leading-tight">
                <span class="flex items-center gap-1.5 text-sm font-extrabold text-sultan-emerald-deep">
                    Nature Eden <i class="fa fa-circle-check text-sultan-gold text-xs"></i>
                </span>
                <span class="text-[11px] text-zinc-400">Gems and Jewelry</span>
            </div>
        </div>

        <h1 class="mt-4 font-serif text-xl sm:text-2xl font-black text-sultan-emerald-deep leading-snug">{{ $post->title }}</h1>

        @if($post->excerpt)
            <p class="mt-2 text-sm text-zinc-600 font-semibold whitespace-pre-line break-words">{{ $post->excerpt }}</p>
        @endif

        @if($post->body)
            <div class="mt-3 text-[15px] text-zinc-800 leading-relaxed whitespace-pre-line break-words">{{ $post->body }}</div>
        @endif

         @if($media->count())
            <div class="mt-4 rounded-2xl overflow-hidden border border-zinc-200">
                @include('posts._media_carousel', ['media' => $media])
            </div>
        @endif

        @if($videoUrl)
            <div class="mt-4">
                @if($youtubeEmbed)
                    <div class="aspect-video rounded-2xl overflow-hidden bg-black">
                        <iframe src="{{ $youtubeEmbed }}" class="w-full h-full" frameborder="0"
                                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen loading="lazy"></iframe>
                    </div>
                @else
                    <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-sultan-emerald-deep text-sultan-gold font-extrabold text-xs uppercase tracking-widest px-5 py-3 rounded-full hover:bg-sultan-emerald transition shadow">
                        <i class="fa fa-play"></i> Tonton di {{ $videoPlatform }}
                    </a>
                @endif
            </div>
        @endif

        <div class="mt-4 text-[11px] text-zinc-400 font-semibold">
            {{ optional($post->published_at)->translatedFormat('H:i · d F Y') }}
        </div>

        <div class="mt-3 py-3 border-y border-zinc-100 text-xs text-zinc-500 flex gap-5">
            <span><strong class="text-sultan-emerald-deep">{{ $post->liked_by_count }}</strong> suka</span>
            <span><strong class="text-sultan-emerald-deep">{{ $post->comments_count }}</strong> komentar</span>
        </div>

        <div class="py-3 flex items-center justify-around">
            <a href="#komentar" class="inline-flex items-center gap-2 text-xs font-extrabold text-zinc-500 hover:text-sultan-emerald transition">
                <i class="fa-regular fa-comment text-base"></i>
            </a>
            <div class="text-base">@include('posts._like_button')</div>
            <a href="https://wa.me/?text={{ $shareText }}" target="_blank" rel="noopener noreferrer"
               class="text-zinc-500 hover:text-sultan-emerald transition text-base" title="Bagikan via WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
            <button type="button" onclick="copyPostLink(this)" data-url="{{ $shareUrl }}"
                    class="inline-flex items-center gap-2 text-zinc-500 hover:text-sultan-emerald transition text-base" title="Salin link">
                <i class="fa fa-link"></i><span class="text-[10px] font-extrabold uppercase"></span>
            </button>
        </div>
    </article>

    {{-- Komentar --}}
    <section id="komentar" class="mt-4 bg-white border border-sultan-gold/40 rounded-3xl shadow-sm overflow-hidden">

        @if(session('success'))
            <div class="bg-sultan-emerald-tint border-b border-sultan-emerald/20 text-sultan-emerald-deep text-xs px-5 py-3 font-bold">{{ session('success') }}</div>
        @endif

        @auth
            <form action="{{ route('posts.comment', $post) }}" method="POST" class="flex gap-3 px-5 py-4 border-b border-zinc-100">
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
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-[10px] text-zinc-400">Maks. 500 karakter</span>
                        <button type="submit" class="bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream text-[11px] font-extrabold uppercase tracking-widest px-5 py-2 rounded-full transition">Balas</button>
                    </div>
                </div>
            </form>
        @else
            <div class="px-5 py-4 border-b border-zinc-100 text-center">
                <p class="text-xs text-zinc-600">Masuk untuk menyukai dan berkomentar.</p>
                <a href="{{ route('login') }}" class="inline-block mt-1 text-[11px] font-extrabold uppercase tracking-widest text-sultan-emerald hover:underline">Masuk Akun &rsaquo;</a>
            </div>
        @endauth

        @forelse($comments as $c)
            <div class="flex gap-3 px-5 py-4 border-b border-zinc-100 last:border-b-0">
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
                    <p class="text-[13px] text-zinc-700 mt-0.5 whitespace-pre-line break-words">{{ $c->body }}</p>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <form action="{{ route('admin.posts.comment.destroy', $c) }}" method="POST"
                                  onsubmit="return confirm('Hapus komentar ini?')" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[10px] font-extrabold uppercase text-sultan-ruby hover:underline">Hapus</button>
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