<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Gallery;
use App\Models\UMKM;
use App\Models\Wisata;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function dashboard()
    {
        $latestBerita = Berita::latest()->take(3)->get();
        $latestFasilitas = Fasilitas::latest()->take(3)->get();
        $latestGallery = Gallery::latest()->take(3)->get();
        $topUMKM = UMKM::withAvg('ulasan', 'rating')
                    ->orderByDesc('ulasan_avg_rating')
                    ->take(3)->get();
        $latestWisata = Wisata::latest()->take(3)->get();

        return view('posts.index', compact(
            'latestBerita',
            'latestFasilitas',
            'latestGallery',
            'topUMKM',
            'latestWisata'
        ));
    }
}
