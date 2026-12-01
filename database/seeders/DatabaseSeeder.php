<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Category;
use App\Models\Gem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Aman dijalankan berulang kali (idempotent) berkat updateOrCreate.
     */
    public function run(): void
    {
        // Tambahkan akun Admin:
        $admin = User::updateOrCreate(
            ['email' => 'alwiganteng@gmail.com'],
            [
                'name' => 'Admin Gems ID',
                'password' => Hash::make('admin123'),
            ]
        );
        $admin->is_admin = true;
        $admin->save();
        // 1. Akun demo
        $user1 = User::updateOrCreate(
            ['email' => 'budi@gems.id'],
            ['name' => 'Budi Permata', 'password' => Hash::make('password123')]
        );

        $user2 = User::updateOrCreate(
            ['email' => 'sultan@gems.id'],
            ['name' => 'Sultan Rawa Bening', 'password' => Hash::make('password123')]
        );

        // 2. Kategori (semua slug yang dipakai di bawah HARUS ada di sini)
        $categories = [
            ['name' => 'Ruby', 'slug' => 'ruby', 'origin' => 'All'],
            ['name' => 'Afghan Rubies', 'slug' => 'afghan-rubies', 'origin' => 'Afghanistan'],
            ['name' => 'Burmese Rubies', 'slug' => 'burmese-rubies', 'origin' => 'Burma'],
            ['name' => 'Kashmir Ruby', 'slug' => 'kashmir-ruby', 'origin' => 'Kashmir'],
            ['name' => 'Mozambique Rubies', 'slug' => 'mozambique-rubies', 'origin' => 'Mozambique'],
            ['name' => 'Emerald', 'slug' => 'emerald', 'origin' => 'Colombia'],
            ['name' => 'Sapphire', 'slug' => 'sapphire', 'origin' => 'Ceylon'],
            // Kategori yang sebelumnya belum didefinisikan:
            ['name' => 'Zamrud Colombia', 'slug' => 'zamrud-colombia', 'origin' => 'Colombia'],
            ['name' => 'Ruby Pigeon Blood', 'slug' => 'ruby-pigeon-blood', 'origin' => 'Burma'],
            ['name' => 'Safir Ceylon', 'slug' => 'safir-ceylon', 'origin' => 'Sri Lanka'],
            ['name' => 'Batu Bacan Doko', 'slug' => 'batu-bacan-doko', 'origin' => 'Maluku'],
            ['name' => 'Kecubung Ungu', 'slug' => 'kecubung-ungu', 'origin' => 'Kalimantan'],
            ['name' => 'Kalimaya Banten', 'slug' => 'kalimaya-banten', 'origin' => 'Banten'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 3. HERO UTAMA: Zamrud Colombia 15.75ct
        $heroTitle = 'Zamrud Colombia 15.75 Ct Muzo Green Ring Perak Microsetting';
        $heroEmerald = Gem::updateOrCreate(
            ['slug' => Str::slug($heroTitle)],
            [
                'category_id' => $catModels['zamrud-colombia']->id,
                'store_name' => 'Galeri Permata Rawa Bening',
                'title' => $heroTitle,
                'description' => 'Permata Zamrud Colombia pilihan warna hijau Muzo tajam, kristal kaca jernih. Diikat eksklusif dengan ring perak 925 handmade microsetting bertabur zircon. Disediakan layanan GRATIS RESIZE ring sesuai nomor jari pembeli.',
                'carat' => 15.75,
                'dimension' => '17.2 x 14.8 x 9.5 mm',
                'certificate' => 'Memo GRI Lab & Bellerophon',
                'item_type' => 'ring',
                'ring_material' => 'Perak 925 Handmade Tabur Zircon',
                'ring_size' => 'Size 18 (Bisa Resize)',
                'is_free_resize' => true,
                'treatment' => 'oil',
                'start_price' => 50000,
                'current_bid' => 18500000,
                'bid_increment' => 500000,
                'buy_now_price' => 38000000,
                'image_url' => 'https://images.unsplash.com/photo-1615655406736-b37c4fabf923?auto=format&fit=crop&w=900&q=80',
                'end_time' => Carbon::now()->addDays(2)->addHours(5),
                'is_showcase' => true,
                'is_premium' => true,
            ]
        );

        Bid::updateOrCreate(
            ['gem_id' => $heroEmerald->id, 'user_id' => $user2->id],
            ['bid_amount' => 18500000]
        );

        // 4. SHOWCASE BATU AJA: Ruby Pigeon Blood Non Oil
        $rubyTitle = 'Ruby Pigeon Blood Burma 1.27 Ct 100% NON OIL / NO HEAT (Batu Aja)';
        $ruby = Gem::updateOrCreate(
            ['slug' => Str::slug($rubyTitle)],
            [
                'category_id' => $catModels['ruby-pigeon-blood']->id,
                'store_name' => 'Sentra Permata Mulia',
                'title' => $rubyTitle,
                'description' => 'Batu lepasan (batu aja) merah delima Burma asli dengan warna legendaris Pigeon Blood. 100% Alami murni tanpa minyak dan tanpa pemanasan kimia (Non Oil / No Heat).',
                'carat' => 1.27,
                'dimension' => '6.8 x 5.2 x 3.9 mm',
                'certificate' => 'Memo AIGS Bangkok Asli',
                'item_type' => 'loose',
                'ring_material' => null,
                'ring_size' => null,
                'is_free_resize' => false,
                'treatment' => 'non_oil',
                'start_price' => 25000,
                'current_bid' => 2750000,
                'bid_increment' => 100000,
                'buy_now_price' => 6000000,
                'image_url' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=900&q=80',
                'end_time' => Carbon::now()->addHours(14),
                'is_showcase' => true,
                'is_premium' => true,
            ]
        );

        // 8 bid naik per 100.000, bid terakhir = 2.750.000 (sama dengan current_bid)
        for ($i = 1; $i <= 8; $i++) {
            Bid::updateOrCreate(
                [
                    'gem_id' => $ruby->id,
                    'bid_amount' => 2750000 - (8 - $i) * 100000,
                ],
                [
                    'user_id' => ($i % 2 == 0) ? $user1->id : $user2->id,
                ]
            );
        }

        // 5. KOLEKSI LAINNYA
        $gems = [
            // BATU SULTAN
            [
                'cat' => 'safir-ceylon',
                'store' => 'Kolektor Mahkota Gems',
                'title' => 'Royal Blue Ceylon Sapphire 4.50 Ct Ring Perak 925 (Free Resize)',
                'desc' => 'Safir Sri Lanka warna Royal Blue kristal luster tajam, diikat ring perak exclusive.',
                'carat' => 4.50,
                'dim' => '10.5 x 8.4 x 6.1 mm',
                'cert' => 'Memo BIG Lab',
                'item_type' => 'ring',
                'ring' => 'Perak 925 Tebal Cor Mewah',
                'size' => 'Size 19',
                'free_resize' => true,
                'treatment' => 'no_heat',
                'bid' => 8750000,
                'inc' => 250000,
                'premium' => true,
                'img' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=600&q=80',
            ],
            // BATU SULTAN NON OIL
            [
                'cat' => 'zamrud-colombia',
                'store' => 'Sultan Permata ID',
                'title' => 'Zamrud Colombia 3.20 Ct Kristal Glass 100% NON OIL (Batu Aja)',
                'desc' => 'Koleksi langka kelas investasi: Zamrud Colombia murni tanpa treatment minyak (Non Oil).',
                'carat' => 3.20,
                'dim' => '9.1 x 7.3 x 5.0 mm',
                'cert' => 'Memo GRI Lab (Non Oil)',
                'item_type' => 'loose',
                'ring' => null,
                'size' => null,
                'free_resize' => false,
                'treatment' => 'non_oil',
                'bid' => 12500000,
                'inc' => 500000,
                'premium' => true,
                'img' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=600&q=80',
            ],
            // BATU MURAH TERJANGKAU (BACAN DOKO)
            [
                'cat' => 'batu-bacan-doko',
                'store' => 'Lapak Akik Maluku',
                'title' => 'Batu Bacan Doko Majiko Giwang Kristal Ring Cincin (Batu Murah)',
                'desc' => 'Bacan Doko kristal giwang bodyglass, lelang merakyat harga mulai puluhan ribu!',
                'carat' => 6.80,
                'dim' => '14.0 x 10.0 x 6.5 mm',
                'cert' => 'Garansi 100% Natural',
                'item_type' => 'ring',
                'ring' => 'Alpaka Super Ukir Chrome',
                'size' => 'Size 17',
                'free_resize' => true,
                'treatment' => 'natural',
                'bid' => 275000,
                'inc' => 25000,
                'premium' => false,
                'img' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80',
            ],
            // BATU MURAH (KECUBUNG UNGU)
            [
                'cat' => 'kecubung-ungu',
                'store' => 'Borneo Gemstone Official',
                'title' => 'Kecubung Ungu Kalimantan Asli Kualitas Pilihan (Batu Aja Lepasan)',
                'desc' => 'Batu lepasan asahan rapi, warna ungu tua royal amethyst, bebas crack & retak.',
                'carat' => 8.15,
                'dim' => '15.5 x 12.0 x 8.0 mm',
                'cert' => 'Natural Amethyst',
                'item_type' => 'loose',
                'ring' => null,
                'size' => null,
                'free_resize' => false,
                'treatment' => 'natural',
                'bid' => 150000,
                'inc' => 25000,
                'premium' => false,
                'img' => 'https://images.unsplash.com/photo-1599643477877-530eb83abc8e?auto=format&fit=crop&w=600&q=80',
            ],
            // BATU SULTAN (KALIMAYA BANTEN)
            [
                'cat' => 'kalimaya-banten',
                'store' => 'Gems Gallery Banten',
                'title' => 'Kalimaya Banten Kembang Jarong Pelangi Ring Perak (Free Resize)',
                'desc' => 'Opal asli Banten jarong siang malam full colour, ring perak eksklusif free resize.',
                'carat' => 2.45,
                'dim' => '11.0 x 8.0 x 4.5 mm',
                'cert' => 'Memo Sky Lab',
                'item_type' => 'ring',
                'ring' => 'Perak 925 Minimalis',
                'size' => 'Size 18',
                'free_resize' => true,
                'treatment' => 'non_oil',
                'bid' => 3850000,
                'inc' => 100000,
                'premium' => true,
                'img' => 'https://images.unsplash.com/photo-1588444650733-d0767b753fc8?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        foreach ($gems as $item) {
            Gem::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'category_id' => $catModels[$item['cat']]->id,
                    'store_name' => $item['store'],
                    'title' => $item['title'],
                    'description' => $item['desc'],
                    'carat' => $item['carat'],
                    'dimension' => $item['dim'],
                    'certificate' => $item['cert'],
                    'item_type' => $item['item_type'],
                    'ring_material' => $item['ring'],
                    'ring_size' => $item['size'],
                    'is_free_resize' => $item['free_resize'],
                    'treatment' => $item['treatment'],
                    'start_price' => 10000,
                    'current_bid' => $item['bid'],
                    'bid_increment' => $item['inc'],
                    'image_url' => $item['img'],
                    'end_time' => Carbon::now()->addHours(rand(6, 48)),
                    'is_showcase' => false,
                    'is_premium' => $item['premium'],
                ]
            );
        }
    }
}
