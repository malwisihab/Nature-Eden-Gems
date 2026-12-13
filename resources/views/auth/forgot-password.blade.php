@extends('layouts.app')

@section('title', 'Lupa Kata Sandi - Nature Eden Gems')

@section('content')
<div class="container mx-auto px-4 py-14 flex justify-center">
    <div class="gsap-reveal w-full max-w-md bg-white border border-sultan-gold/50 rounded-3xl p-8 shadow-lg">

        <div class="text-center mb-7">
            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-sultan-emerald text-sultan-gold flex items-center justify-center text-lg shadow-sm">
                <i class="fa fa-key"></i>
            </div>
            <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep">Lupa Kata Sandi</h1>
            <p class="text-xs text-zinc-500 mt-1">Masukkan Nomor WhatsApp atau Email akun Anda untuk bantuan reset kata sandi.</p>
        </div>

        @if(!empty($matchedUser))
            <div class="bg-sultan-emerald-tint border border-sultan-emerald/30 rounded-2xl p-5 text-center space-y-4">
                <div>
                    <span class="inline-block bg-sultan-emerald text-sultan-cream text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full mb-2">
                        Akun Ditemukan
                    </span>
                    <p class="text-xs font-bold text-sultan-emerald-deep">
                        {{ $matchedUser->name }} ({{ $identifier }})
                    </p>
                    <p class="text-xs text-zinc-600 mt-1.5 leading-relaxed">
                        Klik tombol di bawah untuk menghubungi Admin via WhatsApp agar Admin membuatkan kata sandi sementara untuk akun Anda.
                    </p>
                </div>

                <a href="{{ $waAdminUrl }}" target="_blank" rel="noopener noreferrer"
                   class="motion-btn w-full inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebe5b] text-white font-extrabold text-xs tracking-widest uppercase py-3.5 px-4 rounded-xl transition shadow-md">
                    <i class="fab fa-whatsapp text-base"></i>
                    <span>Chat Admin via WhatsApp</span>
                </a>

                <a href="{{ route('password.request') }}" class="block text-[11px] font-bold text-sultan-emerald hover:underline">
                    Cari akun lain
                </a>
            </div>
        @else
            @if($errors->any())
                <div class="bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl mb-6 font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.help') }}" method="POST" class="space-y-4">
                @csrf
                <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                <div>
                    <label for="forgot_login" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Nomor WhatsApp atau Email</label>
                    <input id="forgot_login" type="text" name="login" value="{{ old('login') }}" required autofocus autocomplete="username"
                           placeholder="081234567890 atau nama@email.com"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                </div>

                <button type="submit" class="motion-btn w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-widest uppercase py-3.5 rounded-xl transition shadow-md">
                    Lanjutkan &rarr;
                </button>
            </form>
        @endif

        <div class="mt-8 text-center text-xs text-zinc-500 border-t border-zinc-200 pt-5">
            Sudah ingat kata sandi?
            <a href="{{ route('login') }}" class="text-sultan-emerald font-extrabold hover:underline uppercase tracking-wider ml-1">Kembali Masuk</a>
        </div>
    </div>
</div>
@endsection