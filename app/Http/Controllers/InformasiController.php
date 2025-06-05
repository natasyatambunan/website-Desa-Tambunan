<?php

namespace App\Http\Controllers;

use App\Models\Informasi;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Gallery;
use App\Models\UMKM;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreFasilitasRequest;
use App\Http\Requests\UpdateFasilitasRequest;

class InformasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $informasis = Informasi::latest()->get();
        return view('posts.index', compact('informasis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $fields = $request->validate([
            'title' => ['required', 'max:255'],
            'contents' => ['required'],
        ]);

        // Create
        Auth::user()->informasis()->create($fields);

        // Redirect
        return back()->with('success', 'Informasi berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Informasi $informasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Informasi $informasi)
    {
        return view('posts.editinformasi', compact('informasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Informasi $informasi)
    {
        $fields = $request->validate([
            'title' => ['required', 'max:255'],
            'contents' => ['required'],
        ]);

        $informasi->update($fields);

        return redirect()->route('home')->with('success', 'Informasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Informasi $informasi)
    {
        $informasi->delete();

        return redirect()->route('home')->with('success', 'Informasi berhasil dihapus.');
    }

    /**
     * Admin informasi index
     */
    public function informasiIndex()
    {
        $informasis = Informasi::latest()->paginate(6);
        return view('admin.admininformasi', compact('informasis'));
    }

    /**
     * Homepage dashboard - show latest entries for all types
     */
    public function dashboard()
    {
        $informasis = Informasi::latest()->take(3)->get();

        $latestBerita = Berita::latest()->take(3)->get();
        $latestFasilitas = Fasilitas::latest()->take(3)->get();
        $latestGallery = Gallery::latest()->take(3)->get();
        $topUMKM = UMKM::withAvg('ulasan', 'rating')
                    ->orderByDesc('ulasan_avg_rating')
                    ->take(3)->get();
        $latestWisata = Wisata::latest()->take(3)->get();

        return view('posts.index', compact(
            'informasis',
            'latestBerita',
            'latestFasilitas',
            'latestGallery',
            'topUMKM',
            'latestWisata'
        ));
    }
}
