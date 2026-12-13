@extends('layouts.app')

@section('content')
@php
    $selectedTreatment = array_key_exists(request('treatment'), $treatmentOptions ?? []) ? request('treatment') : '';
    $activeSort = request('sort', 'ending_soon');
    $hasActiveFilter = request()->anyFilled(['category', 'item_type', 'treatment', 'silver_purity', 'side_stone', 'free_resize', 'price_range', 'search']);

    $catalogLiveSig = $gems->total() . '|' . $gems->map(fn ($g) => $g->id . ':' . (int) $g->current_bid . ':' . $g->bids->count() . ':' . ($g->isEnded() ? '1' : '0') . ':' . optional($g->end_time)->timestamp . ':' . optional($g->updated_at)->timestamp)->implode('|');
@endphp

<div class="container mx-auto px-3 sm:px-4 py-4 lg:py-8">

    <!-- Breadcrumb (desktop/tablet saja) -->
    <nav class="hidden lg:flex text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-6 items-center space-x-2">
        <a href="{{ route('home') }}" class="hover:text-sultan-emerald transition">BERANDA</a>
        <span>&rsaquo;</span>
        <span class="text-sultan-emerald-deep font-extrabold">{{ $selectedCategory ? $selectedCategory->name : 'SEMUA KATALOG LELANG' }}</span>
    </nav>

    <!-- Header Katalog -->
    <div class="gsap-reveal bg-white border border-sultan-gold/40 rounded-3xl p-4 sm:p-6 md:p-7 mb-4 lg:mb-8 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5 lg:gap-5">
            <div>
                <span class="text-[10px] font-extrabold tracking-[0.25em] text-sultan-emerald uppercase block mb-1">COLLECTION CATALOG</span>
                <h1 class="font-serif text-xl sm:text-2xl md:text-3xl font-black text-sultan-emerald-deep uppercase tracking-tight">
                    {{ $selectedCategory ? $selectedCategory->name : 'Katalog Lelang Permata & Akik' }}
                </h1>
                <p class="text-xs text-zinc-500 mt-1">
                    Menampilkan <strong id="live_catalog_count" class="text-sultan-emerald-deep">{{ $gems->total() }}</strong> koleksi terkurasi bergaransi memo laboratorium resmi.
                </p>
            </div>

            <!-- Inline Search + Sorting -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 lg:gap-3">
                <form action="{{ route('gems.index') }}" method="GET" class="relative">
                    @foreach(request()->except('search', 'page') as $key => $val)
                        @if(!is_array($val))
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <input type="text" name="search" value="{{ request('search') }}" maxlength="100"
                           placeholder="Cari batu, memo, origin..."
                           class="w-full sm:w-56 border border-zinc-300 rounded-xl pl-9 pr-3 py-2.5 text-xs bg-sultan-cream/50 focus:bg-white focus:outline-none focus:border-sultan-emerald">
                    <i class="fa fa-search absolute left-3 top-3 text-sultan-emerald text-xs"></i>
                </form>

                <form action="{{ route('gems.index') }}" method="GET" class="flex items-center gap-2 text-xs">
                    @foreach(request()->except('sort', 'page') as $key => $val)
                        @if(!is_array($val))
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <span class="text-zinc-500 uppercase font-extrabold text-[10px] tracking-wider hidden sm:inline">URUTKAN:</span>
                    <select name="sort" onchange="this.form.submit()"
                            class="w-full sm:w-auto border border-zinc-300 rounded-xl px-3.5 py-2.5 text-xs font-bold text-sultan-emerald-deep focus:outline-none focus:border-sultan-emerald bg-white cursor-pointer">
                        <option value="ending_soon" {{ $activeSort === 'ending_soon' ? 'selected' : '' }}>Waktu Segera Berakhir</option>
                        <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Baru Masuk</option>
                        <option value="lowest_bid" {{ $activeSort === 'lowest_bid' ? 'selected' : '' }}>Bid Terendah</option>
                        <option value="highest_bid" {{ $activeSort === 'highest_bid' ? 'selected' : '' }}>Bid Tertinggi (Sultan)</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Active Filter Chips (1-click clear) -->
        @if($hasActiveFilter)
            <div class="mt-3 pt-3 lg:mt-4 lg:pt-4 border-t border-zinc-100 flex flex-wrap items-center gap-2 text-[11px]">
                <span class="text-zinc-400 font-bold uppercase tracking-wider mr-1">Filter Aktif:</span>
                @if(request('search'))
                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="inline-flex items-center gap-1.5 bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-emerald/25 px-3 py-1 rounded-full font-bold hover:bg-sultan-emerald hover:text-white transition">
                        Cari: "{{ request('search') }}" <i class="fa fa-times text-[9px]"></i>
                    </a>
                @endif
                @if($selectedCategory)
                    <a href="{{ request()->fullUrlWithQuery(['category' => null, 'treatment' => null, 'page' => null]) }}" class="inline-flex items-center gap-1.5 bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-emerald/25 px-3 py-1 rounded-full font-bold hover:bg-sultan-emerald hover:text-white transition">
                        {{ $selectedCategory->name }} <i class="fa fa-times text-[9px]"></i>
                    </a>
                @endif
                @if(request('item_type'))
                    <a href="{{ request()->fullUrlWithQuery(['item_type' => null, 'silver_purity' => null, 'side_stone' => null, 'page' => null]) }}" class="inline-flex items-center gap-1.5 bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-emerald/25 px-3 py-1 rounded-full font-bold hover:bg-sultan-emerald hover:text-white transition">
                        {{ request('item_type') === 'ring' ? 'Ring + Stone' : 'Loose Stone' }} <i class="fa fa-times text-[9px]"></i>
                    </a>
                @endif
                @if($selectedTreatment)
                    <a href="{{ request()->fullUrlWithQuery(['treatment' => null, 'page' => null]) }}" class="inline-flex items-center gap-1.5 bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-emerald/25 px-3 py-1 rounded-full font-bold hover:bg-sultan-emerald hover:text-white transition">
                        {{ $treatmentOptions[$selectedTreatment] ?? $selectedTreatment }} <i class="fa fa-times text-[9px]"></i>
                    </a>
                @endif
                @if(request()->boolean('free_resize'))
                    <a href="{{ request()->fullUrlWithQuery(['free_resize' => null, 'page' => null]) }}" class="inline-flex items-center gap-1.5 bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-emerald/25 px-3 py-1 rounded-full font-bold hover:bg-sultan-emerald hover:text-white transition">
                        Free Resize <i class="fa fa-times text-[9px]"></i>
                    </a>
                @endif
                <a href="{{ route('gems.index') }}" class="text-sultan-ruby font-extrabold uppercase tracking-wider ml-auto hover:underline">
                    Reset Semua
                </a>
            </div>
        @endif
    </div>

    <!-- Shopee-style Quick Filter Strip (Mobile & Tablet) -->
    <div class="lg:hidden mb-4 space-y-2.5">
        <div class="flex overflow-x-auto no-scrollbar gap-2 pb-1">
            <a href="{{ route('gems.index') }}"
               class="shrink-0 px-3.5 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider border transition {{ !$hasActiveFilter ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-sultan-emerald-deep border-sultan-gold/50' }}">
                Semua
            </a>
            <a href="{{ route('gems.index', ['item_type' => 'ring']) }}"
               class="shrink-0 px-3.5 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider border transition {{ request('item_type') === 'ring' ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-sultan-emerald-deep border-sultan-gold/50' }}">
                Ring + Stone
            </a>
            <a href="{{ route('gems.index', ['item_type' => 'loose']) }}"
               class="shrink-0 px-3.5 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider border transition {{ request('item_type') === 'loose' ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-sultan-emerald-deep border-sultan-gold/50' }}">
                Loose Stone
            </a>
            <a href="{{ route('gems.index', ['free_resize' => 1]) }}"
               class="shrink-0 px-3.5 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider border transition {{ request()->boolean('free_resize') ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-sultan-emerald-deep border-sultan-gold/50' }}">
                Free Resize
            </a>
            <a href="{{ route('gems.index', ['price_range' => 'cheap']) }}"
               class="shrink-0 px-3.5 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider border transition {{ request('price_range') === 'cheap' ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-sultan-emerald-deep border-sultan-gold/50' }}">
                &le; Rp 500rb
            </a>
            <a href="{{ route('gems.index', ['price_range' => 'expensive']) }}"
               class="shrink-0 px-3.5 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider border transition {{ request('price_range') === 'expensive' ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-sultan-emerald-deep border-sultan-gold/50' }}">
                Sultan &ge; 2.5jt
            </a>
        </div>

        <button type="button" id="toggleMobileFilter"
                class="w-full bg-sultan-emerald text-sultan-cream font-extrabold text-xs uppercase tracking-widest py-3 px-4 rounded-xl flex items-center justify-between shadow-sm border border-sultan-gold/40">
            <span><i class="fa fa-sliders mr-2 text-sultan-gold"></i>Filter Lengkap &amp; Jenis Batu</span>
            <i class="fa fa-chevron-down text-sultan-gold transition-transform" id="filterChevron"></i>
        </button>
    </div>

    <!-- 2 Kolom: Sidebar Filter (Kiri) & Grid Produk (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">

        <!-- SIDEBAR FILTER -->
        <aside id="catalogFilterBox" class="hidden lg:block lg:col-span-1">
            <div class="border border-sultan-gold/40 rounded-3xl p-6 bg-white sticky top-24 space-y-6 text-xs shadow-sm">

                <div class="flex justify-between items-center border-b border-zinc-200 pb-3">
                    <h2 class="font-serif font-black text-sm uppercase tracking-wider text-sultan-emerald-deep">Filter Koleksi</h2>
                    <a href="{{ route('gems.index') }}" class="text-[10px] text-sultan-emerald hover:text-sultan-emerald-deep font-extrabold uppercase underline">RESET</a>
                </div>

                <form action="{{ route('gems.index') }}" method="GET" class="space-y-5">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <!-- Jenis Batu -->
                    <div>
                        <label class="font-extrabold text-sultan-emerald-deep uppercase tracking-wider block mb-2">Jenis Batu</label>
                        <select name="category" onchange="this.form.submit()" class="w-full border border-zinc-300 rounded-xl p-2.5 text-xs bg-sultan-cream/40 focus:outline-none focus:border-sultan-emerald">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->gems_count ?? 0 }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bentuk Barang -->
                    <div>
                        <label class="font-extrabold text-sultan-emerald-deep uppercase tracking-wider block mb-2">Bentuk Barang</label>
                        <div class="space-y-2 font-semibold text-zinc-700">
                            <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                <input type="radio" name="item_type" value="" onchange="this.form.submit()" class="accent-sultan-emerald" {{ !request('item_type') ? 'checked' : '' }}>
                                <span>Semua Bentuk</span>
                            </label>
                            <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                <input type="radio" name="item_type" value="loose" onchange="this.form.submit()" class="accent-sultan-emerald" {{ request('item_type') === 'loose' ? 'checked' : '' }}>
                                <span>Loose Stone (Batu Aja)</span>
                            </label>
                            <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                <input type="radio" name="item_type" value="ring" onchange="this.form.submit()" class="accent-sultan-emerald" {{ request('item_type') === 'ring' ? 'checked' : '' }}>
                                <span>Ring + Stone</span>
                            </label>
                        </div>
                    </div>

                    <!-- Treatment -->
                    <div>
                        <label class="font-extrabold text-sultan-emerald-deep uppercase tracking-wider block mb-2">Treatment</label>
                        @if(count($treatmentOptions ?? []))
                            <div class="space-y-2 font-semibold text-zinc-700">
                                <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                    <input type="radio" name="treatment" value="" onchange="this.form.submit()" class="accent-sultan-emerald" {{ $selectedTreatment === '' ? 'checked' : '' }}>
                                    <span>Semua Treatment</span>
                                </label>
                                @foreach($treatmentOptions as $key => $label)
                                    <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                        <input type="radio" name="treatment" value="{{ $key }}" onchange="this.form.submit()" class="accent-sultan-emerald" {{ $selectedTreatment === $key ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                         <p class="text-[11px] text-zinc-400 font-medium bg-sultan-cream/60 p-2.5 rounded-xl border border-zinc-200">
                            Pilih jenis batu (Safir / Rubi) untuk memfilter treatment spesifik.
                        </p>
                        @endif
                    </div>

                    <!-- Khusus Ring + Stone -->
                    @if(request('item_type') === 'ring')
                        <div class="bg-sultan-emerald-tint/50 border border-sultan-emerald/20 rounded-2xl p-3.5 space-y-3">
                            <div>
                                <label class="font-extrabold text-sultan-emerald-deep uppercase tracking-wider block mb-1.5">Kadar Silver</label>
                                <select name="silver_purity" onchange="this.form.submit()" class="w-full border border-zinc-300 rounded-xl p-2 text-xs bg-white">
                                    <option value="">Semua Silver</option>
                                    @foreach(config('gems.silver', []) as $k => $v)
                                        <option value="{{ $k }}" {{ request('silver_purity') === (string) $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="font-extrabold text-sultan-emerald-deep uppercase tracking-wider block mb-1.5">Batu Pendamping</label>
                                <select name="side_stone" onchange="this.form.submit()" class="w-full border border-zinc-300 rounded-xl p-2 text-xs bg-white">
                                    <option value="">Zircon / Diamond</option>
                                    @foreach(config('gems.side_stones', []) as $k => $v)
                                        <option value="{{ $k }}" {{ request('side_stone') === $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    <!-- Rentang Harga -->
                    <div>
                        <label class="font-extrabold text-sultan-emerald-deep uppercase tracking-wider block mb-2">Rentang Harga</label>
                        <div class="space-y-2 font-semibold text-zinc-700">
                            <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                <input type="radio" name="price_range" value="" onchange="this.form.submit()" class="accent-sultan-emerald" {{ !request('price_range') ? 'checked' : '' }}>
                                <span>Semua Harga</span>
                            </label>
                            <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                <input type="radio" name="price_range" value="cheap" onchange="this.form.submit()" class="accent-sultan-emerald" {{ request('price_range') === 'cheap' ? 'checked' : '' }}>
                                <span>Terjangkau (&le; Rp 500rb)</span>
                            </label>
                            <label class="flex items-center space-x-2.5 cursor-pointer hover:text-sultan-emerald">
                                <input type="radio" name="price_range" value="expensive" onchange="this.form.submit()" class="accent-sultan-emerald" {{ request('price_range') === 'expensive' ? 'checked' : '' }}>
                                <span>Koleksi Sultan (&ge; Rp 2.5jt)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Free Resize -->
                    <div class="pt-3 border-t border-zinc-200">
                        <label class="flex items-center space-x-2.5 cursor-pointer font-extrabold text-sultan-emerald-deep">
                            <input type="checkbox" name="free_resize" value="1" onchange="this.form.submit()" class="rounded accent-sultan-emerald" {{ request()->boolean('free_resize') ? 'checked' : '' }}>
                            <span>Free Resize Ring Saja</span>
                        </label>
                    </div>
                </form>
            </div>
        </aside>

        <!-- GRID PRODUK (2 Kolom ala Shopee di Mobile) — Live Auto-Sync -->
        <section id="live_catalog_section" data-live-sig="{{ $catalogLiveSig }}" class="lg:col-span-3">
            <div class="gsap-card-grid grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-5 lg:gap-6">
                @forelse($gems as $gem)
                    @include('partials.gem-card', ['gem' => $gem])
                @empty
                    <div class="col-span-full text-center py-20 bg-white border border-sultan-gold/40 rounded-3xl px-6">
                        <i class="fa fa-gem text-3xl text-sultan-emerald/40 mb-3 block"></i>
                        <p class="text-xs font-extrabold text-sultan-emerald-deep uppercase tracking-widest">
                            Tidak ada batu permata yang cocok dengan filter yang dipilih.
                        </p>
                        <a href="{{ route('gems.index') }}" class="inline-block mt-4 bg-sultan-emerald text-sultan-cream text-xs font-extrabold uppercase tracking-widest px-5 py-2.5 rounded-xl hover:bg-sultan-emerald-deep transition">
                            Lihat Semua Koleksi
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $gems->links() }}
            </div>
        </section>

    </div>

</div>

@push('scripts')
<script>
    document.getElementById('toggleMobileFilter')?.addEventListener('click', function () {
        const box = document.getElementById('catalogFilterBox');
        const chev = document.getElementById('filterChevron');
        box?.classList.toggle('hidden');
        chev?.classList.toggle('rotate-180');
    });

    // Live Auto-Sync Katalog Lelang (update harga bid, jumlah bid, status, & koleksi baru tanpa refresh)
    (function () {
        const section = document.getElementById('live_catalog_section');
        const countEl = document.getElementById('live_catalog_count');
        if (!section) return;

        let busy = false;
        let timer = null;

        async function syncCatalog() {
            if (busy || document.hidden) return;
            const activeTag = document.activeElement?.tagName;
            if (activeTag === 'INPUT' || activeTag === 'SELECT' || activeTag === 'TEXTAREA') return;

            busy = true;
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('_live', String(Date.now()));
                const res = await fetch(url.toString(), { credentials: 'same-origin', cache: 'no-store' });
                if (!res.ok) return;

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextSection = doc.getElementById('live_catalog_section');
                if (!nextSection) return;

                if (nextSection.dataset.liveSig && nextSection.dataset.liveSig !== section.dataset.liveSig) {
                    section.innerHTML = nextSection.innerHTML;
                    section.dataset.liveSig = nextSection.dataset.liveSig;

                    const nextCount = doc.getElementById('live_catalog_count');
                    if (countEl && nextCount) countEl.textContent = nextCount.textContent;

                    if (typeof window.sultanUpdateCountdowns === 'function') {
                        window.sultanUpdateCountdowns();
                    }
                }
            } catch (e) {
                // abaikan gangguan jaringan sementara
            } finally {
                busy = false;
            }
        }

        timer = setInterval(syncCatalog, 5000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) syncCatalog();
        });
        window.addEventListener('pagehide', () => clearInterval(timer));
    })();
</script>
@endpush
@endsection