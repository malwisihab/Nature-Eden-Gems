<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gem;

class HomeController extends Controller
{
    public function index()
    {
        // Slide hero. Foto opsional: taruh file di public/images/banner/
        $slides = [
            [
                'label'    => 'NATURE EDEN GEMS AND JEWELRY',
                'title'    => 'Natural Gemstone Auction',
                'subtitle' => 'Sapphire, Ruby, dan Zamrud pilihan dengan memo laboratorium resmi.',
                'cta'      => 'LIHAT KATALOG',
                'url'      => route('gems.index'),
                'image'    => 'images/banner/slide-1.jpg',
                'tone'     => 'emerald',
            ],
            [
                'label'    => 'RING + STONE',
                'title'    => 'Silver 925, 975, 999',
                'subtitle' => 'Batu pilihan dengan pendamping Zircon atau Diamond, dikerjakan handmade.',
                'cta'      => 'LIHAT KOLEKSI RING',
                'url'      => route('gems.index', ['item_type' => 'ring']),
                'image'    => 'images/banner/slide-2.jpg',
                'tone'     => 'ring',
            ],
            [
                'label'    => 'LOOSE STONE',
                'title'    => 'Batu Lepasan Bergaransi',
                'subtitle' => 'Transparansi alami, treatment jelas, siap dipasang sesuai selera Anda.',
                'cta'      => 'LIHAT LOOSE STONE',
                'url'      => route('gems.index', ['item_type' => 'loose']),
                'image'    => 'images/banner/slide-3.jpg',
                'tone'     => 'sapphire',
            ],
        ];

        foreach ($slides as &$slide) {
            $slide['has_image'] = file_exists(public_path($slide['image']));
        }
        unset($slide);

        // Lelang aktif ditampilkan lebih dulu, lalu yang terbaru
        $liveAuctions = Gem::with(['category', 'bids'])
            ->orderByRaw('end_time > ? desc', [now()])
            ->latest()
            ->take(8)
            ->get();

        $totalGems = Gem::count();
        $categories = Category::withCount('gems')->get();

        return view('home', compact('slides', 'liveAuctions', 'totalGems', 'categories'));
    }
}