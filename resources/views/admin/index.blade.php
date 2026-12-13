@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <!-- Header -->
    <div class="pb-6 border-b border-sultan-gold/40 mb-8">
        <nav class="text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-2 flex items-center space-x-2">
            <a href="{{ route('home') }}" class="hover:text-sultan-emerald transition">BERANDA</a>

            <span>&rsaquo;</span>
            <span class="text-sultan-emerald-deep font-extrabold">ADMINISTRATOR CONTROL PANEL</span>
        </nav>
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="font-serif text-2xl md:text-3xl font-black text-sultan-emerald-deep uppercase tracking-tight">
                    <i class="fa fa-crown text-sultan-gold mr-2"></i>Admin Panel: Manajemen Lelang
                </h1>
                <p class="text-xs text-zinc-500 mt-1">Publikasikan batu baru, upload galeri &amp; video, serta kelola status lelang.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.contact.edit') }}"
                   class="motion-btn inline-flex items-center space-x-2 bg-white hover:bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-gold/60 px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition shadow-sm">
                    <i class="fa fa-address-book text-[11px] text-sultan-emerald"></i>
                    <span>KELOLA KONTAK</span>
                </a>

                <a href="{{ route('admin.posts.index') }}"
                   class="motion-btn inline-flex items-center space-x-2 bg-sultan-gold hover:bg-sultan-emerald text-sultan-emerald-deep hover:text-sultan-cream px-5 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition shadow-sm">
                    <i class="fa fa-newspaper text-[10px]"></i>
                    <span>KELOLA INFO BATU</span>
                </a>

                <a href="{{ route('gems.index') }}" target="_blank" rel="noopener noreferrer"
                   class="motion-btn inline-flex items-center space-x-2 bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream px-5 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition shadow-sm">
                    <span>LIHAT LIVE KATALOG</span>
                    <i class="fa fa-external-link-alt text-[10px] text-sultan-gold"></i>
                </a>

                <a href="{{ route('admin.newsletter.index') }}"
                   class="motion-btn inline-flex items-center space-x-2 bg-white hover:bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-gold/60 px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition shadow-sm">
                    <i class="fa fa-envelope text-[11px] text-sultan-emerald"></i>
                    <span>SUBSCRIBER</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                class="motion-btn inline-flex items-center space-x-2 bg-white hover:bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-gold/60 px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition shadow-sm">
                    <i class="fa fa-users text-[11px] text-sultan-emerald"></i>
                    <span>KELOLA USER</span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                class="motion-btn inline-flex items-center space-x-2 bg-white hover:bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-gold/60 px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-widest transition shadow-sm">
                    <i class="fa fa-truck-fast text-[11px] text-sultan-emerald"></i>
                    <span>PESANAN &amp; RESI</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Kotak Statistik -->
    <div class="gsap-card-grid grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
        <div class="gsap-card border border-sultan-gold/40 rounded-2xl p-5 bg-white shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sultan-emerald block mb-1">TOTAL BATU</span>
            <span class="text-2xl font-black text-sultan-emerald-deep">{{ $totalGems }}</span>
            <span class="text-[10px] text-zinc-500 block mt-1">Koleksi terdaftar</span>
        </div>
        <div class="gsap-card border border-sultan-gold/40 rounded-2xl p-5 bg-emerald-luxury text-sultan-cream shadow-md">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sultan-gold block mb-1">LELANG AKTIF</span>
            <span class="text-2xl font-black text-white">{{ $activeGems }}</span>
            <span class="text-[10px] text-sultan-cream/80 block mt-1">Sedang berlangsung</span>
        </div>
        <div class="gsap-card border border-sultan-gold/40 rounded-2xl p-5 bg-white shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sultan-emerald block mb-1">TOTAL BID MASUK</span>
            <span class="text-2xl font-black text-sultan-emerald-deep">{{ $totalBids }}</span>
            <span class="text-[10px] text-zinc-500 block mt-1">Tawaran diajukan</span>
        </div>
        <div class="gsap-card border border-sultan-gold/40 rounded-2xl p-5 bg-white shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sultan-emerald block mb-1">TOTAL PENAWAR</span>
            <span class="text-2xl font-black text-sultan-emerald-deep">{{ $totalUsers }}</span>
            <span class="text-[10px] text-zinc-500 block mt-1">Pengguna terdaftar</span>
        </div>
    </div>

    <!-- 2 Kolom: Form Input (Kiri) & Daftar Batu (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- FORM TAMBAH BATU -->
        <div class="lg:col-span-5">
            <div class="border border-sultan-gold/50 rounded-3xl p-6 bg-white shadow-sm">
                <div class="flex items-center space-x-2.5 border-b border-zinc-200 pb-3.5 mb-5">
                    <span class="w-2.5 h-2.5 bg-sultan-emerald rounded-full"></span>
                    <h2 class="font-serif font-black text-base uppercase tracking-wider text-sultan-emerald-deep">Publikasikan Batu Baru</h2>
                </div>

                @if($errors->any())
                    <div class="bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl mb-4 font-bold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Judul Permata / Akik *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Natural Royal Blue Sapphire Ceylon 3.45 Cts"
                            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                    </div>

                    @include('partials.gem_specs', ['gem' => null, 'categories' => $categories])

                    <div>
                        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Berat Karat (Angka) *</label>
                        <input type="text" name="carat" value="{{ old('carat') }}" required placeholder="Contoh: 3.45"
                            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Dimensi Ukuran</label>
                            <input type="text" name="dimensions" value="{{ old('dimensions') }}" placeholder="Contoh: 9.2 x 7.1 x 5.4 mm"
                                class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                        </div>
                        <div>
                            <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Asal / Origin</label>
                            <input type="text" name="origin" value="{{ old('origin') }}" placeholder="Contoh: Sri Lanka / Ceylon"
                                class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                        </div>
                    </div>

                    <div>
                        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Sertifikat / Memo Lab</label>
                        <input type="text" name="certificate" value="{{ old('certificate') }}" placeholder="Contoh: GRI Lab Certified Memo"
                            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                    </div>

                    <div class="flex items-center space-x-2 pt-1 pb-1">
                        <input type="checkbox" id="free_resize" name="is_free_resize" value="1" {{ old('is_free_resize') ? 'checked' : '' }} class="rounded border-zinc-300 accent-sultan-emerald">
                        <label for="free_resize" class="font-bold text-zinc-700 cursor-pointer">Sediakan Layanan Free Resize Cincin</label>
                    </div>

                    <div>
                        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Waktu Penutupan Lelang *</label>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time', now()->addDays(3)->format('Y-m-d\TH:i')) }}" required
                            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">
                    </div>

                    <!-- UPLOAD FOTO UTAMA -->
                    <div class="bg-sultan-cream/60 border border-zinc-200 rounded-2xl p-3.5 space-y-2">
                        <label class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">
                            <i class="fa fa-camera mr-1 text-sultan-emerald"></i> Upload Foto Utama Permata
                        </label>
                        <input type="file" name="image_file" id="create_main_img_input" accept="image/jpeg,image/png,image/webp"
                            class="w-full border border-zinc-200 rounded-xl p-2 text-xs bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-extrabold file:uppercase file:bg-sultan-emerald file:text-white hover:file:bg-sultan-emerald-deep cursor-pointer">
                        <img id="create_main_preview" src="" alt="Preview" class="hidden w-20 h-20 object-cover rounded-xl border border-sultan-gold/50">
                        <span class="text-[10px] text-zinc-500 block">Format JPG, PNG, WebP (maks. 10MB).</span>
                    </div>

                    <!-- UPLOAD GALERI -->
                    <div class="bg-sultan-cream/60 border border-zinc-200 rounded-2xl p-3.5 space-y-1.5">
                        <label class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">
                            <i class="fa fa-images mr-1 text-sultan-emerald"></i> Upload Galeri Foto Tambahan
                        </label>
                        <input type="file" name="gallery_files[]" multiple accept="image/jpeg,image/png,image/webp"
                            class="w-full border border-zinc-200 rounded-xl p-2 text-xs bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-extrabold file:uppercase file:bg-sultan-emerald file:text-white hover:file:bg-sultan-emerald-deep cursor-pointer">
                        <span class="text-[10px] text-zinc-500 block">Pilih beberapa foto sekaligus (samping, belakang, di jari, memo lab).</span>
                    </div>

                    <!-- UPLOAD VIDEO -->
                    <div class="bg-sultan-cream/60 border border-zinc-200 rounded-2xl p-3.5 space-y-2">
                        <label class="font-extrabold uppercase tracking-wider block text-sultan-emerald-deep">
                            <i class="fa fa-video mr-1 text-sultan-emerald"></i> Video Kilau Permata / 360&deg; (Opsional)
                        </label>
                        <input type="file" name="video_file" accept="video/mp4,video/quicktime,video/webm"
                            class="w-full border border-zinc-200 rounded-xl p-2 text-xs bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-extrabold file:uppercase file:bg-sultan-emerald file:text-white hover:file:bg-sultan-emerald-deep cursor-pointer">
                        <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="Atau link YouTube: https://www.youtube.com/watch?v=..."
                            class="w-full border border-zinc-200 rounded-xl p-2 text-xs bg-white focus:outline-none focus:border-sultan-emerald">
                    </div>

                    <div>
                        <label class="font-extrabold uppercase tracking-wider block mb-1 text-sultan-emerald-deep">Deskripsi Singkat</label>
                        <textarea name="description" rows="3" placeholder="Tuliskan keterangan kilau kristal, luster, transparansi, dll..."
                            class="w-full border border-zinc-300 rounded-xl p-2.5 focus:outline-none focus:border-sultan-emerald bg-white">{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="motion-btn w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest py-3.5 rounded-xl shadow-md transition">
                        PUBLIKASIKAN KE KATALOG LELANG
                    </button>
                </form>
            </div>
        </div>

        <!-- DAFTAR SEMUA BATU LELANG -->
        <div class="lg:col-span-7">
            <div class="border border-sultan-gold/40 rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex justify-between items-center border-b border-zinc-200 pb-4 mb-6">
                    <div>
                        <h2 class="font-serif font-black text-base uppercase tracking-wider text-sultan-emerald-deep">Daftar Semua Koleksi Lelang</h2>
                        <span class="text-xs text-zinc-400">Total {{ $gems->total() }} barang di database</span>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($gems as $gem)
                    @php
                        $isEnded = $gem->isEnded();
                        $highestBid = $gem->bids->sortByDesc('bid_amount')->first();
                    @endphp
                    <div class="border border-zinc-200 rounded-2xl p-4 flex flex-col md:flex-row items-center gap-4 hover:border-sultan-emerald transition">
                        <img src="{{ $gem->image_url }}" alt="{{ $gem->title }}"
                             onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                             class="w-20 h-20 object-cover rounded-xl border border-zinc-200 flex-shrink-0">

                        <div class="flex-grow text-xs w-full">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
                                <span class="text-[9px] font-extrabold uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-sultan-emerald-tint text-sultan-emerald">
                                    {{ $gem->category ? $gem->category->name : 'Permata' }}
                                </span>
                                <span class="text-[9px] font-extrabold uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-zinc-100 text-zinc-600">
                                    {{ $gem->item_type === 'ring' ? 'RING + STONE' : 'LOOSE STONE' }}
                                </span>
                                @if(!$isEnded)
                                    <span class="text-[9px] font-extrabold text-sultan-cream bg-sultan-emerald px-2.5 py-0.5 rounded-full">AKTIF</span>
                                @else
                                    <span class="text-[9px] font-extrabold text-zinc-500 bg-zinc-100 px-2.5 py-0.5 rounded-full">BERAKHIR</span>
                                @endif
                            </div>

                            <h3 class="font-extrabold text-sultan-emerald-deep uppercase leading-tight line-clamp-1">{{ $gem->title }}</h3>

                            <div class="grid grid-cols-2 gap-2 mt-2 text-zinc-500">
                                <div>Bid Tertinggi: <strong class="text-sultan-emerald">Rp {{ number_format($gem->current_bid, 0, ',', '.') }}</strong></div>
                                <div>Total Bid: <strong class="text-sultan-emerald-deep">{{ $gem->bids->count() }}x</strong></div>
                                @if($gem->buy_now_price)
                                    <div>Buy Now: <strong class="text-sultan-emerald-deep">Rp {{ number_format($gem->buy_now_price, 0, ',', '.') }}</strong></div>
                                @endif
                            </div>

                            @if($isEnded && $highestBid)
                                <div class="mt-2 text-[11px] text-sultan-emerald-deep bg-sultan-gold-soft/50 p-2 rounded-xl border border-sultan-gold/40">
                                    <i class="fa fa-crown text-sultan-gold mr-1"></i> Pemenang: <strong>{{ $highestBid->user ? $highestBid->user->name : 'User' }}</strong> (Rp {{ number_format($highestBid->bid_amount, 0, ',', '.') }})
                                </div>
                            @endif
                        </div>

                        <!-- TOMBOL KELOLA -->
                        <div class="flex flex-wrap md:flex-col gap-1.5 w-full md:w-36 flex-shrink-0 text-[10px]">
                            <a href="{{ route('gems.show', $gem->slug) }}" target="_blank" rel="noopener noreferrer"
                               class="motion-btn flex-1 md:flex-none text-center bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold py-2 rounded-lg transition uppercase">
                                LIHAT
                            </a>

                            <a href="{{ route('admin.gem.edit', $gem->id) }}"
                               class="motion-btn flex-1 md:flex-none text-center bg-sultan-emerald-tint hover:bg-sultan-gold hover:text-sultan-emerald-deep text-sultan-emerald-deep border border-sultan-emerald/25 font-extrabold py-2 rounded-lg transition uppercase">
                                EDIT
                            </a>

                            @if(!$isEnded)
                                <form action="{{ route('admin.gem.close', $gem->id) }}" method="POST"
                                      data-confirm="Tutup lelang '{{ $gem->title }}' sekarang? Barang akan langsung berstatus TERJUAL ke penawar tertinggi."
                                      data-confirm-title="Tutup Lelang"
                                      data-confirm-yes="Ya, Tutup Lelang"
                                      class="flex-1 md:flex-none">
                                    @csrf
                                    <button type="submit" class="w-full text-center bg-sultan-gold-soft hover:bg-sultan-gold text-sultan-emerald-deep font-extrabold py-2 rounded-lg transition uppercase">
                                        TUTUP (JUAL)
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.gem.extend', $gem->id) }}" method="POST" class="flex-1 md:flex-none">
                                    @csrf
                                    <button type="submit" class="w-full text-center bg-sultan-emerald-tint hover:bg-sultan-emerald hover:text-white text-sultan-emerald font-extrabold py-2 rounded-lg transition uppercase">
                                        +24 JAM
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.destroy', $gem->id) }}" method="POST"
                                  data-confirm="Hapus permanen koleksi '{{ $gem->title }}'? Semua riwayat bid juga akan dihapus."
                                  data-confirm-title="Hapus Koleksi"
                                  data-confirm-icon="warning"
                                  data-confirm-yes="Ya, Hapus"
                                  class="flex-1 md:flex-none">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-center text-sultan-ruby hover:bg-sultan-ruby hover:text-white py-1.5 rounded-lg font-extrabold transition uppercase">
                                    HAPUS
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 text-zinc-400 text-xs">
                        Belum ada koleksi permata. Silakan gunakan formulir di samping untuk menambahkan batu baru.
                    </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $gems->links() }}
                </div>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    document.getElementById('create_main_img_input')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const preview = document.getElementById('create_main_preview');
        if (!file || !preview) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    });
</script>
@endpush
@endsection