@extends('layouts.app')

@push('styles')
<style>
    @keyframes etalaseTap {
        0% { transform: translateY(-4px) scale(1); }
        45% { transform: translateY(-6px) scale(1.015); }
        100% { transform: translateY(-4px) scale(1); }
    }

    #cara-lelang .showcase-step.is-tapped {
        animation: etalaseTap 0.35s ease-out;
    }
</style>
@endpush

@section('content')

<!-- ============================================================ -->
<!-- HERO SLIDER FULL-WIDTH -->
<!-- ============================================================ -->
<section class="hero-slider" id="heroSlider" aria-label="Banner utama">
    <div class="hero-track" id="heroTrack">
               @foreach($slides as $s)
            <div class="hero-slide hero-tone-{{ $s['tone'] }}"
                 @if($s['has_image']) style="background-image: linear-gradient(95deg, rgba(7,46,27,.88) 0%, rgba(11,68,41,.55) 55%, rgba(7,46,27,.2) 100%), url('{{ asset($s['image']) }}');" @endif>
                <div class="container mx-auto px-6 h-full flex items-center">
                    <div class="max-w-xl">
                        <span class="hero-animate inline-flex items-center gap-2 bg-sultan-emerald-deep/70 border border-sultan-gold/50 text-sultan-gold text-[10px] md:text-xs font-extrabold tracking-[0.28em] uppercase px-3.5 py-1.5 rounded-full mb-5 backdrop-blur-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-sultan-gold"></span>
                            {{ $s['label'] }}
                        </span>
                        <h1 class="hero-animate font-serif text-4xl md:text-6xl font-black text-sultan-cream leading-tight mb-4 drop-shadow-sm">
                            {{ $s['title'] }}
                        </h1>
                        <p class="hero-animate text-sm md:text-base text-sultan-cream/90 leading-relaxed mb-8 max-w-lg">
                            {{ $s['subtitle'] }}
                        </p>
                        <div class="hero-animate flex flex-wrap items-center gap-3">
                            <a href="{{ $s['url'] }}"
                               class="motion-btn inline-flex items-center gap-2 bg-sultan-gold hover:bg-sultan-cream text-sultan-emerald-deep font-extrabold text-xs uppercase tracking-[0.2em] px-8 py-4 rounded-xl transition shadow-xl">
                                <span>{{ $s['cta'] }}</span>
                                <i class="fa fa-arrow-right text-[11px]"></i>
                            </a>
                            <a href="#cara-lelang"
                               class="motion-btn inline-flex items-center gap-2 border border-sultan-cream/40 hover:border-sultan-gold text-sultan-cream hover:text-sultan-gold font-bold text-xs uppercase tracking-widest px-6 py-4 rounded-xl transition backdrop-blur-sm">
                                Cara Ikut Lelang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" class="hero-arrow hero-prev" id="heroPrev" aria-label="Slide sebelumnya">&#10094;</button>
    <button type="button" class="hero-arrow hero-next" id="heroNext" aria-label="Slide berikutnya">&#10095;</button>

    <div class="hero-dots" id="heroDots">
        @foreach($slides as $i => $s)
            <button type="button" class="hero-dot {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
        @endforeach
    </div>
</section>

