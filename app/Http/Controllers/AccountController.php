<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Gem;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $participatedGems = Gem::whereHas('bids', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['category', 'bids' => function ($q) {
            $q->orderBy('bid_amount', 'desc');
        }])->latest()->get();

        $totalBidsPlaced = Bid::where('user_id', $user->id)->count();
        $activeAuctionsCount = $participatedGems->filter(fn ($gem) => !$gem->isEnded())->count();

        $leadingCount = 0;
        $wonCount = 0;

        foreach ($participatedGems as $gem) {
            $highestBid = $gem->bids->first();
            $winnerId = $gem->winner_id ?: ($highestBid->user_id ?? null);

            if ($gem->isEnded()) {
                if ($winnerId && (int) $winnerId === (int) $user->id) {
                    $wonCount++;
                }
            } elseif ($highestBid && (int) $highestBid->user_id === (int) $user->id) {
                $leadingCount++;
            }
        }

        return view('account.index', compact(
            'user',
            'participatedGems',
            'totalBidsPlaced',
            'activeAuctionsCount',
            'leadingCount',
            'wonCount'
        ));
    }
}