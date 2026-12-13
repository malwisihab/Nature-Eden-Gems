@extends('layouts.app')

@section('title', 'Kelola Pesanan & Resi - Admin Nature Eden')

@section('content')
<div class="container mx-auto px-4 py-8 md:py-10 max-w-5xl">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-sultan-gold block">Control Panel Admin</span>
            <h1 class="font-serif text-2xl md:text-3xl font-black text-sultan-emerald-deep">Pesanan Pemenang &amp; Resi</h1>
            <p class="text-xs text-zinc-500 mt-1">Atur status pembayaran, nama kurir, dan nomor resi untuk pemenang lelang.</p>
        </div>
        <a href="{{ route('admin.index') }}"
           class="inline-flex items-center gap-2 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
            &larr; Panel Admin
        </a>
    </div>

    <!-- Filter Status -->
    <div class="flex flex-wrap gap-2 mb-6 text-[11px] font-extrabold uppercase tracking-wider">
        <a href="{{ route('admin.orders.index') }}"
           class="px-3.5 py-2 rounded-xl border transition {{ !request('status') ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-zinc-600 border-zinc-200 hover:border-sultan-gold' }}">
            Semua
        </a>
        @foreach(\App\Models\Gem::SHIPPING_STATUSES as $k => $label)
            <a href="{{ route('admin.orders.index', ['status' => $k]) }}"
               class="px-3.5 py-2 rounded-xl border transition {{ request('status') === $k ? 'bg-sultan-emerald text-sultan-cream border-sultan-emerald' : 'bg-white text-zinc-600 border-zinc-200 hover:border-sultan-gold' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if($errors->any())
        <div class="bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl mb-5 font-bold">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($orders as $gem)
            @php
                $topBid = $gem->bids->first();
                $winnerUser = $gem->winner ?: $topBid?->user;
                $status = $gem->shipping_status ?? 'pending_payment';
                $statusClass = match($status) {
                    'processing' => 'bg-amber-100 text-amber-800',
                    'shipped'    => 'bg-sky-100 text-sky-800',
                    'completed'  => 'bg-sultan-emerald text-sultan-cream',
                    'cancelled'  => 'bg-sultan-ruby text-white',
                    default      => 'bg-sultan-gold-soft text-sultan-emerald-deep',
                };
            @endphp

            <div class="bg-white border border-sultan-gold/40 rounded-3xl p-5 shadow-sm space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ $gem->image_url }}" alt="{{ $gem->title }}"
                             onerror="this.onerror=null;this.src=window.GEM_PLACEHOLDER"
                             class="w-16 h-16 object-cover rounded-xl border border-zinc-200 flex-shrink-0">
                        <div class="text-xs space-y-1">
                            <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $statusClass }}">
                                {{ $gem->shippingStatusLabel() }}
                            </span>
                            <h2 class="font-extrabold text-sm text-sultan-emerald-deep uppercase leading-tight">{{ $gem->title }}</h2>
                            <p class="text-zinc-500">
                                Harga Menang: <strong class="text-sultan-emerald">Rp {{ number_format($gem->current_bid, 0, ',', '.') }}</strong>
                            </p>
                        </div>
                    </div>

                    @if($winnerUser)
                        <div class="bg-sultan-cream/70 border border-zinc-200 rounded-2xl px-4 py-2.5 text-xs space-y-1 md:text-right">
                            <div class="font-extrabold text-sultan-emerald-deep">
                                <i class="fa fa-trophy text-sultan-gold mr-1"></i> {{ $winnerUser->name }}
                            </div>
                            <div class="text-zinc-500">{{ $winnerUser->whatsapp ?: $winnerUser->email }}</div>
                            @if($winnerUser->whatsapp_link)
                                <a href="{{ $winnerUser->whatsapp_link }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 text-[11px] font-extrabold text-[#15803d] hover:underline">
                                    <i class="fab fa-whatsapp"></i> Chat Pemenang
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <form action="{{ route('admin.orders.shipping', $gem->id) }}" method="POST"
                      class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-3 border-t border-zinc-100 text-xs items-end">
                    @csrf
                    <div>
                        <label class="font-extrabold uppercase tracking-wider text-[10px] text-sultan-emerald-deep block mb-1">Status Pesanan</label>
                        <select name="shipping_status" class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald">
                            @foreach(\App\Models\Gem::SHIPPING_STATUSES as $k => $label)
                                <option value="{{ $k }}" {{ $status === $k ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-extrabold uppercase tracking-wider text-[10px] text-sultan-emerald-deep block mb-1">Kurir</label>
                        <select name="courier" class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald">
                            <option value="">-- Pilih Kurir --</option>
                            @foreach(\App\Models\Gem::COURIERS as $cName)
                                <option value="{{ $cName }}" {{ $gem->courier === $cName ? 'selected' : '' }}>{{ $cName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-extrabold uppercase tracking-wider text-[10px] text-sultan-emerald-deep block mb-1">Nomor Resi</label>
                        <input type="text" name="tracking_number" value="{{ $gem->tracking_number }}" placeholder="Contoh: JP1234567890"
                               class="w-full border border-zinc-300 rounded-xl p-2.5 bg-white focus:outline-none focus:border-sultan-emerald">
                    </div>

                    <button type="submit"
                            class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs uppercase tracking-widest py-2.5 px-4 rounded-xl transition shadow-sm">
                        Simpan Resi
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white border border-sultan-gold/40 rounded-3xl p-12 text-center text-xs text-zinc-400">
                Belum ada lelang selesai yang memiliki pemenang.
            </div>
        @endforelse
    </div>

    @if($orders->hasPages())
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif

</div>
@endsection