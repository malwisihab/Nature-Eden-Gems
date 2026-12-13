@if($media->count())
    <div class="pc relative bg-zinc-100 group" data-count="{{ $media->count() }}">
        <div class="pc-track flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach($media as $src)
                <div class="snap-start shrink-0 w-full min-w-full aspect-[4/5] max-h-[560px] overflow-hidden" style="scroll-snap-stop: always;">
                    <img src="{{ $src }}" alt="Foto {{ $loop->iteration }}"
                         loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                         onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                         class="block w-full h-full object-cover">
                </div>
            @endforeach
        </div>

        @if($media->count() > 1)
            <span class="pc-counter absolute top-3 right-3 z-20 bg-black/60 text-white text-[11px] font-extrabold px-2.5 py-1 rounded-full">1/{{ $media->count() }}</span>

            <button type="button" aria-label="Sebelumnya"
                    class="pc-prev invisible absolute left-2 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white/90 text-sultan-emerald-deep shadow hidden md:flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                <i class="fa fa-chevron-left text-xs"></i>
            </button>
            <button type="button" aria-label="Berikutnya"
                    class="pc-next absolute right-2 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white/90 text-sultan-emerald-deep shadow hidden md:flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                <i class="fa fa-chevron-right text-xs"></i>
            </button>

            <div class="absolute bottom-3 left-0 right-0 z-20 flex justify-center gap-1.5 pointer-events-none">
                @foreach($media as $i => $src)
                    <span class="pc-dot w-1.5 h-1.5 rounded-full {{ $i === 0 ? 'bg-white' : 'bg-white/50' }} shadow"></span>
                @endforeach
            </div>
        @endif
    </div>
@endif