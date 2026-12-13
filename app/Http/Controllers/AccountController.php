<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Gem;
use App\Rules\IndonesianWhatsapp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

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

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'whatsapp' => ['required', 'string', new IndonesianWhatsapp($user->id)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi untuk keperluan klaim lelang.',
        ]);

        $user->update([
            'name' => trim(strip_tags($validated['name'])),
            'whatsapp' => IndonesianWhatsapp::normalize($validated['whatsapp']),
        ]);

        return redirect()->to(route('account.index') . '#edit-profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
        if ($user->hasPassword()) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validate($rules, [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru belum cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->to(route('account.index') . '#edit-profil')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}