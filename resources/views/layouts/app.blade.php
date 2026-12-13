<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0B4429">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nature Eden Gems and Jewelry - Exclusive Gemstones & Heritage Jewelry')</title>
    <link rel="icon" href="{{ asset('images/logo-sultan.jpeg') }}">

    <!-- PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa-192.png') }}">

    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Nature Eden">

    <!-- Fonts: Playfair Display (Luxury Headings) + Plus Jakarta Sans (Crisp UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CDN + Emerald-Gold Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/tailwind-config.js') }}"></script>

    <!-- Icons & SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Luxury Styles -->
    <link rel="stylesheet" href="{{ asset('css/sultan.css') }}">

    <!-- Style khusus mobile: Konsep 1 + Opsi A (Kartu Rapi, Header Lega, Warna Asli) -->
    <style>
        :root { --tabbar-h: 62px; --appbar-h: 60px; }

        /* Menu bawah (bottom sheet) */
        #siteSheet { visibility: hidden; transition: visibility 0s linear .34s; }
        #siteSheet .sheet-backdrop { opacity: 0; transition: opacity .3s ease; }
        #siteSheet .sheet-panel {
            transform: translateY(100%);
            transition: transform .34s cubic-bezier(.22, 1, .36, 1);
            will-change: transform;
        }
        #siteSheet.is-open { visibility: visible; transition-delay: 0s; }
        #siteSheet.is-open .sheet-backdrop { opacity: 1; }
        #siteSheet.is-open .sheet-panel { transform: translateY(0); }

        /* Animasi masuk bertahap (stagger) isi bottom sheet */
        #siteSheet .sheet-stagger {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity .3s cubic-bezier(.22, 1, .36, 1), transform .3s cubic-bezier(.22, 1, .36, 1);
        }
        #siteSheet.is-open .sheet-stagger { opacity: 1; transform: translateY(0); }
        #siteSheet.is-open .sheet-stagger-1 { transition-delay: .04s; }
        #siteSheet.is-open .sheet-stagger-2 { transition-delay: .09s; }
        #siteSheet.is-open .sheet-stagger-3 { transition-delay: .14s; }

        html.sheet-lock, html.sheet-lock body { overflow: hidden; }

        .safe-bottom { padding-bottom: env(safe-area-inset-bottom, 0px); }

        @media (max-width: 1023.98px) {
            a, button, summary, label { -webkit-tap-highlight-color: transparent; touch-action: manipulation; }

            /* Cegah Safari iPhone zoom otomatis saat input disentuh */
            input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
            select, textarea { font-size: 16px !important; }

            #mainSiteHeader {
                padding-top: env(safe-area-inset-top, 0px);
                transition: box-shadow .28s ease;
            }
            #mainSiteHeader.is-scrolled {
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            }

            body.has-bottom-nav { padding-bottom: calc(var(--tabbar-h) + env(safe-area-inset-bottom, 0px)); }

            /* Efek ripple saat tombol/tab/menu disentuh */
            .tap-ripple-host {
                position: relative;
                overflow: hidden;
            }
            .tap-ripple {
                position: absolute;
                border-radius: 9999px;
                pointer-events: none;
                transform: translate(-50%, -50%) scale(0);
                background: currentColor;
                opacity: .16;
                animation: tapRippleAnim .48s cubic-bezier(.22, 1, .36, 1) forwards;
            }
            @keyframes tapRippleAnim {
                to {
                    transform: translate(-50%, -50%) scale(2.6);
                    opacity: 0;
                }
            }

            /* Animasi pop halus pada ikon tab aktif */
            @keyframes tabIconPop {
                0%   { transform: scale(.86); }
                55%  { transform: scale(1.12); }
                100% { transform: scale(1); }
            }
            #mobileTabBar [aria-current="page"] .tab-pill i {
                animation: tabIconPop .36s cubic-bezier(.34, 1.56, .64, 1);
            }

            /* Transisi masuk halaman & judul header mobile */
            @keyframes mobilePageIn {
                from { opacity: 0; transform: translateY(7px); }
                to   { opacity: 1; transform: translateY(0); }
            }
            main {
                animation: mobilePageIn .28s cubic-bezier(.22, 1, .36, 1) both;
            }

            @keyframes mobileHeaderTitleIn {
                from { opacity: 0; transform: translateX(-6px); }
                to   { opacity: 1; transform: translateX(0); }
            }
            .mobile-header-title-wrap {
                animation: mobileHeaderTitleIn .26s ease-out both;
            }
        }

        /*
         * SKALA HP — KONSEP 1 + OPSI A
         * Font dasar tetap normal (16px) agar tombol Like, Komentar, header, dan teks jelas terbaca.
         */
        @media (max-width: 639.98px) {
            html { font-size: 16px; -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }

            main { overflow-x: clip; }
            main img, main video, main iframe { max-width: 100%; }

            /* Judul tetap tegas & proporsional */
            main h1 { font-size: 1.45rem !important; line-height: 1.3 !important; letter-spacing: 0 !important; }
            main h2 { font-size: 1.2rem !important; line-height: 1.35 !important; }
            main h3 { line-height: 1.35; }

            /* Kotak besar dirapikan tanpa menyempitkan isi */
            main [class~="rounded-3xl"] { border-radius: 1.125rem !important; }
            main [class~="p-8"], main [class~="p-10"], main [class~="p-12"] { padding: 1.125rem !important; }
            main [class~="py-12"], main [class~="py-14"], main [class~="py-16"], main [class~="py-20"] {
                padding-top: 1.25rem !important; padding-bottom: 1.25rem !important;
            }

            /* Opsi A — Bagian Info Permata & Detail (kartu rapi & nyaman dibaca) */
            main.mobile-info-view .container {
                padding-left: 0.875rem;
                padding-right: 0.875rem;
            }
            main.mobile-info-detail article p,
            main.mobile-info-detail .prose p {
                font-size: 1rem;
                line-height: 1.75;
            }
            main.mobile-info-detail article li,
            main.mobile-info-detail .prose li {
                line-height: 1.7;
            }
        }

        /* Layar HP ekstra sempit (< 360px) */
        @media (max-width: 359.98px) {
            #mobileTabBar .tab-label { font-size: 10px; }
        }

        @media (prefers-reduced-motion: reduce) {
            #siteSheet,
            #siteSheet .sheet-backdrop,
            #siteSheet .sheet-panel,
            #siteSheet .sheet-stagger,
            #mainSiteHeader,
            main,
            .mobile-header-title-wrap,
            #mobileTabBar [aria-current="page"] .tab-pill i {
                transition: none !important;
                animation: none !important;
            }
            .tap-ripple { display: none !important; }
        }
    </style>

    <script>
        window.SERVER_NOW_MS = {{ now()->valueOf() }};
        window.GEM_PLACEHOLDER = 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80';
    </script>
