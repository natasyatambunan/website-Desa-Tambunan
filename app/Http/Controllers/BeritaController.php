<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreBeritaRequest;
use App\Http\Requests\UpdateBeritaRequest;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beritas = Berita::latest()->paginate(6);

        return view('posts.berita', ['beritas'=> $beritas ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.createberita');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validasi
        $fields = $request->validate([
            'title'=>['required', 'max:255'],
            'body'=>['required'],
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ]
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $fields['image'] = $base64Image;
        }

        //Create
        Auth::user()->beritas()->create($fields);

        //Redirect
        return back()->with('success', 'Your News was posted ');
    }

    /**
     * Display the specified resource.
     */
    public function show(Berita $berita)
    {
        return view('posts.showberita', compact('berita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Berita $berita)
    {
        return view('posts.editberita', compact('berita'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Berita $berita)
    {
        $fields = $request->validate([
            'title' => ['required','max:255'],
            'body' => ['required'],
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ]
        ]);

        $berita->update($fields);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $berita->image = $base64Image;
            $berita->save();
        }

        return redirect()->route('berita')->with('success', 'Berita berhasil diperbarui.');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Berita $berita)
    {
        $berita->delete();

        return redirect()->route('berita')->with('success', 'Berita berhasil dihapus.');
    }

    public function beritaIndex()
    {
        $beritas = Berita::latest()->paginate(6);
        return view('admin.adminberita', compact('beritas'));
    }
}