<div class="container mx-auto px-4 py-12">

    @php
        $zamrudCat = $categories->first(fn ($c) => preg_match('/zamrud|emerald/i', $c->slug . ' ' . $c->name));
        $zamrudUrl = $zamrudCat
            ? route('gems.index', ['category' => $zamrudCat->slug])
            : route('gems.index');

        $homeLiveSig = $totalGems . '|' . $liveAuctions->map(fn ($g) => $g->id . ':' . (int) $g->current_bid . ':' . $g->bids->count() . ':' . ($g->isEnded() ? '1' : '0') . ':' . optional($g->end_time)->timestamp . ':' . optional($g->updated_at)->timestamp)->implode('|');
    @endphp

    <!-- CARA MUDAH IKUT LELANG (3 LANGKAH - OPSI 2 COMPACT & ANIMATED) -->
    <section id="cara-lelang" class="gsap-reveal mb-12 relative bg-gradient-to-br from-[#faf9f6] via-white to-[#f4f1ea] border border-sultan-gold/40 rounded-3xl p-5 md:p-6 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-5">
            <!-- Langkah 01 -->
            <div class="showcase-step group relative flex items-start gap-3.5 p-4 rounded-2xl bg-white/85 hover:bg-white border border-stone-200/80 hover:border-sultan-gold/70 shadow-2xs hover:shadow-[0_12px_28px_-10px_rgba(20,54,42,0.14)] transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="step-num flex-shrink-0 pt-0.5 select-none">
                    <span class="font-serif italic text-xl leading-none text-amber-700/75 group-hover:text-sultan-emerald transition-colors duration-300">01</span>
                </div>

                <div class="step-icon flex-shrink-0 w-9 h-9 rounded-xl bg-[#f7f4ed] group-hover:bg-sultan-emerald/10 border border-sultan-gold/25 flex items-center justify-center text-[#7c6f5b] group-hover:text-sultan-emerald transition-all duration-300 group-hover:scale-105">
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                        <path d="M12 8.5 14.5 12 12 15.5 9.5 12 12 8.5Z" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <h3 class="font-extrabold text-xs uppercase tracking-wider text-sultan-emerald-deep group-hover:text-emerald-950 transition-colors">
                        Pilih Batu &amp; Cek Memo
                    </h3>
                    <p class="text-xs text-zinc-500 group-hover:text-zinc-600 mt-1 leading-relaxed transition-colors">
                        Lihat foto detail, video 360&deg;, kadar treatment, serta sertifikat memo lab secara transparan.
                    </p>
                </div>
            </div>

            <!-- Langkah 02 -->
            <div class="showcase-step group relative flex items-start gap-3.5 p-4 rounded-2xl bg-white/85 hover:bg-white border border-stone-200/80 hover:border-sultan-gold/70 shadow-2xs hover:shadow-[0_12px_28px_-10px_rgba(20,54,42,0.14)] transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="step-num flex-shrink-0 pt-0.5 select-none">
                    <span class="font-serif italic text-xl leading-none text-amber-700/75 group-hover:text-sultan-emerald transition-colors duration-300">02</span>
                </div>

                <div class="step-icon flex-shrink-0 w-9 h-9 rounded-xl bg-[#f7f4ed] group-hover:bg-sultan-emerald/10 border border-sultan-gold/25 flex items-center justify-center text-[#7c6f5b] group-hover:text-sultan-emerald transition-all duration-300 group-hover:scale-105">
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="6" width="11" height="6" rx="1.5" />
                        <path d="M12 11l3 8 2-3.5 3.5-1-8.5-3.5Z" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <h3 class="font-extrabold text-xs uppercase tracking-wider text-sultan-emerald-deep group-hover:text-emerald-950 transition-colors">
                        Pasang Bid 1-Klik
                    </h3>
                    <p class="text-xs text-zinc-500 group-hover:text-zinc-600 mt-1 leading-relaxed transition-colors">
                        Masuk akun Anda, pilih tombol kelipatan cepat atau gunakan Buy Now untuk langsung mengunci koleksi.
                    </p>
                </div>
            </div>

            <!-- Langkah 03 -->
            <div class="showcase-step group relative flex items-start gap-3.5 p-4 rounded-2xl bg-white/85 hover:bg-white border border-stone-200/80 hover:border-sultan-gold/70 shadow-2xs hover:shadow-[0_12px_28px_-10px_rgba(20,54,42,0.14)] transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="step-num flex-shrink-0 pt-0.5 select-none">
                    <span class="font-serif italic text-xl leading-none text-amber-700/75 group-hover:text-sultan-emerald transition-colors duration-300">03</span>
                </div>

                <div class="step-icon flex-shrink-0 w-9 h-9 rounded-xl bg-[#f7f4ed] group-hover:bg-sultan-emerald/10 border border-sultan-gold/25 flex items-center justify-center text-[#7c6f5b] group-hover:text-sultan-emerald transition-all duration-300 group-hover:scale-105">
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:-rotate-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10h16v10a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 20V10Z" />
                        <path d="M3 7h18v3H3V7Z" />
                        <path d="M12 7v14.5" />
                        <path d="M12 7c-1.5-2.5-4.5-2.5-4.5-.5S10 7 12 7Zm0 0c1.5-2.5 4.5-2.5 4.5-.5S14 7 12 7Z" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <h3 class="font-extrabold text-xs uppercase tracking-wider text-sultan-emerald-deep group-hover:text-emerald-950 transition-colors">
                        Menang &amp; Klaim Cepat
                    </h3>
                    <p class="text-xs text-zinc-500 group-hover:text-zinc-600 mt-1 leading-relaxed transition-colors">
                        Pemenang dapat langsung klaim via WhatsApp Admin dengan gratis pengiriman &amp; gratis resize cincin.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- KATEGORI BATU (Horizontal scroll ala Shopee di mobile) -->
    @if($categories->count())
    <div class="gsap-reveal mb-10 sm:mb-14">
        <div class="flex items-center justify-between sm:justify-center mb-3 sm:mb-5 px-1">
            <span class="text-[10px] font-extrabold tracking-[0.22em] text-sultan-emerald uppercase">PILIH JENIS BATU LELANG</span>
            <a href="{{ route('gems.index') }}" class="sm:hidden text-[10px] font-extrabold text-sultan-emerald-deep underline">Semua &rarr;</a>
        </div>
        <div class="flex overflow-x-auto no-scrollbar sm:flex-wrap sm:justify-center gap-2 sm:gap-2.5 pb-1">
            <a href="{{ route('gems.index') }}"
               class="motion-pill shrink-0 bg-sultan-emerald text-sultan-cream border border-sultan-emerald text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider px-4 sm:px-5 py-2 sm:py-2.5 rounded-full transition shadow-sm">
                Semua ({{ $totalGems }})
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('gems.index', ['category' => $cat->slug]) }}"
                   class="motion-pill shrink-0 bg-white border border-sultan-gold/60 text-sultan-emerald-deep hover:bg-sultan-emerald hover:text-sultan-cream hover:border-sultan-emerald text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider px-4 sm:px-5 py-2 sm:py-2.5 rounded-full transition shadow-sm">
                    {{ $cat->name }}
                    @if(isset($cat->gems_count) && $cat->gems_count > 0)
                        <span class="ml-1 text-sultan-gold font-extrabold">({{ $cat->gems_count }})</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- 2 BANNER EDITORIAL -->
    <div class="gsap-reveal grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-12 sm:mb-16">
        <div class="bg-emerald-luxury text-sultan-cream border border-sultan-gold/50 rounded-2xl sm:rounded-3xl p-6 sm:p-8 flex flex-col justify-between shadow-lg min-h-[190px] sm:min-h-[220px] relative overflow-hidden">
            <div class="relative z-10">
                <span class="text-[10px] font-extrabold tracking-[0.25em] text-sultan-gold uppercase block mb-2">CURATED PURITY</span>
                <h2 class="font-serif text-xl sm:text-2xl font-black uppercase tracking-tight mb-2 text-sultan-cream">100% Natural &amp; Bergaransi Memo</h2>
                <p class="text-xs text-sultan-cream/85 max-w-sm leading-relaxed">
                    Koleksi permata alami dengan keterangan treatment terbuka, bergaransi sertifikat memo laboratorium resmi.
                </p>
            </div>
            <div class="pt-5 sm:pt-6 relative z-10">
                <a href="{{ $zamrudUrl }}" class="motion-btn inline-flex items-center gap-2 bg-sultan-gold hover:bg-sultan-cream text-sultan-emerald-deep px-5 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition shadow">
                    <span>JELAJAHI KOLEKSI</span>
                    <i class="fa fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <div class="border border-sultan-gold/50 rounded-2xl sm:rounded-3xl p-6 sm:p-8 bg-white flex flex-col justify-between hover:border-sultan-emerald transition duration-300 shadow-sm min-h-[190px] sm:min-h-[220px]">
            <div>
                <span class="text-[10px] font-extrabold tracking-[0.25em] text-sultan-emerald uppercase block mb-2">BESPOKE CRAFTSMANSHIP</span>
                <h2 class="font-serif text-xl sm:text-2xl font-black uppercase text-sultan-emerald-deep tracking-tight mb-2">Free Resize Cincin Perak</h2>
                <p class="text-xs text-zinc-500 max-w-sm leading-relaxed">
                    Setiap permata yang sudah terpasang ring perak dapat diubah ukuran lingkar jarinya secara gratis tanpa biaya tambahan.
                </p>
            </div>
            <div class="pt-5 sm:pt-6">
                <a href="{{ route('gems.index', ['free_resize' => 1]) }}" class="motion-btn inline-flex items-center gap-2 bg-sultan-emerald-tint hover:bg-sultan-emerald text-sultan-emerald hover:text-sultan-cream border border-sultan-emerald/30 px-5 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition">
                    <span>LIHAT KOLEKSI CINCIN</span>
                    <i class="fa fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- GRID LELANG (2 Kolom ala Shopee di Mobile) — Live Auto-Sync -->
    <div class="mb-8">
        <div class="gsap-reveal flex flex-row justify-between items-end mb-5 sm:mb-8 border-b border-sultan-gold/40 pb-3.5 sm:pb-4 gap-3">
            <div>
                <span class="text-[10px] font-extrabold tracking-[0.25em] text-sultan-emerald uppercase block mb-1">CURATED AUCTIONS</span>
                <h2 class="font-serif text-xl sm:text-2xl md:text-3xl font-black text-sultan-emerald-deep uppercase tracking-tight">Katalog Lelang</h2>
            </div>
            <a href="{{ route('gems.index') }}" class="motion-btn inline-flex items-center gap-1.5 text-[10px] sm:text-xs font-extrabold tracking-widest text-sultan-emerald hover:text-sultan-emerald-deep uppercase whitespace-nowrap bg-sultan-emerald-tint px-3.5 sm:px-4 py-2 rounded-full border border-sultan-emerald/25 transition">
                <span>SEMUA (<span id="live_home_total">{{ $totalGems }}</span>)</span>
                <i class="fa fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div id="live_home_auctions" data-live-sig="{{ $homeLiveSig }}" class="gsap-card-grid grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
            @forelse($liveAuctions as $gem)
                @include('partials.gem-card', ['gem' => $gem])
            @empty
                <div class="col-span-full text-center py-20 bg-white border border-sultan-gold/40 rounded-3xl text-xs font-bold text-zinc-500 uppercase tracking-widest">
                    Belum ada lelang aktif. Masuk sebagai Admin untuk menambahkan koleksi baru.
                </div>
            @endforelse
        </div>
    </div>

