<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGemRequest;
use App\Http\Requests\UpdateGemRequest;
use App\Models\Bid;
use App\Models\Category;
use App\Models\Gem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private const FALLBACK_IMAGE = 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80';

    public function index()
    {
        $this->seedDefaultCategoriesIfEmpty();

        $categories = Category::all();
        $totalGems = Gem::count();
        $activeGems = Gem::where('end_time', '>', now())->whereNull('winner_id')->count();
        $totalBids = Bid::count();
        $totalUsers = User::count();

        $gems = Gem::with(['category', 'bids.user'])->latest()->paginate(15);

        return view('admin.index', compact(
            'categories',
            'totalGems',
            'activeGems',
            'totalBids',
            'totalUsers',
            'gems'
        ));
    }

    public function store(StoreGemRequest $request)
    {
        $openBid = (int) ($request->input('open_bid') ?: $request->input('start_price'));

        if ($request->filled('buy_now_price') && (int) $request->input('buy_now_price') <= $openBid) {
            return back()->withInput()->withErrors([
                'buy_now_price' => 'Harga Buy Now harus lebih tinggi dari Open Bid.',
            ]);
        }

        $increments = $this->parseIncrements($request->input('bid_increments'))
            ?? ($request->filled('bid_increment')
                ? [(int) $request->input('bid_increment')]
                : config('gems.default_increments', [50000, 100000, 300000]));

        $media = $this->resolveMediaInputs($request);
        $isRing = $request->input('item_type') === 'ring';
        $slug = Str::slug((string) $request->input('title')) . '-' . Str::lower(Str::random(5));

        Gem::create([
            'title' => $request->input('title'),
            'slug' => $slug,
            'category_id' => (int) $request->input('category_id'),
            'store_name' => $request->input('store_name') ?: 'Nature Eden Gems Studio',
            'carat' => (float) $request->input('carat'),
            'dimensions' => $request->input('dimensions') ?: 'Standard Oval Cut',
            'dimension' => $request->input('dimensions') ?: 'Standard Oval Cut',
            'origin' => $request->input('origin') ?: 'Alami / Natural',
            'certificate' => $request->input('certificate') ?: '100% Garansi Memo Lab',
            'item_type' => $request->input('item_type'),
            'treatment' => $request->input('treatment'),
            'silver_purity' => $isRing ? $request->input('silver_purity') : null,
            'side_stone' => $isRing ? $request->input('side_stone') : null,
            'is_free_resize' => $request->boolean('is_free_resize'),
            'start_price' => $openBid,
            'open_bid' => $openBid,
            'current_bid' => $openBid,
            'bid_increment' => min($increments),
            'bid_increments' => $increments,
            'buy_now_price' => $request->filled('buy_now_price') ? (int) $request->input('buy_now_price') : null,
            'end_time' => $request->input('end_time'),
            'image_url' => $media['image_url'],
            'gallery_images' => !empty($media['gallery']) ? json_encode($media['gallery']) : null,
            'video_url' => $media['video_url'],
            'description' => $request->input('description') ?: 'Batu permata pilihan dengan kualitas istimewa, siap lelang dengan garansi keaslian seumur hidup.',
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Batu permata lelang baru berhasil diupload & dipublikasikan!');
    }

    public function edit(int $id)
    {
        $gem = Gem::findOrFail($id);
        $categories = Category::all();

        return view('admin.edit', compact('gem', 'categories'));
    }

    public function update(UpdateGemRequest $request, int $id)
    {
        $gem = Gem::findOrFail($id);
        $hasBids = $gem->bids()->exists();
        $openBid = (int) ($request->input('open_bid') ?: ($gem->open_bid ?: $gem->start_price));

        if ($request->filled('buy_now_price') && (int) $request->input('buy_now_price') <= $openBid) {
            return back()->withInput()->withErrors([
                'buy_now_price' => 'Harga Buy Now harus lebih tinggi dari Open Bid.',
            ]);
        }

        $increments = $this->parseIncrements($request->input('bid_increments'))
            ?? ($request->filled('bid_increment')
                ? [(int) $request->input('bid_increment')]
                : $gem->incrementsList());

        $media = $this->resolveMediaInputs($request, $gem);
        $isRing = $request->input('item_type') === 'ring';

        $data = [
            'title' => $request->input('title'),
            'category_id' => (int) $request->input('category_id'),
            'carat' => (float) $request->input('carat'),
            'dimensions' => $request->input('dimensions'),
            'dimension' => $request->input('dimensions'),
            'origin' => $request->input('origin'),
            'certificate' => $request->input('certificate'),
            'item_type' => $request->input('item_type'),
            'treatment' => $request->input('treatment'),
            'silver_purity' => $isRing ? $request->input('silver_purity') : null,
            'side_stone' => $isRing ? $request->input('side_stone') : null,
            'is_free_resize' => $request->boolean('is_free_resize'),
            'bid_increment' => min($increments),
            'bid_increments' => $increments,
            'buy_now_price' => $request->filled('buy_now_price') ? (int) $request->input('buy_now_price') : null,
            'end_time' => $request->input('end_time'),
            'image_url' => $media['image_url'],
            'gallery_images' => !empty($media['gallery']) ? json_encode($media['gallery']) : null,
            'video_url' => $media['video_url'],
            'description' => $request->input('description'),
        ];

        if (!$hasBids) {
            $data['open_bid'] = $openBid;
            $data['start_price'] = $openBid;
            $data['current_bid'] = $openBid;
        }

        $gem->update($data);

        return redirect()->route('admin.index')
            ->with('success', 'Data batu lelang berhasil diperbarui!');
    }

    public function closeAuction(int $id)
    {
        $gem = Gem::findOrFail($id);
        $top = $gem->bids()->orderByDesc('bid_amount')->first();

        $gem->update([
            'end_time' => now(),
            'winner_id' => $top ? $top->user_id : null,
        ]);

        $status = $top ? 'TERJUAL kepada ' . ($top->user?->name ?? 'Penawar Tertinggi') . '!' : 'berakhir tanpa penawar.';

        return back()->with('success', 'Lelang "' . $gem->title . '" resmi DITUTUP. Status: ' . $status);
    }

    public function extendAuction(int $id)
    {
        $gem = Gem::findOrFail($id);
        $newEnd = ($gem->end_time && $gem->end_time > now())
            ? $gem->end_time->copy()->addDay()
            : now()->addDay();

        $gem->forceFill([
            'end_time'        => $newEnd,
            'winner_id'       => null,
            'shipping_status' => 'pending_payment',
            'courier'         => null,
            'tracking_number' => null,
            'shipped_at'      => null,
        ])->save();
        
        return back()->with('success', 'Waktu lelang "' . $gem->title . '" berhasil diperpanjang +24 Jam!');
    }

    public function destroy(int $id)
    {
        $gem = Gem::findOrFail($id);

        $this->deleteLocalStorageFile($gem->image_url);
        foreach ($gem->galleryList() as $img) {
            $this->deleteLocalStorageFile($img);
        }
        $this->deleteLocalStorageFile($gem->video_url);

        $gem->bids()->delete();
        $gem->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Koleksi lelang berhasil dihapus dari sistem.');
    }

    private function seedDefaultCategoriesIfEmpty(): void
    {
        if (Category::count() > 0) {
            return;
        }

        $defaults = [
            ['name' => 'Batu Safir (Sapphire)', 'slug' => 'safir'],
            ['name' => 'Batu Rubi (Ruby Pigeon Blood)', 'slug' => 'rubi'],
            ['name' => 'Batu Zamrud (Emerald Colombia)', 'slug' => 'zamrud'],
            ['name' => 'Batu Bacan Doko & Palamea', 'slug' => 'bacan'],
            ['name' => 'Kalimaya Black Opal Banten', 'slug' => 'kalimaya'],
            ['name' => 'Kecubung Wulung & Amethyst', 'slug' => 'kecubung'],
        ];

        foreach ($defaults as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }

    private function parseIncrements(mixed $input): ?array
    {
        if (is_string($input)) {
            $input = preg_split('/[\s,;]+/', $input, -1, PREG_SPLIT_NO_EMPTY);
        }

        if (!is_array($input)) {
            return null;
        }

        $clean = collect($input)
            ->map(fn ($v) => (int) preg_replace('/\D/', '', (string) $v))
            ->filter(fn ($v) => $v > 0)
            ->map(fn ($v) => $v < 1000 ? $v * 1000 : $v)
            ->unique()
            ->sort()
            ->values()
            ->all();

        return $clean ?: null;
    }

    private function resolveMediaInputs(Request $request, ?Gem $existing = null): array
    {
        // 1. Main Image
        $imageUrl = $existing?->image_url ?: self::FALLBACK_IMAGE;
        if ($request->hasFile('image_file')) {
            if ($existing) {
                $this->deleteLocalStorageFile($existing->image_url);
            }
            $path = $request->file('image_file')->store('gems', 'public');
            $imageUrl = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->input('image_url');
        }

        // 2. Gallery Images
        $gallery = $existing ? $existing->galleryList() : [];
        $removeList = (array) $request->input('remove_gallery', []);
        if (!empty($removeList)) {
            foreach ($removeList as $removed) {
                if (in_array($removed, $gallery, true)) {
                    $this->deleteLocalStorageFile($removed);
                }
            }
            $gallery = array_values(array_diff($gallery, $removeList));
        }

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $gPath = $file->store('gems/gallery', 'public');
                $gallery[] = '/storage/' . $gPath;
            }
        }

        if ($request->filled('gallery_text_links')) {
            $extraLinks = array_filter(
                array_map('trim', preg_split('/[\r\n,]+/', (string) $request->input('gallery_text_links'))),
                fn ($link) => filter_var($link, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $link)
            );
            $gallery = array_merge($gallery, $extraLinks);
        }

        // 3. Video
        $videoUrl = $existing?->video_url;
        if ($request->hasFile('video_file')) {
            if ($existing) {
                $this->deleteLocalStorageFile($existing->video_url);
            }
            $vPath = $request->file('video_file')->store('gems/videos', 'public');
            $videoUrl = '/storage/' . $vPath;
        } elseif ($request->filled('video_url')) {
            $videoUrl = $request->input('video_url');
        }

        return [
            'image_url' => $imageUrl,
            'gallery' => array_values(array_unique(array_filter($gallery))),
            'video_url' => $videoUrl,
        ];
    }

    private function deleteLocalStorageFile(?string $url): void
    {
        if (!$url || !Str::startsWith($url, '/storage/gems/')) {
            return;
        }

        $relativePath = Str::after($url, '/storage/');
        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}