@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-14 flex justify-center">
    <div class="gsap-reveal w-full max-w-md bg-white border border-sultan-gold/50 rounded-3xl p-8 shadow-lg">

        <div class="text-center mb-8">
            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-sultan-emerald text-sultan-gold flex items-center justify-center text-lg shadow-sm">
                <i class="fa fa-gem"></i>
            </div>
            <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep">Masuk Akun</h1>
            <p class="text-xs text-zinc-500 mt-1">Masuk untuk mengajukan BID dan memantau status lelang Anda</p>
        </div>

        @if($errors->any())
            <div class="bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl mb-6 font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

            <div>
                <label for="login_email" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Alamat Email</label>
                <input id="login_email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       placeholder="nama@email.com"
                       class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
            </div>

            <div>
                <label for="login_password" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input id="login_password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 pr-11 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                    <button type="button" onclick="togglePwd('login_password', this)" aria-label="Tampilkan kata sandi"
                            class="absolute right-3.5 top-3 text-zinc-400 hover:text-sultan-emerald">
                        <i class="fa fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center space-x-2 text-zinc-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-zinc-300 accent-sultan-emerald">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="motion-btn w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-widest uppercase py-3.5 rounded-xl transition shadow-md">
                MASUK SEKARANG &rarr;
            </button>
        </form>

        <div class="mt-8 text-center text-xs text-zinc-500 border-t border-zinc-200 pt-5">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-sultan-emerald font-extrabold hover:underline uppercase tracking-wider ml-1">Daftar Akun Baru</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.togglePwd = function (id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (!input) return;
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        if (icon) {
            icon.classList.toggle('fa-eye', !isPass);
            icon.classList.toggle('fa-eye-slash', isPass);
        }
    };
</script>
@endpush
@endsection