<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(Request $request)
{
    $posts = Post::published()
        ->withCount(['likedBy', 'comments'])
        ->latest('published_at')
        ->paginate(6);

    $likedIds = $this->likedIds($posts->pluck('id')->all());

    if ($request->ajax()) {
        return response()->json([
            'html' => view('posts._items', compact('posts', 'likedIds'))->render(),
            'next' => $posts->nextPageUrl(),
        ]);
    }

    $popular = Post::published()
        ->withCount(['likedBy', 'comments'])
        ->orderByDesc('liked_by_count')
        ->latest('published_at')
        ->take(5)
        ->get();

    return view('posts.index', compact('posts', 'likedIds', 'popular'));
}

    public function show(Post $post)
    {
        $isAdmin = auth()->check() && auth()->user()->isAdmin();

        if (! $isAdmin && (! $post->is_published || $post->published_at?->isFuture())) {
            abort(404);
        }

        $post->loadCount(['likedBy', 'comments']);
        $liked = $post->isLikedBy(auth()->user());
        $comments = $post->comments()->with('user')->latest()->paginate(10)->fragment('komentar');

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'related', 'liked', 'comments'));
    }

    private function likedIds(array $postIds): array
    {
        if (! auth()->check() || empty($postIds)) {
            return [];
        }

        return DB::table('post_likes')
            ->where('user_id', auth()->id())
            ->whereIn('post_id', $postIds)
            ->pluck('post_id')
            ->all();
    }
}