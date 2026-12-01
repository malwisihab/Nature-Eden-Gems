@extends('layouts.app')

@section('title', 'Kelola Info Batu')

@section('content')
<div class="container mx-auto px-4 py-10 max-w-4xl">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="font-serif text-2xl font-black uppercase tracking-wider text-sultan-emerald-deep">Kelola Info Batu</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.index') }}" class="border border-sultan-emerald text-sultan-emerald text-[11px] font-extrabold uppercase tracking-widest px-4 py-2.5 rounded-full hover:bg-sultan-emerald-tint transition">&lsaquo; Panel Admin</a>
            <a href="{{ route('admin.posts.create') }}" class="bg-sultan-emerald text-sultan-cream text-[11px] font-extrabold uppercase tracking-widest px-5 py-2.5 rounded-full hover:bg-sultan-emerald-deep transition shadow">+ Postingan Baru</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-sultan-emerald-tint border-l-4 border-sultan-emerald text-sultan-emerald-deep text-xs p-3.5 rounded-xl mb-5 font-bold">{{ session('success') }}</div>
    @endif

    <div class="space-y-3">
        @forelse($posts as $post)
            <div class="bg-white border border-sultan-gold/40 rounded-2xl p-4 flex flex-wrap items-center gap-4 shadow-sm">
                <div class="w-20 h-20 rounded-xl overflow-hidden bg-sultan-emerald-tint flex-shrink-0">
                    @if($post->cover_url)
                        <img src="{{ $post->cover_url }}" alt="" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="flex-1 min-w-[180px]">
                    @if($post->is_published && $post->published_at && $post->published_at->isPast())
                        <span class="text-[10px] font-extrabold uppercase bg-sultan-emerald text-sultan-cream px-2 py-0.5 rounded-full">Tayang</span>
                    @elseif($post->is_published)
                        <span class="text-[10px] font-extrabold uppercase bg-sultan-gold text-sultan-emerald-deep px-2 py-0.5 rounded-full">Terjadwal</span>
                    @else
                        <span class="text-[10px] font-extrabold uppercase bg-zinc-200 text-zinc-600 px-2 py-0.5 rounded-full">Draft</span>
                    @endif
                    <p class="font-serif font-black text-sm text-sultan-emerald-deep uppercase mt-1.5 line-clamp-2">{{ $post->title }}</p>
                    <p class="text-[10px] text-zinc-400 font-bold mt-0.5">{{ $post->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('posts.show', $post) }}" target="_blank" class="text-[11px] font-extrabold uppercase px-4 py-2 rounded-full bg-sultan-emerald text-sultan-cream hover:bg-sultan-emerald-deep transition">Lihat</a>
                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-[11px] font-extrabold uppercase px-4 py-2 rounded-full border border-sultan-emerald text-sultan-emerald hover:bg-sultan-emerald-tint transition">Edit</a>
                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                          onsubmit="return confirm('Hapus postingan ini beserta fotonya? Tidak bisa dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[11px] font-extrabold uppercase px-4 py-2 rounded-full text-sultan-ruby hover:bg-sultan-ruby/10 transition">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white border border-sultan-gold/40 rounded-2xl p-10 text-center text-sm text-zinc-500">Belum ada postingan. Klik "Postingan Baru".</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
</div>
@endsection
