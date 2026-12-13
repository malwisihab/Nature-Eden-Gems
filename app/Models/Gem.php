<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'store_name',
        'title',
        'slug',
        'description',
        'carat',
        'dimension',
        'dimensions',
        'origin',
        'item_type',
        'ring_material',
        'ring_size',
        'silver_purity',
        'side_stone',
        'is_free_resize',
        'treatment',
        'certificate',
        'start_price',
        'open_bid',
        'current_bid',
        'bid_increment',
        'bid_increments',
        'buy_now_price',
        'winner_id',
        'image_url',
        'gallery_images',
        'video_url',
        'end_time',
        'is_showcase',
        'is_premium',
        'type',
    ];

    protected $casts = [
        'end_time' => 'datetime',
        'is_free_resize' => 'boolean',
        'is_showcase' => 'boolean',
        'is_premium' => 'boolean',
        'bid_increments' => 'array',
        'shipped_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function isEnded(): bool
    {
        return $this->end_time === null || $this->end_time->isPast() || $this->winner_id !== null;
    }

    public function displayDimensions(): ?string
    {
        return $this->dimensions ?: $this->dimension;
    }

    public function galleryList(): array
    {
        if (empty($this->gallery_images)) {
            return [];
        }

        if (is_array($this->gallery_images)) {
            return array_values(array_filter($this->gallery_images));
        }

        $decoded = json_decode((string) $this->gallery_images, true);
        if (is_array($decoded)) {
            return array_values(array_filter($decoded));
        }

        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $this->gallery_images))));
    }

    public function allMediaImages(): array
    {
        return array_values(array_unique(array_filter(array_merge(
            [$this->image_url],
            $this->galleryList()
        ))));
    }

        public function treatmentLabel(): string
    {
        $cat = $this->category;
        $isZamrud = $cat && preg_match('/zamrud|emerald/i', ($cat->slug ?? '') . ' ' . ($cat->name ?? '')) === 1;

        if ($isZamrud) {
            $legacyZamrud = [
                'non_oil' => 'Non Oil',
                'insignificant' => 'Insignificant',
                'minor' => 'Minor',
                'moderate' => 'Moderate',
                'oil' => 'Minor Oil / Treated',
                'no_heat' => 'No Heat / Unheated',
                'natural' => 'Natural',
                'none' => 'Tanpa Treatment',
            ];

            return $legacyZamrud[$this->treatment] ?? ($this->treatment ?: '-');
        }

        foreach (config('gems.treatments', []) as $list) {
            if (isset($list[$this->treatment])) {
                return $list[$this->treatment];
            }
        }

        $legacy = [
            'non_oil' => 'Non Oil / Unheated',
            'oil' => 'Minor Oil / Treated',
            'no_heat' => 'No Heat / Unheated',
            'heated' => 'Heated',
            'natural' => 'Natural',
            'none' => 'Tanpa Treatment',
        ];

        return $legacy[$this->treatment] ?? ($this->treatment ?: '-');
    }

    public function incrementsList(): array
    {
        $list = $this->bid_increments;
        if (is_string($list)) {
            $list = json_decode($list, true);
        }

        if (is_array($list) && count($list) > 0) {
            $clean = array_values(array_filter(array_map('intval', $list), fn ($v) => $v > 0));
            if (count($clean) > 0) {
                sort($clean);
                return $clean;
            }
        }

        return [(int) ($this->bid_increment ?: 50000)];
    }
    
     public const SHIPPING_STATUSES = [
     'pending_payment' => 'Menunggu Pembayaran',
     'processing'      => 'Diproses / Packing',
     'shipped'         => 'Dikirim',
     'completed'       => 'Selesai / Diterima',
     'cancelled'       => 'Dibatalkan',
 ];

 public const COURIERS = [
     'JNE',
     'J&T Express',
     'SiCepat',
     'AnterAja',
     'Pos Indonesia',
     'TIKI',
     'Lainnya',
 ];

 public function shippingStatusLabel(): string
 {
     return self::SHIPPING_STATUSES[$this->shipping_status ?? 'pending_payment']
         ?? 'Menunggu Pembayaran';
 }

 public function trackingUrl(): ?string
 {
     if (empty($this->tracking_number)) {
         return null;
     }

     return 'https://cekresi.com/?noresi=' . rawurlencode(trim($this->tracking_number));
 }
    public function minIncrement(): int
    {
        return (int) min($this->incrementsList());
    }

    public function openBidAmount(): int
    {
        return (int) ($this->open_bid ?: $this->start_price ?: 0);
    }

    public function minNextBid(): int
    {
        $hasBids = $this->relationLoaded('bids')
            ? $this->bids->isNotEmpty()
            : $this->bids()->exists();

        if ($hasBids) {
            return (int) $this->current_bid + $this->minIncrement();
        }

        return max($this->openBidAmount(), (int) $this->current_bid);
    }
}