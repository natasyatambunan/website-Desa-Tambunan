<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreBeritaRequest;
use App\Http\Requests\UpdateBeritaRequest;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::latest()->get();

        return view('posts.galeri', ['galleries'=> $galleries ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.creategaleri');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validasi
        $fields = $request->validate([
            'title'=>['required', 'max:255'],
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ]
        ]);
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $fields['image'] = $base64Image;
        }
        
        //Create
        Auth::user()->galleries()->create($fields);
        
        //Redirect
        return back()->with('success', 'Your News was posted ');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $galeri)
    {
        return view('posts.showgaleri', compact('galeri'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $galeri)
    {
        return view('posts.editgaleri', compact('galeri'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $galeri)
    {
        $fields = $request->validate([
            'title' => ['required','max:255'],
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ]
        ]);

        $galeri->update($fields);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $galeri->image = $base64Image;
            $galeri->save();
        }

        return redirect()->route('galeri')->with('success', 'Foto berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $galeri)
    {
        $galeri->delete();

        return redirect()->route('galeri')->with('success', 'Foto berhasil dihapus.');
    }
     
    public function galeriIndex()
    {
        $galleries = Gallery::latest()->paginate(6);
        return view('admin.admingaleri', compact('galleries'));
    }
}
