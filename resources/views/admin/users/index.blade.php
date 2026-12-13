@extends('layouts.app')

@section('title', 'Kelola User - Admin Nature Eden')

@section('content')
<div class="container mx-auto px-4 py-8 md:py-10 max-w-5xl">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-sultan-gold block">Control Panel Admin</span>
            <h1 class="font-serif text-2xl md:text-3xl font-black text-sultan-emerald-deep">Daftar User &amp; Reset Sandi</h1>
            <p class="text-xs text-zinc-500 mt-1">Total <strong>{{ $users->total() }}</strong> akun terdaftar.</p>
        </div>
        <a href="{{ route('admin.index') }}"
           class="inline-flex items-center gap-2 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
            &larr; Panel Admin
        </a>
    </div>

    @if(session('temp_password_info'))
        @php $info = session('temp_password_info'); @endphp
        <div class="mb-6 bg-sultan-emerald-tint border-2 border-sultan-emerald rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="text-xs space-y-1">
                <p class="font-extrabold uppercase tracking-wider text-sultan-emerald-deep">
                    Kata Sandi Sementara Berhasil Dibuat!
                </p>
                <p class="text-zinc-700">
                    Akun: <strong>{{ $info['name'] }}</strong> ({{ $info['contact'] }})
                </p>
                <p class="text-zinc-700">
                    Sandi Baru: <code id="tempPwdCode" class="bg-white border border-sultan-gold px-2.5 py-1 rounded-lg font-black text-sm text-sultan-emerald-deep">{{ $info['password'] }}</code>
                </p>
                <p class="text-[11px] text-zinc-500">Kirimkan sandi sementara ini ke user via WhatsApp (ingatkan untuk menggantinya di menu Akun).</p>
            </div>
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $info['password'] }}')"
                    class="motion-btn bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
                <i class="fa fa-copy mr-1"></i> Salin Sandi
            </button>
        </div>
    @endif

    <form action="{{ route('admin.users.index') }}" method="GET" class="mb-5 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no. WhatsApp, atau email..."
               class="flex-1 border border-zinc-300 rounded-xl px-4 py-2.5 text-xs bg-white focus:outline-none focus:border-sultan-emerald">
        <button type="submit" class="bg-sultan-emerald text-sultan-cream text-xs font-extrabold uppercase tracking-wider px-5 py-2.5 rounded-xl">
            Cari
        </button>
    </form>

    <div class="bg-white border border-sultan-gold/40 rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-sultan-emerald-tint/70 text-sultan-emerald-deep uppercase tracking-wider text-[11px] font-extrabold border-b border-zinc-200">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">WhatsApp / Email</th>
                        <th class="px-5 py-3.5">Total Bid</th>
                        <th class="px-5 py-3.5">Peran</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-sultan-cream/40 transition">
                            <td class="px-5 py-3.5 font-bold text-sultan-emerald-deep">{{ $u->name }}</td>
                            <td class="px-5 py-3.5 text-zinc-600">
                                <div>{{ $u->whatsapp ?: '-' }}</div>
                                <div class="text-[11px] text-zinc-400">{{ $u->email ?: '' }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-bold text-sultan-emerald">{{ $u->bids_count }}x</td>
                            <td class="px-5 py-3.5">
                                @if($u->isAdmin())
                                    <span class="bg-sultan-gold text-sultan-emerald-deep text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full">Admin</span>
                                @elseif($u->isBlocked())
                                    <span class="bg-sultan-ruby text-white text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full">Diblokir</span>
                                    @if($u->blocked_reason)
                                        <span class="block text-[10px] text-sultan-ruby mt-1">{{ $u->blocked_reason }}</span>
                                    @endif
                                @else
                                    <span class="bg-zinc-100 text-zinc-600 text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full">Customer</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @unless($u->isAdmin())
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <form action="{{ route('admin.users.reset-password', $u->id) }}" method="POST"
                                              data-confirm="Buat kata sandi sementara baru untuk {{ $u->name }}?"
                                              data-confirm-title="Reset Kata Sandi"
                                              data-confirm-yes="Ya, Reset"
                                              class="inline">
                                            @csrf
                                            <button type="submit" class="bg-sultan-emerald-tint hover:bg-sultan-gold text-sultan-emerald-deep font-extrabold text-[11px] uppercase px-3 py-1.5 rounded-lg transition">
                                                Reset Sandi
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.users.toggle-block', $u->id) }}" method="POST"
                                              data-confirm="{{ $u->isBlocked() ? 'Buka blokir akun ' . $u->name . '?' : 'Blokir akun ' . $u->name . '? User ini tidak akan bisa login atau ikut bid.' }}"
                                              data-confirm-title="{{ $u->isBlocked() ? 'Buka Blokir' : 'Blokir User' }}"
                                              data-confirm-yes="{{ $u->isBlocked() ? 'Ya, Buka Blokir' : 'Ya, Blokir' }}"
                                              class="inline">
                                            @csrf
                                            <button type="submit" class="{{ $u->isBlocked() ? 'bg-sultan-emerald text-white hover:bg-sultan-emerald-deep' : 'bg-sultan-ruby/10 text-sultan-ruby hover:bg-sultan-ruby hover:text-white' }} font-extrabold text-[11px] uppercase px-3 py-1.5 rounded-lg transition">
                                                {{ $u->isBlocked() ? 'Buka Blokir' : 'Blokir' }}
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[11px] text-zinc-400">-</span>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-zinc-400">Tidak ada user ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-zinc-100">{{ $users->links() }}</div>
        @endif
    </div>

</div>
@endsection