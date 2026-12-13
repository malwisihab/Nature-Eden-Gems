<?php

namespace App\Http\Controllers;

use App\Models\Gem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Gem::with([
            'category',
            'winner',
            'bids' => fn ($q) => $q->with('user')->orderByDesc('bid_amount'),
        ])
            ->where(function ($q) {
                $q->whereNotNull('winner_id')
                    ->orWhereNull('end_time')
                    ->orWhere('end_time', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNotNull('winner_id')
                    ->orWhereHas('bids');
            })
            ->orderByDesc('end_time');

        if ($request->filled('status') && array_key_exists($request->input('status'), Gem::SHIPPING_STATUSES)) {
            $query->where('shipping_status', $request->input('status'));
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateShipping(Request $request, int $id)
    {
        $gem = Gem::findOrFail($id);

        $validated = $request->validate([
            'shipping_status' => ['required', Rule::in(array_keys(Gem::SHIPPING_STATUSES))],
            'courier'         => ['nullable', 'required_if:shipping_status,shipped', 'string', 'max:60'],
            'tracking_number' => ['nullable', 'required_if:shipping_status,shipped', 'string', 'max:100'],
        ], [
            'courier.required_if'         => 'Pilih/isi nama kurir saat status diubah ke Dikirim.',
            'tracking_number.required_if' => 'Nomor resi wajib diisi saat status diubah ke Dikirim.',
        ]);

        // Pastikan winner_id tercatat ke penawar tertinggi jika lelang selesai alami
        $winnerId = $gem->winner_id ?: $gem->bids()->orderByDesc('bid_amount')->value('user_id');

        $status = $validated['shipping_status'];
        $shippedAt = $gem->shipped_at;
        if ($status === 'shipped' && !$shippedAt) {
            $shippedAt = now();
        }

        $gem->forceFill([
            'winner_id'       => $winnerId,
            'shipping_status' => $status,
            'courier'         => $validated['courier'] ? trim($validated['courier']) : null,
            'tracking_number' => $validated['tracking_number'] ? strtoupper(trim($validated['tracking_number'])) : null,
            'shipped_at'      => $shippedAt,
        ])->save();

        return back()->with('success', 'Status & resi pengiriman untuk "' . $gem->title . '" berhasil disimpan!');
    }
}