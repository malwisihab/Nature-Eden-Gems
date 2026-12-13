<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaceBidRequest;
use App\Models\Bid;
use App\Models\Category;
use App\Models\Gem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GemController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('gems')->get();
        $query = Gem::with(['category', 'bids']);

        $selectedCategory = null;
        if ($request->filled('category')) {
            $slug = (string) $request->input('category');
            $selectedCategory = Category::where('slug', $slug)->first();
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        $treatmentOptions = $this->resolveTreatmentOptions($selectedCategory);

        if ($request->filled('item_type') && in_array($request->input('item_type'), ['loose', 'ring'], true)) {
            $query->where('item_type', $request->input('item_type'));
        }

        if ($request->filled('treatment') && array_key_exists($request->input('treatment'), $treatmentOptions)) {
            $query->where('treatment', $request->input('treatment'));
        }

        if ($request->input('item_type') === 'ring') {
            if ($request->filled('silver_purity') && array_key_exists($request->input('silver_purity'), config('gems.silver', []))) {
                $query->where('silver_purity', $request->input('silver_purity'));
            }
            if ($request->filled('side_stone') && array_key_exists($request->input('side_stone'), config('gems.side_stones', []))) {
                $query->where('side_stone', $request->input('side_stone'));
            }
        }

        if ($request->boolean('free_resize')) {
            $query->where('is_free_resize', true);
        }

        if ($request->filled('price_range')) {
            if ($request->input('price_range') === 'cheap') {
                $query->where('current_bid', '<=', 500000);
            } elseif ($request->input('price_range') === 'expensive') {
                $query->where('current_bid', '>=', 2500000);
            }
        }

        if ($request->filled('search')) {
            $raw = trim((string) $request->input('search'));
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $raw);
            $term = '%' . $escaped . '%';

            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('store_name', 'like', $term)
                    ->orWhere('certificate', 'like', $term)
                    ->orWhere('origin', 'like', $term);
            });
        }

        $sort = (string) $request->input('sort', 'ending_soon');
        match ($sort) {
            'newest' => $query->orderBy('created_at', 'desc'),
            'lowest_bid' => $query->orderBy('current_bid', 'asc'),
            'highest_bid' => $query->orderBy('current_bid', 'desc'),
            default => $query->orderByRaw('end_time > ? desc', [now()])->orderBy('end_time', 'asc'),
        };

        $gems = $query->paginate(12)->withQueryString();

        return view('gems.index', compact('gems', 'categories', 'selectedCategory', 'treatmentOptions'));
    }

    public function show(string $slug)
    {
        $gem = Gem::where('slug', $slug)
            ->with(['category', 'bids.user'])
            ->firstOrFail();

        return view('gems.show', compact('gem'));
    }

    public function placeBid(PlaceBidRequest $request, int $id)
    {
        $amount = (int) $request->validated('bid_amount');

        return DB::transaction(function () use ($id, $amount) {
            $gem = Gem::lockForUpdate()->findOrFail($id);

            if ($gem->isEnded()) {
                return back()->with('error', 'Lelang ini sudah berakhir / ditutup! Tidak dapat menerima penawaran lagi.');
            }

            $hasBids = $gem->bids()->exists();
            $increment = $gem->minIncrement();
            $minBid = $hasBids
                ? ((int) $gem->current_bid + $increment)
                : max($gem->openBidAmount(), (int) $gem->current_bid);

            if ($amount < $minBid) {
                $msg = $hasBids
                    ? 'Nominal BID minimal Rp ' . number_format($minBid, 0, ',', '.') . ' (Kenaikan minimal Rp ' . number_format($increment, 0, ',', '.') . ')'
                    : 'BID pertama minimal sebesar Open Bid Rp ' . number_format($minBid, 0, ',', '.');

                return back()->with('error', $msg);
            }

            Bid::create([
                'gem_id' => $gem->id,
                'user_id' => Auth::id(),
                'bid_amount' => $amount,
            ]);

            $gem->update(['current_bid' => $amount]);

            return back()->with('success', 'BID sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil diajukan! Anda sekarang memimpin lelang.');            $secondsLeft = $gem->end_time ? now()->diffInSeconds($gem->end_time, false) : 0;
            $extended = false;
            $updates = ['current_bid' => $amount];

            // Anti-sniping: jika ada bid di 2 menit terakhir (<= 120 detik), perpanjang jadi +3 menit dari sekarang
            if ($secondsLeft > 0 && $secondsLeft <= 120) {
                $updates['end_time'] = now()->addMinutes(3);
                $extended = true;
            }

            $gem->update($updates);

            $msg = 'BID sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil diajukan! Anda sekarang memimpin lelang.';
            if ($extended) {
                $msg .= ' Waktu lelang otomatis diperpanjang +3 menit (anti-sniping)!';
            }

            return back()->with('success', $msg);
        });
    }

    public function buyNow(int $id)
    {
        return DB::transaction(function () use ($id) {
            $gem = Gem::lockForUpdate()->findOrFail($id);

            if ($gem->isEnded()) {
                return back()->with('error', 'Lelang ini sudah berakhir.');
            }

            if (!$gem->buy_now_price || (int) $gem->current_bid >= (int) $gem->buy_now_price) {
                return back()->with('error', 'Opsi Buy Now tidak tersedia untuk koleksi ini.');
            }

            $buyNowAmount = (int) $gem->buy_now_price;

            Bid::create([
                'gem_id' => $gem->id,
                'user_id' => Auth::id(),
                'bid_amount' => $buyNowAmount,
            ]);

            $gem->update([
                'current_bid' => $buyNowAmount,
                'winner_id' => Auth::id(),
                'end_time' => now(),
            ]);

            return back()->with('success', 'Selamat! Anda berhasil membeli koleksi ini melalui Buy Now seharga Rp ' . number_format($buyNowAmount, 0, ',', '.') . '.');
        });
    }

        private function resolveTreatmentOptions(?Category $category): array
    {
        if (!$category) {
            return [];
        }

        $haystack = strtolower(($category->slug ?? '') . ' ' . ($category->name ?? ''));

        $family = match (true) {
            preg_match('/safir|sapphire/', $haystack) === 1 => 'sapphire',
            preg_match('/ruby|rubi/', $haystack) === 1 => 'ruby',
            default => null,
        };

        return $family ? config('gems.treatments.' . $family, []) : [];
    }
}