</head>
<body class="bg-sultan-cream text-sultan-ring antialiased flex flex-col min-h-screen selection:bg-sultan-emerald selection:text-sultan-cream @unless(View::hasSection('hide_bottom_nav')) has-bottom-nav @endunless">

    <!-- Top Announcement Bar (tablet/desktop saja) -->
    <div class="hidden sm:block bg-sultan-emerald-deep text-sultan-gold text-[9px] sm:text-[10px] tracking-[0.14em] sm:tracking-[0.18em] font-extrabold py-2 px-4 text-center uppercase border-b border-sultan-gold/30">
        GRATIS PENGIRIMAN KE SELURUH INDONESIA &bull; 100% GARANSI NATURAL MEMO LABORATORIUM
    </div>

    <!-- Main Navigation Bar -->
    @php
        $navBase = 'relative py-2 text-[11px] font-extrabold tracking-[0.18em] uppercase border-b-2 transition';
        $navOn   = 'text-sultan-gold border-sultan-gold';
        $navOff  = 'text-sultan-cream/90 border-transparent hover:text-sultan-gold hover:border-sultan-gold/50';
        $isHome       = request()->routeIs('home');
        $isKatalog    = request()->routeIs('gems.*');
        $isInfo       = request()->routeIs('posts.*');
        $isInfoDetail = request()->routeIs('posts.show');
        $isKontak     = request()->routeIs('kontak');
        $isAkun       = request()->routeIs('account.*');
        $isLogin      = request()->routeIs('login');
        $itemType     = request('item_type');

        // Baris menu di bottom sheet (lebih lega & nyaman disentuh)
        $mBase = 'tap-ripple-host flex items-center gap-3.5 min-h-[54px] px-4 py-2.5 text-[15px] font-semibold text-sultan-emerald-deep active:bg-sultan-emerald-tint active:scale-[0.99] transition duration-150';

        // Tab bar bawah (Konsep 1: ikon & pill besar, nyaman dilihat)
        $bBase = 'tap-ripple-host relative flex flex-col items-center justify-center gap-1 h-full text-[11px] leading-none transition-transform duration-150 active:scale-90';
        $bOn   = 'text-sultan-emerald font-extrabold';
        $bOff  = 'text-zinc-500 font-semibold';
        $bPill = 'tab-pill flex items-center justify-center w-[52px] h-7 rounded-full text-[18px] transition-all duration-300 ease-out';
        $bPillOn = 'bg-sultan-emerald-tint scale-105 shadow-sm';

        // Judul app bar mobile. Bisa diganti per halaman lewat section page_title
        $pageTitle = match (true) {
            $isKatalog => 'Katalog Lelang',
            $isInfo    => 'Info Permata',
            $isKontak  => 'Kontak Kami',
            $isAkun    => 'Akun Saya',
            $isLogin   => 'Masuk',
            default    => 'Nature Eden',
        };

        // Halaman utama tab tidak butuh tombol kembali
        $isTabRoot = request()->routeIs('home', 'gems.index', 'posts.index', 'kontak', 'account.index', 'login');
        $backUrl = request()->routeIs('gems.*') ? route('gems.index')
                 : (request()->routeIs('posts.*') ? route('posts.index') : route('home'));

        $siteContact = \App\Models\SiteSetting::contact();
        $waUrl = 'https://wa.me/' . $siteContact['whatsapp'] . '?text=' . rawurlencode($siteContact['wa_message']);   
         @endphp

    <header id="mainSiteHeader" class="bg-sultan-emerald border-b-2 border-sultan-gold/60 sticky top-0 z-50 transition-shadow duration-300">
        <!-- App bar HP/tablet (Konsep 1: Header besar, tegas, & nyaman) -->
        <div class="lg:hidden relative flex items-center gap-2.5 h-[60px] px-3.5">
            @if($isHome)
                <a href="{{ route('home') }}" class="flex flex-1 items-center gap-2.5 min-w-0 active:opacity-85 transition">
                    <div class="brand-emblem w-9 h-9 rounded-full border-2 border-sultan-gold/80 shadow-sm flex-shrink-0"></div>
                    <div class="min-w-0 mobile-header-title-wrap">
                        <span class="block truncate font-serif text-[16px] font-black tracking-[0.1em] text-sultan-gold leading-none">NATURE EDEN</span>
                        <span class="block truncate text-[8.5px] font-bold tracking-[0.18em] text-sultan-cream/85 mt-1 uppercase">GEMS AND JEWELRY</span>
                    </div>
                </a>
            @else
                @unless($isTabRoot)
                    <a href="{{ $backUrl }}" data-back aria-label="Kembali"
                       class="tap-ripple-host w-10 h-10 flex items-center justify-center rounded-full bg-sultan-emerald-deep/55 border border-sultan-gold/30 text-sultan-cream active:scale-90 active:bg-sultan-emerald-deep transition flex-shrink-0">
                        <i class="fa fa-arrow-left text-[16px]"></i>
                    </a>
                @else
                    <a href="{{ route('home') }}" aria-label="Beranda Nature Eden"
                       class="brand-emblem w-9 h-9 rounded-full border-2 border-sultan-gold/80 shadow-sm flex-shrink-0 active:scale-90 transition"></a>
                @endunless

                <span class="mobile-header-title-wrap flex-1 min-w-0 truncate font-serif text-[18px] font-extrabold tracking-tight text-sultan-cream">@yield('page_title', $pageTitle)</span>
            @endif

            <div class="flex items-center gap-1.5 flex-shrink-0">
                <a href="{{ route('gems.index') }}" aria-label="Cari batu"
                   class="tap-ripple-host w-10 h-10 flex items-center justify-center rounded-full bg-sultan-emerald-deep/55 border border-sultan-gold/25 text-sultan-cream active:scale-90 active:bg-sultan-emerald-deep transition">
                    <i class="fa fa-search text-[16px]"></i>
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Konsultasi via WhatsApp"
                   class="tap-ripple-host w-10 h-10 flex items-center justify-center rounded-full bg-sultan-emerald-deep/55 border border-sultan-gold/25 text-sultan-cream active:scale-90 active:bg-sultan-emerald-deep transition">
                    <i class="fab fa-whatsapp text-[19px]"></i>
                </a>
                @if(View::hasSection('hide_bottom_nav'))
                    <button type="button" data-sheet-open aria-controls="siteSheet" aria-expanded="false" aria-label="Buka menu"
                            class="tap-ripple-host w-10 h-10 flex items-center justify-center rounded-full bg-sultan-emerald-deep/55 border border-sultan-gold/25 text-sultan-cream active:scale-90 active:bg-sultan-emerald-deep transition">
                        <i class="fa fa-bars text-[16px]"></i>
                    </button>
                @endif
            </div>

            @if($isInfoDetail)
                <!-- Progres baca artikel Info Permata (khusus mobile) -->
                <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-[2.5px] bg-sultan-emerald-deep/40 overflow-hidden pointer-events-none">
                    <div id="mobileReadingProgress" class="h-full w-full bg-sultan-gold origin-left scale-x-0 transition-transform duration-75"></div>
                </div>
            @endif
        </div>

        <!-- Header desktop -->
        <div class="hidden w-full px-10 h-[72px] items-center justify-between gap-3 lg:grid lg:grid-cols-[auto_1fr_auto] lg:gap-8">
            <!-- Brand Logo (kiri) -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0 lg:justify-self-start">
                <div class="brand-emblem w-10 h-10 sm:w-[46px] sm:h-[46px] lg:w-[50px] lg:h-[50px] rounded-full border-2 border-sultan-gold/80 shadow-md group-hover:scale-105 transition duration-300 flex-shrink-0"></div>
                <div class="whitespace-nowrap min-w-0">
                    <span class="font-serif text-[15px] sm:text-lg lg:text-xl font-black tracking-[0.1em] sm:tracking-[0.14em] text-sultan-gold block leading-none">NATURE EDEN</span>
                    <span class="block text-[8px] sm:text-[9px] font-bold tracking-[0.16em] sm:tracking-[0.2em] text-sultan-cream/85 mt-1 uppercase">GEMS AND JEWELRY</span>
                </div>
            </a>

            <!-- Menu desktop (tengah) -->
            <nav class="hidden lg:flex items-center justify-center gap-10 whitespace-nowrap" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="{{ $navBase }} {{ $isHome ? $navOn : $navOff }}">Beranda</a>
                <a href="{{ route('gems.index') }}" class="{{ $navBase }} {{ $isKatalog ? $navOn : $navOff }}">Katalog</a>
                <a href="{{ route('posts.index') }}" class="{{ $navBase }} {{ $isInfo ? $navOn : $navOff }}">Info Permata</a>
                <a href="{{ route('kontak') }}" class="{{ $navBase }} {{ $isKontak ? $navOn : $navOff }}">Kontak Kami</a>
            </nav>

            <!-- Pencarian & akun (kanan) -->
            <div class="flex items-center justify-end flex-shrink-0 gap-1 sm:gap-3 whitespace-nowrap lg:justify-self-end">

                {{-- Ikon search: tampil di bawah xl --}}
                <a href="{{ route('gems.index') }}" aria-label="Cari batu"
                   class="hidden min-[360px]:inline-flex xl:hidden h-11 w-11 items-center justify-center rounded-full text-sultan-gold hover:bg-sultan-emerald-deep transition">
                    <i class="fa fa-search text-base"></i>
                </a>

                {{-- Kotak search: hanya tampil di xl ke atas --}}
                <form action="{{ route('gems.index') }}" method="GET" class="hidden xl:block relative">
                    <input type="text" name="search" value="{{ request('search') }}" maxlength="100"
                           placeholder="Cari batu, memo, asal..."
                           class="bg-sultan-emerald-deep/60 border border-sultan-gold/40 text-sultan-cream placeholder-sultan-cream/60 text-xs h-10 pl-10 pr-4 rounded-full w-52 focus:w-64 focus:outline-none focus:border-sultan-gold focus:bg-sultan-emerald-deep transition-all duration-300">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-sultan-gold text-xs pointer-events-none"></i>
                </form>

                @guest
                    {{-- Di HP, tombol Masuk pindah ke navigasi bawah --}}
                    <a href="{{ route('login') }}" class="motion-btn hidden sm:inline-flex items-center gap-2 bg-sultan-gold hover:bg-sultan-cream text-sultan-emerald-deep text-[11px] font-extrabold tracking-wider uppercase h-10 px-5 rounded-full transition shadow-sm">
                        <i class="fa fa-user-circle text-sm"></i>
                        <span>Masuk</span>
                    </a>
                @else
                    <!-- Dropdown akun (tablet/desktop) -->
                    <details id="accountMenu" class="relative hidden sm:block group">
                        <summary class="list-none cursor-pointer select-none flex items-center gap-2.5 h-10 pl-1.5 pr-4 rounded-full bg-sultan-emerald-deep/60 border border-sultan-gold/40 hover:border-sultan-gold transition [&::-webkit-details-marker]:hidden">
                            @if(Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}"
                                    alt="{{ Auth::user()->name }}"
                                    referrerpolicy="no-referrer"
                                    class="w-7 h-7 rounded-full object-cover border border-sultan-gold/70 flex-shrink-0">
                            @else
                                <span class="w-7 h-7 rounded-full bg-sultan-gold text-sultan-emerald-deep flex items-center justify-center text-[11px] font-black flex-shrink-0">
                                    {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="max-w-[110px] truncate text-[11px] font-extrabold uppercase tracking-wider text-sultan-cream">{{ Auth::user()->name }}</span>
                            <i class="fa fa-chevron-down text-[9px] text-sultan-gold transition group-open:rotate-180"></i>
                        </summary>

                        <div class="absolute right-0 mt-2 w-60 bg-white border border-sultan-gold/50 rounded-2xl shadow-xl overflow-hidden">
                            <div class="px-4 py-3 bg-sultan-emerald-tint/60 border-b border-zinc-100">
                                <span class="block text-xs font-extrabold text-sultan-emerald-deep uppercase truncate">{{ Auth::user()->name }}</span>
                                <span class="block text-[10px] text-zinc-500 truncate">{{ Auth::user()->email }}</span>
                                @if(Auth::user()->isAdmin())
                                    <span class="inline-block mt-1.5 text-[9px] font-extrabold uppercase bg-sultan-gold text-sultan-emerald-deep px-2 py-0.5 rounded-full"><i class="fa fa-crown mr-1"></i>Administrator</span>
                                @endif
                            </div>
                            <div class="py-1.5 text-xs font-bold text-zinc-700">
                                <a href="{{ route('account.index') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-sultan-emerald-tint transition">
                                    <i class="fa fa-user-circle w-4 text-sultan-emerald"></i> Akun Saya
                                </a>
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.index') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-sultan-emerald-tint transition">
                                        <i class="fa fa-crown w-4 text-sultan-gold"></i> Panel Admin
                                    </a>
                                    <a href="{{ route('admin.posts.index') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-sultan-emerald-tint transition">
                                        <i class="fa fa-newspaper w-4 text-sultan-emerald"></i> Kelola Info Permata
                                    </a>
                                    <a href="{{ route('admin.contact.edit') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-sultan-emerald-tint transition">
                                        <i class="fa fa-address-book w-4 text-sultan-emerald"></i> Kelola Kontak
                                    </a>
                                @endif
                            </div>
                            <div class="border-t border-zinc-100 py-1.5">
                                <form action="{{ route('logout') }}" method="POST"
                                      data-confirm="Apakah Anda yakin ingin keluar dari akun?"
                                      data-confirm-title="Keluar Akun"
                                      data-confirm-yes="Ya, Keluar">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-sultan-ruby hover:bg-sultan-ruby/10 transition">
                                        <i class="fa fa-right-from-bracket w-4"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </details>
                @endguest

            </div>
        </div>
    </header>

    <!-- Menu bawah / bottom sheet (HP/tablet), sengaja di luar header -->
    <div id="siteSheet" class="lg:hidden fixed inset-0 z-[60]" role="dialog" aria-modal="true" aria-label="Menu lainnya" inert>
        <div class="sheet-backdrop absolute inset-0 bg-black/50" data-sheet-close></div>

        <div class="sheet-panel absolute inset-x-0 bottom-0 mx-auto max-w-xl max-h-[85vh] max-h-[85dvh] bg-sultan-cream rounded-t-[24px] shadow-2xl flex flex-col">
            <!-- Pegangan: tarik ke bawah untuk menutup -->
            <div data-sheet-handle class="flex-shrink-0 touch-none select-none">
                <div class="w-10 h-1 rounded-full bg-zinc-300 mx-auto mt-2.5"></div>
                <div class="flex items-center justify-between pl-4 pr-2 py-1.5">
                    <span class="text-[17px] font-extrabold text-sultan-emerald-deep">Menu</span>
                    <button type="button" data-sheet-close data-sheet-focus aria-label="Tutup menu"
                            class="tap-ripple-host w-10 h-10 rounded-full flex items-center justify-center text-zinc-500 active:scale-90 active:bg-zinc-200 transition">
                        <i class="fa fa-xmark text-[18px]"></i>
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto overscroll-contain px-3.5 pb-4 space-y-3" data-lenis-prevent>
                <div class="sheet-stagger sheet-stagger-1">
                    @auth
                        <a href="{{ route('account.index') }}" class="tap-ripple-host flex items-center gap-3 p-3.5 rounded-2xl bg-sultan-emerald-deep shadow-sm active:scale-[0.98] transition duration-150">
                            @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}"
                            alt="{{ Auth::user()->name }}"
                            referrerpolicy="no-referrer"
                            class="w-10 h-10 rounded-full object-cover border border-sultan-gold/70 flex-shrink-0">
                    @else
                        <span class="w-10 h-10 rounded-full bg-sultan-gold text-sultan-emerald-deep flex items-center justify-center text-[14px] font-black flex-shrink-0">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                    @endif
                            <span class="flex-1 min-w-0">
                                <span class="block text-[15px] font-bold text-sultan-cream truncate">{{ Auth::user()->name }}</span>
                                <span class="block text-[12px] text-sultan-cream/70 truncate">{{ Auth::user()->email }}</span>
                            </span>
                            <i class="fa fa-chevron-right text-[12px] text-sultan-gold"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="tap-ripple-host flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-sultan-emerald-deep shadow-sm active:scale-[0.98] transition duration-150">
                            <span class="text-[13px] leading-snug text-sultan-cream/90">Masuk dulu untuk ikut menawar lelang</span>
                            <span class="flex-shrink-0 bg-sultan-gold text-sultan-emerald-deep text-[13px] font-extrabold px-4 py-2 rounded-full">Masuk</span>
                        </a>
                    @endauth
                </div>

                <!-- Pintasan -->
                <div class="sheet-stagger sheet-stagger-2 grid grid-cols-4 gap-1 bg-white rounded-2xl shadow-sm py-3.5 px-1.5 text-center text-[12px] font-semibold leading-tight text-sultan-emerald-deep">
                    @foreach([
                        ['Loose Stone',  'fa fa-gem',       route('gems.index', ['item_type' => 'loose'])],
                        ['Ring + Stone', 'fa fa-ring',      route('gems.index', ['item_type' => 'ring'])],
                        ['Info Permata', 'fa fa-newspaper', route('posts.index')],
                        ['Kontak',       'fa fa-headset',   route('kontak')],
                    ] as [$label, $icon, $url])
                        <a href="{{ $url }}" class="tap-ripple-host flex flex-col items-center gap-1.5 py-1 rounded-xl active:scale-90 transition duration-150">
                            <span class="w-12 h-12 rounded-2xl bg-sultan-emerald-tint flex items-center justify-center text-[18px] text-sultan-emerald">
                                <i class="{{ $icon }}"></i>
                            </span>
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="sheet-stagger sheet-stagger-3 bg-white rounded-2xl shadow-sm overflow-hidden divide-y divide-zinc-100">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="{{ $mBase }}">
                        <i class="fab fa-whatsapp w-5 text-center text-[#25D366] text-[18px]"></i>
                        <span class="flex-1">Konsultasi Gratis</span>
                        <i class="fa fa-chevron-right text-[11px] text-zinc-400"></i>
                    </a>

                     <button type="button" id="pwaInstallBtn" class="hidden w-full text-left {{ $mBase }}">
                        <i class="fa fa-mobile-screen-button w-5 text-center text-sultan-gold text-[18px]"></i>
                        <span class="flex-1">Install Aplikasi</span>
                        <span class="text-[10px] font-extrabold uppercase bg-sultan-emerald-tint text-sultan-emerald px-2 py-0.5 rounded-full">App</span>
                    </button>

                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="{{ $mBase }}">
                                <i class="fa fa-crown w-5 text-center text-sultan-gold text-[16px]"></i>
                                <span class="flex-1">Panel Admin</span>
                                <i class="fa fa-chevron-right text-[11px] text-zinc-400"></i>
                            </a>
                            <a href="{{ route('admin.posts.index') }}" class="{{ $mBase }}">
                                <i class="fa fa-pen-to-square w-5 text-center text-sultan-emerald text-[16px]"></i>
                                <span class="flex-1">Kelola Info Permata</span>
                                <i class="fa fa-chevron-right text-[11px] text-zinc-400"></i>
                            </a>
                            <a href="{{ route('admin.contact.edit') }}" class="{{ $mBase }}">
                                <i class="fa fa-address-book w-5 text-center text-sultan-emerald text-[16px]"></i>
                                <span class="flex-1">Kelola Kontak</span>
                                <i class="fa fa-chevron-right text-[11px] text-zinc-400"></i>
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST"
                              data-confirm="Apakah Anda yakin ingin keluar dari akun?"
                              data-confirm-title="Keluar Akun"
                              data-confirm-yes="Ya, Keluar">
                            @csrf
                            <button type="submit" class="tap-ripple-host w-full text-left flex items-center gap-3.5 min-h-[54px] px-4 py-2.5 text-[15px] font-semibold text-sultan-ruby active:bg-sultan-ruby/10 active:scale-[0.99] transition duration-150">
                                <i class="fa fa-right-from-bracket w-5 text-center"></i> Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
            <div class="safe-bottom flex-shrink-0"></div>
        </div>
    </div>

    <!-- Hidden Flash Payload for SweetAlert2 -->
    <div id="sultan-flash-data"
         data-success="{{ session('success') }}"
         data-error="{{ session('error') }}"
         data-validation="{{ $errors->any() ? $errors->first() : '' }}"
         class="hidden"></div>

    <!-- Main Page Content -->
    <main class="flex-grow @if($isInfo) mobile-info-view @endif @if($isInfoDetail) mobile-info-detail @endif">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Button -->
    <a href="{{ $waUrl }}"
       target="_blank" rel="noopener noreferrer" aria-label="Konsultasi gratis via WhatsApp"
       class="motion-btn hidden lg:flex fixed bottom-5 right-5 z-40 bg-sultan-emerald-deep text-sultan-cream border border-sultan-gold/80 shadow-2xl rounded-full px-4 py-2.5 items-center gap-2.5 hover:bg-sultan-emerald transition duration-300">
        <span class="text-[11px] font-extrabold tracking-wider uppercase text-sultan-gold hidden sm:inline">Konsultasi Gratis</span>
        <div class="w-8 h-8 bg-[#25D366] text-white rounded-full flex items-center justify-center text-sm shadow">
            <i class="fab fa-whatsapp"></i>
        </div>
    </a>

    <!-- Footer -->
    <footer class="bg-sultan-emerald-deep text-sultan-cream/85 text-xs border-t-4 border-sultan-gold mt-8 md:mt-12 lg:mt-20">
        <div class="container mx-auto px-4 py-6 md:py-10 lg:py-14 grid grid-cols-1 md:grid-cols-4 gap-5 md:gap-10">
            <div>
                <div class="flex items-center gap-3 mb-3 md:mb-4">
                    <div class="brand-emblem w-12 h-12 md:w-14 md:h-14 rounded-full border-2 border-sultan-gold/80 flex-shrink-0"></div>
                    <div class="whitespace-nowrap">
                        <span class="font-serif text-lg md:text-xl font-black tracking-[0.14em] text-sultan-gold block leading-none">NATURE EDEN</span>
                        <span class="text-[9px] font-bold tracking-[0.22em] text-sultan-cream/75 block mt-1 uppercase">GEMS AND JEWELRY</span>
                    </div>
                </div>
                <p class="text-sultan-cream/75 text-xs leading-relaxed">
                    Lelang batu permata eksklusif dan kerajinan ring perak pilihan. Penawaran terbuka dengan jaminan 100% natural bersertifikat memo laboratorium resmi.
                </p>
            </div>
            <div class="hidden md:block">
                <h4 class="text-sultan-gold font-extrabold uppercase tracking-widest text-xs mb-3 md:mb-4">KOLEKSI</h4>
                <ul class="space-y-1 md:space-y-2.5 text-xs font-bold uppercase tracking-wider">
                    <li><a href="{{ route('gems.index', ['item_type' => 'loose']) }}" class="block py-2 md:py-0 hover:text-sultan-gold transition">Loose Stone</a></li>
                    <li><a href="{{ route('gems.index', ['item_type' => 'ring']) }}" class="block py-2 md:py-0 hover:text-sultan-gold transition">Ring + Stone</a></li>
                    <!-- <li><a href="{{ route('gems.index', ['free_resize' => 1]) }}" class="hover:text-sultan-gold transition">Gratis Resize Cincin</a></li> -->
                </ul>
            </div>
            <div class="hidden md:block">
                <h4 class="text-sultan-gold font-extrabold uppercase tracking-widest text-xs mb-3 md:mb-4">KEASLIAN DAN KEAMANAN</h4>
                <p class="leading-relaxed mb-3 text-xs text-sultan-cream/75">
                    Semua penawaran tercatat transparan dan mengikat. Penawar wajib login untuk menjaga integritas lelang.
                </p>
                <span class="inline-block border border-sultan-gold/60 bg-sultan-emerald/50 text-sultan-gold font-bold text-[9px] sm:text-[10px] tracking-widest px-3 py-1.5 rounded-lg uppercase">
                    100% Natural Guaranteed
                </span>
            </div>
            <div>
                <h4 class="text-sultan-gold font-extrabold uppercase tracking-widest text-xs mb-3 md:mb-4">NEWSLETTER</h4>
                <p class="mb-3 text-xs text-sultan-cream/75">Dapatkan info kurasi lelang permata langka setiap minggu.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex">
                    @csrf
                    <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <input type="email" name="email" required placeholder="Email Anda" autocomplete="email"
                           class="w-full min-w-0 h-11 md:h-10 bg-sultan-emerald/40 border border-sultan-gold/40 rounded-l-xl px-3.5 text-xs text-white placeholder-sultan-cream/55 focus:outline-none focus:border-sultan-gold">
                    <button type="submit" class="motion-btn h-11 md:h-10 bg-sultan-gold text-sultan-emerald-deep font-extrabold px-5 md:px-4 rounded-r-xl text-xs uppercase tracking-widest hover:bg-sultan-cream transition">
                        JOIN
                    </button>
                </form>
            </div>
        </div>
        <div class="border-t border-sultan-gold/20 px-4 py-4 md:py-5 text-center text-sultan-cream/60 text-[10px] leading-relaxed tracking-widest uppercase">
            &copy; {{ date('Y') }} NATURE EDEN GEMS AND JEWELRY. ALL RIGHTS RESERVED.
        </div>
    </footer>

    <!-- Tab bar bawah (HP/tablet). Bisa disembunyikan per halaman lewat section hide_bottom_nav -->
    @unless(View::hasSection('hide_bottom_nav'))
        <nav id="mobileTabBar" class="lg:hidden fixed inset-x-0 bottom-0 z-40 bg-white border-t border-zinc-200 shadow-[0_-6px_20px_rgba(0,0,0,0.06)] safe-bottom" aria-label="Navigasi bawah">
            <div class="grid grid-cols-5 h-[62px] max-w-xl mx-auto">
                <a href="{{ route('home') }}" class="{{ $bBase }} {{ $isHome ? $bOn : $bOff }}" @if($isHome) aria-current="page" @endif>
                    <span class="{{ $bPill }} {{ $isHome ? $bPillOn : '' }}"><i class="fa fa-house"></i></span>
                    <span class="tab-label">Beranda</span>
                </a>
                <a href="{{ route('gems.index') }}" class="{{ $bBase }} {{ $isKatalog ? $bOn : $bOff }}" @if($isKatalog) aria-current="page" @endif>
                    <span class="{{ $bPill }} {{ $isKatalog ? $bPillOn : '' }}"><i class="fa fa-gavel"></i></span>
                    <span class="tab-label">Lelang</span>
                </a>
                <a href="{{ route('posts.index') }}" class="{{ $bBase }} {{ $isInfo ? $bOn : $bOff }}" @if($isInfo) aria-current="page" @endif>
                    <span class="{{ $bPill }} {{ $isInfo ? $bPillOn : '' }}"><i class="fa fa-newspaper"></i></span>
                    <span class="tab-label">Info</span>
                </a>
                @auth
                    <a href="{{ route('account.index') }}" class="{{ $bBase }} {{ $isAkun ? $bOn : $bOff }}" @if($isAkun) aria-current="page" @endif>
                        <span class="{{ $bPill }} {{ $isAkun ? $bPillOn : '' }}"><i class="fa fa-user"></i></span>
                        <span class="tab-label">Akun</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="{{ $bBase }} {{ $isLogin ? $bOn : $bOff }}" @if($isLogin) aria-current="page" @endif>
                        <span class="{{ $bPill }} {{ $isLogin ? $bPillOn : '' }}"><i class="fa fa-user"></i></span>
                        <span class="tab-label">Masuk</span>
                    </a>
                @endauth
                <button type="button" data-sheet-open aria-controls="siteSheet" aria-expanded="false" class="{{ $bBase }} {{ $isKontak ? $bOn : $bOff }}">
                    <span class="{{ $bPill }} {{ $isKontak ? $bPillOn : '' }}"><i class="fa fa-bars"></i></span>
                    <span class="tab-label">Menu</span>
                </button>
            </div>
        </nav>
    @endunless

    <!-- GSAP + ScrollTrigger + Lenis + Motion One -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
    <script type="module">
        import { animate } from 'https://cdn.jsdelivr.net/npm/motion@11.11.17/+esm';
        window.Motion = { animate };
    </script>

    <script>
        // Tutup dropdown akun saat klik di luar atau tekan Esc
        (function () {
            const menu = document.getElementById('accountMenu');
            if (!menu) return;
            document.addEventListener('click', (e) => { if (!menu.contains(e.target)) menu.removeAttribute('open'); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') menu.removeAttribute('open'); });
        })();

        // Bottom sheet menu HP/tablet
        (function () {
            const sheet = document.getElementById('siteSheet');
            if (!sheet) return;
            const backdrop = sheet.querySelector('.sheet-backdrop');
            const panel = sheet.querySelector('.sheet-panel');
            const handle = sheet.querySelector('[data-sheet-handle]');
            const openers = document.querySelectorAll('[data-sheet-open]');
            let lastOpener = null;

            const isOpen = () => sheet.classList.contains('is-open');
            const setExpanded = (v) => openers.forEach((b) => b.setAttribute('aria-expanded', String(v)));

            function openSheet(e) {
                lastOpener = e.currentTarget;
                sheet.removeAttribute('inert');
                sheet.classList.add('is-open');
                document.documentElement.classList.add('sheet-lock');
                setExpanded(true);
                setTimeout(() => { if (isOpen()) sheet.querySelector('[data-sheet-focus]').focus({ preventScroll: true }); }, 50);
            }

            function closeSheet(restoreFocus) {
                if (!isOpen()) return;
                sheet.classList.remove('is-open');
                sheet.setAttribute('inert', '');
                document.documentElement.classList.remove('sheet-lock');
                setExpanded(false);
                if (restoreFocus && lastOpener) lastOpener.focus({ preventScroll: true });
            }

            openers.forEach((b) => b.addEventListener('click', openSheet));
            sheet.querySelectorAll('[data-sheet-close]').forEach((el) => el.addEventListener('click', () => closeSheet(true)));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSheet(true); });

            // Tarik pegangan ke bawah untuk menutup (dengan efek elastis & fade backdrop real-time)
            let startY = null, dy = 0;
            const reset = () => {
                panel.style.transform = '';
                panel.style.transition = '';
                if (backdrop) {
                    backdrop.style.opacity = '';
                    backdrop.style.transition = '';
                }
                startY = null;
            };
            handle.addEventListener('touchstart', (e) => {
                startY = e.touches[0].clientY;
                dy = 0;
                panel.style.transition = 'none';
                if (backdrop) backdrop.style.transition = 'none';
            }, { passive: true });
            handle.addEventListener('touchmove', (e) => {
                if (startY === null) return;
                const delta = e.touches[0].clientY - startY;
                dy = delta;
                if (delta >= 0) {
                    panel.style.transform = `translateY(${delta}px)`;
                    if (backdrop) backdrop.style.opacity = String(Math.max(0.1, 1 - delta / 300));
                } else {
                    const damped = -Math.min(14, Math.abs(delta) * 0.22);
                    panel.style.transform = `translateY(${damped}px)`;
                }
            }, { passive: true });
            handle.addEventListener('touchend', () => {
                const shouldClose = dy > 80;
                reset();
                if (shouldClose) closeSheet(false);
            });
            handle.addEventListener('touchcancel', reset);

            window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => { if (e.matches) closeSheet(false); });
            window.addEventListener('pageshow', () => closeSheet(false));
        })();

        // Interaksi khusus mobile: tap ripple, elevasi scroll app bar, & progres baca Info Permata
        (function () {
            const mqMobile = window.matchMedia('(max-width: 1023.98px)');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            const header = document.getElementById('mainSiteHeader');
            const progressBar = document.getElementById('mobileReadingProgress');

            // Ripple saat tombol/tab/menu mobile ditekan
            document.addEventListener('pointerdown', (e) => {
                if (!mqMobile.matches || reduceMotion.matches) return;
                const host = e.target.closest('.tap-ripple-host');
                if (!host) return;

                const rect = host.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX ? (e.clientX - rect.left) : rect.width / 2;
                const y = e.clientY ? (e.clientY - rect.top) : rect.height / 2;

                const ripple = document.createElement('span');
                ripple.className = 'tap-ripple';
                ripple.style.width = `${size}px`;
                ripple.style.height = `${size}px`;
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;

                host.appendChild(ripple);
                ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
            }, { passive: true });

            // Shadow app bar saat scroll + progres baca Info Permata
            let ticking = false;
            function updateMobileScrollUI() {
                ticking = false;
                if (!mqMobile.matches) {
                    if (header) header.classList.remove('is-scrolled');
                    return;
                }
                const y = window.scrollY || window.pageYOffset || 0;
                if (header) header.classList.toggle('is-scrolled', y > 8);

                if (progressBar) {
                    const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
                    const ratio = maxScroll > 0 ? Math.min(1, Math.max(0, y / maxScroll)) : 0;
                    progressBar.style.transform = `scaleX(${ratio})`;
                }
            }

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(updateMobileScrollUI);
                }
            }, { passive: true });

            mqMobile.addEventListener('change', updateMobileScrollUI);
            updateMobileScrollUI();
        })();

        // Tombol kembali: pakai riwayat jika datang dari situs ini, selain itu ke halaman daftar
        document.querySelectorAll('[data-back]').forEach((el) => {
            el.addEventListener('click', (e) => {
                if (document.referrer.startsWith(location.origin + '/') && history.length > 1) {
                    e.preventDefault();
                    history.back();
                }
            });
        });
    </script>

    <script src="{{ asset('js/alerts.js') }}"></script>
    <script src="{{ asset('js/animations.js') }}"></script>

        <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        (function () {
            let deferredPrompt = null;
            const installBtn = document.getElementById('pwaInstallBtn');

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                installBtn?.classList.remove('hidden');
            });

            installBtn?.addEventListener('click', async () => {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                installBtn.classList.add('hidden');
            });

            window.addEventListener('appinstalled', () => {
                deferredPrompt = null;
                installBtn?.classList.add('hidden');
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>