@extends('layouts.app')

@section('title', $gem->title . ' - Nature Eden Gems')

@section('content')
@php
    $isEnded = $gem->isEnded();
    $sortedBids = $gem->bids->sortByDesc('bid_amount');
    $highestBid = $sortedBids->first();
    $hasBids = $gem->bids->count() > 0;

    $winnerId = $gem->winner_id ?: ($highestBid->user_id ?? null);
    $isWinner = $isEnded && $winnerId && Auth::check() && (int) $winnerId === (int) Auth::id();
    $isLeadingUser = !$isEnded && $highestBid && Auth::check() && (int) $highestBid->user_id === (int) Auth::id();

    $openBid = $gem->openBidAmount();
    $increments = $gem->incrementsList();
    $minInc = $gem->minIncrement();
    $minBid = $gem->minNextBid();

    $quickBids = [];
    if (!$hasBids) {
        $quickBids[] = ['label' => 'OPEN BID', 'amount' => $minBid];
    }
    foreach ($increments as $inc) {
        $quickBids[] = [
            'label' => '+' . number_format($inc / 1000, 0, ',', '.') . 'RB',
            'amount' => ($hasBids ? (int) $gem->current_bid : $minBid) + $inc,
        ];
    }

    $canBuyNow = !$isEnded && $gem->buy_now_price && (int) $gem->buy_now_price > (int) $gem->current_bid;
    $allImages = $gem->allMediaImages();
    $treatmentLabel = $gem->treatmentLabel();
    $dimensions = $gem->displayDimensions();

    $videoUrl = $gem->video_url;
    $isYoutube = false;
    $youtubeEmbed = '';
    if ($videoUrl && (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be'))) {
        $isYoutube = true;
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|youtube\.com/shorts/)([^"&?/ ]{11})%i', $videoUrl, $matches);
        $ytId = $matches[1] ?? '';
        if ($ytId) {
            $youtubeEmbed = "https://www.youtube.com/embed/{$ytId}?autoplay=1&mute=1&loop=1&playlist={$ytId}";
        }
    }

    $liveSig = $gem->bids->count() . '-' . (int) $gem->current_bid . '-' . ($isEnded ? '1' : '0') . '-' . ($isLeadingUser ? '1' : '0') . '-' . $gem->end_time->timestamp;
@endphp

<div class="container mx-auto px-4 py-5 lg:py-8">

    <!-- Breadcrumb -->
    <nav class="hidden lg:flex text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-6 flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-sultan-emerald transition">BERANDA</a>
        <span>&rsaquo;</span>
        <a href="{{ route('gems.index') }}" class="hover:text-sultan-emerald transition">KATALOG</a>
        <span>&rsaquo;</span>
        <span class="text-sultan-emerald-deep font-extrabold truncate max-w-xs sm:max-w-md">{{ $gem->title }}</span>
    </nav>

    <div class="flex flex-col lg:grid lg:grid-cols-2 gap-5 lg:gap-12">

        <!-- KOLOM KIRI: MEDIA & SPESIFIKASI -->
        <div class="contents lg:block gsap-reveal">
            <div class="order-1 lg:order-none">
                <div class="border border-sultan-gold/50 rounded-3xl overflow-hidden bg-white relative group shadow-md aspect-square flex items-center justify-center p-4">

                    <div id="main_image_container" class="w-full h-full flex items-center justify-center cursor-zoom-in" onclick="openLightbox()">
                        <img id="main_preview_image" src="{{ $gem->image_url }}" alt="{{ $gem->title }}"
                             onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                             class="w-full h-full object-cover rounded-2xl group-hover:scale-[1.03] transition duration-500">
                    </div>

                    @if($videoUrl)
                    <div id="main_video_container" class="w-full h-full hidden rounded-2xl overflow-hidden bg-black items-center justify-center">
                        @if($isYoutube && $youtubeEmbed)
                            <iframe id="main_youtube_iframe" src="" data-src="{{ $youtubeEmbed }}" class="w-full h-full rounded-2xl" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        @else
                            <video id="main_html5_video" src="{{ $videoUrl }}" controls loop class="w-full h-full object-cover rounded-2xl"></video>
                        @endif
                    </div>
                    @endif

                    <div class="absolute top-6 left-6 bg-sultan-emerald text-sultan-cream border border-sultan-gold/60 px-3 py-1.5 rounded-full text-[10px] font-extrabold tracking-widest uppercase shadow pointer-events-none flex items-center gap-1.5">
                        @if($isEnded)
                            <span>LELANG SELESAI</span>
                        @else
                            <span class="w-1.5 h-1.5 rounded-full bg-sultan-gold animate-pulse"></span>
                            <span>CURATED LOT</span>
                        @endif
                    </div>

                    <div class="absolute bottom-6 left-6 bg-sultan-emerald-deep/90 backdrop-blur-sm border border-sultan-gold/50 text-sultan-gold text-xs font-extrabold px-4 py-2 rounded-xl shadow-lg pointer-events-none flex items-center gap-2">
                        <i class="fa fa-clock"></i>
                        @if($isEnded)
                            <span>WAKTU BERAKHIR</span>
                        @else
                            <span id="live_countdown_span" data-countdown="{{ $gem->end_time->toIso8601String() }}" data-reload-on-end="true" data-ended-text="WAKTU HABIS">Menghitung...</span>
                        @endif
                    </div>
                </div>

                <!-- Thumbnails -->
                <div class="mt-4 flex flex-wrap gap-3 items-center">
                    @foreach($allImages as $index => $imgUrl)
                        <button type="button"
                                data-url="{{ $imgUrl }}"
                                onclick="switchMedia('image', this.dataset.url, this)"
                                class="media-thumb-btn w-16 h-16 md:w-20 md:h-20 rounded-xl overflow-hidden border-2 {{ $index === 0 ? 'border-sultan-emerald ring-2 ring-sultan-emerald/40' : 'border-zinc-200 hover:border-sultan-gold' }} bg-white flex-shrink-0 transition shadow-sm">
                            <img src="{{ $imgUrl }}" alt="Thumb {{ $index + 1 }}"
                                 onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                                 class="w-full h-full object-cover">
                        </button>
                    @endforeach

                    @if($videoUrl)
                        <button type="button"
                                onclick="switchMedia('video', '', this)"
                                class="media-thumb-btn w-16 h-16 md:w-20 md:h-20 rounded-xl overflow-hidden border-2 border-zinc-200 hover:border-sultan-gold bg-sultan-emerald-deep text-sultan-gold flex-shrink-0 flex flex-col items-center justify-center transition shadow-sm group">
                            <i class="fa fa-play text-sm group-hover:scale-110 transition"></i>
                            <span class="text-[8px] font-extrabold tracking-widest uppercase mt-1">VIDEO 360&deg;</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Spesifikasi (di mobile muncul khusus di tab "Spesifikasi") -->
            <div data-mobile-panel="spek" class="order-7 hidden lg:block lg:mt-6 border border-sultan-gold/40 rounded-3xl p-5 lg:p-6 bg-white text-xs divide-y divide-zinc-100 shadow-sm">
                <h2 class="font-serif font-black text-sm uppercase tracking-wider text-sultan-emerald-deep pb-3">
                    Spesifikasi &amp; Keaslian
                </h2>
                <div class="flex justify-between py-2.5">
                    <span class="text-zinc-500 font-bold uppercase">Bentuk Barang</span>
                    <span class="font-extrabold text-sultan-emerald-deep uppercase">{{ $gem->item_type === 'ring' ? 'Ring + Stone' : 'Loose Stone' }}</span>
                </div>
                <div class="flex justify-between py-2.5">
                    <span class="text-zinc-500 font-bold uppercase">Treatment</span>
                    <span class="font-extrabold text-sultan-emerald uppercase">{{ $treatmentLabel }}</span>
                </div>
                @if($gem->item_type === 'ring')
                    @if($gem->silver_purity)
                    <div class="flex justify-between py-2.5">
                        <span class="text-zinc-500 font-bold uppercase">Kadar Silver</span>
                        <span class="font-extrabold text-sultan-emerald-deep uppercase">Silver {{ $gem->silver_purity }}</span>
                    </div>
                    @endif
                    @if($gem->side_stone)
                    <div class="flex justify-between py-2.5">
                        <span class="text-zinc-500 font-bold uppercase">Batu Pendamping</span>
                        <span class="font-extrabold text-sultan-emerald-deep uppercase">{{ ucfirst($gem->side_stone) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between py-2.5">
                        <span class="text-zinc-500 font-bold uppercase">Layanan Resize</span>
                        <span class="font-extrabold {{ $gem->is_free_resize ? 'text-sultan-emerald' : 'text-zinc-500' }} uppercase">
                            {{ $gem->is_free_resize ? 'Gratis Resize' : 'Standar' }}
                        </span>
                    </div>
                @endif
                <div class="flex justify-between py-2.5">
                    <span class="text-zinc-500 font-bold uppercase">Berat Karat</span>
                    <span class="font-extrabold text-sultan-emerald-deep">{{ $gem->carat }} CT</span>
                </div>
                @if($dimensions)
                <div class="flex justify-between py-2.5">
                    <span class="text-zinc-500 font-bold uppercase">Dimensi Ukuran</span>
                    <span class="font-extrabold text-sultan-emerald-deep">{{ $dimensions }}</span>
                </div>
                @endif
                @if($gem->origin)
                <div class="flex justify-between py-2.5">
                    <span class="text-zinc-500 font-bold uppercase">Asal (Origin)</span>
                    <span class="font-extrabold text-sultan-emerald-deep">{{ $gem->origin }}</span>
                </div>
                @endif
                <div class="flex justify-between py-2.5">
                    <span class="text-zinc-500 font-bold uppercase">Memo Laboratorium</span>
                    <span class="font-extrabold text-sultan-emerald">{{ $gem->certificate ?: '100% Garansi Memo Lab' }}</span>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: KONSOL BID -->
        <div class="contents lg:block gsap-reveal">
            <div class="order-2 lg:order-none">
                <span class="inline-block bg-sultan-emerald-tint text-sultan-emerald text-[10px] font-extrabold tracking-widest uppercase px-3 py-1 rounded-full mb-1.5 lg:mb-2">
                    {{ $gem->category ? $gem->category->name : 'PERMATA' }}
                </span>
                <h1 class="font-serif text-xl sm:text-2xl md:text-3xl font-black text-sultan-emerald-deep uppercase leading-tight mb-1 lg:mb-3">
                    {{ $gem->title }}
                </h1>
            </div>

            <p data-mobile-panel="spek" class="order-6 hidden lg:block text-sm text-zinc-600 leading-relaxed lg:mb-6 bg-white lg:bg-transparent border lg:border-0 border-sultan-gold/40 rounded-2xl p-4 lg:p-0">{{ $gem->description }}</p>

            <!-- Price Box (Emerald Luxury) — Live Updated -->
            <div id="live_price_box"
                 data-bid-sig="{{ $liveSig }}"
                 data-ended="{{ $isEnded ? '1' : '0' }}"
                 data-end-iso="{{ $gem->end_time->toIso8601String() }}"
                 class="order-3 lg:order-none bg-emerald-luxury text-sultan-cream rounded-3xl p-5 lg:p-6 lg:mb-6 shadow-xl border border-sultan-gold/60 transition-all duration-300">
                <div class="flex justify-between items-start gap-4 mb-3 lg:mb-4">
                    <div>
                        <span class="text-[10px] text-sultan-gold uppercase tracking-widest block font-extrabold">
                            @if($isEnded)
                                HARGA AKHIR
                            @elseif($hasBids)
                                CURRENT HIGH BID
                            @else
                                OPEN BID
                            @endif
                        </span>
                        <span class="text-2xl sm:text-3xl md:text-4xl font-black text-white block mt-1">
                            Rp {{ number_format($gem->current_bid, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-sultan-gold uppercase tracking-widest block font-extrabold">STATUS</span>
                        @if($isEnded)
                            <span class="inline-flex items-center gap-1.5 mt-1 bg-sultan-ruby/90 text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase">
                                DITUTUP
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 mt-1 bg-sultan-emerald-deep border border-sultan-gold/50 text-sultan-gold text-[10px] font-extrabold px-3 py-1 rounded-full uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                LIVE
                            </span>
                        @endif
                    </div>
                </div>

                @if($isLeadingUser)
                    <div class="mb-3 bg-sultan-gold text-sultan-emerald-deep text-xs font-extrabold px-3.5 py-2 rounded-xl flex items-center gap-2">
                        <i class="fa fa-crown"></i>
                        <span>Anda saat ini menjadi penawar tertinggi pada koleksi ini!</span>
                    </div>
                @elseif(!$isEnded && $highestBid)
                    <div class="mb-3 bg-sultan-emerald-deep/60 border border-sultan-gold/30 text-sultan-cream text-xs px-3.5 py-2 rounded-xl flex items-center justify-between gap-2">
                        <span class="truncate">Tertinggi: <strong class="text-sultan-gold uppercase">{{ $highestBid->user ? $highestBid->user->nameFor(auth()->user()) : 'Penawar' }}</strong></span>
                        <span class="text-[10px] text-sultan-cream/70 shrink-0">{{ $highestBid->created_at->diffForHumans() }}</span>
                    </div>
                @endif

                <div class="text-[11px] text-sultan-cream/85 pt-3 border-t border-sultan-gold/25 flex flex-wrap justify-between gap-x-4 gap-y-1.5 uppercase font-bold tracking-wider">
                    <span>OPEN BID: Rp {{ number_format($openBid, 0, ',', '.') }}</span>
                    <span>KELIPATAN: {{ implode(' / ', array_map(fn ($i) => number_format($i / 1000, 0, ',', '.') . 'RB', $increments)) }}</span>
                    @if($gem->buy_now_price)
                        <span class="text-sultan-gold">BUY NOW: Rp {{ number_format($gem->buy_now_price, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>

            <!-- Tab Cepat Mobile (Penawaran | Riwayat | Spesifikasi terpisah rapi) -->
            <div class="order-4 lg:hidden grid grid-cols-3 gap-1.5 bg-white border border-sultan-gold/40 p-1.5 rounded-2xl shadow-sm" role="tablist" aria-label="Navigasi detail lelang">
                <button type="button" data-mobile-tab="bid"
                        class="mobile-tab-btn tap-ripple-host py-2.5 px-2 rounded-xl text-xs font-extrabold uppercase tracking-wide bg-sultan-emerald text-sultan-cream transition">
                    Penawaran
                </button>
                <button type="button" data-mobile-tab="riwayat"
                        class="mobile-tab-btn tap-ripple-host py-2.5 px-2 rounded-xl text-xs font-extrabold uppercase tracking-wide text-sultan-emerald-deep hover:bg-sultan-emerald-tint transition flex items-center justify-center gap-1">
                    <span>Riwayat</span>
                    <span id="live_tab_bid_count" class="px-1.5 py-0.5 rounded-full text-[10px] bg-sultan-emerald-tint text-sultan-emerald">{{ $gem->bids->count() }}</span>
                </button>
                <button type="button" data-mobile-tab="spek"
                        class="mobile-tab-btn tap-ripple-host py-2.5 px-2 rounded-xl text-xs font-extrabold uppercase tracking-wide text-sultan-emerald-deep hover:bg-sultan-emerald-tint transition">
                    Spesifikasi
                </button>
            </div>

            <!-- PANEL PENAWARAN (khusus tab Penawaran di mobile) -->
            <div data-mobile-panel="bid" class="order-5 lg:block lg:order-none">
                <!-- LELANG SELESAI -->
                @if($isEnded)
                    <div class="bg-white border-2 border-sultan-gold rounded-3xl p-6 mb-4 lg:mb-6 text-center shadow-sm">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-sultan-emerald-tint text-sultan-emerald flex items-center justify-center text-xl">
                            <i class="fa fa-trophy text-sultan-gold"></i>
                        </div>
                        <h3 class="font-serif font-black text-base uppercase tracking-widest text-sultan-emerald-deep">Lelang Telah Selesai</h3>

                        @if($highestBid)
                            <p class="text-xs text-zinc-600 mt-2">
                                Pemenang: <strong class="text-sultan-emerald-deep uppercase">{{ $highestBid->user ? $highestBid->user->nameFor(auth()->user()) : 'Penawar' }}</strong><br>
                                Nominal Akhir: <strong class="text-sultan-emerald text-sm">Rp {{ number_format($highestBid->bid_amount, 0, ',', '.') }}</strong>
                            </p>

                            @if($isWinner)
                                @php
                                    $waText = "Halo Admin Nature Eden, saya pemenang lelang batu {$gem->name} "
                                            . "dengan nominal akhir Rp " . number_format($highestBid->bid_amount, 0, ',', '.')
                                            . ". Saya ingin klaim.";
                                   $waClaimUrl = 'https://wa.me/' . (\App\Models\SiteSetting::contact()['whatsapp'] ?? config('contact.whatsapp', '6281212823970'))
                                            . '?text=' . rawurlencode($waText);
                                @endphp

                                <div class="mt-5 rounded-2xl bg-sultan-emerald-tint border border-sultan-gold/60 p-4">
                                    <p class="text-xs font-black uppercase tracking-widest text-sultan-emerald-deep mb-1">
                                        Selamat, Anda pemenangnya!
                                    </p>
                                    <p class="text-xs text-zinc-600 mb-3">
                                        Hubungi Admin untuk klaim.
                                    </p>
                                    <a href="{{ $waClaimUrl }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center justify-center gap-2 w-full h-11 rounded-full bg-sultan-emerald text-sultan-cream text-xs font-bold uppercase tracking-widest hover:bg-sultan-emerald-deep transition">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6L3 21z"/>
                                            <path d="M9 9.5c.3 2 2.5 4.2 4.5 4.5l1.2-1.2-2-1-.8.8c-.8-.4-1.6-1.2-2-2l.8-.8-1-2L9 9.5z"/>
                                        </svg>
                                        Klaim lewat WhatsApp
                                    </a>
                                </div>
                            @endif

                            {{-- TOMBOL ADMIN: hubungi pemenang --}}
                            @if(auth()->check() && auth()->user()->isAdmin())
                                @if($highestBid->user?->whatsapp_link)
                                    <a href="{{ $highestBid->user->whatsapp_link }}?text={{ rawurlencode('Halo ' . $highestBid->user->name . ', selamat! Anda memenangkan lelang ' . $gem->title . ' dengan nominal Rp ' . number_format($highestBid->bid_amount, 0, ',', '.') . '. Kami dari Nature Eden ingin mengonfirmasi pembayaran dan pengiriman.') }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="motion-btn inline-flex items-center gap-2 mt-4 bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-[11px] tracking-widest uppercase px-5 py-2.5 rounded-full transition shadow-md">
                                        <i class="fa-brands fa-whatsapp"></i> Hubungi Pemenang
                                    </a>
                                @else
                                    <p class="text-[10px] text-zinc-500 mt-3">Pemenang belum mengisi nomor WhatsApp.</p>
                                @endif
                            @endif
                        @else
                            <p class="text-xs text-zinc-400 mt-1">Lelang berakhir tanpa penawaran yang diajukan.</p>
                        @endif
                    </div>

                <!-- LELANG AKTIF -->
                @else
                    @auth
                        <form action="{{ route('gems.bid', $gem->id) }}" method="POST"
                              data-confirm="Ajukan penawaran BID sekarang?"
                              data-bid-confirm="true"
                              data-confirm-title="Konfirmasi Penawaran BID"
                              data-confirm-yes="Ya, Ajukan BID"
                              class="bg-white border-2 border-sultan-emerald/35 rounded-3xl p-5 lg:p-6 mb-4 shadow-sm">
                            @csrf
                            <div class="flex justify-between items-center mb-4 border-b border-zinc-100 pb-3">
                                <h3 class="font-serif font-black text-sm uppercase tracking-wider text-sultan-emerald-deep">Ajukan Bid Anda</h3>
                                <span class="text-xs text-zinc-500">Penawar: <strong class="text-sultan-emerald">{{ Auth::user()->name }}</strong></span>
                            </div>

                            <div class="mb-3">
                                <div class="flex justify-between items-center mb-1.5">
                                    <label for="bid_input" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep">Nominal BID (IDR):</label>
                                    <span id="bid_formatted_preview" class="text-xs font-extrabold text-sultan-emerald">
                                        Rp {{ number_format($minBid, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="relative">
                                    <span class="absolute left-4 top-3.5 font-extrabold text-sultan-emerald text-sm">Rp</span>
                                    <input type="number"
                                           id="bid_input"
                                           name="bid_amount"
                                           step="1000"
                                           min="{{ $minBid }}"
                                           value="{{ old('bid_amount', $minBid) }}"
                                           required
                                           class="w-full border border-zinc-300 rounded-xl pl-12 pr-4 py-3 text-base font-extrabold text-sultan-emerald-deep focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                                </div>
                                <span id="live_bid_hint" class="text-[11px] text-zinc-500 block mt-1.5">
                                    {{ $hasBids ? 'Minimal Rp ' . number_format($minBid, 0, ',', '.') . ' (kenaikan minimal Rp ' . number_format($minInc, 0, ',', '.') . ')' : 'Bid pertama minimal sebesar Open Bid Rp ' . number_format($minBid, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Quick Bid Buttons -->
                            <div id="live_quick_bids" class="flex flex-wrap gap-2 mb-4">
                                @foreach($quickBids as $q)
                                    <button type="button" data-amount="{{ $q['amount'] }}" onclick="setBid(this.dataset.amount, this)"
                                            class="quick-bid-btn motion-btn flex-1 min-w-[90px] bg-sultan-emerald-tint hover:bg-sultan-emerald hover:text-sultan-cream text-sultan-emerald-deep py-2.5 rounded-xl text-xs font-extrabold border border-sultan-emerald/25 transition">
                                        {{ $q['label'] }}
                                    </button>
                                @endforeach
                            </div>

                            <button type="submit" class="motion-btn w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-[0.2em] uppercase py-4 rounded-xl transition shadow-md">
                                AJUKAN BID SEKARANG &rarr;
                            </button>
                        </form>

                        @if($canBuyNow)
                            <form id="live_buynow_box" action="{{ route('gems.buynow', $gem->id) }}" method="POST"
                                  data-confirm="Beli langsung koleksi ini seharga Rp {{ number_format($gem->buy_now_price, 0, ',', '.') }}? Lelang akan langsung ditutup dan Anda menjadi pemenang."
                                  data-confirm-title="Konfirmasi Buy Now"
                                  data-confirm-yes="Ya, Beli Sekarang"
                                  class="mb-4 lg:mb-6">
                                @csrf
                                <button type="submit" class="motion-btn w-full bg-sultan-gold hover:bg-sultan-emerald-deep text-sultan-emerald-deep hover:text-sultan-gold border-2 border-sultan-gold font-extrabold text-xs tracking-[0.2em] uppercase py-3.5 rounded-xl transition shadow-sm">
                                    <i class="fa fa-bolt mr-1.5"></i> BUY NOW &bull; Rp {{ number_format($gem->buy_now_price, 0, ',', '.') }}
                                </button>
                            </form>
                        @endif
                    @else
                        <div class="bg-white border border-sultan-gold/50 rounded-3xl p-6 mb-4 lg:mb-6 text-center shadow-sm">
                            <div class="w-12 h-12 mx-auto rounded-full bg-sultan-emerald-tint text-sultan-emerald flex items-center justify-center text-lg mb-2">
                                <i class="fa fa-lock"></i>
                            </div>
                            <h3 class="font-serif font-black text-base text-sultan-emerald-deep uppercase tracking-wider">Masuk Untuk Mengajukan Bid</h3>
                            <p class="text-xs text-zinc-500 mt-1 max-w-sm mx-auto">
                                Masuk atau buat akun dalam hitungan detik untuk mengikuti lelang secara transparan.
                            </p>
                            <div class="mt-5 flex justify-center gap-3">
                                <a href="{{ route('login') }}" class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-wider uppercase px-6 py-3 rounded-xl transition shadow">
                                    MASUK AKUN
                                </a>
                                <a href="{{ route('register') }}" class="motion-btn border border-sultan-emerald text-sultan-emerald hover:bg-sultan-emerald-tint font-extrabold text-xs tracking-wider uppercase px-6 py-3 rounded-xl transition">
                                    DAFTAR BARU
                                </a>
                            </div>
                        </div>
                    @endauth
                @endif
            </div>

            <!-- Riwayat BID (khusus tab Riwayat di mobile, selalu tampil di desktop) -->
            <div id="live_bid_history" data-mobile-panel="riwayat" class="order-5 hidden lg:block lg:order-none bg-white border border-sultan-gold/40 rounded-3xl p-5 shadow-sm transition-all duration-300">
                <div class="flex justify-between items-center mb-3 gap-2">
                    <h4 class="font-serif font-black text-sm text-sultan-emerald-deep uppercase tracking-wider flex items-center gap-2">
                        <span>Riwayat Penawaran ({{ $gem->bids->count() }})</span>
                        @unless($isEnded)
                            <span class="inline-flex items-center gap-1 text-[9px] font-extrabold bg-sultan-emerald-tint text-sultan-emerald px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-sultan-emerald animate-pulse"></span> LIVE
                            </span>
                        @endunless
                    </h4>
                    <span class="text-[10px] font-bold text-zinc-400 uppercase">Terurut Tertinggi</span>
                </div>
                <div class="max-h-72 lg:max-h-56 overflow-y-auto sultan-scroll border border-zinc-100 rounded-2xl divide-y divide-zinc-100 text-xs">
                    @forelse($sortedBids as $idx => $bid)
                        <div class="p-3.5 flex justify-between items-center {{ $loop->first ? 'bg-sultan-emerald-tint/50' : 'bg-white' }}">
                            <div class="flex items-center gap-2.5">
                                @if($loop->first)
                                    <span class="w-6 h-6 rounded-full bg-sultan-gold text-sultan-emerald-deep flex items-center justify-center text-[10px]">
                                        <i class="fa fa-crown"></i>
                                    </span>
                                @endif
                                <div>
                                    <span class="font-extrabold text-sultan-emerald-deep uppercase">{{ $bid->user ? $bid->user->nameFor(auth()->user()): 'Penawar' }}</span>
                                    <span class="text-[10px] text-zinc-400 block">{{ $bid->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <span class="font-extrabold {{ $loop->first ? 'text-sultan-emerald text-sm' : 'text-sultan-ring' }}">
                                Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <div class="p-6 text-center text-zinc-400 text-xs">Belum ada penawaran. Jadilah penawar pertama!</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Lightbox Zoom Modal -->
<div id="gemLightbox" class="fixed inset-0 z-[100] hidden bg-black/90 backdrop-blur-sm items-center justify-center p-4" onclick="closeLightbox()">
    <button type="button" onclick="closeLightbox()" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/15 text-white hover:bg-sultan-gold hover:text-sultan-emerald-deep flex items-center justify-center transition">
        <i class="fa fa-times"></i>
    </button>
    <img id="lightboxImg" src="" alt="{{ $gem->title }}" class="max-w-full max-h-[88vh] rounded-2xl shadow-2xl object-contain" onclick="event.stopPropagation()">
</div>

@push('scripts')
<script>
    function switchMedia(type, url, btnElement) {
        const imageBox = document.getElementById('main_image_container');
        const videoBox = document.getElementById('main_video_container');
        const mainImg = document.getElementById('main_preview_image');

        document.querySelectorAll('.media-thumb-btn').forEach(btn => {
            btn.classList.remove('border-sultan-emerald', 'ring-2', 'ring-sultan-emerald/40');
            btn.classList.add('border-zinc-200');
        });
        btnElement.classList.remove('border-zinc-200');
        btnElement.classList.add('border-sultan-emerald', 'ring-2', 'ring-sultan-emerald/40');

        if (type === 'image') {
            mainImg.src = url;
            imageBox.classList.remove('hidden');
            if (videoBox) {
                videoBox.classList.add('hidden');
                videoBox.classList.remove('flex');
                const vid = document.getElementById('main_html5_video');
                if (vid) vid.pause();
            }
        } else if (type === 'video') {
            imageBox.classList.add('hidden');
            if (videoBox) {
                videoBox.classList.remove('hidden');
                videoBox.classList.add('flex');
                const iframe = document.getElementById('main_youtube_iframe');
                if (iframe && !iframe.src) {
                    iframe.src = iframe.getAttribute('data-src');
                }
                const vid = document.getElementById('main_html5_video');
                if (vid) vid.play();
            }
        }
    }

    function openLightbox() {
        const mainImg = document.getElementById('main_preview_image');
        const box = document.getElementById('gemLightbox');
        const lbImg = document.getElementById('lightboxImg');
        if (!mainImg || !box || !lbImg) return;
        lbImg.src = mainImg.src;
        box.classList.remove('hidden');
        box.classList.add('flex');
    }

    function closeLightbox() {
        const box = document.getElementById('gemLightbox');
        if (!box) return;
        box.classList.add('hidden');
        box.classList.remove('flex');
    }

    const bidInput = document.getElementById('bid_input');
    const bidPreview = document.getElementById('bid_formatted_preview');

    function updateBidPreview() {
        if (!bidInput || !bidPreview) return;
        const val = parseInt(bidInput.value || '0', 10);
        bidPreview.textContent = val > 0 ? 'Rp ' + val.toLocaleString('id-ID') : 'Rp 0';
    }

    if (bidInput) {
        bidInput.addEventListener('input', updateBidPreview);
    }

    window.setBid = function (amount, btnEl) {
        if (!bidInput) return;
        bidInput.value = amount;
        updateBidPreview();

        document.querySelectorAll('.quick-bid-btn').forEach(b => {
            b.classList.remove('bg-sultan-emerald', 'text-sultan-cream');
            b.classList.add('bg-sultan-emerald-tint', 'text-sultan-emerald-deep');
        });
        if (btnEl) {
            btnEl.classList.remove('bg-sultan-emerald-tint', 'text-sultan-emerald-deep');
            btnEl.classList.add('bg-sultan-emerald', 'text-sultan-cream');
        }
        if (window.Motion) {
            window.Motion.animate(bidInput, { scale: [1, 1.02, 1] }, { duration: 0.25 });
        }
    };

    // ===== Mobile Tab Switcher (khusus < 1024px) =====
    (function () {
        const tabBtns = document.querySelectorAll('[data-mobile-tab]');
        const panels = document.querySelectorAll('[data-mobile-panel]');
        if (!tabBtns.length || !panels.length) return;

        function setMobileTab(target) {
            tabBtns.forEach((btn) => {
                const active = btn.dataset.mobileTab === target;
                btn.classList.toggle('bg-sultan-emerald', active);
                btn.classList.toggle('text-sultan-cream', active);
                btn.classList.toggle('text-sultan-emerald-deep', !active);
            });

            panels.forEach((panel) => {
                const list = (panel.dataset.mobilePanel || '').split(/\s+/);
                const visible = list.includes(target);
                panel.classList.toggle('hidden', !visible);
            });
        }

        tabBtns.forEach((btn) => {
            btn.addEventListener('click', () => setMobileTab(btn.dataset.mobileTab));
        });
    })();

    // ===== Real-Time Live Bid Polling (tanpa perlu refresh halaman) =====
    (function () {
        const priceBox = document.getElementById('live_price_box');
        const historyBox = document.getElementById('live_bid_history');
        if (!priceBox || !historyBox) return;
        if (priceBox.dataset.ended === '1') return;

        let busy = false;
        let timer = null;

        function flashElement(el) {
            el.classList.add('ring-2', 'ring-sultan-gold');
            setTimeout(() => el.classList.remove('ring-2', 'ring-sultan-gold'), 1200);
        }

        async function syncLiveBids() {
            if (busy || document.hidden) return;
            busy = true;
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('_live', String(Date.now()));
                const res = await fetch(url.toString(), {
                    credentials: 'same-origin',
                    cache: 'no-store'
                });
                if (!res.ok) return;

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextPrice = doc.getElementById('live_price_box');
                if (!nextPrice) return;

                if (nextPrice.dataset.ended === '1' && priceBox.dataset.ended !== '1') {
                    window.location.reload();
                    return;
                }

                const prevSig = priceBox.dataset.bidSig;
                const nextSig = nextPrice.dataset.bidSig;
                if (nextSig && nextSig !== prevSig) {
                    priceBox.innerHTML = nextPrice.innerHTML;
                    priceBox.dataset.bidSig = nextSig;
                    priceBox.dataset.ended = nextPrice.dataset.ended;
                    flashElement(priceBox);

                    // Update waktu selesai jika lelang diperpanjang admin
                    const curCd = document.getElementById('live_countdown_span');
                    if (curCd && nextPrice.dataset.endIso) {
                        curCd.dataset.countdown = nextPrice.dataset.endIso;
                    }

                    const nextHistory = doc.getElementById('live_bid_history');
                    if (nextHistory) {
                        historyBox.innerHTML = nextHistory.innerHTML;
                        flashElement(historyBox);
                    }

                    const curTabCount = document.getElementById('live_tab_bid_count');
                    const nextTabCount = doc.getElementById('live_tab_bid_count');
                    if (curTabCount && nextTabCount) {
                        curTabCount.textContent = nextTabCount.textContent;
                    }

                    const curQuick = document.getElementById('live_quick_bids');
                    const nextQuick = doc.getElementById('live_quick_bids');
                    if (curQuick && nextQuick) {
                        curQuick.innerHTML = nextQuick.innerHTML;
                    }

                    const curHint = document.getElementById('live_bid_hint');
                    const nextHint = doc.getElementById('live_bid_hint');
                    if (curHint && nextHint) {
                        curHint.textContent = nextHint.textContent;
                    }

                    const nextInput = doc.getElementById('bid_input');
                    if (bidInput && nextInput) {
                        const newMin = parseInt(nextInput.min || '0', 10);
                        bidInput.min = nextInput.min;
                        const curVal = parseInt(bidInput.value || '0', 10);
                        if (document.activeElement !== bidInput && curVal < newMin) {
                            bidInput.value = newMin;
                            updateBidPreview();
                        }
                    }

                    const curBuyNow = document.getElementById('live_buynow_box');
                    const nextBuyNow = doc.getElementById('live_buynow_box');
                    if (curBuyNow && !nextBuyNow) {
                        curBuyNow.classList.add('hidden');
                    }
                }
            } catch (e) {
                // Abaikan gangguan jaringan sementara, coba lagi di siklus berikutnya
            } finally {
                busy = false;
            }
        }

        timer = setInterval(syncLiveBids, 3000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) syncLiveBids();
        });
        window.addEventListener('pagehide', () => clearInterval(timer));
    })();
</script>
@endpush
@endsection