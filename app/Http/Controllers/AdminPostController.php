<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $post = new Post();
        $post->title        = $data['title'];
        $post->slug         = $this->uniqueSlug($data['title']);
        $post->excerpt      = $data['excerpt'] ?? null;
        $post->body         = $data['body'] ?? null;
        $post->video_url    = $data['video_url'] ?? null;
        $post->is_published = $request->boolean('is_published');
        $post->published_at  = $this->publishDate($request);

        if ($request->hasFile('cover')) {
            $post->cover_path = $request->file('cover')->store('posts', 'public');
        }

        $post->gallery = $this->storeGallery($request);
        $post->save();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Postingan berhasil dibuat.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
         logger()->info('UPDATE POST', [
        'has_cover'   => $request->hasFile('cover'),
        'gallery_cnt' => count((array) $request->file('gallery', [])),
        'files'       => collect($request->allFiles())->map(fn ($f) => is_array($f) ? count($f) : $f->getClientOriginalName() . ' ' . $f->getSize())->all(),
        'content_len' => $request->server('CONTENT_LENGTH'),
    ]);
    
        $data = $this->validated($request);

        // Slug sengaja tidak diubah supaya link yang sudah dibagikan tetap hidup
        $post->title        = $data['title'];
        $post->excerpt      = $data['excerpt'] ?? null;
        $post->body         = $data['body'] ?? null;
        $post->video_url    = $data['video_url'] ?? null;
        $post->is_published = $request->boolean('is_published');
        $post->published_at  = $this->publishDate($request);

        if ($request->hasFile('cover')) {
            $this->deleteFile($post->cover_path);
            $post->cover_path = $request->file('cover')->store('posts', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteFile($post->cover_path);
            $post->cover_path = null;
        }

        $gallery = is_array($post->gallery) ? $post->gallery : [];

        // Hapus foto galeri yang dicentang (hanya yang memang milik postingan ini)
        foreach ((array) $request->input('remove_gallery', []) as $path) {
            if (in_array($path, $gallery, true)) {
                $this->deleteFile($path);
                $gallery = array_values(array_diff($gallery, [$path]));
            }
        }

        $post->gallery = array_values(array_merge($gallery, $this->storeGallery($request)));
        $post->save();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Postingan berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $this->deleteFile($post->cover_path);
        foreach ((array) $post->gallery as $path) {
            $this->deleteFile($path);
        }

        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Postingan berhasil dihapus.');
    }

    // ---------- helper ----------

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'          => ['required', 'string', 'max:150'],
            'excerpt'        => ['nullable', 'string', 'max:300'],
            'body'           => ['nullable', 'string', 'max:20000'],
            'video_url'      => ['nullable', 'string', 'max:500', 'url', 'starts_with:http://,https://'],
            'cover'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'gallery'        => ['nullable', 'array', 'max:10'],
            'gallery.*'      => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'published_at'   => ['nullable', 'date'],
            'remove_gallery' => ['nullable', 'array'],
        ], [
            'title.required'     => 'Judul wajib diisi.',
            'video_url.url'      => 'Link video harus berupa URL yang valid.',
            'video_url.starts_with' => 'Link video harus diawali http:// atau https://.',
            'cover.max'          => 'Foto cover maksimal 20 MB.',
            'gallery.*.max'      => 'Setiap foto galeri maksimal 20 MB.',
            'gallery.max'        => 'Maksimal 10 foto galeri sekali upload.',
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'postingan';
        $slug = $base;
        $i = 2;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function publishDate(Request $request)
    {
        if (! $request->boolean('is_published')) {
            return null;
        }

        return $request->filled('published_at')
            ? \Carbon\Carbon::parse($request->input('published_at'))
            : now();
    }

    private function storeGallery(Request $request): array
    {
        $paths = [];

        foreach ((array) $request->file('gallery', []) as $file) {
            $paths[] = $file->store('posts/gallery', 'public');
        }

        return $paths;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}