@php $isLiked = $liked ?? false; @endphp

@auth
    <button type="button"
            data-url="{{ route('posts.like', $post) }}"
            data-token="{{ csrf_token() }}"
            class="post-like-btn inline-flex items-center gap-1.5 text-xs font-extrabold transition {{ $isLiked ? 'text-sultan-ruby' : 'text-zinc-500 hover:text-sultan-ruby' }}">
        <i class="{{ $isLiked ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
        <span class="like-count">{{ $post->liked_by_count }}</span>
    </button>
@else
    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-zinc-500 hover:text-sultan-ruby transition" title="Masuk untuk menyukai">
        <i class="fa-regular fa-heart"></i>
        <span>{{ $post->liked_by_count }}</span>
    </a>
@endauth