@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-14 flex justify-center">
    <div class="gsap-reveal w-full max-w-md bg-white border border-sultan-gold/50 rounded-3xl p-8 shadow-lg">

        <div class="text-center mb-8">
            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-sultan-emerald text-sultan-gold flex items-center justify-center text-lg shadow-sm">
                <i class="fa fa-user-plus"></i>
            </div>
            <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep">Buat Akun Baru</h1>
            <p class="text-xs text-zinc-500 mt-1">Daftar akun penawar resmi Nature Eden Gems Indonesia</p>
        </div>

        @if($errors->any())
            <div class="bg-sultan-ruby/10 border-l-4 border-sultan-ruby text-sultan-ruby text-xs p-3.5 rounded-xl mb-6 font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

            <div>
                <label for="reg_name" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Nama Lengkap</label>
                <input id="reg_name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                       placeholder="Nama lengkap Anda"
                       class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
            </div>



            <div>
                <label for="reg_email" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Alamat Email</label>
                <input id="reg_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       placeholder="nama@email.com"
                       class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
            </div>

            <div>
                <label for="reg_whatsapp" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Nomor WhatsApp</label>
                <input id="reg_whatsapp" type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required autocomplete="tel"
                       inputmode="numeric" placeholder="08123456789"
                       class="w-full border border-zinc-300 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                <span class="text-[10px] text-zinc-400 block mt-1">Dipakai admin untuk menghubungi Anda jika memenangkan lelang.</span>
            </div>

            <div>
                <label for="reg_password" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input id="reg_password" type="password" name="password" required minlength="8" autocomplete="new-password"
                           placeholder="Min. 8 karakter (huruf & angka)"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 pr-11 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                    <button type="button" onclick="toggleRegPwd('reg_password', this)" aria-label="Tampilkan kata sandi"
                            class="absolute right-3.5 top-3 text-zinc-400 hover:text-sultan-emerald">
                        <i class="fa fa-eye text-xs"></i>
                    </button>
                </div>
                <span class="text-[10px] text-zinc-400 block mt-1">Gunakan minimal 8 karakter kombinasi huruf dan angka.</span>
            </div>

            <div>
                <label for="reg_password_conf" class="block text-xs font-extrabold uppercase tracking-wider text-sultan-emerald-deep mb-1.5">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <input id="reg_password_conf" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                           placeholder="Ulangi kata sandi"
                           class="w-full border border-zinc-300 rounded-xl px-4 py-3 pr-11 text-xs focus:outline-none focus:border-sultan-emerald focus:ring-2 focus:ring-sultan-emerald/20">
                    <button type="button" onclick="toggleRegPwd('reg_password_conf', this)" aria-label="Tampilkan konfirmasi kata sandi"
                            class="absolute right-3.5 top-3 text-zinc-400 hover:text-sultan-emerald">
                        <i class="fa fa-eye text-xs"></i>
                    </button>
                </div>
                <span id="pwdMatchHint" class="text-[10px] block mt-1 font-semibold"></span>
            </div>

            <button type="submit" class="motion-btn w-full bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream font-extrabold text-xs tracking-widest uppercase py-3.5 rounded-xl transition shadow-md">
                DAFTAR SEKARANG &rarr;
            </button>
        </form>

        <div class="mt-8 text-center text-xs text-zinc-500 border-t border-zinc-200 pt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-sultan-emerald font-extrabold hover:underline uppercase tracking-wider ml-1">Masuk di Sini</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.toggleRegPwd = function (id, btn) {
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

    const p1 = document.getElementById('reg_password');
    const p2 = document.getElementById('reg_password_conf');
    const hint = document.getElementById('pwdMatchHint');
    function checkMatch() {
        if (!p1 || !p2 || !hint || !p2.value) {
            if (hint) hint.textContent = '';
            return;
        }
        if (p1.value === p2.value) {
            hint.textContent = '✓ Kata sandi cocok';
            hint.className = 'text-[10px] block mt-1 font-bold text-sultan-emerald';
        } else {
            hint.textContent = 'Konfirmasi kata sandi belum cocok';
            hint.className = 'text-[10px] block mt-1 font-bold text-sultan-ruby';
        }
    }
    p1?.addEventListener('input', checkMatch);
    p2?.addEventListener('input', checkMatch);
</script>
@endpush
@endsection