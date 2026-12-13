@php
    $isEnded = $gem->isEnded();
    $isNew = $gem->created_at && $gem->created_at->gt(now()->subDays(3));
    $hasBids = $gem->bids->count() > 0;
    $displayPrice = $gem->current_bid > 0 ? $gem->current_bid : $gem->openBidAmount();

    $imgSrc = $gem->image_url;
    $imgHost = $imgSrc ? parse_url($imgSrc, PHP_URL_HOST) : null;
    if (in_array($imgHost, ['127.0.0.1', 'localhost'], true)) {
        $imgSrc = parse_url($imgSrc, PHP_URL_PATH) ?: $imgSrc;
    }
@endphp

<article data-gem-id="{{ $gem->id }}" class="gsap-card gem-card-outline group bg-white rounded-xl sm:rounded-2xl overflow-hidden transition-all duration-300 flex flex-col justify-between relative">
    <div>
        <!-- Foto Produk -->
        <a href="{{ route('gems.show', $gem->slug) }}" class="block relative aspect-square bg-sultan-emerald-tint/35 overflow-hidden border-b border-sultan-gold/25 p-1.5 sm:p-2.5">
            <img src="{{ $imgSrc }}" alt="{{ $gem->title }}" loading="lazy"
                 onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-lg sm:rounded-xl {{ $isEnded ? 'grayscale opacity-75' : '' }}">

            <!-- Status Pill -->
            <div class="absolute top-2.5 left-2.5 sm:top-4 sm:left-4 flex items-center gap-1">
                @if($isEnded)
                    <span class="bg-sultan-ring/90 text-sultan-cream text-[8px] sm:text-[9px] font-extrabold tracking-wider px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full uppercase shadow-sm">
                        BERAKHIR
                    </span>
                @else
                    <span class="bg-sultan-emerald text-sultan-cream text-[8px] sm:text-[9px] font-extrabold tracking-wider px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full uppercase shadow-sm flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-sultan-gold animate-pulse"></span>
                        LIVE
                    </span>
                    @if($isNew)
                        <span class="hidden sm:inline-block bg-sultan-gold text-sultan-emerald-deep text-[9px] font-extrabold tracking-wider px-2 py-1 rounded-full uppercase shadow-sm">
                            BARU
                        </span>
                    @endif
                @endif
            </div>

            <!-- Tipe Ring / Loose -->
            <span class="absolute top-2.5 right-2.5 sm:top-4 sm:right-4 bg-white/95 backdrop-blur-sm border border-sultan-gold/60 text-sultan-emerald-deep text-[8px] sm:text-[9px] font-extrabold tracking-wider px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full uppercase shadow-sm">
                {{ $gem->item_type === 'ring' ? 'RING' : 'LOOSE' }}
            </span>

            <!-- Live Countdown -->
            <div class="absolute bottom-2.5 right-2.5 sm:bottom-4 sm:right-4 bg-sultan-emerald-deep/90 backdrop-blur-sm text-sultan-gold text-[9px] sm:text-[10px] font-bold px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-md sm:rounded-lg shadow flex items-center gap-1 border border-sultan-gold/35">
                <i class="fa fa-clock text-[8px] sm:text-[9px]"></i>
                @if($isEnded)
                    <span>SELESAI</span>
                @else
                    <span data-countdown="{{ $gem->end_time->toIso8601String() }}">...</span>
                @endif
            </div>
        </a>

        <!-- Info Produk (Shopee-style compact on mobile, balanced on desktop) -->
        <div class="p-2.5 sm:p-4 text-left sm:text-center">
            <span class="text-[9px] sm:text-[10px] font-extrabold tracking-wider uppercase text-sultan-emerald block mb-0.5 sm:mb-1 truncate">
                {{ $gem->store_name ?: 'Nature Eden' }} &bull; {{ $gem->carat }} CT
            </span>

            <h3 class="font-bold text-[11px] sm:text-xs uppercase tracking-wide text-sultan-ring line-clamp-2 min-h-[2rem] sm:min-h-[2.3rem] leading-snug group-hover:text-sultan-emerald transition">
                <a href="{{ route('gems.show', $gem->slug) }}">{{ $gem->title }}</a>
            </h3>

            <div class="mt-2 sm:mt-3 pt-2 sm:pt-3 border-t border-zinc-100">
                <div class="flex items-center sm:justify-center justify-between gap-1 text-[8px] sm:text-[9px] font-extrabold tracking-wider text-zinc-400 uppercase">
                    <span>{{ $hasBids ? 'HIGH BID' : 'OPEN BID' }}</span>
                    @if($hasBids)
                        <span class="bg-sultan-emerald-tint text-sultan-emerald px-1.5 py-0.5 rounded">{{ $gem->bids->count() }} BID</span>
                    @endif
                </div>
                <span class="text-sm sm:text-base font-black text-sultan-emerald-deep block mt-0.5 truncate">
                    Rp {{ number_format($displayPrice, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Action -->
    <div class="p-2.5 pt-0 sm:p-4 sm:pt-0">
        <a href="{{ route('gems.show', $gem->slug) }}"
           class="motion-btn block w-full {{ $isEnded ? 'bg-sultan-cream hover:bg-sultan-ring text-sultan-ring hover:text-sultan-cream border border-sultan-gold/40' : 'bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream' }} font-extrabold text-[9px] sm:text-[10px] tracking-[0.14em] sm:tracking-[0.2em] uppercase py-2 sm:py-3 text-center rounded-lg sm:rounded-xl transition shadow-sm">
            {{ $isEnded ? 'DETAIL' : 'BID SEKARANG' }} &rarr;
        </a>
    </div>
</article>