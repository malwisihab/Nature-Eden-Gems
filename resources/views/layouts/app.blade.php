<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nature Eden Gems and Jewelry - Exclusive Gemstones & Heritage Jewelry')</title>
    <link rel="icon" href="{{ asset('images/logo-sultan.jpeg') }}">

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

    <script>
        window.SERVER_NOW_MS = {{ now()->valueOf() }};
        window.GEM_PLACEHOLDER = 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80';
    </script>
</head>
<body class="bg-sultan-cream text-sultan-ring antialiased flex flex-col min-h-screen selection:bg-sultan-emerald selection:text-sultan-cream">

         <!-- Top Announcement Bar -->
    <div class="bg-sultan-emerald-deep text-sultan-gold text-[10px] tracking-[0.18em] font-extrabold py-2 px-4 text-center uppercase border-b border-sultan-gold/30">
        <span class="hidden sm:inline">GRATIS PENGIRIMAN KE SELURUH INDONESIA &bull; 100% GARANSI NATURAL MEMO LABORATORIUM</span>
        <span class="sm:hidden">GRATIS ONGKIR &bull; GARANSI MEMO LAB</span>
    </div>

    <!-- Main Navigation Bar -->
    @php
        $navBase = 'relative py-2 text-[11px] font-extrabold tracking-[0.18em] uppercase border-b-2 transition';
        $navOn   = 'text-sultan-gold border-sultan-gold';
        $navOff  = 'text-sultan-cream/90 border-transparent hover:text-sultan-gold hover:border-sultan-gold/50';
        $isHome    = request()->routeIs('home');
        $isKatalog = request()->routeIs('gems.*');
        $isInfo    = request()->routeIs('posts.*');
        $isKontak  = request()->routeIs('kontak');
        $mBase = 'flex items-center gap-3 px-4 py-3 rounded-xl text-[12px] font-extrabold uppercase tracking-wider transition border';
        $mOn   = 'bg-sultan-gold text-sultan-emerald-deep border-sultan-gold';
        $mOff  = 'bg-sultan-emerald/60 text-sultan-cream border-sultan-gold/20 hover:border-sultan-gold/60';
    @endphp

    <header id="mainSiteHeader" class="bg-sultan-emerald border-b border-sultan-gold/45 sticky top-0 z-50 transition-shadow duration-300">
        <div class="w-full px-4 sm:px-6 lg:px-10 h-16 lg:h-[72px] flex items-center justify-between gap-3 lg:grid lg:grid-cols-[auto_1fr_auto] lg:gap-8">
            <!-- Brand Logo (kiri) -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group flex-shrink-0 min-w-0 lg:justify-self-start">
                <div class="brand-emblem w-10 h-10 sm:w-[46px] sm:h-[46px] lg:w-[50px] lg:h-[50px] rounded-full border-2 border-sultan-gold/80 shadow-md group-hover:scale-105 transition duration-300 flex-shrink-0"></div>
                <div class="whitespace-nowrap">
                    <span class="font-serif text-base sm:text-lg lg:text-xl font-black tracking-[0.12em] sm:tracking-[0.14em] text-sultan-gold block leading-none">NATURE EDEN</span>
                    <span class="hidden min-[380px]:block text-[8px] sm:text-[9px] font-bold tracking-[0.2em] text-sultan-cream/85 mt-1 uppercase">GEMS AND JEWELRY</span>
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
           <div class="flex items-center justify-end gap-2.5 sm:gap-3 whitespace-nowrap lg:justify-self-end">

            {{-- Ikon search: tampil di md sampai di bawah xl --}}
            <a href="{{ route('gems.index') }}" aria-label="Cari batu"
            class="hidden md:inline-flex xl:hidden h-10 w-10 items-center justify-center rounded-full border border-sultan-gold/40 text-sultan-gold hover:bg-sultan-emerald-deep transition">
                <i class="fa fa-search text-xs"></i>
            </a>

            {{-- Kotak search: hanya tampil di xl ke atas --}}
                <form action="{{ route('gems.index') }}" method="GET" class="hidden xl:block relative">
                    <input type="text" name="search" value="{{ request('search') }}" maxlength="100"
                        placeholder="Cari batu, memo, asal..."
                        class="bg-sultan-emerald-deep/60 border border-sultan-gold/40 text-sultan-cream placeholder-sultan-cream/60 text-xs h-10 pl-10 pr-4 rounded-full w-52 focus:w-64 focus:outline-none focus:border-sultan-gold focus:bg-sultan-emerald-deep transition-all duration-300">
                    <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-sultan-gold text-xs pointer-events-none"></i>
                </form>

                @guest
                    <a href="{{ route('login') }}" class="motion-btn inline-flex items-center gap-2 bg-sultan-gold hover:bg-sultan-cream text-sultan-emerald-deep text-[11px] font-extrabold tracking-wider uppercase h-10 px-4 sm:px-5 rounded-full transition shadow-sm">
                        <i class="fa fa-user-circle text-sm"></i>
                        <span>Masuk</span>
                    </a>
                @else
                    <!-- Dropdown akun (tablet/desktop) -->
                    <details id="accountMenu" class="relative hidden sm:block group">
                        <summary class="list-none cursor-pointer select-none flex items-center gap-2.5 h-10 pl-1.5 pr-4 rounded-full bg-sultan-emerald-deep/60 border border-sultan-gold/40 hover:border-sultan-gold transition [&::-webkit-details-marker]:hidden">
                            <span class="w-7 h-7 rounded-full bg-sultan-gold text-sultan-emerald-deep flex items-center justify-center text-[11px] font-black">
                                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                            </span>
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

                <!-- Hamburger (HP/tablet) -->
                <button type="button" id="mobileMenuToggle" aria-expanded="false" aria-controls="mobileNavDrawer" aria-label="Buka menu navigasi"
                        class="lg:hidden w-10 h-10 rounded-xl border border-sultan-gold/50 bg-sultan-emerald-deep/60 text-sultan-gold flex items-center justify-center hover:bg-sultan-gold hover:text-sultan-emerald-deep transition">
                    <i class="fa fa-bars text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Drawer menu HP -->
        <div id="mobileNavDrawer" class="hidden lg:hidden bg-sultan-emerald-deep border-t border-sultan-gold/30 px-4 py-4 space-y-4 max-h-[calc(100vh-7rem)] overflow-y-auto">

            <form action="{{ route('gems.index') }}" method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}" maxlength="100"
                    placeholder="Cari nama batu, memo lab, asal..."
                    class="w-full bg-sultan-emerald/50 border border-sultan-gold/45 text-sultan-cream placeholder-sultan-cream/65 text-sm h-11 pl-10 pr-4 rounded-xl focus:outline-none focus:border-sultan-gold">
                <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-sultan-gold text-xs"></i>
            </form>

            <nav class="space-y-2" aria-label="Navigasi HP">
                <a href="{{ route('home') }}" class="{{ $mBase }} {{ $isHome ? $mOn : $mOff }}">
                    <i class="fa fa-house w-4 text-center"></i> Beranda
                </a>
                <a href="{{ route('gems.index') }}" class="{{ $mBase }} {{ $isKatalog && !request('item_type') ? $mOn : $mOff }}">
                    <i class="fa fa-gem w-4 text-center"></i> Katalog Lelang
                </a>
                <a href="{{ route('posts.index') }}" class="{{ $mBase }} {{ $isInfo ? $mOn : $mOff }}">
                    <i class="fa fa-newspaper w-4 text-center"></i> Info Permata
                </a>
            </nav>

            <div>
                <span class="block text-[10px] font-extrabold uppercase tracking-widest text-sultan-gold/80 mb-2 px-1">Kategori Cepat</span>
                <div class="grid grid-cols-2 gap-2 text-[11px] font-extrabold uppercase tracking-wider">
                    <a href="{{ route('gems.index', ['item_type' => 'loose']) }}" class="{{ $mBase }} justify-center {{ request('item_type') === 'loose' ? $mOn : $mOff }}">Loose Stone</a>
                    <a href="{{ route('gems.index', ['item_type' => 'ring']) }}" class="{{ $mBase }} justify-center {{ request('item_type') === 'ring' ? $mOn : $mOff }}">Ring + Stone</a>
                </div>
            </div>

            @auth
                <div class="pt-4 border-t border-sultan-gold/20 space-y-2">
                    <div class="flex items-center gap-3 px-1 pb-1">
                        <span class="w-10 h-10 rounded-full bg-sultan-gold text-sultan-emerald-deep flex items-center justify-center text-sm font-black flex-shrink-0">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <span class="block text-xs font-extrabold text-sultan-cream uppercase truncate">{{ Auth::user()->name }}</span>
                            <span class="block text-[10px] text-sultan-cream/60 truncate">{{ Auth::user()->email }}</span>
                        </div>
                    </div>

                    <a href="{{ route('account.index') }}" class="{{ $mBase }} {{ $mOff }}"><i class="fa fa-user-circle w-4 text-center"></i> Akun Saya</a>

                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="{{ $mBase }} {{ $mOff }}"><i class="fa fa-crown w-4 text-center text-sultan-gold"></i> Panel Admin</a>
                        <a href="{{ route('admin.posts.index') }}" class="{{ $mBase }} {{ $mOff }}"><i class="fa fa-pen-to-square w-4 text-center"></i> Kelola Info Permata</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST"
                          data-confirm="Apakah Anda yakin ingin keluar dari akun?"
                          data-confirm-title="Keluar Akun"
                          data-confirm-yes="Ya, Keluar">
                        @csrf
                        <button type="submit" class="w-full {{ $mBase }} border-sultan-ruby/50 text-sultan-cream hover:bg-sultan-ruby/20">
                            <i class="fa fa-right-from-bracket w-4 text-center"></i> Keluar
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 bg-sultan-gold text-sultan-emerald-deep text-xs font-extrabold uppercase tracking-widest h-11 rounded-xl">
                    <i class="fa fa-user-circle"></i> Masuk / Daftar
                </a>
            @endauth
        </div>
    </header>


    <!-- Hidden Flash Payload for SweetAlert2 -->
    <div id="sultan-flash-data"
         data-success="{{ session('success') }}"
         data-error="{{ session('error') }}"
         data-validation="{{ $errors->any() ? $errors->first() : '' }}"
         class="hidden"></div>

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281212823970?text={{ rawurlencode('Halo Nature Eden Gems and Jewelry, saya ingin konsultasi batu permata') }}"
       target="_blank" rel="noopener noreferrer"
       class="motion-btn fixed bottom-5 right-5 z-40 bg-sultan-emerald-deep text-sultan-cream border border-sultan-gold/80 shadow-2xl rounded-full px-4 py-2.5 flex items-center gap-2.5 hover:bg-sultan-emerald transition duration-300">
        <span class="text-[11px] font-extrabold tracking-wider uppercase text-sultan-gold hidden sm:inline">Konsultasi Gratis</span>
        <div class="w-8 h-8 bg-[#25D366] text-white rounded-full flex items-center justify-center text-sm shadow">
            <i class="fab fa-whatsapp"></i>
        </div>
    </a>

    <!-- Footer -->
    <footer class="bg-sultan-emerald-deep text-sultan-cream/85 text-xs border-t-4 border-sultan-gold mt-20">
        <div class="container mx-auto px-4 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="brand-emblem w-14 h-14 rounded-full border-2 border-sultan-gold/80 flex-shrink-0"></div>
                    <div class="whitespace-nowrap">
                        <span class="font-serif text-xl font-black tracking-[0.14em] text-sultan-gold block leading-none">NATURE EDEN</span>
                        <span class="text-[9px] font-bold tracking-[0.22em] text-sultan-cream/75 block mt-1 uppercase">GEMS AND JEWELRY</span>
                    </div>
                </div>
                <p class="text-sultan-cream/75 text-xs leading-relaxed">
                    Lelang batu permata eksklusif dan kerajinan ring perak pilihan. Penawaran terbuka dengan jaminan 100% natural bersertifikat memo laboratorium resmi.
                </p>
            </div>
            <div>
                <h4 class="text-sultan-gold font-extrabold uppercase tracking-widest text-xs mb-4">KOLEKSI</h4>
                <ul class="space-y-2.5 text-xs font-bold uppercase tracking-wider">
                    <li><a href="{{ route('gems.index', ['item_type' => 'loose']) }}" class="hover:text-sultan-gold transition">Loose Stone</a></li>
                    <li><a href="{{ route('gems.index', ['item_type' => 'ring']) }}" class="hover:text-sultan-gold transition">Ring + Stone</a></li>
                    <!-- <li><a href="{{ route('gems.index', ['free_resize' => 1]) }}" class="hover:text-sultan-gold transition">Gratis Resize Cincin</a></li> -->
                </ul>
            </div>
            <div>
                <h4 class="text-sultan-gold font-extrabold uppercase tracking-widest text-xs mb-4">KEASLIAN & KEAMANAN</h4>
                <p class="leading-relaxed mb-3 text-xs text-sultan-cream/75">
                    Semua penawaran tercatat transparan dan mengikat. Penawar wajib login untuk menjaga integritas lelang.
                </p>
                <span class="inline-block border border-sultan-gold/60 bg-sultan-emerald/50 text-sultan-gold font-bold text-[10px] tracking-widest px-3 py-1.5 rounded-lg uppercase">
                    100% Natural Guaranteed
                </span>
            </div>
            <div>
                <h4 class="text-sultan-gold font-extrabold uppercase tracking-widest text-xs mb-4">NEWSLETTER</h4>
                <p class="mb-3 text-xs text-sultan-cream/75">Dapatkan info kurasi lelang permata langka setiap minggu.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex">
                    @csrf
                    <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <input type="email" name="email" required placeholder="Email Anda"
                           class="w-full bg-sultan-emerald/40 border border-sultan-gold/40 rounded-l-xl px-3.5 py-2.5 text-xs text-white placeholder-sultan-cream/55 focus:outline-none focus:border-sultan-gold">
                    <button type="submit" class="motion-btn bg-sultan-gold text-sultan-emerald-deep font-extrabold px-4 py-2.5 rounded-r-xl text-xs uppercase tracking-widest hover:bg-sultan-cream transition">
                        JOIN
                    </button>
                </form>
            </div>
        </div>
        <div class="border-t border-sultan-gold/20 py-5 text-center text-sultan-cream/60 text-[10px] tracking-widest uppercase">
            &copy; {{ date('Y') }} NATURE EDEN GEMS AND JEWELRY. ALL RIGHTS RESERVED.
        </div>
    </footer>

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
    </script>

    <script src="{{ asset('js/alerts.js') }}"></script>
    <script src="{{ asset('js/animations.js') }}"></script>
    @stack('scripts')
</body>
</html>