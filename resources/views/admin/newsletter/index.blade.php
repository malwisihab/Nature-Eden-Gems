@extends('layouts.app')

@section('title', 'Subscriber Newsletter - Admin Nature Eden')

@section('content')
<div class="container mx-auto px-4 py-8 md:py-10 max-w-4xl">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-sultan-gold block">Control Panel Admin</span>
            <h1 class="font-serif text-2xl md:text-3xl font-black text-sultan-emerald-deep">Subscriber Newsletter</h1>
            <p class="text-xs text-zinc-500 mt-1">Total <strong>{{ $subscribers->total() }}</strong> email terdaftar dari form footer website.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($subscribers->total() > 0)
                <button type="button" id="copyAllEmailsBtn"
                        class="motion-btn inline-flex items-center gap-2 bg-white hover:bg-sultan-emerald-tint text-sultan-emerald-deep border border-sultan-gold/60 text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition shadow-sm">
                    <i class="fa fa-copy text-sultan-emerald"></i>
                    <span>Salin Semua Email</span>
                </button>

                <a href="{{ route('admin.newsletter.export') }}"
                   class="motion-btn inline-flex items-center gap-2 bg-sultan-emerald hover:bg-sultan-emerald-deep text-sultan-cream text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition shadow-sm">
                    <i class="fa fa-download text-sultan-gold"></i>
                    <span>Export CSV</span>
                </a>
            @endif

            <a href="{{ route('admin.index') }}"
               class="inline-flex items-center gap-2 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
                &larr; Panel Admin
            </a>
        </div>
    </div>

    <div class="bg-white border border-sultan-gold/40 rounded-3xl shadow-sm overflow-hidden">
        @if($subscribers->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-sultan-emerald-tint/70 text-sultan-emerald-deep uppercase tracking-wider text-[11px] font-extrabold border-b border-zinc-200">
                        <tr>
                            <th class="px-5 py-3.5">#</th>
                            <th class="px-5 py-3.5">Alamat Email</th>
                            <th class="px-5 py-3.5">Tanggal Daftar</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($subscribers as $i => $sub)
                            <tr class="hover:bg-sultan-cream/40 transition">
                                <td class="px-5 py-3.5 text-zinc-400 font-bold">
                                    {{ $subscribers->firstItem() + $i }}
                                </td>
                                <td class="px-5 py-3.5 font-bold text-sultan-emerald-deep">
                                    <a href="mailto:{{ $sub->email }}" class="hover:underline">{{ $sub->email }}</a>
                                </td>
                                <td class="px-5 py-3.5 text-zinc-500">
                                    {{ $sub->created_at?->format('d M Y, H:i') }} WIB
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form action="{{ route('admin.newsletter.destroy', $sub->id) }}" method="POST"
                                          data-confirm="Hapus subscriber '{{ $sub->email }}'?"
                                          data-confirm-title="Hapus Subscriber"
                                          data-confirm-yes="Ya, Hapus"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] font-extrabold uppercase text-sultan-ruby hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($subscribers->hasPages())
                <div class="p-4 border-t border-zinc-100">
                    {{ $subscribers->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-14 px-4 text-xs text-zinc-400">
                <i class="fa fa-envelope-open text-2xl text-sultan-gold mb-2 block"></i>
                Belum ada email yang mendaftar newsletter.
            </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
    document.getElementById('copyAllEmailsBtn')?.addEventListener('click', async function () {
        const emails = @json($allEmails);
        if (!emails) return;
        try {
            await navigator.clipboard.writeText(emails);
            if (window.Swal) {
                Swal.fire({ icon: 'success', title: 'Tersalin!', text: 'Semua email subscriber berhasil disalin ke clipboard.', timer: 1800, showConfirmButton: false });
            } else {
                alert('Semua email berhasil disalin!');
            }
        } catch (e) {
            prompt('Salin daftar email berikut:', emails);
        }
    });
</script>
@endpush
@endsection