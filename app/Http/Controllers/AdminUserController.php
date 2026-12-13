<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('bids')->latest();

        if ($request->filled('search')) {
            $raw = trim((string) $request->input('search'));
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $raw);
            $term = '%' . $escaped . '%';

            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('whatsapp', 'like', $term);
            });
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function resetPassword(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return back()->with('error', 'Demi keamanan, kata sandi akun Admin tidak dapat direset lewat halaman ini.');
        }

        // Sandi sementara: 4 huruf besar + 4 angka (memenuhi aturan huruf & angka min 8 karakter)
        $tempPassword = Str::upper(Str::random(4)) . random_int(1000, 9999);

        $user->forceFill([
            'password'       => Hash::make($tempPassword),
            'otp_code'       => null,
            'otp_expires_at' => null,
        ])->save();

        return back()->with('temp_password_info', [
            'name'     => $user->name,
            'contact'  => $user->whatsapp ?: $user->email,
            'password' => $tempPassword,
            
        ]);
        
    }

        public function toggleBlock(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return back()->with('error', 'Akun Admin tidak dapat diblokir dari menu ini.');
        }

        if ($user->isBlocked()) {
            $user->forceFill([
                'is_blocked'     => false,
                'blocked_reason' => null,
            ])->save();

            return back()->with('success', 'Blokir akun "' . $user->name . '" telah dibuka.');
        }

        $reason = trim((string) $request->input('reason', '')) ?: 'Pelanggaran aturan lelang (Bid & Run)';

        $user->forceFill([
            'is_blocked'     => true,
            'blocked_reason' => Str::limit($reason, 200),
        ])->save();

        // Putuskan sesi login user yang sedang aktif
        DB::table('sessions')->where('user_id', $user->id)->delete();

        return back()->with('success', 'Akun "' . $user->name . '" resmi DIBLOKIR.');
    }
}