</div>

@push('scripts')
<script>
    (function () {
        document.querySelectorAll("#cara-lelang .showcase-step").forEach((card) => {
            card.addEventListener("click", () => {
                card.classList.remove("is-tapped");
                void card.offsetWidth;
                card.classList.add("is-tapped");
            });
        });

        // Live Auto-Sync Beranda (update harga bid & status lelang tanpa refresh)
        const grid = document.getElementById('live_home_auctions');
        const totalEl = document.getElementById('live_home_total');
        if (!grid) return;

        let busy = false;
        let timer = null;

        async function syncHomeAuctions() {
            if (busy || document.hidden) return;
            busy = true;
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('_live', String(Date.now()));
                const res = await fetch(url.toString(), { credentials: 'same-origin', cache: 'no-store' });
                if (!res.ok) return;

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextGrid = doc.getElementById('live_home_auctions');
                if (!nextGrid) return;

                if (nextGrid.dataset.liveSig && nextGrid.dataset.liveSig !== grid.dataset.liveSig) {
                    grid.innerHTML = nextGrid.innerHTML;
                    grid.dataset.liveSig = nextGrid.dataset.liveSig;

                    const nextTotal = doc.getElementById('live_home_total');
                    if (totalEl && nextTotal) totalEl.textContent = nextTotal.textContent;

                    if (typeof window.sultanUpdateCountdowns === 'function') {
                        window.sultanUpdateCountdowns();
                    }
                }
            } catch (e) {
                // abaikan gangguan sementara
            } finally {
                busy = false;
            }
        }

        timer = setInterval(syncHomeAuctions, 6000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) syncHomeAuctions();
        });
        window.addEventListener('pagehide', () => clearInterval(timer));
    })();
</script>

<script src="{{ asset('js/home-slider.js') }}"></script>
@endpush
@endsection