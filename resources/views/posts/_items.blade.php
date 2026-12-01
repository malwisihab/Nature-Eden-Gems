@foreach($posts as $post)
    @php
        $liked = in_array($post->id, $likedIds ?? [], true);
        $media = collect([$post->cover_url])
            ->merge(collect(is_array($post->gallery) ? $post->gallery : [])->map(fn ($g) => \Illuminate\Support\Facades\Storage::disk('public')->url($g)))
            ->filter()->values();
        $shareText = rawurlencode($post->title . ' - ' . route('posts.show', $post));
        $caption = $post->body ?: $post->excerpt;

        $yt = null;
        if ($post->video_url && preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|youtube\.com/shorts/)([^"&?/ ]{11})%i', $post->video_url, $vm)) {
            $yt = 'https://www.youtube.com/embed/' . $vm[1];
        }
        $otherVideo = $post->video_url && ! $yt;
    @endphp

    <article class="bg-white border border-sultan-gold/40 rounded-3xl overflow-hidden shadow-sm">

        <div class="px-4 py-3 flex items-center gap-3">
            <div class="brand-emblem w-10 h-10 rounded-full border border-sultan-gold/60 flex-shrink-0"></div>
            <div class="leading-tight">
                <span class="flex items-center gap-1.5 text-sm font-extrabold text-sultan-emerald-deep">
                    Nature Eden <i class="fa fa-circle-check text-sultan-gold text-xs" title="Akun resmi"></i>
                </span>
                <span class="text-[11px] text-zinc-400">{{ optional($post->published_at)->diffForHumans() }}</span>
            </div>
        </div>

        @include('posts._media_carousel', ['media' => $media])

        @if($yt)
            <div class="aspect-video bg-black">
                <iframe src="{{ $yt }}" class="w-full h-full" frameborder="0" loading="lazy"
                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
            </div>
        @endif

        <div class="px-4 pt-3 flex items-center gap-6 text-base">
            @include('posts._like_button')
            <a href="{{ route('posts.show', $post) }}#komentar" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-zinc-500 hover:text-sultan-emerald transition" title="Lihat komentar">
                <i class="fa-regular fa-comment text-base"></i> {{ $post->comments_count }}
            </a>
            <a href="https://wa.me/?text={{ $shareText }}" target="_blank" rel="noopener noreferrer"
               class="text-zinc-500 hover:text-sultan-emerald transition" title="Bagikan via WhatsApp">
                <i class="fa-solid fa-share-nodes"></i>
            </a>
            @if($otherVideo)
                <a href="{{ $post->video_url }}" target="_blank" rel="noopener noreferrer"
                   class="ml-auto inline-flex items-center gap-1.5 bg-sultan-emerald-deep text-sultan-gold text-[10px] font-extrabold uppercase tracking-widest px-3 py-1.5 rounded-full hover:bg-sultan-emerald transition">
                    <i class="fa fa-play text-[9px]"></i> Tonton Video
                </a>
            @endif
        </div>

        <div class="px-4 pt-2 pb-4">
            <h2 class="text-sm font-extrabold text-sultan-emerald-deep leading-snug">{{ $post->title }}</h2>
            @if($caption)
                <p class="mt-1 text-[13px] text-zinc-700 leading-relaxed whitespace-pre-line break-words">{{ $caption }}</p>
            @endif
            <a href="{{ route('posts.show', $post) }}#komentar" class="mt-2 inline-block text-xs font-bold text-zinc-400 hover:text-sultan-emerald transition">
                {{ $post->comments_count > 0 ? 'Lihat ' . $post->comments_count . ' komentar' : 'Tulis komentar' }}
            </a>
        </div>
    </article>
@endforeach