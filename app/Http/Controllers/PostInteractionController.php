<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostComment;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PostInteractionController extends Controller
{
    public function toggleLike(Request $request, Post $post)
    {
        $this->ensureVisible($post);

        try {
            $post->likedBy()->toggle($request->user()->id);
        } catch (QueryException $e) {
            // klik ganda bersamaan: abaikan, hitungan di bawah tetap benar
        }

        $liked = $post->isLikedBy($request->user());
        $count = $post->likedBy()->count();

        if ($request->expectsJson()) {
            return response()->json(['liked' => $liked, 'count' => $count]);
        }

        return back();
    }

    public function storeComment(Request $request, Post $post)
    {
        $this->ensureVisible($post);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.max'      => 'Komentar maksimal 500 karakter.',
        ]);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => trim($data['body']),
        ]);

        return redirect()->to(route('posts.show', $post) . '#komentar')
            ->with('success', 'Komentar berhasil dikirim.');
    }

    public function destroyComment(Request $request, PostComment $comment)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $post = $comment->post;
        $comment->delete();

        return redirect()->to(route('posts.show', $post) . '#komentar')
            ->with('success', 'Komentar dihapus.');
    }

    private function ensureVisible(Post $post): void
    {
        $isAdmin = auth()->user()?->isAdmin();

        if (! $isAdmin && (! $post->is_published || $post->published_at?->isFuture())) {
            abort(404);
        }
    }
}