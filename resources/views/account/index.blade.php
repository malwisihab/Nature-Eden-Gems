@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <nav class="hidden lg:flex text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-6 items-center space-x-2">
        <a href="{{ route('home') }}" class="hover:text-sultan-emerald transition">BERANDA</a>
        <span>&rsaquo;</span>
        <span class="text-sultan-emerald-deep font-extrabold">MY ACCOUNT</span>
    </nav>

    @php
        $isAdmin = $user->isAdmin();
        $openProfileSettings = $errors->any() || empty($user->whatsapp);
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
    <div class="gsap-reveal border border-sultan-gold/40 rounded-3xl p-6 md:p-8 bg-white mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-sm">
        <div class="flex items-center space-x-4">
            @if($user->avatar)
                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer"
                     class="w-16 h-16 rounded-full object-cover border-2 border-sultan-gold shadow-sm flex-shrink-0">
            @else
                <div class="w-16 h-16 bg-sultan-emerald text-sultan-gold border-2 border-sultan-gold rounded-full flex items-center justify-center font-black text-2xl uppercase shadow-sm flex-shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="font-serif text-xl md:text-2xl font-black uppercase tracking-tight text-sultan-emerald-deep truncate">{{ $user->name }}</h1>
                    @if($isAdmin)
                        <span class="bg-sultan-emerald text-sultan-gold text-[9px] font-extrabold uppercase tracking-widest px-2.5 py-1 rounded-full">ADMINISTRATOR</span>
                    @else
                        <span class="bg-sultan-emerald-tint border border-sultan-emerald/30 text-sultan-emerald text-[9px] font-extrabold uppercase tracking-widest px-2.5 py-1 rounded-full">VERIFIED BIDDER</span>
                    @endif
                    @if($user->google_id)
                        <span class="bg-zinc-100 border border-zinc-200 text-zinc-600 text-[9px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full">GOOGLE</span>
                    @endif
                </div>
                <p class="text-xs text-zinc-500 mt-1 truncate">{{ $user->email }} &bull; Terdaftar sejak {{ $user->created_at->format('d M Y') }}</p>
                <p class="text-xs text-sultan-emerald font-bold mt-1">
                    <i class="fa-brands fa-whatsapp mr-1"></i>
                    {{ $user->whatsapp ?: 'Nomor WhatsApp belum diisi' }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" id="toggleEditProfileBtn"
                    aria-expanded="{{ $openProfileSettings ? 'true' : 'false' }}"
                    class="motion-btn bg-sultan-emerald-tint hover:bg-sultan-emerald text-sultan-emerald-deep hover:text-sultan-cream border border-sultan-emerald/30 font-extrabold text-xs uppercase tracking-widest px-5 py-3 rounded-xl transition">
                <i class="fa fa-user-pen mr-1.5"></i> EDIT PROFIL
            </button>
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

    <!-- Pengaturan & Edit Profil -->
    <section id="edit-profil" class="{{ $openProfileSettings ? '' : 'hidden' }} mb-8 border border-sultan-gold/50 rounded-3xl p-6 md:p-8 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-zinc-200 pb-4 mb-6">
            <div>
                <h2 class="font-serif font-black text-lg uppercase tracking-wider text-sultan-emerald-deep">Pengaturan Profil</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Perbarui nama, nomor WhatsApp untuk klaim lelang, serta keamanan kata sandi akun Anda.</p>
            </div>
            <button type="button" id="closeEditProfileBtn" class="text-xs font-extrabold uppercase tracking-wider text-zinc-400 hover:text-sultan-emerald">
                Tutup
            </button>
        </div>

        @if(empty($user->whatsapp))
            <div class="mb-6 bg-sultan-gold/20 border border-sultan-gold text-sultan-emerald-deep text-xs font-bold p-3.5 rounded-xl">
                Nomor WhatsApp Anda masih kosong. Lengkapi sekarang agar admin mudah menghubungi Anda jika memenangkan lelang.
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Form Edit Data Profil -->
            <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <h3 class="text-xs font-extrabold uppercase tracking-widest text-sultan-emerald border-b border-zinc-100 pb-2">
                    Data Diri &amp; Kontak
                </h3>

                <div>
                    <label for="prof_name" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Nama Lengkap</label>
                    <input id="prof_name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-sm lg:text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                </div>

                <div>
                    <label for="prof_email" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Alamat Email</label>
                    <input id="prof_email" type="email" value="{{ $user->email }}" disabled
                           class="w-full border border-zinc-200 bg-zinc-50 text-zinc-500 rounded-xl px-4 py-3 text-sm lg:text-xs cursor-not-allowed">
                    <span class="text-[10px] text-zinc-400 block mt-1">Email akun terhubung permanen untuk keamanan transaksi lelang.</span>
                </div>

                <div>
                    <label for="prof_whatsapp" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Nomor WhatsApp</label>
                    <input id="prof_whatsapp" type="tel" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}" required inputmode="numeric" placeholder="08123456789"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-sm lg:text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                    <span class="text-[10px] text-zinc-400 block mt-1">Contoh: 08123456789 (dipakai admin menghubungi pemenang lelang).</span>
                </div>

                <button type="submit" class="motion-btn w-full sm:w-auto bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-widest uppercase px-6 py-3 rounded-xl transition shadow">
                    Simpan Profil
                </button>
            </form>

            <!-- Form Ubah / Buat Kata Sandi -->
            <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <h3 class="text-xs font-extrabold uppercase tracking-widest text-sultan-emerald border-b border-zinc-100 pb-2">
                    {{ $user->hasPassword() ? 'Ubah Kata Sandi' : 'Buat Kata Sandi (Opsional)' }}
                </h3>

                @if(!$user->hasPassword())
                    <p class="text-xs text-zinc-500">
                        Akun Anda saat ini masuk lewat Google. Buat kata sandi jika ingin juga bisa login memakai email &amp; password.
                    </p>
                @else
                    <div>
                        <label for="prof_cur_pwd" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Kata Sandi Saat Ini</label>
                        <input id="prof_cur_pwd" type="password" name="current_password" required autocomplete="current-password"
                               class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-sm lg:text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                    </div>
                @endif

                <div>
                    <label for="prof_new_pwd" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Kata Sandi Baru</label>
                    <input id="prof_new_pwd" type="password" name="password" required minlength="8" autocomplete="new-password"
                           placeholder="Min. 8 karakter (huruf & angka)"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-sm lg:text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                </div>

                <div>
                    <label for="prof_new_pwd_conf" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input id="prof_new_pwd_conf" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                           placeholder="Ulangi kata sandi baru"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-sm lg:text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                </div>

                <button type="submit" class="motion-btn w-full sm:w-auto border border-sultan-emerald text-sultan-emerald hover:bg-sultan-emerald hover:text-sultan-cream font-extrabold text-xs tracking-widest uppercase px-6 py-3 rounded-xl transition">
                    {{ $user->hasPassword() ? 'Perbarui Kata Sandi' : 'Simpan Kata Sandi' }}
                </button>
            </form>
        </div>
    </section>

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
                                @php
                                    $shipStatus = $gem->shipping_status ?? 'pending_payment';
                                    $claimWa = \App\Models\SiteSetting::contact()['whatsapp'] ?? config('contact.whatsapp', '6281212823970');
                                    $claimMsg = 'Halo Admin Nature Eden Gems, saya menang lelang ' . $gem->title . ' dengan bid Rp ' . number_format($gem->current_bid, 0, ',', '.');
                                @endphp

                                <div class="flex flex-col items-start md:items-end gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-emerald/20">
                                        Status: {{ $gem->shippingStatusLabel() }}
                                    </span>

                                    @if($gem->tracking_number)
                                        <div class="bg-sultan-cream border border-sultan-gold/50 rounded-xl px-3 py-2 text-[11px] text-sultan-emerald-deep md:text-right space-y-1">
                                            <div>
                                                <strong>{{ $gem->courier ?: 'Kurir' }}:</strong>
                                                <code class="font-mono font-bold">{{ $gem->tracking_number }}</code>
                                            </div>
                                            <div class="flex flex-wrap md:justify-end gap-2">
                                                <button type="button" onclick="navigator.clipboard?.writeText('{{ $gem->tracking_number }}'); alert('Resi disalin!');"
                                                        class="text-[10px] font-extrabold uppercase text-sultan-emerald hover:underline">
                                                    Salin Resi
                                                </button>
                                                @if($gem->trackingUrl())
                                                    <a href="{{ $gem->trackingUrl() }}" target="_blank" rel="noopener noreferrer"
                                                       class="text-[10px] font-extrabold uppercase text-sultan-emerald-deep bg-sultan-gold/40 px-2 py-0.5 rounded hover:bg-sultan-gold transition">
                                                        Lacak Paket &rsaquo;
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if($shipStatus === 'pending_payment')
                                        <a href="https://wa.me/{{ $claimWa }}?text={{ rawurlencode($claimMsg) }}"
                                           target="_blank" rel="noopener noreferrer"
                                           class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest px-4 py-2.5 rounded-xl transition inline-block shadow-sm">
                                            KLAIM VIA WHATSAPP &rsaquo;
                                        </a>
                                    @endif
                                </div>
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

@push('scripts')
<script>
    (function () {
        const panel = document.getElementById('edit-profil');
        const toggleBtn = document.getElementById('toggleEditProfileBtn');
        const closeBtn = document.getElementById('closeEditProfileBtn');
        if (!panel || !toggleBtn) return;

        function setOpen(open) {
            panel.classList.toggle('hidden', !open);
            toggleBtn.setAttribute('aria-expanded', String(open));
            if (open) {
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        toggleBtn.addEventListener('click', () => setOpen(panel.classList.contains('hidden')));
        closeBtn?.addEventListener('click', () => setOpen(false));

        if (window.location.hash === '#edit-profil') {
            setOpen(true);
        }
    })();
</script>
@endpush
@endsection