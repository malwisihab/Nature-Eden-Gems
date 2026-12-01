@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <nav class="text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-6 flex items-center space-x-2">
        <a href="{{ route('home') }}" class="hover:text-sultan-emerald transition">BERANDA</a>
        <span>&rsaquo;</span>
        <span class="text-sultan-emerald-deep font-extrabold">MY ACCOUNT</span>
    </nav>

    @php
        $isAdmin = $user->isAdmin();
    @endphp

    <!-- BANNER ADMINISTRATOR -->
    @if($isAdmin)
    <div class="gsap-reveal bg-emerald-luxury text-sultan-cream rounded-3xl p-6 md:p-8 mb-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl border border-sultan-gold/60">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 bg-sultan-gold text-sultan-emerald-deep rounded-full flex items-center justify-center font-black text-xl shadow">
                <i class="fa fa-crown"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-serif text-lg md:text-xl font-black uppercase tracking-wider text-sultan-cream">Control Panel Administrator</h2>
                    <span class="bg-sultan-emerald-deep border border-sultan-gold/50 text-[9px] font-extrabold tracking-widest px-2.5 py-0.5 rounded-full text-sultan-gold">OWNER PRIVILEGE</span>
                </div>
                <p class="text-xs text-sultan-cream/80 mt-1">Anda memiliki akses penuh untuk menerbitkan batu lelang baru, mengedit, menutup, atau menghapus lelang.</p>
            </div>
        </div>
        <a href="{{ route('admin.index') }}" class="motion-btn bg-sultan-gold hover:bg-sultan-cream text-sultan-emerald-deep font-extrabold text-xs uppercase tracking-widest px-6 py-3.5 rounded-xl transition shadow-lg flex items-center space-x-2 flex-shrink-0">
            <span>BUKA ADMIN PANEL</span>
            <i class="fa fa-arrow-right text-xs"></i>
        </a>
    </div>
    @endif

    <!-- Header Profil -->
    <div class="gsap-reveal border border-sultan-gold/40 rounded-3xl p-6 md:p-8 bg-white mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-sm">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-sultan-emerald text-sultan-gold border-2 border-sultan-gold rounded-full flex items-center justify-center font-black text-2xl uppercase shadow-sm">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="font-serif text-xl md:text-2xl font-black uppercase tracking-tight text-sultan-emerald-deep">{{ $user->name }}</h1>
                    @if($isAdmin)
                        <span class="bg-sultan-emerald text-sultan-gold text-[9px] font-extrabold uppercase tracking-widest px-2.5 py-1 rounded-full">ADMINISTRATOR</span>
                    @else
                        <span class="bg-sultan-emerald-tint border border-sultan-emerald/30 text-sultan-emerald text-[9px] font-extrabold uppercase tracking-widest px-2.5 py-1 rounded-full">VERIFIED BIDDER</span>
                    @endif
                </div>
                <p class="text-xs text-zinc-500 mt-1">{{ $user->email }} &bull; Terdaftar sejak {{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($isAdmin)
                <a href="{{ route('admin.index') }}" class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest px-5 py-3 rounded-xl transition shadow">
                    <i class="fa fa-crown text-sultan-gold mr-1.5"></i> KELOLA LELANG
                </a>
            @endif
            <form action="{{ route('logout') }}" method="POST"
                  data-confirm="Apakah Anda yakin ingin keluar dari akun?"
                  data-confirm-title="Keluar Akun"
                  data-confirm-yes="Ya, Keluar">
                @csrf
                <button type="submit" class="motion-btn border border-zinc-300 hover:border-sultan-ruby hover:text-sultan-ruby text-zinc-700 font-extrabold text-xs uppercase tracking-widest px-5 py-3 rounded-xl transition">
                    KELUAR
                </button>
            </form>
        </div>
    </div>

    <!-- 3 Kotak Ringkasan -->
    <div class="gsap-card-grid grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="gsap-card border border-sultan-gold/40 rounded-3xl p-6 bg-white shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sultan-emerald block mb-1">TOTAL TAWARAN DIAJUKAN</span>
            <span class="text-3xl font-black text-sultan-emerald-deep">{{ $totalBidsPlaced }}x</span>
            <p class="text-xs text-zinc-500 mt-1">Aktivitas pasang bid Anda</p>
        </div>
        <div class="gsap-card border border-sultan-gold/40 rounded-3xl p-6 bg-white shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sultan-emerald block mb-1">POSISI BID TERTINGGI</span>
            <span class="text-3xl font-black text-sultan-emerald">{{ $leadingCount }}</span>
            <p class="text-xs text-zinc-500 mt-1">Lelang yang sedang Anda pimpin</p>
        </div>
        <div class="gsap-card border border-sultan-gold/40 rounded-3xl p-6 bg-emerald-luxury text-sultan-cream shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sultan-gold block mb-1">LELANG DIMENANGKAN</span>
            <span class="text-3xl font-black text-white">{{ $wonCount }}</span>
            <p class="text-xs text-sultan-cream/80 mt-1">Koleksi batu yang berhasil dimenangkan</p>
        </div>
    </div>

    <!-- Daftar Lelang Yang Pernah Diikuti -->
    <div class="gsap-reveal border border-sultan-gold/40 rounded-3xl p-6 md:p-8 bg-white shadow-sm">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-zinc-200 pb-4 mb-6 gap-2">
            <div>
                <h2 class="font-serif font-black text-lg uppercase tracking-wider text-sultan-emerald-deep">Lelang Yang Anda Ikuti</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Pantau status penawaran Anda secara real-time</p>
            </div>
            <a href="{{ route('gems.index') }}" class="text-xs font-extrabold uppercase tracking-wider text-sultan-emerald hover:underline">
                CARI BATU LAIN &rsaquo;
            </a>
        </div>

        <div class="space-y-4">
            @forelse($participatedGems as $gem)
                @php
                    $highestBid = $gem->bids->first();
                    $userHighestBid = $gem->bids->where('user_id', $user->id)->first();
                    $winnerId = $gem->winner_id ?: ($highestBid->user_id ?? null);
                    $isEnded = $gem->isEnded();
                    $isLeading = $highestBid && (int) $highestBid->user_id === (int) $user->id;
                    $isWinner = $isEnded && $winnerId && (int) $winnerId === (int) $user->id;
                @endphp

                <div class="border border-zinc-200 rounded-2xl p-4 md:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-5 hover:border-sultan-emerald transition">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $gem->image_url }}" alt="{{ $gem->title }}"
                             onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                             class="w-16 h-16 md:w-20 md:h-20 object-cover rounded-xl border border-zinc-200 flex-shrink-0">
                        <div>
                            <span class="text-[9px] font-extrabold uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-sultan-emerald-tint text-sultan-emerald">
                                {{ $gem->category ? $gem->category->name : 'Permata' }}
                            </span>
                            <h3 class="font-extrabold text-sm md:text-base text-sultan-emerald-deep uppercase mt-1 leading-tight">
                                {{ $gem->title }}
                            </h3>
                            <div class="text-xs text-zinc-500 mt-1 flex flex-wrap gap-x-4 gap-y-1">
                                <span>Tawaran Anda: <strong class="text-sultan-ring">Rp {{ number_format($userHighestBid->bid_amount ?? 0, 0, ',', '.') }}</strong></span>
                                <span>Bid Tertinggi: <strong class="text-sultan-emerald">Rp {{ number_format($gem->current_bid, 0, ',', '.') }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-row md:flex-col items-center md:items-end justify-between w-full md:w-auto gap-3">
                        <div>
                            @if($isEnded)
                                @if($isWinner)
                                    <span class="bg-sultan-gold text-sultan-emerald-deep text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full">
                                        <i class="fa fa-trophy mr-1"></i> ANDA PEMENANG
                                    </span>
                                @else
                                    <span class="bg-zinc-100 text-zinc-500 text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full">
                                        LELANG SELESAI
                                    </span>
                                @endif
                            @else
                                @if($isLeading)
                                    <span class="bg-sultan-emerald text-sultan-cream text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full">
                                        <i class="fa fa-crown text-sultan-gold mr-1"></i> MEMIMPIN
                                    </span>
                                @else
                                    <span class="bg-sultan-ruby/10 border border-sultan-ruby/40 text-sultan-ruby text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full">
                                        DISALIP PENAWAR LAIN
                                    </span>
                                @endif
                            @endif
                        </div>

                        <div>
                            @if($isWinner)
                                <a href="https://wa.me/6281234567890?text={{ rawurlencode('Halo Admin Nature Eden Gems, saya menang lelang ' . $gem->title . ' dengan bid Rp ' . number_format($gem->current_bid, 0, ',', '.')) }}"
                                   target="_blank" rel="noopener noreferrer"
                                   class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest px-4 py-2.5 rounded-xl transition inline-block shadow-sm">
                                    KLAIM VIA WHATSAPP &rsaquo;
                                </a>
                            @else
                                <a href="{{ route('gems.show', $gem->slug) }}"
                                   class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest px-4 py-2.5 rounded-xl transition inline-block shadow-sm">
                                    {{ $isEnded ? 'LIHAT DETAIL' : 'BID LAGI SEKARANG' }} &rsaquo;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fa fa-gem text-3xl text-sultan-emerald/40 mb-3 block"></i>
                    <h3 class="font-serif font-black text-base uppercase tracking-wider text-sultan-emerald-deep">Belum Mengikuti Lelang</h3>
                    <p class="text-xs text-zinc-500 mt-1 max-w-sm mx-auto">
                        Anda belum pernah mengajukan tawaran BID. Jelajahi ratusan batu mulia terkurasi dan ajukan tawaran pertama Anda.
                    </p>
                    <a href="{{ route('gems.index') }}" class="motion-btn inline-block mt-4 bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest px-6 py-3 rounded-xl transition shadow">
                        JELAJAHI KATALOG LELANG
                    </a>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection