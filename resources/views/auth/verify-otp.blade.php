@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 flex justify-center">
    <div class="w-full max-w-md bg-white border border-sultan-gold/50 rounded-3xl p-8 shadow-lg text-center">
        <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-sultan-emerald-tint text-sultan-emerald flex items-center justify-center text-2xl">
            <i class="fa-brands fa-whatsapp"></i>
        </div>

        <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep">Verifikasi WhatsApp</h1>
        <p class="text-xs text-zinc-600 mt-2 leading-relaxed">
            Masukkan <strong>6 digit kode OTP</strong> yang telah dikirim ke nomor:
            <strong class="block text-sultan-emerald-deep text-sm mt-1">{{ $whatsapp }}</strong>
        </p>

        @if(session('success'))
            <div class="mt-4 bg-sultan-emerald-tint border border-sultan-emerald/25 text-sultan-emerald-deep text-xs font-bold p-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mt-4 bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3 rounded-xl font-bold text-left">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('otp.verify') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <input type="text" name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus
                   placeholder="______"
                   class="w-full text-center tracking-[0.6em] text-2xl font-black text-sultan-emerald-deep border-2 border-zinc-300 rounded-2xl py-3.5 focus:outline-none focus:border-sultan-emerald">

            <button type="submit" class="motion-btn w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-widest uppercase py-3.5 rounded-xl transition shadow-md">
                Verifikasi &amp; Masuk &rarr;
            </button>
        </form>

        <form action="{{ route('otp.resend') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="text-xs font-extrabold uppercase tracking-wider text-sultan-emerald hover:underline py-2">
                Kirim Ulang Kode OTP
            </button>
        </form>
    </div>
</div>
@endsection