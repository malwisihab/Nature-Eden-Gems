@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 flex justify-center">
    <div class="w-full max-w-md bg-white border border-sultan-gold/50 rounded-3xl p-8 shadow-lg text-center">
        <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-sultan-emerald-tint text-sultan-emerald flex items-center justify-center text-2xl">
            <i class="fa fa-envelope-open-text"></i>
        </div>

        <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep">Verifikasi Email Anda</h1>
        <p class="text-xs text-zinc-600 mt-3 leading-relaxed">
            Kami telah mengirim link verifikasi ke alamat email:
            <strong class="block text-sultan-emerald-deep text-sm mt-1">{{ auth()->user()->email }}</strong>
        </p>
        <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
            Klik link di email tersebut (cek juga folder <strong>Spam/Promosi</strong>) untuk mengaktifkan fitur BID dan komentar.
        </p>

        @if(session('success'))
            <div class="mt-4 bg-sultan-emerald-tint border border-sultan-emerald/25 text-sultan-emerald-deep text-xs font-bold p-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('verification.send') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit" class="motion-btn w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-widest uppercase py-3.5 rounded-xl transition shadow-md">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="w-full text-xs font-extrabold uppercase tracking-wider text-zinc-400 hover:text-sultan-ruby py-2 transition">
                Keluar / Daftar dengan Email Lain
            </button>
        </form>
    </div>
</div>
@endsection